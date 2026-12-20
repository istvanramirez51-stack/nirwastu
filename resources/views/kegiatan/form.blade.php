@extends('layouts.app')

@section('title', $kegiatan->exists ? 'Ubah Kegiatan' : 'Tambah Kegiatan')

@section('breadcrumb')
    <a href="{{ route('kegiatan.index') }}" class="hover:text-navy">Kegiatan</a> / {{ $kegiatan->exists ? 'Ubah' : 'Tambah' }}
@endsection

@section('content')
    <form method="POST" action="{{ $kegiatan->exists ? route('kegiatan.update', $kegiatan) : route('kegiatan.store') }}"
          class="max-w-3xl space-y-6 rounded-xl border border-line bg-white p-6">
        @csrf
        @if ($kegiatan->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-input name="nama" label="Nama kegiatan" :value="$kegiatan->nama" required />

            <div>
                <label class="mb-1.5 block text-sm font-medium">Kategori</label>
                <select name="kategori_id" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected((int) old('kategori_id', $kegiatan->kategori_id) === $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_id') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <x-input name="tanggal_mulai" label="Tanggal mulai" type="date" :value="$kegiatan->tanggal_mulai?->format('Y-m-d')" required />
            <x-input name="tanggal_selesai" label="Tanggal selesai" type="date" :value="$kegiatan->tanggal_selesai?->format('Y-m-d')" required />
            <x-input name="waktu_mulai" label="Waktu mulai (opsional)" type="time" :value="$kegiatan->waktu_mulai" />
            <x-input name="waktu_selesai" label="Waktu selesai (opsional)" type="time" :value="$kegiatan->waktu_selesai" />
            <x-input name="lokasi" label="Lokasi" :value="$kegiatan->lokasi" />

            <div>
                <label class="mb-1.5 block text-sm font-medium">Penanggung jawab</label>
                <select name="penanggung_jawab_id" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    <option value="">Pilih penanggung jawab</option>
                    @foreach ($calonPetugas as $u)
                        <option value="{{ $u->id }}" @selected((int) old('penanggung_jawab_id', $kegiatan->penanggung_jawab_id) === $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
                @error('penanggung_jawab_id') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium">Visibilitas</label>
                <select name="visibilitas" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    <option value="internal" @selected(old('visibilitas', $kegiatan->visibilitas) === 'internal')>Internal (tidak tampil ke Jemaat)</option>
                    <option value="publik" @selected(old('visibilitas', $kegiatan->visibilitas) === 'publik')>Publik</option>
                </select>
                <p class="mt-1 text-xs text-muted">Kegiatan tetap hanya tampil ke Jemaat setelah statusnya Dipublikasikan.</p>
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Petugas/pelayan</label>
            <div class="grid gap-2 rounded-lg border border-line p-3 sm:grid-cols-2">
                @foreach ($calonPetugas as $u)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="petugas[]" value="{{ $u->id }}"
                               @checked(in_array($u->id, old('petugas', $petugasTerpilih ?? []), true))
                               class="rounded border-line text-navy">
                        {{ $u->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="h-11 rounded-lg bg-navy px-6 text-sm font-medium text-white hover:bg-navy/90">Simpan</button>
            <a href="{{ route('kegiatan.index') }}" class="inline-flex h-11 items-center rounded-lg border border-line px-6 text-sm hover:bg-ice">Batal</a>
        </div>
    </form>
@endsection