<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h2>Data Siswa</h2>

<button id="btnTambah">Tambah Siswa</button>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIS</th>
        <th>Kelas</th>
    </tr>

    @foreach($siswa as $index => $s)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->kelas }}</td>
    </tr>
    @endforeach

</table>

