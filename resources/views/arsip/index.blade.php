@extends('layouts.app')

@section('title', 'Arsip Digital')
@section('subtitle', 'Dokumen dan arsip yayasan')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="mb-1 block text-xs text-muted">Cari</label>
            <input name="q" value="{{ request('q') }}" placeholder="Nama atau nomor arsip"
                   class="h-10 w-60 rounded-lg border border-line px-3 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Kategori</label>
            <select name="kategori_id" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Tanggal dari</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs text-muted">Sampai</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
        </div>
        <label class="flex h-10 items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="arsip" value="1" @checked(request('arsip')) class="rounded border-line text-navy">
            Tampilkan yang dinonaktifkan
        </label>
        <button class="h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">Terapkan</button>

        @can('upload', App\Models\Arsip::class)
            <a href="{{ route('arsip.create') }}"
               class="ml-auto inline-flex h-10 items-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">
                Unggah arsip
            </a>
        @endcan
    </form>

    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                <tr>
                    <th class="px-4 py-3">Nomor</th><th class="px-4 py-3">Nama dokumen</th><th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Pengunggah</th><th class="px-4 py-3">Akses</th><th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($arsip as $a)
                    <tr class="{{ $a->trashed() ? 'opacity-60' : '' }}">
                        <td class="px-4 py-3 font-mono text-xs">{{ $a->nomor_arsip }}</td>
                        <td class="px-4 py-3 font-medium">
                            <a href="{{ route('arsip.show', $a) }}" class="hover:underline">{{ $a->nama_dokumen }}</a>
                            @if ($a->trashed())<x-badge type="danger">Nonaktif</x-badge>@endif
                        </td>
                        <td class="px-4 py-3">{{ $a->kategori->nama }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $a->tanggal_dokumen?->format('d-m-Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $a->pengunggah->name }}</td>
                        <td class="px-4 py-3"><x-badge :type="$a->tingkat_akses === 'terbatas' ? 'warning' : 'neutral'">{{ ucfirst($a->tingkat_akses) }}</x-badge></td>
                        <td class="px-4 py-3 text-right">
                            @if ($a->trashed())
                                @can('archive', $a)
                                    <form method="POST" action="{{ route('arsip.restore', $a->id) }}" class="inline">
                                        @csrf<button class="text-sm font-medium text-success hover:underline">Pulihkan</button>
                                    </form>
                                @endcan
                                @can('forceDelete', App\Models\Arsip::class)
                                    <form method="POST" action="{{ route('arsip.force-delete', $a->id) }}" class="inline"
                                          onsubmit="return confirm('Hapus permanen? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-sm font-medium text-danger hover:underline">Hapus permanen</button>
                                    </form>
                                @endcan
                            @else
                                <a href="{{ route('arsip.show', $a) }}" class="text-sm font-medium text-navy hover:underline">Lihat</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-muted">Tidak ada arsip yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $arsip->links() }}</div>
@endsection