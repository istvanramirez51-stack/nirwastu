@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang, '.auth()->user()->name)

@section('content')
    @if ($stats)
        <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Jemaat aktif" :value="$stats['jemaat_aktif']" icon="users" />
            <x-stat-card label="Total data jemaat" :value="$stats['jemaat_total']" icon="database" />
        </div>
    @else
        <div class="rounded-xl border border-line bg-white p-6 text-sm text-muted">
            Jadwal kegiatan dan pengumuman yayasan akan tampil di sini.
        </div>
    @endif

    @if ($recent->isNotEmpty())
        <section class="rounded-xl border border-line bg-white">
            <h2 class="border-b border-line px-5 py-4 text-base font-semibold text-navy">Aktivitas terbaru</h2>
            <ul class="divide-y divide-line">
                @foreach ($recent as $log)
                    <li class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <span>
                            <span class="font-medium">{{ $log->user?->name ?? 'Sistem' }}</span>
                            · {{ $log->aktivitas }}
                            <x-badge class="ml-2">{{ $log->modul }}</x-badge>
                        </span>
                        <span class="font-mono text-xs text-muted">{{ $log->created_at->format('d M Y H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection