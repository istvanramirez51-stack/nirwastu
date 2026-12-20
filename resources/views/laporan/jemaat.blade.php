@extends('layouts.app')

@section('title', 'Laporan Jemaat')

@section('breadcrumb')
    <a href="{{ route('laporan.index') }}" class="hover:text-navy">Laporan</a> / Jemaat
@endsection

@section('content')
    <x-laporan-filter jenis="jemaat" :statusOptions="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'pindah' => 'Pindah', 'meninggal' => 'Meninggal']" />

    <div class="mb-4 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-line bg-white p-5"><p class="text-sm text-muted">Total jemaat</p><p class="font-mono text-2xl font-semibold text-navy">{{ $ringkasan['total'] }}</p></div>
        <div class="rounded-xl border border-line bg-white p-5"><p class="text-sm text-muted">Jemaat aktif</p><p class="font-mono text-2xl font-semibold text-success">{{ $ringkasan['aktif'] }}</p></div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr><th class="px-4 py-3">No. Anggota</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Bergabung</th><th class="px-4 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($data as $j)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $j->nomor_anggota }}</td>
                        <td class="px-4 py-3">{{ $j->nama_lengkap }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $j->tanggal_bergabung?->format('d-m-Y') ?? '—' }}</td>
                        <td class="px-4 py-3"><x-badge :type="$j->status === 'aktif' ? 'success' : 'neutral'">{{ ucfirst($j->status) }}</x-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-muted">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection