@extends('layouts.app')

@section('title', 'Keuangan')
@section('subtitle', 'Ringkasan dan daftar transaksi')

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-line bg-white p-5">
            <p class="text-sm text-muted">Total pemasukan</p>
            <x-money :value="$ringkasan['pemasukan']" class="mt-2 block text-2xl font-semibold text-success" />
        </div>
        <div class="rounded-xl border border-line bg-white p-5">
            <p class="text-sm text-muted">Total pengeluaran</p>
            <x-money :value="$ringkasan['pengeluaran']" class="mt-2 block text-2xl font-semibold text-danger" />
        </div>
        <div class="rounded-xl border border-line bg-white p-5">
            <p class="text-sm text-muted">Saldo</p>
            <x-money :value="$ringkasan['saldo']" class="mt-2 block text-2xl font-semibold text-navy" />
        </div>
        <div class="rounded-xl border border-line bg-white p-5">
            <p class="text-sm text-muted">Transaksi disetujui</p>
            <p class="mt-2 font-mono text-2xl font-semibold text-navy">{{ $ringkasan['jumlah'] }}</p>
        </div>
    </div>

    @if ($perKategori->isNotEmpty())
        <div class="mb-6 rounded-xl border border-line bg-white p-5">
            <h2 class="mb-3 text-sm font-semibold text-navy">Ringkasan per kategori (transaksi disetujui)</h2>
            <canvas id="chart-kategori" height="90"></canvas>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                new window.Chart(document.getElementById('chart-kategori'), {
                    type: 'bar',
                    data: {
                        labels: @json($perKategori->pluck('nama')),
                        datasets: [{
                            label: 'Total (Rp)',
                            data: @json($perKategori->pluck('total')),
                            backgroundColor: @json($perKategori->map(fn ($k) => $k->tipe === 'pemasukan' ? '#38856a' : '#c53030')),
                        }],
                    },
                    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } },
                });
            });
        </script>
    @endif

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="mb-1 block text-xs text-muted">Nomor transaksi</label>
            <input name="q" value="{{ request('q') }}" class="h-10 w-48 rounded-lg border border-line px-3 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Tipe</label>
            <select name="tipe" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                <option value="pemasukan" @selected(request('tipe') === 'pemasukan')>Pemasukan</option>
                <option value="pengeluaran" @selected(request('tipe') === 'pengeluaran')>Pengeluaran</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Kategori</label>
            <select name="kategori_id" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }} ({{ $k->tipe }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Status</label>
            <select name="status" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                @foreach (['draft' => 'Draf', 'menunggu_verifikasi' => 'Menunggu verifikasi', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $v => $l)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Dari</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Sampai</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
        </div>
        <button class="h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">Terapkan</button>

        @can('finance.create')
            <a href="{{ route('keuangan.create') }}"
               class="ml-auto inline-flex h-10 items-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">
                Catat transaksi
            </a>
        @endcan
    </form>

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr>
                    <th class="px-4 py-3">No. Transaksi</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($transaksi as $t)
                    <tr onclick="window.location='{{ route('keuangan.show', $t) }}'" class="cursor-pointer hover:bg-ice/50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $t->nomor_transaksi }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $t->tanggal->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">{{ $t->kategori->nama }}</td>
                        <td class="px-4 py-3">{{ $t->deskripsi }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-money :value="$t->nominal" :class="$t->tipe === 'pemasukan' ? 'text-success' : 'text-danger'" />
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :type="match($t->status_verifikasi) {
                                'disetujui' => 'success', 'ditolak', 'dibatalkan' => 'danger',
                                'menunggu_verifikasi' => 'warning', default => 'neutral',
                            }">{{ str_replace('_', ' ', ucfirst($t->status_verifikasi)) }}</x-badge>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-muted">Belum ada transaksi yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $transaksi->links() }}</div>
@endsection