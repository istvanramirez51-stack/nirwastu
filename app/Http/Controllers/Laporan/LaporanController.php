<?php

namespace App\Http\Controllers\Laporan;

use App\Exports\Laporan\LaporanArsipExport;
use App\Exports\Laporan\LaporanJemaatExport;
use App\Exports\Laporan\LaporanKegiatanExport;
use App\Exports\Laporan\LaporanKeuanganExport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Arsip;
use App\Models\KategoriArsip;
use App\Models\KategoriKegiatan;
use App\Models\KategoriTransaksi;
use App\Models\Kegiatan;
use App\Models\Jemaat;
use App\Models\Setting;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private const JENIS = ['jemaat', 'keuangan', 'kegiatan', 'arsip'];

    public function index()
    {
        Gate::authorize('reports.view');

        return view('laporan.index');
    }

    public function show(Request $request, string $jenis)
    {
        Gate::authorize('reports.view');
        abort_unless(in_array($jenis, self::JENIS, true), 404);

        $data = $this->kumpulkanData($jenis, $request);

        return view("laporan.{$jenis}", $data);
    }

    public function excel(Request $request, string $jenis)
    {
        Gate::authorize('reports.view');
        abort_unless(in_array($jenis, self::JENIS, true), 404);

        ActivityLog::record("Mengekspor laporan {$jenis} (Excel)", 'laporan');

        $export = match ($jenis) {
            'jemaat' => new LaporanJemaatExport($request->only('status', 'dari', 'sampai')),
            'keuangan' => new LaporanKeuanganExport($request->only('tipe', 'kategori_id', 'dari', 'sampai')),
            'kegiatan' => new LaporanKegiatanExport($request->only('kategori_id', 'status', 'dari', 'sampai')),
            'arsip' => new LaporanArsipExport($request->only('kategori_id', 'dari', 'sampai')),
        };

        return Excel::download($export, "laporan-{$jenis}-".now()->format('Y-m-d').'.xlsx');
    }

    public function pdf(Request $request, string $jenis)
    {
        Gate::authorize('reports.view');
        abort_unless(in_array($jenis, self::JENIS, true), 404);

        $data = $this->kumpulkanData($jenis, $request);
        $data['penyusun'] = $request->user()->name;
        $data['dibuatPada'] = now()->format('d-m-Y H:i');
        $data['namaYayasan'] = Setting::get('nama_yayasan', 'Yayasan Minyak Narwastu');

        ActivityLog::record("Mengekspor laporan {$jenis} (PDF)", 'laporan');

        $pdf = app('dompdf.wrapper')->loadView("laporan.pdf.{$jenis}", $data)->setPaper('a4');

        return $pdf->download("laporan-{$jenis}-".now()->format('Y-m-d').'.pdf');
    }

    private function kumpulkanData(string $jenis, Request $request): array
    {
        return match ($jenis) {
            'jemaat' => [
                'filter' => $request->only('status', 'dari', 'sampai'),
                'data' => Jemaat::query()
                    ->when($request->status, fn ($q, $s) => $q->where('status', $s))
                    ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_bergabung', '>=', $d))
                    ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_bergabung', '<=', $d))
                    ->orderBy('nama_lengkap')->get(),
                'ringkasan' => [
                    'total' => Jemaat::count(),
                    'aktif' => Jemaat::where('status', 'aktif')->count(),
                ],
            ],
            'keuangan' => (function () use ($request) {
                $q = Transaksi::with('kategori')
                    ->where('status_verifikasi', Transaksi::STATUS_DISETUJUI)
                    ->when($request->tipe, fn ($q, $t) => $q->where('tipe', $t))
                    ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
                    ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
                    ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d));

                $data = (clone $q)->orderBy('tanggal')->get();

                return [
                    'filter' => $request->only('tipe', 'kategori_id', 'dari', 'sampai'),
                    'kategori' => KategoriTransaksi::orderBy('tipe')->orderBy('nama')->get(),
                    'data' => $data,
                    'ringkasan' => [
                        'pemasukan' => $data->where('tipe', 'pemasukan')->sum('nominal'),
                        'pengeluaran' => $data->where('tipe', 'pengeluaran')->sum('nominal'),
                        'saldo' => $data->where('tipe', 'pemasukan')->sum('nominal') - $data->where('tipe', 'pengeluaran')->sum('nominal'),
                    ],
                ];
            })(),
            'kegiatan' => [
                'filter' => $request->only('kategori_id', 'status', 'dari', 'sampai'),
                'kategori' => KategoriKegiatan::orderBy('nama')->get(),
                'data' => Kegiatan::with(['kategori', 'penanggungJawab'])
                    ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
                    ->when($request->status, fn ($q, $s) => $q->where('status', $s))
                    ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_mulai', '>=', $d))
                    ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_mulai', '<=', $d))
                    ->orderBy('tanggal_mulai')->get(),
            ],
            'arsip' => [
                'filter' => $request->only('kategori_id', 'dari', 'sampai'),
                'kategori' => KategoriArsip::orderBy('nama')->get(),
                'rekap' => Arsip::query()
                    ->when($request->dari, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                    ->when($request->sampai, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
                    ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
                    ->join('kategori_arsip', 'kategori_arsip.id', '=', 'arsip.kategori_id')
                    ->selectRaw('kategori_arsip.nama as kategori, COUNT(*) as jumlah')
                    ->groupBy('kategori_arsip.nama')->orderBy('kategori_arsip.nama')->get(),
            ],
        };
    }
}