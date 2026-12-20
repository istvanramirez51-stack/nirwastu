@extends('layouts.app')

@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('breadcrumb')
    <a href="{{ route('users.index') }}" class="hover:text-navy">Pengguna</a> / {{ $user->exists ? 'Ubah' : 'Tambah' }}
@endsection

@section('content')
    @php $self = $user->exists && $user->is(auth()->user()); @endphp

    @include('users._reset-url')

    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}"
          x-data="{ role: @js(old('role', $current)) }"
          class="max-w-3xl space-y-6 rounded-xl border border-line bg-white p-6">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-input name="name" label="Nama lengkap" :value="$user->name" required />
            <x-input name="email" label="Email" type="email" :value="$user->email" required />
        </div>

        @unless ($user->exists)
            <x-input name="password" type="password" autocomplete="new-password" required
                     label="Password sementara (wajib diganti saat login pertama)" />
        @endunless

        @if ($self)
            <input type="hidden" name="role" value="{{ $current }}">
            <input type="hidden" name="status" value="{{ $user->status }}">
            <p class="rounded-lg bg-ice px-4 py-3 text-sm text-slate-blue">
                Ini akun Anda sendiri: role dan status tidak dapat diubah dari sini.
            </p>
        @else
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="role" class="mb-1.5 block text-sm font-medium">Role</label>
                    <select id="role" name="role" x-model="role"
                            class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                        @foreach ($roles as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                    @error('role') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium">Status</label>
                    <select id="status" name="status" class="h-11 w-full rounded-lg border border-line px-3 text-sm">
                        <option value="aktif" @selected(old('status', $user->status) === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $user->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                    @error('status') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                </div>
            </div>
        @endif

        <div x-show="role === 'Administrator'" x-cloak class="rounded-lg bg-ice px-4 py-3 text-sm text-slate-blue">
            Administrator memiliki seluruh izin sistem.
        </div>
        <div x-show="role === 'Jemaat'" x-cloak class="rounded-lg bg-ice px-4 py-3 text-sm text-slate-blue">
            Jemaat hanya dapat melihat profil sendiri serta kegiatan dan pengumuman yang dipublikasikan.
        </div>

        <div x-show="role === 'Pengurus'" x-cloak class="space-y-4">
            <p class="text-sm text-muted">Pengurus tidak memiliki akses apa pun sampai izinnya dicentang di bawah ini.</p>
            @foreach ($groups as $prefix => $perms)
                <fieldset class="rounded-lg border border-line p-4">
                    <legend class="px-2 text-sm font-medium">{{ $labels[$prefix] ?? $prefix }}</legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($perms as $perm)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                       @checked(in_array($perm->name, old('permissions', $granted), true))
                                       class="rounded border-line text-navy focus:ring-navy">
                                <span class="font-mono text-xs">{{ $perm->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            @error('permissions.*') <p class="text-sm text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="h-11 rounded-lg bg-navy px-6 text-sm font-medium text-white hover:bg-navy/90">Simpan</button>
            <a href="{{ route('users.index') }}"
               class="inline-flex h-11 items-center rounded-lg border border-line px-6 text-sm hover:bg-ice">Batal</a>
        </div>
    </form>

    @if ($user->exists && ! $self)
        <form method="POST" action="{{ route('users.reset-link', $user) }}"
              class="mt-6 max-w-3xl rounded-xl border border-line bg-white p-6">
            @csrf
            <h2 class="text-base font-semibold text-navy">Reset password</h2>
            <p class="mt-1 text-sm text-muted">
                Buat tautan sekali pakai (berlaku 30 menit) agar pengguna menetapkan password baru.
            </p>
            <button type="submit" class="mt-4 h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">
                Buat tautan reset
            </button>
        </form>
    @endif
@endsection