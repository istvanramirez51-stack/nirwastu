<x-laporan-pdf-layout judul="Laporan Keuangan" :namaYayasan="$namaYayasan" :dibuatPada="$dibuatPada" :penyusun="$penyusun">
    <table class="ringkasan">
        <tr><td><strong>Total Pemasukan</strong></td><td>Rp {{ number_format($ringkasan['pemasukan'], 0, ',', '.') }}</td></tr>
        <tr><td><strong>Total Pengeluaran</strong></td><td>Rp {{ number_format($ringkasan['pengeluaran'], 0, ',', '.') }}</td></tr>
        <tr><td><strong>Saldo</strong></td><td>Rp {{ number_format($ringkasan['saldo'], 0, ',', '.') }}</td></tr>
    </table>

    <table>
        <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Tipe</th><th>Kategori</th><th>Deskripsi</th><th>Nominal</th></tr></thead>
        <tbody>
            @foreach ($data as $t)
                <tr>
                    <td>{{ $t->nomor_transaksi }}</td><td>{{ $t->tanggal->format('d-m-Y') }}</td><td>{{ ucfirst($t->tipe) }}</td>
                    <td>{{ $t->kategori->nama }}</td><td>{{ $t->deskripsi }}</td><td>Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-laporan-pdf-layout>