@extends('layouts.app')

@section('title', 'Laporan Kegiatan')

@section('breadcrumb')
    <a href="{{ route('laporan.index') }}" class="hover:text-navy">Laporan</a> / Kegiatan
@endsection

@section('content')
    <x-laporan-filter jenis="kegiatan" :kategori="$kategori"
        :statusOptions="['direncanakan' => 'Direncanakan', 'dipublikasikan' => 'Dipublikasikan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan']" />

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($data as $k)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $k->kode }}</td>
                        <td class="px-4 py-3">{{ $k->nama }}</td>
                        <td class="px-4 py-3">{{ $k->kategori->nama }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $k->tanggal_mulai->format('d-m-Y') }}</td>
                        <td class="px-4 py-3"><x-badge type="neutral">{{ ucfirst($k->status) }}</x-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-muted">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection