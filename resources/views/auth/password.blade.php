@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
    @if (auth()->user()->must_change_password)
        <x-alert type="warning">Demi keamanan, Anda wajib mengganti password sebelum melanjutkan.</x-alert>
    @endif

    <form method="POST" action="{{ route('password.update') }}"
          class="max-w-lg space-y-5 rounded-xl border border-line bg-white p-6">
        @csrf
        @method('PUT')

        @foreach ([
            ['current_password', 'Password saat ini', 'current-password'],
            ['password', 'Password baru (min. 8 karakter, huruf dan angka)', 'new-password'],
            ['password_confirmation', 'Ulangi password baru', 'new-password'],
        ] as [$name, $label, $auto])
            <div>
                <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
                <input id="{{ $name }}" name="{{ $name }}" type="password" required autocomplete="{{ $auto }}"
                       class="h-11 w-full rounded-lg border border-line px-3 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">
                @error($name)
                    <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <button type="submit"
                class="h-11 rounded-lg bg-navy px-6 text-sm font-medium text-white transition-colors duration-150 hover:bg-navy/90">
            Simpan password
        </button>
    </form>
@endsection