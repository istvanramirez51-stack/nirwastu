@extends('layouts.app')

@section('title', 'Kegiatan')
@section('subtitle', 'Jadwal ibadah dan kegiatan yayasan')

@section('content')
    <div x-data="{ tampilan: 'kalender' }">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-lg border border-line bg-white p-1">
                <button @click="tampilan = 'kalender'" :class="tampilan === 'kalender' ? 'bg-navy text-white' : 'text-muted'"
                        class="rounded-md px-3 py-1.5 text-sm transition-colors duration-150">Kalender</button>
                <button @click="tampilan = 'daftar'" :class="tampilan === 'daftar' ? 'bg-navy text-white' : 'text-muted'"
                        class="rounded-md px-3 py-1.5 text-sm transition-colors duration-150">Daftar</button>
            </div>

            @can('events.manage')
                <a href="{{ route('kegiatan.create') }}"
                   class="inline-flex h-10 items-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">
                    Tambah kegiatan
                </a>
            @endcan
        </div>

        <div x-show="tampilan === 'kalender'" x-cloak class="rounded-xl border border-line bg-white p-4">
            <div id="kalender-kegiatan"></div>
        </div>

        <div x-show="tampilan === 'daftar'" x-cloak>
            <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
                <input name="q" value="{{ request('q') }}" placeholder="Cari nama/kode kegiatan"
                       class="h-10 w-60 rounded-lg border border-line px-3 text-sm">
                <select name="kategori_id" class="h-10 rounded-lg border border-line px-3 text-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <select name="status" class="h-10 rounded-lg border border-line px-3 text-sm">
                    <option value="">Semua status</option>
                    @foreach (['direncanakan' => 'Direncanakan', 'dipublikasikan' => 'Dipublikasikan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $v => $l)
                        <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <button class="h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">Terapkan</button>
            </form>

            <div class="overflow-x-auto rounded-xl border border-line bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-ice text-xs uppercase tracking-wide text-slate-blue">
                        <tr>
                            <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($kegiatan as $k)
                            <tr onclick="window.location='{{ route('kegiatan.show', $k) }}'" class="cursor-pointer hover:bg-ice/50">
                                <td class="px-4 py-3 font-mono text-xs">{{ $k->kode }}</td>
                                <td class="px-4 py-3 font-medium">{{ $k->nama }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-muted">{{ $k->tanggal_mulai->format('d-m-Y') }}</td>
                                <td class="px-4 py-3">{{ $k->kategori->nama }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :type="match($k->status) {
                                        'dipublikasikan', 'selesai' => 'success', 'dibatalkan' => 'danger',
                                        'berlangsung' => 'warning', default => 'neutral',
                                    }">{{ ucfirst($k->status) }}</x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-muted">Belum ada kegiatan yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $kegiatan->links() }}</div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const { Calendar, dayGridPlugin, timeGridPlugin, listPlugin } = window.FullCalendarKit;
            const el = document.getElementById('kalender-kegiatan');

            const calendar = new Calendar(el, {
                plugins: [dayGridPlugin, timeGridPlugin, listPlugin],
                initialView: 'dayGridMonth',
                height: 'auto',
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,listWeek' },
                events: '{{ route('kegiatan.kalender-data') }}',
            });

            calendar.render();
        });
    </script>
@endsection