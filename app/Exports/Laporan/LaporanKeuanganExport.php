<?php

namespace App\Exports\Laporan;

use App\Models\Transaksi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanKeuanganExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly array $filters = []) {}

    public function collection(): Collection
    {
        return Transaksi::with('kategori')
            ->where('status_verifikasi', Transaksi::STATUS_DISETUJUI)
            ->when($this->filters['tipe'] ?? null, fn ($q, $t) => $q->where('tipe', $t))
            ->when($this->filters['kategori_id'] ?? null, fn ($q, $k) => $q->where('kategori_id', $k))
            ->when($this->filters['dari'] ?? null, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($this->filters['sampai'] ?? null, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d))
            ->orderBy('tanggal')->get();
    }

    public function headings(): array
    {
        return ['Nomor Transaksi', 'Tanggal', 'Tipe', 'Kategori', 'Deskripsi', 'Nominal', 'Metode Pembayaran'];
    }

    public function map($t): array
    {
        return [$t->nomor_transaksi, $t->tanggal->format('d-m-Y'), ucfirst($t->tipe), $t->kategori->nama, $t->deskripsi, $t->nominal, $t->metode_pembayaran];
    }
}