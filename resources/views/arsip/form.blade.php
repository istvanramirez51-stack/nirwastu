@extends('layouts.app')

@section('title', $arsip->exists ? 'Ubah Arsip' : 'Unggah Arsip')

@section('breadcrumb')
    <a href="{{ route('arsip.index') }}" class="hover:text-navy">Arsip</a> / {{ $arsip->exists ? 'Ubah' : 'Unggah' }}
@endsection

@section('content')
    <form method="POST" action="{{ $arsip->exists ? route('arsip.update', $arsip) : route('arsip.store') }}"
          enctype="multipart/form-data" class="max-w-2xl space-y-5 rounded-xl border border-line bg-white p-6">
        @csrf
        @if ($arsip->exists) @method('PUT') @endif

        <x-input name="nama_dokumen" label="Nama dokumen" :value="$arsip->nama_dokumen" required />

        <div>
            <label class="mb-1.5 block text-sm font-medium">Kategori</label>
            <select name="kategori_id" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                <option value="">Pilih kategori</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected((int) old('kategori_id', $arsip->kategori_id) === $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            @error('kategori_id') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <x-input name="tanggal_dokumen" label="Tanggal dokumen (opsional)" type="date" :value="$arsip->tanggal_dokumen?->format('Y-m-d')" />

        <div>
            <label class="mb-1.5 block text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('deskripsi', $arsip->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Tingkat akses</label>
            <select name="tingkat_akses" required class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                <option value="umum" @selected(old('tingkat_akses', $arsip->tingkat_akses) === 'umum')>Umum (semua yang punya akses arsip)</option>
                <option value="terbatas" @selected(old('tingkat_akses', $arsip->tingkat_akses) === 'terbatas')>Terbatas (hanya pengunggah &amp; Administrator)</option>
            </select>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">Berkas {{ $arsip->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input type="file" name="berkas" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="block w-full text-sm" {{ $arsip->exists ? '' : 'required' }}>
            <p class="mt-1 text-xs text-muted">Format: PDF, DOCX, XLSX, JPG, JPEG, PNG.</p>
            @error('berkas') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="h-11 rounded-lg bg-navy px-6 text-sm font-medium text-white hover:bg-navy/90">Simpan</button>
            <a href="{{ route('arsip.index') }}" class="inline-flex h-11 items-center rounded-lg border border-line px-6 text-sm hover:bg-ice">Batal</a>
        </div>
    </form>
@endsection