@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('breadcrumb')
    <a href="{{ route('laporan.index') }}" class="hover:text-navy">Laporan</a> / Keuangan
@endsection

@section('content')
    <x-laporan-filter jenis="keuangan" :kategori="$kategori" :tipe="true" />

    <div class="mb-4 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-line bg-white p-5"><p class="text-sm text-muted">Pemasukan</p><x-money :value="$ringkasan['pemasukan']" class="block text-xl font-semibold text-success" /></div>
        <div class="rounded-xl border border-line bg-white p-5"><p class="text-sm text-muted">Pengeluaran</p><x-money :value="$ringkasan['pengeluaran']" class="block text-xl font-semibold text-danger" /></div>
        <div class="rounded-xl border border-line bg-white p-5"><p class="text-sm text-muted">Saldo</p><x-money :value="$ringkasan['saldo']" class="block text-xl font-semibold text-navy" /></div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr><th class="px-4 py-3">No. Transaksi</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Deskripsi</th><th class="px-4 py-3 text-right">Nominal</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($data as $t)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $t->nomor_transaksi }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $t->tanggal->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">{{ $t->kategori->nama }}</td>
                        <td class="px-4 py-3">{{ $t->deskripsi }}</td>
                        <td class="px-4 py-3 text-right"><x-money :value="$t->nominal" :class="$t->tipe === 'pemasukan' ? 'text-success' : 'text-danger'" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-muted">Tidak ada transaksi disetujui pada rentang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection