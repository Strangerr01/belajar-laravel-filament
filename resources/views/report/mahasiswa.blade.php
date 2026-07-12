<h2 align="center">Laporan Data Mahasiswa</h2>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
    </tr>
    @foreach($mahasiswa as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->prodi }}</td>
        </tr>
    @endforeach
</table>