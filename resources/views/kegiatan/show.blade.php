@extends('layouts.app')

@section('title', $kegiatan->nama)

@section('breadcrumb')
    <a href="{{ route('kegiatan.index') }}" class="hover:text-navy">Kegiatan</a> / Detail
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-line bg-white p-6 lg:col-span-2">
            <div class="mb-5 flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-navy">{{ $kegiatan->nama }}</h2>
                    <p class="font-mono text-sm text-muted">{{ $kegiatan->kode }} · {{ $kegiatan->kategori->nama }}</p>
                </div>
                <x-badge :type="match($kegiatan->status) {
                    'dipublikasikan', 'selesai' => 'success', 'dibatalkan' => 'danger',
                    'berlangsung' => 'warning', default => 'neutral',
                }">{{ ucfirst($kegiatan->status) }}</x-badge>
            </div>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-muted">Tanggal</dt><dd class="font-mono text-sm">{{ $kegiatan->tanggal_mulai->format('d-m-Y') }} s.d. {{ $kegiatan->tanggal_selesai->format('d-m-Y') }}</dd></div>
                <div><dt class="text-xs text-muted">Waktu</dt><dd class="text-sm">{{ $kegiatan->waktu_mulai ?? '—' }} - {{ $kegiatan->waktu_selesai ?? '—' }}</dd></div>
                <div><dt class="text-xs text-muted">Lokasi</dt><dd class="text-sm">{{ $kegiatan->lokasi ?: '—' }}</dd></div>
                <div><dt class="text-xs text-muted">Penanggung jawab</dt><dd class="text-sm">{{ $kegiatan->penanggungJawab->name }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-muted">Petugas/pelayan</dt>
                    <dd class="text-sm">{{ $kegiatan->petugas->pluck('name')->join(', ') ?: '—' }}</dd></div>
                @if ($kegiatan->deskripsi)
                    <div class="sm:col-span-2"><dt class="text-xs text-muted">Deskripsi</dt><dd class="text-sm">{{ $kegiatan->deskripsi }}</dd></div>
                @endif
            </dl>

            @can('events.manage')
                <div class="mt-6 flex flex-wrap gap-3 border-t border-line pt-5">
                    <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="h-10 rounded-lg border border-line px-4 text-sm leading-10 hover:bg-ice">Ubah</a>

                    @if ($kegiatan->status === 'direncanakan')
                        <form method="POST" action="{{ route('kegiatan.status', [$kegiatan, 'publikasikan']) }}">
                            @csrf<button class="h-10 rounded-lg bg-info px-4 text-sm font-medium text-white hover:bg-info/90">Publikasikan</button>
                        </form>
                    @elseif ($kegiatan->status === 'dipublikasikan')
                        <form method="POST" action="{{ route('kegiatan.status', [$kegiatan, 'mulai']) }}">
                            @csrf<button class="h-10 rounded-lg bg-warning px-4 text-sm font-medium text-white hover:bg-warning/90">Mulai kegiatan</button>
                        </form>
                    @elseif ($kegiatan->status === 'berlangsung')
                        <form method="POST" action="{{ route('kegiatan.status', [$kegiatan, 'selesaikan']) }}">
                            @csrf<button class="h-10 rounded-lg bg-success px-4 text-sm font-medium text-white hover:bg-success/90">Selesaikan</button>
                        </form>
                    @endif

                    @if (! in_array($kegiatan->status, ['selesai', 'dibatalkan'], true))
                        <form method="POST" action="{{ route('kegiatan.status', [$kegiatan, 'batalkan']) }}"
                              onsubmit="return confirm('Batalkan kegiatan ini?')">
                            @csrf<button class="h-10 rounded-lg border border-danger px-4 text-sm font-medium text-danger hover:bg-danger/10">Batalkan</button>
                        </form>
                    @endif
                </div>
            @endcan

            @if ($riwayat->isNotEmpty())
                <div class="mt-6 border-t border-line pt-5">
                    <h3 class="mb-2 text-sm font-semibold text-navy">Riwayat</h3>
                    <ul class="space-y-2">
                        @foreach ($riwayat as $r)
                            <li class="text-sm"><span class="font-medium">{{ $r->user?->name ?? 'Sistem' }}</span> · {{ $r->aktivitas }}
                                <span class="block font-mono text-xs text-muted">{{ $r->created_at->format('d-m-Y H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-line bg-white p-6">
            <h3 class="mb-3 text-sm font-semibold text-navy">Dokumentasi</h3>

            @if ($kegiatan->dokumentasi->isNotEmpty())
                <ul class="mb-4 space-y-1">
                    @foreach ($kegiatan->dokumentasi as $d)
                        <li>
                            <a href="{{ route('kegiatan-dokumentasi.show', $d) }}" target="_blank" class="text-sm text-navy hover:underline">
                                <i data-lucide="paperclip" class="mr-1 inline size-3.5"></i>{{ $d->nama_file }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mb-4 text-sm text-muted">Belum ada dokumentasi.</p>
            @endif

            @can('uploadDokumentasi', $kegiatan)
                <form method="POST" action="{{ route('kegiatan.dokumentasi.store', $kegiatan) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="berkas[]" multiple accept=".jpg,.jpeg,.png,.pdf,.docx" class="mb-3 block w-full text-sm">
                    <button class="h-10 w-full rounded-lg border border-line text-sm hover:bg-ice">Unggah dokumentasi</button>
                </form>
            @elseif (auth()->user()->can('events.manage'))
                <p class="text-xs text-muted">Dokumentasi hanya dapat diunggah saat kegiatan Berlangsung atau Selesai.</p>
            @endif
        </div>
    </div>
@endsection