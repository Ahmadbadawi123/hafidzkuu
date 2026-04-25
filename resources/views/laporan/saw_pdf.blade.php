<h2 style="text-align:center;">Laporan Hasil SAW</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Nilai</th>
        <th>Ranking</th>
    </tr>

    @foreach($hasil as $i => $h)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $h['nama'] }}</td>
        <td>{{ number_format($h['nilai'], 3) }}</td>
        <td>{{ $i+1 }}</td>
    </tr>
    @endforeach
</table>