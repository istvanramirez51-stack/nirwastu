@extends('layouts.app')

@section('title', 'Laporan Arsip')

@section('breadcrumb')
    <a href="{{ route('laporan.index') }}" class="hover:text-navy">Laporan</a> / Arsip
@endsection

@section('content')
    <x-laporan-filter jenis="arsip" :kategori="$kategori" />

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr><th class="px-4 py-3">Kategori</th><th class="px-4 py-3 text-right">Jumlah Arsip</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($rekap as $r)
                    <tr><td class="px-4 py-3">{{ $r->kategori }}</td><td class="px-4 py-3 text-right font-mono">{{ $r->jumlah }}</td></tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-10 text-center text-muted">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection