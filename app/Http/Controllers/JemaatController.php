<?php

namespace App\Http\Controllers;

use App\Exports\JemaatExport;
use App\Http\Requests\JemaatRequest;
use App\Models\ActivityLog;
use App\Models\Jemaat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class JemaatController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Jemaat::class);

        $allowed = ['nama_lengkap', 'nomor_anggota', 'tanggal_bergabung', 'status', 'created_at'];
        $sort = in_array($request->sort, $allowed, true) ? $request->sort : 'nama_lengkap';
        $dir = $request->dir === 'desc' ? 'desc' : 'asc';

        $jemaat = Jemaat::query()
            ->search($request->q)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_bergabung', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_bergabung', '<=', $d))
            ->when($request->arsip, fn ($q) => $q->onlyTrashed())
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('jemaat.index', compact('jemaat', 'sort', 'dir'));
    }

    public function create()
    {
        $this->authorize('create', Jemaat::class);

        return view('jemaat.form', ['jemaat' => new Jemaat(['status' => 'aktif'])]);
    }

    public function store(JemaatRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jemaat', 'local');
        }

        $jemaat = Jemaat::create($data);

        ActivityLog::record('Menambah data jemaat', 'jemaat', $jemaat->id, ['nomor_anggota' => $jemaat->nomor_anggota]);

        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil ditambahkan.');
    }

    public function show(Jemaat $jemaat)
    {
        $this->authorize('view', $jemaat);

        $riwayat = ActivityLog::where('modul', 'jemaat')->where('data_id', $jemaat->id)
            ->with('user')->latest('created_at')->get();

        return view('jemaat.show', compact('jemaat', 'riwayat'));
    }

    public function edit(Jemaat $jemaat)
    {
        $this->authorize('update', $jemaat);

        return view('jemaat.form', compact('jemaat'));
    }

    public function update(JemaatRequest $request, Jemaat $jemaat): RedirectResponse
    {
        $data = $request->validated();
        $before = $jemaat->only(array_keys($data));

        if ($request->hasFile('foto')) {
            if ($jemaat->foto) {
                Storage::disk('local')->delete($jemaat->foto);
            }
            $data['foto'] = $request->file('foto')->store('jemaat', 'local');
        }

        $jemaat->update($data);

        ActivityLog::record('Mengubah data jemaat', 'jemaat', $jemaat->id, [
            'sebelum' => $before,
            'sesudah' => $jemaat->only(array_keys($data)),
        ]);

        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil diperbarui.');
    }

    public function destroy(Jemaat $jemaat): RedirectResponse
    {
        $this->authorize('delete', $jemaat);

        $jemaat->delete();
        ActivityLog::record('Mengarsipkan data jemaat', 'jemaat', $jemaat->id);

        return back()->with('success', 'Data jemaat diarsipkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $jemaat = Jemaat::onlyTrashed()->findOrFail($id);
        $this->authorize('delete', $jemaat);

        $jemaat->restore();
        ActivityLog::record('Memulihkan data jemaat', 'jemaat', $jemaat->id);

        return back()->with('success', 'Data jemaat dipulihkan.');
    }

    public function foto(Jemaat $jemaat)
    {
        $this->authorize('view', $jemaat);
        abort_unless($jemaat->foto && Storage::disk('local')->exists($jemaat->foto), 404);

        return Storage::disk('local')->response($jemaat->foto);
    }

    public function export(Request $request)
    {
        $this->authorize('export', Jemaat::class);

        ActivityLog::record('Mengekspor data jemaat', 'jemaat');

        return Excel::download(
            new JemaatExport($request->only('q', 'status')),
            'data-jemaat-'.now()->format('Y-m-d').'.xlsx'
        );
    }
}