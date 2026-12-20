<?php

namespace App\Exports;

use App\Models\Jemaat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class JemaatExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly array $filters = []) {}

    public function collection(): Collection
    {
        return Jemaat::query()
            ->search($this->filters['q'] ?? null)
            ->when($this->filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('nama_lengkap')
            ->get();
    }

    public function headings(): array
    {
        return ['Nomor Anggota', 'Nama Lengkap', 'Jenis Kelamin', 'Tanggal Lahir', 'Telepon', 'Email', 'Tanggal Bergabung', 'Status'];
    }

    public function map($jemaat): array
    {
        return [
            $jemaat->nomor_anggota,
            $jemaat->nama_lengkap,
            $jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            $jemaat->tanggal_lahir?->format('d-m-Y'),
            $jemaat->telepon,
            $jemaat->email,
            $jemaat->tanggal_bergabung?->format('d-m-Y'),
            ucfirst($jemaat->status),
        ];
    }
}