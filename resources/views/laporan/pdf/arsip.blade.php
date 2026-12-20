<x-laporan-pdf-layout judul="Laporan Arsip" :namaYayasan="$namaYayasan" :dibuatPada="$dibuatPada" :penyusun="$penyusun">
    <table>
        <thead><tr><th>Kategori</th><th>Jumlah Arsip</th></tr></thead>
        <tbody>
            @foreach ($rekap as $r)
                <tr><td>{{ $r->kategori }}</td><td>{{ $r->jumlah }}</td></tr>
            @endforeach
        </tbody>
    </table>
</x-laporan-pdf-layout>