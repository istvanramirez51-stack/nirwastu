@extends('layouts.app')

@section('title', $transaksi->nomor_transaksi)

@section('breadcrumb')
    <a href="{{ route('keuangan.index') }}" class="hover:text-navy">Keuangan</a> / Detail
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-line bg-white p-6 lg:col-span-2">
            <div class="mb-5 flex items-start justify-between">
                <div>
                    <h2 class="font-mono text-lg font-semibold text-navy">{{ $transaksi->nomor_transaksi }}</h2>
                    <p class="text-sm text-muted">{{ $transaksi->kategori->nama }} · {{ ucfirst($transaksi->tipe) }}</p>
                </div>
                <x-badge :type="match($transaksi->status_verifikasi) {
                    'disetujui' => 'success', 'ditolak', 'dibatalkan' => 'danger',
                    'menunggu_verifikasi' => 'warning', default => 'neutral',
                }">{{ str_replace('_', ' ', ucfirst($transaksi->status_verifikasi)) }}</x-badge>
            </div>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-muted">Tanggal</dt><dd class="font-mono text-sm">{{ $transaksi->tanggal->format('d-m-Y') }}</dd></div>
                <div><dt class="text-xs text-muted">Nominal</dt><dd class="text-sm"><x-money :value="$transaksi->nominal" /></dd></div>
                <div><dt class="text-xs text-muted">Metode pembayaran</dt><dd class="text-sm">{{ $transaksi->metode_pembayaran }}</dd></div>
                <div><dt class="text-xs text-muted">Pencatat</dt><dd class="text-sm">{{ $transaksi->pencatat->name }}</dd></div>
                @if ($transaksi->verifikator)
                    <div><dt class="text-xs text-muted">Diverifikasi oleh</dt><dd class="text-sm">{{ $transaksi->verifikator->name }} · {{ $transaksi->verified_at->format('d-m-Y H:i') }}</dd></div>
                @endif
                @if ($transaksi->koreksiDari)
                    <div><dt class="text-xs text-muted">Koreksi dari</dt>
                        <dd class="text-sm"><a href="{{ route('keuangan.show', $transaksi->koreksiDari) }}" class="text-navy hover:underline">{{ $transaksi->koreksiDari->nomor_transaksi }}</a></dd>
                    </div>
                @endif
                <div class="sm:col-span-2"><dt class="text-xs text-muted">Deskripsi</dt><dd class="text-sm">{{ $transaksi->deskripsi }}</dd></div>
                @if ($transaksi->alasan_penolakan)
                    <div class="sm:col-span-2"><dt class="text-xs text-muted">Alasan penolakan</dt><dd class="text-sm text-danger">{{ $transaksi->alasan_penolakan }}</dd></div>
                @endif
            </dl>

            @if ($transaksi->bukti->isNotEmpty())
                <div class="mt-5 border-t border-line pt-5">
                    <h3 class="mb-2 text-sm font-medium">Bukti transaksi</h3>
                    <ul class="space-y-1">
                        @foreach ($transaksi->bukti as $b)
                            <li>
                                <a href="{{ route('bukti-transaksi.show', $b) }}" target="_blank" class="text-sm text-navy hover:underline">
                                    <i data-lucide="paperclip" class="mr-1 inline size-3.5"></i>{{ $b->nama_file }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-6 flex flex-wrap gap-3 border-t border-line pt-5">
                @if ($transaksi->isEditable() && auth()->user()->can('finance.update'))
                    <a href="{{ route('keuangan.edit', $transaksi) }}" class="h-10 rounded-lg border border-line px-4 text-sm leading-10 hover:bg-ice">Ubah</a>
                @endif
                @if ($transaksi->status_verifikasi === 'draft' && auth()->user()->can('finance.update'))
                    <form method="POST" action="{{ route('keuangan.submit', $transaksi) }}">
                        @csrf
                        <button class="h-10 rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">Ajukan verifikasi</button>
                    </form>
                @endif
                @can('verify', $transaksi)
                    <form method="POST" action="{{ route('keuangan.approve', $transaksi) }}">
                        @csrf
                        <button class="h-10 rounded-lg bg-success px-4 text-sm font-medium text-white hover:bg-success/90">Setujui</button>
                    </form>
                    <form method="POST" action="{{ route('keuangan.reject', $transaksi) }}"
                          x-data @submit="$event.preventDefault(); const a = prompt('Alasan penolakan:'); if (a) { $el.alasan.value = a; $el.submit(); }">
                        @csrf
                        <input type="hidden" name="alasan">
                        <button type="submit" class="h-10 rounded-lg border border-danger px-4 text-sm font-medium text-danger hover:bg-danger/10">Tolak</button>
                    </form>
                @endcan
                @can('cancel', $transaksi)
                    <form method="POST" action="{{ route('keuangan.cancel', $transaksi) }}"
                          x-data @submit="$event.preventDefault(); const a = prompt('Alasan pembatalan:'); if (a) { $el.alasan.value = a; $el.submit(); }">
                        @csrf
                        <input type="hidden" name="alasan">
                        <button type="submit" class="h-10 rounded-lg border border-danger px-4 text-sm font-medium text-danger hover:bg-danger/10">Batalkan</button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="rounded-xl border border-line bg-white p-6">
            <h3 class="mb-3 text-sm font-semibold text-navy">Riwayat</h3>
            <ul class="space-y-3">
                @foreach ($transaksi->riwayat as $r)
                    <li class="text-sm">
                        <p class="font-medium">{{ ucfirst($r->tindakan) }} <span class="font-normal text-muted">oleh {{ $r->user?->name ?? 'Sistem' }}</span></p>
                        @if ($r->alasan)<p class="text-xs text-muted">Alasan: {{ $r->alasan }}</p>@endif
                        <p class="font-mono text-xs text-muted">{{ $r->created_at->format('d-m-Y H:i') }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection