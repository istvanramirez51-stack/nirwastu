@extends('layouts.app')

@section('title', $jemaat->exists ? 'Ubah Data Jemaat' : 'Tambah Data Jemaat')

@section('breadcrumb')
    <a href="{{ route('jemaat.index') }}" class="hover:text-navy">Data Jemaat</a> / {{ $jemaat->exists ? 'Ubah' : 'Tambah' }}
@endsection

@section('content')
    <form method="POST" action="{{ $jemaat->exists ? route('jemaat.update', $jemaat) : route('jemaat.store') }}"
          enctype="multipart/form-data" class="max-w-3xl space-y-6 rounded-xl border border-line bg-white p-6">
        @csrf
        @if ($jemaat->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-input name="nomor_anggota" label="Nomor anggota" :value="$jemaat->nomor_anggota" required />
            <x-input name="nama_lengkap" label="Nama lengkap" :value="$jemaat->nama_lengkap" required />

            <div>
                <label class="mb-1.5 block text-sm font-medium">Jenis kelamin</label>
                <select name="jenis_kelamin" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    <option value="L" @selected(old('jenis_kelamin', $jemaat->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $jemaat->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium">Status</label>
                <select name="status" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                    @foreach (['aktif', 'nonaktif', 'pindah', 'meninggal'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $jemaat->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>

            <x-input name="tempat_lahir" label="Tempat lahir" :value="$jemaat->tempat_lahir" />
            <x-input name="tanggal_lahir" label="Tanggal lahir" type="date" :value="$jemaat->tanggal_lahir?->format('Y-m-d')" />
            <x-input name="telepon" label="Telepon" :value="$jemaat->telepon" />
            <x-input name="email" label="Email" type="email" :value="$jemaat->email" />
            <x-input name="tanggal_bergabung" label="Tanggal bergabung" type="date" :value="$jemaat->tanggal_bergabung?->format('Y-m-d')" />

            <div>
                <label class="mb-1.5 block text-sm font-medium">Foto (opsional, maks. 2 MB)</label>
                <input type="file" name="foto" accept="image/*" class="block w-full text-sm">
                @error('foto') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Alamat</label>
            <textarea name="alamat" rows="3"
                      class="w-full rounded-lg border border-line px-3 py-2 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">{{ old('alamat', $jemaat->alamat) }}</textarea>
            @error('alamat') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="h-11 rounded-lg bg-navy px-6 text-sm font-medium text-white hover:bg-navy/90">Simpan</button>
            <a href="{{ route('jemaat.index') }}" class="inline-flex h-11 items-center rounded-lg border border-line px-6 text-sm hover:bg-ice">Batal</a>
        </div>
    </form>
@endsection