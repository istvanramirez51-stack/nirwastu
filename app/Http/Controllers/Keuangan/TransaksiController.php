<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransaksiRequest;
use App\Models\ActivityLog;
use App\Models\BuktiTransaksi;
use App\Models\KategoriTransaksi;
use App\Models\RiwayatTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Transaksi::class);

        $transaksi = Transaksi::with(['kategori', 'pencatat'])
            ->when($request->q, fn ($q, $t) => $q->where('nomor_transaksi', 'like', "%{$t}%"))
            ->when($request->tipe, fn ($q, $t) => $q->where('tipe', $t))
            ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
            ->when($request->status, fn ($q, $s) => $q->where('status_verifikasi', $s))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        // FR-FIN-001: saldo hanya dari transaksi Disetujui.
        $disetujui = Transaksi::where('status_verifikasi', Transaksi::STATUS_DISETUJUI);
        $pemasukan = (clone $disetujui)->where('tipe', 'pemasukan')->sum('nominal');
        $pengeluaran = (clone $disetujui)->where('tipe', 'pengeluaran')->sum('nominal');

        $perKategori = (clone $disetujui)->join('kategori_transaksi', 'kategori_transaksi.id', '=', 'transaksi.kategori_id')
            ->selectRaw('kategori_transaksi.nama as nama, transaksi.tipe as tipe, SUM(transaksi.nominal) as total')
            ->groupBy('kategori_transaksi.nama', 'transaksi.tipe')
            ->orderByDesc('total')->get();

        $kategori = KategoriTransaksi::where('aktif', true)->orderBy('tipe')->orderBy('nama')->get();

        return view('keuangan.index', [
            'transaksi' => $transaksi,
            'kategori' => $kategori,
            'ringkasan' => [
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo' => $pemasukan - $pengeluaran,
                'jumlah' => (clone $disetujui)->count(),
            ],
            'perKategori' => $perKategori,
        ]);
    }

    public function create()
    {
        $this->authorize('create', Transaksi::class);

        return view('keuangan.form', [
            'transaksi' => new Transaksi(['tanggal' => now()->format('Y-m-d')]),
            'kategori' => KategoriTransaksi::where('aktif', true)->orderBy('tipe')->orderBy('nama')->get(),
        ]);
    }

    public function store(TransaksiRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $transaksi = DB::transaction(function () use ($data, $request) {
            $transaksi = Transaksi::create([
                ...collect($data)->except('bukti')->all(),
                'nomor_transaksi' => Transaksi::generateNomor($data['tipe']),
                'status_verifikasi' => Transaksi::STATUS_DRAFT,
                'created_by' => $request->user()->id,
            ]);

            $this->simpanBukti($transaksi, $request);
            RiwayatTransaksi::catat($transaksi->id, 'dibuat', after: $transaksi->only(['tanggal', 'nominal', 'deskripsi']));

            return $transaksi;
        });

        ActivityLog::record('Mencatat transaksi', 'keuangan', $transaksi->id, ['nomor_transaksi' => $transaksi->nomor_transaksi]);

        return redirect()->route('keuangan.show', $transaksi)->with('success', 'Transaksi tersimpan sebagai draf.');
    }

    public function show(Transaksi $transaksi)
    {
        $this->authorize('view', $transaksi);
        $transaksi->load(['kategori', 'pencatat', 'verifikator', 'bukti', 'riwayat.user', 'koreksiDari']);

        return view('keuangan.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);

        return view('keuangan.form', [
            'transaksi' => $transaksi,
            'kategori' => KategoriTransaksi::where('aktif', true)->orderBy('tipe')->orderBy('nama')->get(),
        ]);
    }

    public function update(TransaksiRequest $request, Transaksi $transaksi): RedirectResponse
    {
        $data = $request->validated();
        $before = $transaksi->only(['tanggal', 'kategori_id', 'deskripsi', 'nominal', 'metode_pembayaran']);

        DB::transaction(function () use ($transaksi, $data, $request) {
            $transaksi->update([
                ...collect($data)->except('bukti')->all(),
                // Ubah ulang yang Ditolak mengirim lagi ke antrean verifikasi.
                'status_verifikasi' => $transaksi->status_verifikasi === Transaksi::STATUS_DITOLAK
                    ? Transaksi::STATUS_DRAFT
                    : $transaksi->status_verifikasi,
                'alasan_penolakan' => null,
            ]);

            $this->simpanBukti($transaksi, $request);
        });

        RiwayatTransaksi::catat($transaksi->id, 'diubah', before: $before, after: $transaksi->only(array_keys($before)));
        ActivityLog::record('Mengubah transaksi', 'keuangan', $transaksi->id);

        return redirect()->route('keuangan.show', $transaksi)->with('success', 'Transaksi berhasil diperbarui.');
    }

    /** FR-FIN-006 langkah 2: ajukan Draft ke Menunggu Verifikasi. */
    public function submit(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $this->authorize('update', $transaksi);
        abort_unless($transaksi->status_verifikasi === Transaksi::STATUS_DRAFT, 422);

        $transaksi->update(['status_verifikasi' => Transaksi::STATUS_MENUNGGU]);
        RiwayatTransaksi::catat($transaksi->id, 'diajukan');
        ActivityLog::record('Mengajukan transaksi untuk verifikasi', 'keuangan', $transaksi->id);

        return back()->with('success', 'Transaksi diajukan untuk verifikasi.');
    }

    public function approve(Transaksi $transaksi): RedirectResponse
    {
        $this->authorize('verify', $transaksi);

        $transaksi->update([
            'status_verifikasi' => Transaksi::STATUS_DISETUJUI,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        RiwayatTransaksi::catat($transaksi->id, 'disetujui');
        ActivityLog::record('Menyetujui transaksi', 'keuangan', $transaksi->id);

        return back()->with('success', 'Transaksi disetujui.');
    }

    public function reject(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $this->authorize('verify', $transaksi);
        $request->validate(['alasan' => ['required', 'string', 'max:500']]);

        $transaksi->update([
            'status_verifikasi' => Transaksi::STATUS_DITOLAK,
            'alasan_penolakan' => $request->alasan,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        RiwayatTransaksi::catat($transaksi->id, 'ditolak', alasan: $request->alasan);
        ActivityLog::record('Menolak transaksi', 'keuangan', $transaksi->id, ['alasan' => $request->alasan]);

        return back()->with('success', 'Transaksi ditolak.');
    }

    /** FR-FIN-007: pembatalan transaksi Disetujui lewat transaksi koreksi, tidak menghapus. */
    public function cancel(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $this->authorize('cancel', $transaksi);
        $request->validate(['alasan' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($transaksi, $request) {
            $transaksi->update(['status_verifikasi' => Transaksi::STATUS_DIBATALKAN]);

            Transaksi::create([
                'nomor_transaksi' => Transaksi::generateNomor($transaksi->tipe === 'pemasukan' ? 'pengeluaran' : 'pemasukan'),
                'tanggal' => now()->format('Y-m-d'),
                'tipe' => $transaksi->tipe === 'pemasukan' ? 'pengeluaran' : 'pemasukan',
                'kategori_id' => $transaksi->kategori_id,
                'deskripsi' => "Koreksi pembatalan {$transaksi->nomor_transaksi}: {$request->alasan}",
                'nominal' => $transaksi->nominal,
                'metode_pembayaran' => $transaksi->metode_pembayaran,
                'status_verifikasi' => Transaksi::STATUS_DISETUJUI,
                'created_by' => auth()->id(),
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'koreksi_dari_id' => $transaksi->id,
            ]);

            RiwayatTransaksi::catat($transaksi->id, 'dibatalkan', alasan: $request->alasan);
        });

        ActivityLog::record('Membatalkan transaksi (transaksi koreksi dibuat)', 'keuangan', $transaksi->id, ['alasan' => $request->alasan]);

        return back()->with('success', 'Transaksi dibatalkan; transaksi koreksi penyeimbang telah dibuat.');
    }

    public function bukti(BuktiTransaksi $bukti)
    {
        $this->authorize('view', $bukti->transaksi);
        abort_unless(Storage::disk('local')->exists($bukti->path_file), 404);

        return Storage::disk('local')->response($bukti->path_file, $bukti->nama_file);
    }

    private function simpanBukti(Transaksi $transaksi, Request $request): void
    {
        foreach ($request->file('bukti', []) as $file) {
            $path = $file->store('bukti-transaksi', 'local');

            BuktiTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'mime_type' => $file->getClientMimeType(),
                'ukuran_file' => $file->getSize(),
                'uploaded_by' => auth()->id(),
            ]);
        }
    }
}