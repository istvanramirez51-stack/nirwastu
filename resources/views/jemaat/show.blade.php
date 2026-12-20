@extends('layouts.app')

@section('title', $jemaat->nama_lengkap)

@section('breadcrumb')
    <a href="{{ route('jemaat.index') }}" class="hover:text-navy">Data Jemaat</a> / Detail
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-line bg-white p-6 lg:col-span-2">
            <div class="mb-5 flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-navy">{{ $jemaat->nama_lengkap }}</h2>
                    <p class="font-mono text-sm text-muted">{{ $jemaat->nomor_anggota }}</p>
                </div>
                @can('members.update')
                    <a href="{{ route('jemaat.edit', $jemaat) }}" class="text-sm font-medium text-navy hover:underline">Ubah</a>
                @endcan
            </div>

            <dl class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'Jenis kelamin' => $jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Tempat, tanggal lahir' => trim(($jemaat->tempat_lahir ?? '').', '.($jemaat->tanggal_lahir?->format('d-m-Y') ?? ''), ', '),
                    'Telepon' => $jemaat->telepon ?? '—',
                    'Email' => $jemaat->email ?? '—',
                    'Tanggal bergabung' => $jemaat->tanggal_bergabung?->format('d-m-Y') ?? '—',
                    'Status' => ucfirst($jemaat->status),
                ] as $label => $value)
                    <div>
                        <dt class="text-xs text-muted">{{ $label }}</dt>
                        <dd class="text-sm">{{ $value ?: '—' }}</dd>
                    </div>
                @endforeach
                <div class="sm:col-span-2">
                    <dt class="text-xs text-muted">Alamat</dt>
                    <dd class="text-sm">{{ $jemaat->alamat ?: '—' }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl border border-line bg-white p-6 text-center">
            @if ($jemaat->foto)
                <img src="{{ route('jemaat.foto', $jemaat) }}" alt="Foto {{ $jemaat->nama_lengkap }}"
                     class="mx-auto h-40 w-40 rounded-xl object-cover">
            @else
                <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-xl bg-ice text-muted">
                    <i data-lucide="user" class="size-10"></i>
                </div>
            @endif
        </div>
    </div>

    @if ($riwayat->isNotEmpty())
        <section class="mt-6 rounded-xl border border-line bg-white">
            <h2 class="border-b border-line px-5 py-4 text-base font-semibold text-navy">Riwayat perubahan</h2>
            <ul class="divide-y divide-line">
                @foreach ($riwayat as $log)
                    <li class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <span><span class="font-medium">{{ $log->user?->name ?? 'Sistem' }}</span> · {{ $log->aktivitas }}</span>
                        <span class="font-mono text-xs text-muted">{{ $log->created_at->format('d M Y H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection