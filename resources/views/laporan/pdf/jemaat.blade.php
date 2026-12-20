<x-laporan-pdf-layout judul="Laporan Jemaat" :namaYayasan="$namaYayasan" :dibuatPada="$dibuatPada" :penyusun="$penyusun">
    <table class="ringkasan">
        <tr><td><strong>Total jemaat</strong></td><td>{{ $ringkasan['total'] }}</td></tr>
        <tr><td><strong>Jemaat aktif</strong></td><td>{{ $ringkasan['aktif'] }}</td></tr>
    </table>

    <table>
        <thead><tr><th>No. Anggota</th><th>Nama</th><th>Jenis Kelamin</th><th>Bergabung</th><th>Status</th></tr></thead>
        <tbody>
            @foreach ($data as $j)
                <tr>
                    <td>{{ $j->nomor_anggota }}</td><td>{{ $j->nama_lengkap }}</td>
                    <td>{{ $j->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $j->tanggal_bergabung?->format('d-m-Y') ?? '-' }}</td><td>{{ ucfirst($j->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-laporan-pdf-layout>