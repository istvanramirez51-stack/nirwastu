<?php

namespace App\Exports\Laporan;

use App\Models\Arsip;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanArsipExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly array $filters = []) {}

    public function collection(): Collection
    {
        return Arsip::query()
            ->when($this->filters['dari'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($this->filters['sampai'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($this->filters['kategori_id'] ?? null, fn ($q, $k) => $q->where('kategori_id', $k))
            ->join('kategori_arsip', 'kategori_arsip.id', '=', 'arsip.kategori_id')
            ->selectRaw('kategori_arsip.nama as kategori, COUNT(*) as jumlah')
            ->groupBy('kategori_arsip.nama')->orderBy('kategori_arsip.nama')->get();
    }

    public function headings(): array
    {
        return ['Kategori', 'Jumlah Arsip'];
    }
}