@extends('layouts.app')

@section('title', $arsip->nama_dokumen)

@section('breadcrumb')
    <a href="{{ route('arsip.index') }}" class="hover:text-navy">Arsip</a> / Detail
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-line bg-white p-6 lg:col-span-2">
            <div class="mb-5 flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-navy">{{ $arsip->nama_dokumen }}</h2>
                    <p class="font-mono text-sm text-muted">{{ $arsip->nomor_arsip }}</p>
                </div>
                @can('update', $arsip)
                    <a href="{{ route('arsip.edit', $arsip) }}" class="text-sm font-medium text-navy hover:underline">Ubah</a>
                @endcan
            </div>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-muted">Kategori</dt><dd class="text-sm">{{ $arsip->kategori->nama }}</dd></div>
                <div><dt class="text-xs text-muted">Tanggal dokumen</dt><dd class="text-sm">{{ $arsip->tanggal_dokumen?->format('d-m-Y') ?? '—' }}</dd></div>
                <div><dt class="text-xs text-muted">Diunggah oleh</dt><dd class="text-sm">{{ $arsip->pengunggah->name }} · {{ $arsip->created_at->format('d-m-Y H:i') }}</dd></div>
                <div><dt class="text-xs text-muted">Ukuran berkas</dt><dd class="text-sm">{{ number_format($arsip->ukuran_file / 1024, 0) }} KB</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-muted">Deskripsi</dt><dd class="text-sm">{{ $arsip->deskripsi ?: '—' }}</dd></div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-line pt-5">
                <a href="{{ route('arsip.file', $arsip) }}" target="_blank"
                   class="inline-flex h-10 items-center rounded-lg border border-line px-4 text-sm hover:bg-ice">
                    <i data-lucide="eye" class="mr-2 size-4"></i>{{ $arsip->isPreviewable() ? 'Pratinjau' : 'Buka' }}
                </a>
                <a href="{{ route('arsip.file', $arsip, ['unduh' => 1]) }}"
                   class="inline-flex h-10 items-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">
                    <i data-lucide="download" class="mr-2 size-4"></i>Unduh
                </a>
                @can('archive', $arsip)
                    <form method="POST" action="{{ route('arsip.destroy', $arsip) }}" onsubmit="return confirm('Nonaktifkan arsip ini?')">
                        @csrf @method('DELETE')
                        <button class="h-10 rounded-lg border border-danger px-4 text-sm font-medium text-danger hover:bg-danger/10">Nonaktifkan</button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="rounded-xl border border-line bg-white p-6 text-center">
            @if ($arsip->isPreviewable() && str_starts_with($arsip->mime_type, 'image/'))
                <img src="{{ route('arsip.file', $arsip) }}" alt="{{ $arsip->nama_dokumen }}" class="mx-auto max-h-64 rounded-lg object-contain">
            @elseif ($arsip->isPreviewable())
                <iframe src="{{ route('arsip.file', $arsip) }}" class="h-64 w-full rounded-lg border border-line"></iframe>
            @else
                <div class="flex h-64 items-center justify-center text-muted">
                    <i data-lucide="file" class="size-10"></i>
                </div>
            @endif
        </div>
    </div>
@endsection