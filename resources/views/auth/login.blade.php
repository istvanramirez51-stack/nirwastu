@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="mb-8 text-center">
        <h1 class="font-display text-3xl text-navy">NARWASTU</h1>
        <p class="mt-2 text-sm text-muted">Sistem Informasi Manajemen Yayasan Minyak Narwastu</p>
    </div>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('login.store') }}"
          class="space-y-5 rounded-xl border border-line bg-white p-6 sm:p-8">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="h-11 w-full rounded-lg border border-line px-3 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">
            @error('email')
                <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="h-11 w-full rounded-lg border border-line px-3 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">
            @error('password')
                <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" class="rounded border-line text-navy focus:ring-navy">
            Ingat saya
        </label>

        <button type="submit"
                class="h-11 w-full rounded-lg bg-navy text-sm font-medium text-white transition-colors duration-150 hover:bg-navy/90">
            Masuk
        </button>
    </form>
@endsection