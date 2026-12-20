@extends('layouts.app')

@section('title', 'Pengguna')
@section('subtitle', 'Kelola akun, role, dan hak akses pengurus')

@section('content')
    @include('users._reset-url')

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" class="flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"
                   class="h-10 w-64 rounded-lg border border-line px-3 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">
            <select name="status" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button class="h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">Cari</button>
        </form>

        <a href="{{ route('users.create') }}"
           class="inline-flex h-10 items-center justify-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">
            Tambah pengguna
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Login terakhir</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($users as $u)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $u->email }}</td>
                        <td class="px-4 py-3">{{ $u->getRoleNames()->first() ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <x-badge :type="$u->isActive() ? 'success' : 'danger'">{{ ucfirst($u->status) }}</x-badge>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $u->last_login_at?->format('d M Y H:i') ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('users.edit', $u) }}" class="text-sm font-medium text-navy hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-muted">Belum ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection