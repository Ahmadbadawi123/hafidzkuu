<h2>Pilih Siswa</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>NIS</th>
        <th>Aksi</th>
    </tr>

    @foreach($siswa as $s)
    <tr>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->nis }}</td>
        <td>
            <a href="{{ route('laporan.rapor.view', $s->id) }}">Lihat</a> |
            <a href="{{ route('laporan.rapor.pdf', $s->id) }}">Download PDF</a>
        </td>
    </tr>
    @endforeach
</table>