@extends('layouts.app')

@section('title', 'Data Jemaat')
@section('subtitle', 'Kelola data anggota/jemaat')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="mb-1 block text-xs text-muted">Cari</label>
            <input name="q" value="{{ request('q') }}" placeholder="Nama atau nomor anggota"
                   class="h-10 w-60 rounded-lg border border-line px-3 text-sm focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Status</label>
            <select name="status" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                @foreach (['aktif', 'nonaktif', 'pindah', 'meninggal'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Bergabung dari</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Sampai</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
        </div>
        <label class="flex h-10 items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="arsip" value="1" @checked(request('arsip')) class="rounded border-line text-navy">
            Tampilkan arsip
        </label>
        <button class="h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">Terapkan</button>

        <div class="ml-auto flex gap-2">
            @can('members.export')
                <a href="{{ route('jemaat.export', request()->query()) }}"
                   class="inline-flex h-10 items-center rounded-lg border border-line px-4 text-sm hover:bg-ice">
                    <i data-lucide="download" class="mr-2 size-4"></i> Ekspor Excel
                </a>
            @endcan
            @can('members.create')
                <a href="{{ route('jemaat.create') }}"
                   class="inline-flex h-10 items-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">
                    Tambah jemaat
                </a>
            @endcan
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr>
                    @foreach ([['nomor_anggota', 'No. Anggota'], ['nama_lengkap', 'Nama'], [null, 'Gender'], ['tanggal_bergabung', 'Bergabung'], ['status', 'Status']] as [$key, $label])
                        <th class="px-4 py-3">
                            @if ($key)
                                <a href="{{ request()->fullUrlWithQuery(['sort' => $key, 'dir' => $sort === $key && $dir === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-navy">
                                    {{ $label }}
                                    @if ($sort === $key) <i data-lucide="{{ $dir === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="size-3"></i> @endif
                                </a>
                            @else
                                {{ $label }}
                            @endif
                        </th>
                    @endforeach
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($jemaat as $j)
                    <tr class="{{ $j->trashed() ? 'opacity-60' : '' }}">
                        <td class="px-4 py-3 font-mono text-xs">{{ $j->nomor_anggota }}</td>
                        <td class="px-4 py-3 font-medium">{{ $j->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-muted">{{ $j->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $j->tanggal_bergabung?->format('d-m-Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <x-badge :type="$j->status === 'aktif' ? 'success' : ($j->status === 'meninggal' ? 'neutral' : 'warning')">
                                {{ ucfirst($j->status) }}
                            </x-badge>
                            @if ($j->trashed())
                                <x-badge type="danger">Arsip</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('jemaat.show', $j) }}" class="text-sm font-medium text-navy hover:underline">Detail</a>
                                @if ($j->trashed())
                                    @can('members.delete')
                                        <form method="POST" action="{{ route('jemaat.restore', $j->id) }}">
                                            @csrf
                                            <button class="text-sm font-medium text-success hover:underline">Pulihkan</button>
                                        </form>
                                    @endcan
                                @else
                                    @can('members.update')
                                        <a href="{{ route('jemaat.edit', $j) }}" class="text-sm font-medium text-slate-blue hover:underline">Ubah</a>
                                    @endcan
                                    @can('members.delete')
                                        <form method="POST" action="{{ route('jemaat.destroy', $j) }}"
                                              onsubmit="return confirm('Arsipkan data jemaat ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-sm font-medium text-danger hover:underline">Arsipkan</button>
                                        </form>
                                    @endcan
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-muted">Tidak ada data yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $jemaat->links() }}</div>
@endsection