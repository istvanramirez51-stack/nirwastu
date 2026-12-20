<?php

namespace App\Exports\Laporan;

use App\Models\Jemaat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanJemaatExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly array $filters = []) {}

    public function collection(): Collection
    {
        return Jemaat::query()
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($this->filters['dari'] ?? null, fn ($q, $d) => $q->whereDate('tanggal_bergabung', '>=', $d))
            ->when($this->filters['sampai'] ?? null, fn ($q, $d) => $q->whereDate('tanggal_bergabung', '<=', $d))
            ->orderBy('nama_lengkap')->get();
    }

    public function headings(): array
    {
        return ['Nomor Anggota', 'Nama Lengkap', 'Jenis Kelamin', 'Tanggal Bergabung', 'Status'];
    }

    public function map($j): array
    {
        return [$j->nomor_anggota, $j->nama_lengkap, $j->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan', $j->tanggal_bergabung?->format('d-m-Y'), ucfirst($j->status)];
    }
}