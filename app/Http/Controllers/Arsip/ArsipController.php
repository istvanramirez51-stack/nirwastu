<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArsipRequest;
use App\Models\ActivityLog;
use App\Models\Arsip;
use App\Models\KategoriArsip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Arsip::class);
        $user = $request->user();

        $arsip = Arsip::with(['kategori', 'pengunggah'])
            ->when(! $user->hasRole('Administrator'), fn ($q) => $q->where(
                fn ($w) => $w->where('tingkat_akses', 'umum')->orWhere('uploaded_by', $user->id)
            ))
            ->search($request->q)
            ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_dokumen', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_dokumen', '<=', $d))
            ->when($request->arsip, fn ($q) => $q->onlyTrashed())
            ->orderByDesc('created_at')
            ->paginate(15)->withQueryString();

        return view('arsip.index', [
            'arsip' => $arsip,
            'kategori' => KategoriArsip::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('upload', Arsip::class);

        return view('arsip.form', [
            'arsip' => new Arsip(['tingkat_akses' => 'umum']),
            'kategori' => KategoriArsip::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(ArsipRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $file = $request->file('berkas');
        $path = $file->store('arsip', 'local'); // nama penyimpanan dibuat sistem, bukan nama asli (FR-ARC-008)

        $arsip = Arsip::create([
            ...collect($data)->except('berkas')->all(),
            'nomor_arsip' => Arsip::generateNomor(),
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $path,
            'mime_type' => $file->getClientMimeType(),
            'ukuran_file' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        ActivityLog::record('Mengunggah arsip', 'arsip', $arsip->id, ['nomor_arsip' => $arsip->nomor_arsip]);

        return redirect()->route('arsip.index')->with('success', 'Arsip berhasil diunggah.');
    }

    public function show(Arsip $arsip)
    {
        $this->authorize('view', $arsip);

        return view('arsip.show', compact('arsip'));
    }

    public function edit(Arsip $arsip)
    {
        $this->authorize('update', $arsip);

        return view('arsip.form', [
            'arsip' => $arsip,
            'kategori' => KategoriArsip::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function update(ArsipRequest $request, Arsip $arsip): RedirectResponse
    {
        $data = collect($request->validated())->except('berkas')->all();

        if ($request->hasFile('berkas')) {
            Storage::disk('local')->delete($arsip->path_file);
            $file = $request->file('berkas');
            $data['nama_file'] = $file->getClientOriginalName();
            $data['path_file'] = $file->store('arsip', 'local');
            $data['mime_type'] = $file->getClientMimeType();
            $data['ukuran_file'] = $file->getSize();
        }

        $arsip->update($data);
        ActivityLog::record('Mengubah metadata arsip', 'arsip', $arsip->id);

        return redirect()->route('arsip.show', $arsip)->with('success', 'Arsip berhasil diperbarui.');
    }

    public function destroy(Arsip $arsip): RedirectResponse
    {
        $this->authorize('archive', $arsip);

        $arsip->delete();
        ActivityLog::record('Mengarsipkan/menonaktifkan arsip', 'arsip', $arsip->id);

        return back()->with('success', 'Arsip dinonaktifkan (tidak dihapus permanen).');
    }

    public function restore(int $id): RedirectResponse
    {
        $arsip = Arsip::onlyTrashed()->findOrFail($id);
        $this->authorize('archive', $arsip);

        $arsip->restore();
        ActivityLog::record('Memulihkan arsip', 'arsip', $arsip->id);

        return back()->with('success', 'Arsip dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $this->authorize('forceDelete', Arsip::class);
        $arsip = Arsip::onlyTrashed()->findOrFail($id);

        Storage::disk('local')->delete($arsip->path_file);
        ActivityLog::record('Menghapus arsip permanen', 'arsip', $arsip->id, ['nomor_arsip' => $arsip->nomor_arsip]);
        $arsip->forceDelete();

        return back()->with('success', 'Arsip dihapus permanen.');
    }

    /** FR-ARC-005: pratinjau PDF/gambar inline; FR-ARC-006: unduh untuk format lain. */
    public function file(Arsip $arsip, Request $request)
    {
        $this->authorize('view', $arsip);
        abort_unless(Storage::disk('local')->exists($arsip->path_file), 404);

        if ($request->boolean('unduh') || ! $arsip->isPreviewable()) {
            return Storage::disk('local')->download($arsip->path_file, $arsip->nama_file);
        }

        return Storage::disk('local')->response($arsip->path_file, $arsip->nama_file, [
            'Content-Disposition' => 'inline; filename="'.$arsip->nama_file.'"',
        ]);
    }
}