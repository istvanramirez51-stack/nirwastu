<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebar: false }">

    <div x-show="sidebar" x-cloak @click="sidebar = false"
         class="fixed inset-0 z-30 bg-navy/50 lg:hidden"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-navy text-white transition-transform duration-200 lg:translate-x-0"
           :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex h-16 items-center px-6">
            <span class="font-display text-lg tracking-wide">NARWASTU</span>
        </div>

        <nav class="flex-1 space-y-1 px-3 py-4">
            <x-nav-link :href="route('dashboard')" icon="layout-dashboard" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>

            @can('members.view')
                <x-nav-link :href="route('jemaat.index')" icon="users" :active="request()->routeIs('jemaat.*')">Data Jemaat</x-nav-link>
            @endcan
            @if (auth()->user()->hasRole('Jemaat'))
                <x-nav-link :href="route('kegiatan.index')" icon="calendar-days" :active="request()->routeIs('kegiatan.*')">Jadwal Kegiatan</x-nav-link>
            @endif
            @canany(['finance.view', 'finance.report'])
                <x-nav-link :href="route('keuangan.index')" icon="wallet" :active="request()->routeIs('keuangan.*')">Keuangan</x-nav-link>
            @endcanany
            @can('events.view')
                <x-nav-link :href="route('kegiatan.index')" icon="calendar-days" :active="request()->routeIs('kegiatan.*')">Kegiatan</x-nav-link>
            @endcan
            @can('archives.view')
                <x-nav-link :href="route('arsip.index')" icon="folder-archive" :active="request()->routeIs('arsip.*')">Arsip</x-nav-link>
            @endcan
            @can('reports.view')
                <x-nav-link :href="route('laporan.index')" icon="file-bar-chart" :active="request()->routeIs('laporan.*')">Laporan</x-nav-link>
            @endcan
            @can('users.manage')
                <x-nav-link :href="route('users.index')" icon="user-cog" :active="request()->routeIs('users.*')">Pengguna</x-nav-link>
            @endcan
            @can('audit.view')
                <x-nav-link icon="history" soon>Audit Log</x-nav-link>
            @endcan
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="flex h-16 items-center justify-between border-b border-line bg-white px-4 lg:px-8">
            <button type="button" class="rounded-md p-2 text-ink hover:bg-ice lg:hidden"
                    @click="sidebar = true" aria-label="Buka menu">
                <i data-lucide="menu" class="size-5"></i>
            </button>
            <div class="hidden lg:block"></div>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-3 rounded-md px-2 py-1.5 transition-colors duration-150 hover:bg-ice">
                    <span class="text-right">
                        <span class="block text-sm font-medium leading-tight">{{ auth()->user()->name }}</span>
                        <span class="block text-xs text-muted">{{ auth()->user()->getRoleNames()->first() ?? 'Tanpa role' }}</span>
                    </span>
                    <i data-lucide="chevron-down" class="size-4 text-muted"></i>
                </button>

                <div x-show="open" x-cloak x-transition.duration.150ms
                     class="absolute right-0 z-50 mt-2 w-56 rounded-lg border border-line bg-white py-1 shadow-sm">
                    <a href="{{ route('password.edit') }}" class="block px-4 py-2 text-sm hover:bg-ice">Ganti password</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-danger hover:bg-ice">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="p-4 lg:p-8">
            @hasSection('breadcrumb')
                <nav class="mb-2 text-sm text-muted">@yield('breadcrumb')</nav>
            @endif

            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-navy">@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')
                    <p class="mt-1 text-sm text-muted">@yield('subtitle')</p>
                @endif
            </div>

            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>