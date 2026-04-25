<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Ujian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .header {
            text-align: center;
        }

        .logo {
            float: left;
            width: 80px;
        }

        .judul {
            font-size: 18px;
            font-weight: bold;
        }

        .subjudul {
            font-size: 14px;
        }

        hr {
            border: 1px solid black;
            margin-top: 10px;
        }

        .content {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .ttd {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <img src="{{ public_path('images/logo-alhusna.png') }}" class="logo">

        <div class="judul">YAYASAN AL-HUSNA</div>
        <div class="judul">SMP AL-HUSNA</div>
        <div class="subjudul">Jl. Alamat Sekolah Alhusna</div>

        <hr>
        <h3>LAPORAN DATA UJIAN</h3>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <p>Tanggal: {{ date('d/m/Y') }}</p>

        <p>
            Laporan ini berisi data hasil ujian siswa yang meliputi nilai hafalan,
            tajwid, kelancaran, dan adab. Data ini digunakan sebagai bahan evaluasi
            dalam proses pembelajaran.
        </p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Hafalan</th>
                    <th>Tajwid</th>
                    <th>Kelancaran</th>
                    <th>Adab</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hafalan as $i => $h)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $h->siswa->nama }}</td>
                    <td>{{ $h->siswa->kelas }}</td>
                    <td>{{ $h->hafalan }}</td>
                    <td>{{ $h->tajwid }}</td>
                    <td>{{ $h->kelancaran }}</td>
                    <td>{{ $h->adab }}</td>
                    <td>
                        {{ $h->hafalan + $h->tajwid + $h->kelancaran + $h->adab }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TTD -->
        <div class="ttd">
            <p>Depok, {{ date('d M Y') }}</p>
            <p>Kepala Sekolah</p>

            <br><br><br>

            <p><b>(Nama Kepala Sekolah)</b></p>
        </div>

    </div>

</body>
</html>