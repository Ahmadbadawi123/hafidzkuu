<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapor Santri</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid black;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }

        .header img {
            position: absolute;
            left: 40px;
            top: 20px;
            width: 80px;
        }

        .judul {
            font-weight: bold;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 5px;
        }

        .no-border {
            border: none;
        }

        .ttd {
            margin-top: 40px;
            width: 100%;
        }

        .ttd td {
            border: none;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="header">
    {{-- LOGO --}}
    <img src="{{ public_path('logo.png') }}">

    <div class="judul">YAYASAN PENDIDIKAN YASER AZSYIL ALFAT</div>
    <div>SEKOLAH DASAR ISLAM</div>
    <div>Jl. Contoh Alamat Sekolah No.123, Kota Anda</div>
</div>

<center><b>RAPOR PENILAIAN TAHFIDZ</b></center>

<table class="no-border">
    <tr>
        <td class="no-border">Nama Siswa</td>
        <td class="no-border">: {{ $siswa->nama }}</td>
        <td class="no-border">Semester</td>
        <td class="no-border">: 1</td>
    </tr>
    <tr>
        <td class="no-border">NIS</td>
        <td class="no-border">: {{ $siswa->nis }}</td>
        <td class="no-border">Tahun Ajaran</td>
        <td class="no-border">: 2025/2026</td>
    </tr>
    <tr>
        <td class="no-border">Kelas</td>
        <td class="no-border">: {{ $siswa->kelas }}</td>
    </tr>
</table>

{{-- ========================= --}}
{{-- NILAI --}}
{{-- ========================= --}}
<table>
    <tr>
        <th>Materi Penilaian</th>
        <th>Nilai</th>
        <th>Predikat</th>
    </tr>

    @foreach($hafalan as $h)
    <tr>
        <td>Surat {{ $h->surat ?? '-' }}</td>
        <td>{{ $h->nilai ?? '-' }}</td>
        <td>
            @if($h->nilai >= 90) A
            @elseif($h->nilai >= 80) B
            @elseif($h->nilai >= 70) C
            @else D
            @endif
        </td>
    </tr>
    @endforeach
</table>

{{-- ========================= --}}
{{-- DESKRIPSI --}}
{{-- ========================= --}}
<table>
    <tr>
        <td><b>Deskripsi</b></td>
        <td>
            @php
                $rata = $hafalan->avg('nilai');
            @endphp

            @if($rata >= 90)
                Sangat Baik dalam hafalan
            @elseif($rata >= 80)
                Baik dalam hafalan
            @else
                Perlu peningkatan
            @endif
        </td>
    </tr>
</table>

{{-- ========================= --}}
{{-- FIQIH --}}
{{-- ========================= --}}
<table>
    <tr>
        <td><b>Fiqih</b></td>
        <td>Baik dan mengikuti aturan</td>
    </tr>
    <tr>
        <td><b>Sholat</b></td>
        <td>Menjalankan sholat tepat waktu</td>
    </tr>
</table>

{{-- ========================= --}}
{{-- TTD --}}
{{-- ========================= --}}
<table class="ttd">
    <tr>
        <td></td>
        <td>Mengetahui,</td>
    </tr>
    <tr>
        <td></td>
        <td>Kepala Sekolah</td>
    </tr>
    <tr>
        <td height="80"></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td><b>Nama Kepala Sekolah</b></td>
    </tr>
</table>

</body>
</html>