@props(['jenis', 'kategori' => null, 'statusOptions' => null, 'tipe' => false])

<form method="GET" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl border border-line bg-white p-4">
    @if ($kategori)
        <div>
            <label class="mb-1 block text-xs text-muted">Kategori</label>
            <select name="kategori_id" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
    @endif

    @if ($tipe)
        <div>
            <label class="mb-1 block text-xs text-muted">Tipe</label>
            <select name="tipe" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                <option value="pemasukan" @selected(request('tipe') === 'pemasukan')>Pemasukan</option>
                <option value="pengeluaran" @selected(request('tipe') === 'pengeluaran')>Pengeluaran</option>
            </select>
        </div>
    @endif

    @if ($statusOptions)
        <div>
            <label class="mb-1 block text-xs text-muted">Status</label>
            <select name="status" class="h-10 rounded-lg border border-line px-3 text-sm">
                <option value="">Semua</option>
                @foreach ($statusOptions as $v => $l)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div>
        <label class="mb-1 block text-xs text-muted">Dari tanggal</label>
        <input type="date" name="dari" value="{{ request('dari') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs text-muted">Sampai tanggal</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="h-10 rounded-lg border border-line px-3 text-sm">
    </div>
    <button class="h-10 rounded-lg border border-line px-4 text-sm hover:bg-ice">Terapkan</button>

    <div class="ml-auto flex gap-2">
        <a href="{{ route('laporan.pdf', [$jenis, ...request()->query()]) }}"
           class="inline-flex h-10 items-center rounded-lg border border-line px-4 text-sm hover:bg-ice">PDF</a>
        <a href="{{ route('laporan.excel', [$jenis, ...request()->query()]) }}"
           class="inline-flex h-10 items-center rounded-lg bg-navy px-4 text-sm font-medium text-white hover:bg-navy/90">Excel</a>
    </div>
</form>