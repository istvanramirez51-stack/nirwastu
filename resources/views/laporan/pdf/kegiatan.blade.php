<x-laporan-pdf-layout judul="Laporan Kegiatan" :namaYayasan="$namaYayasan" :dibuatPada="$dibuatPada" :penyusun="$penyusun">
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Tanggal</th><th>Penanggung Jawab</th><th>Status</th></tr></thead>
        <tbody>
            @foreach ($data as $k)
                <tr>
                    <td>{{ $k->kode }}</td><td>{{ $k->nama }}</td><td>{{ $k->kategori->nama }}</td>
                    <td>{{ $k->tanggal_mulai->format('d-m-Y') }}</td><td>{{ $k->penanggungJawab->name }}</td><td>{{ ucfirst($k->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-laporan-pdf-layout>