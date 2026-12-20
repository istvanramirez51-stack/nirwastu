@extends('layouts.app')

@section('title', $transaksi->exists ? 'Ubah Transaksi' : 'Catat Transaksi')

@section('breadcrumb')
    <a href="{{ route('keuangan.index') }}" class="hover:text-navy">Keuangan</a> / {{ $transaksi->exists ? 'Ubah' : 'Catat' }}
@endsection

@section('content')
    <form method="POST" action="{{ $transaksi->exists ? route('keuangan.update', $transaksi) : route('keuangan.store') }}"
          enctype="multipart/form-data" x-data="{ tipe: @js(old('tipe', $transaksi->tipe ?? 'pemasukan')) }"
          class="max-w-3xl space-y-6 rounded-xl border border-line bg-white p-6">
        @csrf
        @if ($transaksi->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-sm font-medium">Tipe</label>
                <select name="tipe" x-model="tipe" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
                @error('tipe') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <x-input name="tanggal" label="Tanggal" type="date" :value="$transaksi->tanggal?->format('Y-m-d') ?? $transaksi->tanggal" required />

            <div>
                <label class="mb-1.5 block text-sm font-medium">Kategori</label>
                <select name="kategori_id" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    <option value="">Pilih kategori</option>
                    <template x-for="k in @js($kategori->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama, 'tipe' => $k->tipe]))" :key="k.id">
                        <option :value="k.id" x-show="k.tipe === tipe" x-text="k.nama"
                                :selected="k.id === {{ (int) old('kategori_id', $transaksi->kategori_id ?? 0) }}"></option>
                    </template>
                </select>
                @error('kategori_id') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <x-input name="nominal" label="Nominal (Rp)" type="number" min="1" :value="$transaksi->nominal" required />
            <x-input name="metode_pembayaran" label="Metode pembayaran" :value="$transaksi->metode_pembayaran" required placeholder="Tunai, Transfer, dll." />
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="2" required
                      class="w-full rounded-lg border border-line px-3 py-2 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">{{ old('deskripsi', $transaksi->deskripsi) }}</textarea>
            @error('deskripsi') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Bukti transaksi (opsional, JPG/PNG/PDF, maks. 4 MB per berkas)</label>
            <input type="file" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm">
            @error('bukti.*') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="h-11 rounded-lg bg-navy px-6 text-sm font-medium text-white hover:bg-navy/90">Simpan</button>
            <a href="{{ route('keuangan.index') }}" class="inline-flex h-11 items-center rounded-lg border border-line px-6 text-sm hover:bg-ice">Batal</a>
        </div>
    </form>
@endsection