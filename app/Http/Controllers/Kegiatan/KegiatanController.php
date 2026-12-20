<?php

namespace App\Http\Controllers\Kegiatan;

use App\Http\Controllers\Controller;
use App\Http\Requests\KegiatanRequest;
use App\Models\ActivityLog;
use App\Models\KategoriKegiatan;
use App\Models\Kegiatan;
use App\Models\KegiatanDokumentasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Kegiatan::class);
        $user = $request->user();

        $kegiatan = Kegiatan::with(['kategori', 'penanggungJawab'])
            ->when(! $user->can('events.view'), fn ($q) => $q->tampilUntukJemaat())
            ->search($request->q)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_mulai', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_mulai', '<=', $d))
            ->orderBy('tanggal_mulai')
            ->paginate(15)->withQueryString();

        return view('kegiatan.index', [
            'kegiatan' => $kegiatan,
            'kategori' => KategoriKegiatan::where('aktif', true)->orderBy('nama')->get(),
            'bisaKelola' => $user->can('events.manage'),
        ]);
    }

    /** FR-EVT-004: data untuk FullCalendar, difilter sesuai hak akses. */
    public function kalenderData(Request $request)
    {
        $this->authorize('viewAny', Kegiatan::class);
        $user = $request->user();

        $kegiatan = Kegiatan::query()
            ->when(! $user->can('events.view'), fn ($q) => $q->tampilUntukJemaat())
            ->whereDate('tanggal_mulai', '<=', $request->end)
            ->whereDate('tanggal_selesai', '>=', $request->start)
            ->get();

        $warna = [
            'direncanakan' => '#718096', 'dipublikasikan' => '#2b6cb0',
            'berlangsung' => '#b7791f', 'selesai' => '#38856a', 'dibatalkan' => '#c53030',
        ];

        return response()->json($kegiatan->map(fn ($k) => [
            'id' => $k->id,
            'title' => $k->nama,
            'start' => $k->tanggal_mulai->format('Y-m-d').($k->waktu_mulai ? 'T'.$k->waktu_mulai : ''),
            'end' => $k->tanggal_selesai->format('Y-m-d').($k->waktu_selesai ? 'T'.$k->waktu_selesai : ''),
            'url' => route('kegiatan.show', $k),
            'color' => $warna[$k->status] ?? '#718096',
        ]));
    }

    public function create()
    {
        $this->authorize('manage', Kegiatan::class);

        return view('kegiatan.form', [
            'kegiatan' => new Kegiatan(['visibilitas' => 'internal']),
            'kategori' => KategoriKegiatan::where('aktif', true)->orderBy('nama')->get(),
            'calonPetugas' => User::whereHas('roles', fn ($q) => $q->whereIn('name', ['Administrator', 'Pengurus']))->orderBy('name')->get(),
        ]);
    }

    public function store(KegiatanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $kegiatan = DB::transaction(function () use ($data) {
            $kegiatan = Kegiatan::create([
                ...collect($data)->except('petugas')->all(),
                'kode' => Kegiatan::generateKode(),
                'status' => Kegiatan::STATUS_DIRENCANAKAN,
            ]);

            $kegiatan->petugas()->sync($data['petugas'] ?? []);

            return $kegiatan;
        });

        ActivityLog::record('Membuat kegiatan', 'kegiatan', $kegiatan->id, ['kode' => $kegiatan->kode]);

        return redirect()->route('kegiatan.show', $kegiatan)->with('success', 'Kegiatan berhasil dibuat.');
    }

    public function show(Kegiatan $kegiatan)
    {
        $this->authorize('view', $kegiatan);
        $kegiatan->load(['kategori', 'penanggungJawab', 'petugas', 'dokumentasi']);

        $riwayat = ActivityLog::where('modul', 'kegiatan')->where('data_id', $kegiatan->id)
            ->with('user')->latest('created_at')->get();

        return view('kegiatan.show', compact('kegiatan', 'riwayat'));
    }

    public function edit(Kegiatan $kegiatan)
    {
        $this->authorize('manage', Kegiatan::class);

        return view('kegiatan.form', [
            'kegiatan' => $kegiatan,
            'kategori' => KategoriKegiatan::where('aktif', true)->orderBy('nama')->get(),
            'calonPetugas' => User::whereHas('roles', fn ($q) => $q->whereIn('name', ['Administrator', 'Pengurus']))->orderBy('name')->get(),
            'petugasTerpilih' => $kegiatan->petugas->pluck('id')->all(),
        ]);
    }

    public function update(KegiatanRequest $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $request->validated();
        $before = $kegiatan->only(['tanggal_mulai', 'tanggal_selesai', 'lokasi', 'status']);

        DB::transaction(function () use ($kegiatan, $data) {
            $kegiatan->update(collect($data)->except('petugas')->all());
            $kegiatan->petugas()->sync($data['petugas'] ?? []);
        });

        ActivityLog::record('Mengubah kegiatan', 'kegiatan', $kegiatan->id, [
            'sebelum' => $before,
            'sesudah' => $kegiatan->only(array_keys($before)),
        ]);

        return redirect()->route('kegiatan.show', $kegiatan)->with('success', 'Kegiatan berhasil diperbarui.');
    }

    private const ALUR_STATUS = [
        'publikasikan' => ['dari' => Kegiatan::STATUS_DIRENCANAKAN, 'ke' => Kegiatan::STATUS_DIPUBLIKASIKAN],
        'mulai' => ['dari' => Kegiatan::STATUS_DIPUBLIKASIKAN, 'ke' => Kegiatan::STATUS_BERLANGSUNG],
        'selesaikan' => ['dari' => Kegiatan::STATUS_BERLANGSUNG, 'ke' => Kegiatan::STATUS_SELESAI],
    ];

    public function ubahStatus(Request $request, Kegiatan $kegiatan, string $aksi): RedirectResponse
    {
        $this->authorize('manage', Kegiatan::class);

        if ($aksi === 'batalkan') {
            abort_if($kegiatan->status === Kegiatan::STATUS_SELESAI, 422, 'Kegiatan yang sudah Selesai tidak dapat dibatalkan.');
            $tujuan = Kegiatan::STATUS_DIBATALKAN;
        } else {
            $alur = self::ALUR_STATUS[$aksi] ?? abort(404);
            abort_unless($kegiatan->status === $alur['dari'], 422, 'Transisi status tidak valid.');
            $tujuan = $alur['ke'];
        }

        $sebelum = $kegiatan->status;
        $kegiatan->update(['status' => $tujuan]);

        ActivityLog::record("Mengubah status kegiatan: {$sebelum} → {$tujuan}", 'kegiatan', $kegiatan->id);

        return back()->with('success', 'Status kegiatan diperbarui.');
    }

    public function uploadDokumentasi(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->authorize('uploadDokumentasi', $kegiatan);

        $request->validate([
            'berkas' => ['required', 'array'],
            'berkas.*' => ['file', 'mimes:jpg,jpeg,png,pdf,docx', 'max:5120'],
        ]);

        foreach ($request->file('berkas') as $file) {
            $path = $file->store('kegiatan-dokumentasi', 'local');

            KegiatanDokumentasi::create([
                'kegiatan_id' => $kegiatan->id,
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'mime_type' => $file->getClientMimeType(),
                'ukuran_file' => $file->getSize(),
                'uploaded_by' => auth()->id(),
            ]);
        }

        ActivityLog::record('Mengunggah dokumentasi kegiatan', 'kegiatan', $kegiatan->id);

        return back()->with('success', 'Dokumentasi berhasil diunggah.');
    }

    public function dokumentasi(KegiatanDokumentasi $dokumentasi)
    {
        $this->authorize('view', $dokumentasi->kegiatan);
        abort_unless(Storage::disk('local')->exists($dokumentasi->path_file), 404);

        return Storage::disk('local')->response($dokumentasi->path_file, $dokumentasi->nama_file);
    }
}