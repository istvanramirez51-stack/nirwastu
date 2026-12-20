@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Pilih jenis laporan yang ingin dilihat atau diekspor')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['jemaat', 'Laporan Jemaat', 'users'],
            ['keuangan', 'Laporan Keuangan', 'wallet'],
            ['kegiatan', 'Laporan Kegiatan', 'calendar-days'],
            ['arsip', 'Laporan Arsip', 'folder-archive'],
        ] as [$jenis, $label, $icon])
            <a href="{{ route('laporan.show', $jenis) }}"
               class="flex flex-col items-start gap-3 rounded-xl border border-line bg-white p-5 transition-colors duration-150 hover:bg-ice">
                <i data-lucide="{{ $icon }}" class="size-6 text-navy"></i>
                <span class="font-medium text-navy">{{ $label }}</span>
            </a>
        @endforeach
    </div>
@endsection