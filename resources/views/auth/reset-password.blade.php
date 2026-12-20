@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <div class="mb-8 text-center">
        <h1 class="font-display text-3xl text-navy">NARWASTU</h1>
        <p class="mt-2 text-sm text-muted">Tetapkan password baru</p>
    </div>

    <form method="POST" action="{{ route('password.reset.store') }}"
          class="space-y-5 rounded-xl border border-line bg-white p-6 sm:p-8">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        @error('email')
            <p class="text-sm text-danger">{{ $message }}</p>
        @enderror

        <x-input name="password" type="password" autocomplete="new-password" required
                 label="Password baru (min. 8 karakter, huruf dan angka)" />
        <x-input name="password_confirmation" type="password" autocomplete="new-password" required
                 label="Ulangi password baru" />

        <button type="submit" class="h-11 w-full rounded-lg bg-navy text-sm font-medium text-white hover:bg-navy/90">
            Simpan password
        </button>
    </form>
@endsection