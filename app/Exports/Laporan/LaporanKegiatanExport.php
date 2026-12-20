<?php

namespace App\Exports\Laporan;

use App\Models\Kegiatan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanKegiatanExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly array $filters = []) {}

    public function collection(): Collection
    {
        return Kegiatan::with(['kategori', 'penanggungJawab'])
            ->when($this->filters['kategori_id'] ?? null, fn ($q, $k) => $q->where('kategori_id', $k))
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($this->filters['dari'] ?? null, fn ($q, $d) => $q->whereDate('tanggal_mulai', '>=', $d))
            ->when($this->filters['sampai'] ?? null, fn ($q, $d) => $q->whereDate('tanggal_mulai', '<=', $d))
            ->orderBy('tanggal_mulai')->get();
    }

    public function headings(): array
    {
        return ['Kode', 'Nama Kegiatan', 'Kategori', 'Tanggal Mulai', 'Tanggal Selesai', 'Penanggung Jawab', 'Status'];
    }

    public function map($k): array
    {
        return [$k->kode, $k->nama, $k->kategori->nama, $k->tanggal_mulai->format('d-m-Y'), $k->tanggal_selesai->format('d-m-Y'), $k->penanggungJawab->name, ucfirst($k->status)];
    }
}