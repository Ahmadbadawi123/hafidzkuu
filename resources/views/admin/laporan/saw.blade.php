<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Perhitungan Metode SAW - SMP Al-Husna Pabuaran</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Source Sans 3', Arial, sans-serif;
            background: #d0cdc6;
            min-height: 100vh;
            padding: 32px 20px;
            color: #1a1a1a;
        }

        /* ===== ACTION BAR ===== */
        .action-bar {
            max-width: 860px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .action-bar-right { display: flex; gap: 10px; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 20px;
            border-radius: 5px;
            font-family: 'Source Sans 3', Arial, sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: opacity .15s, transform .1s;
            text-decoration: none;
            letter-spacing: .2px;
        }
        .btn:hover  { opacity: .85; }
        .btn:active { transform: scale(.97); }
        .btn-back  { background: #fff; color: #1b3d6e; border: 1.5px solid #1b3d6e; }
        .btn-print { background: #1b3d6e; color: #fff; }
        .btn-pdf   { background: #a52828; color: #fff; }
        .btn-pdf:disabled { opacity: .55; cursor: not-allowed; }

        /* ===== KERTAS ===== */
        .paper {
            max-width: 860px;
            margin: 0 auto;
            background: #fff;
            padding: 48px 56px 56px;
            box-shadow: 0 6px 40px rgba(0,0,0,.18);
        }

        /* ===== KOP ===== */
        .kop {
            display: grid;
            grid-template-columns: 80px 1fr;
            gap: 18px;
            align-items: center;
            padding-bottom: 12px;
        }
        .kop-logo-placeholder {
            width: 74px; height: 74px;
            border-radius: 50%;
            background: #1b3d6e;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-family: 'Libre Baskerville', serif;
            font-size: 21px; font-weight: 700;
            flex-shrink: 0;
        }
        .kop-logo { width: 74px; height: 74px; object-fit: contain; }
        .kop-text { text-align: center; }
        .kop-yayasan { font-size: 10.5px; text-transform: uppercase; letter-spacing: 2.5px; color: #666; margin-bottom: 3px; }
        .kop-sekolah  { font-family: 'Libre Baskerville', serif; font-size: 21px; font-weight: 700; color: #1b3d6e; line-height: 1.15; }
        .kop-sub      { font-size: 11px; color: #777; margin-top: 4px; }
        .kop-line      { height: 4px; background: #1b3d6e; margin-top: 10px; }
        .kop-line-thin { height: 1.5px; background: #a52828; margin-top: 3px; margin-bottom: 22px; }

        /* ===== META SURAT ===== */
        .surat-meta { font-size: 12.5px; color: #333; margin-bottom: 16px; }
        .surat-meta table { border: none; width: auto; }
        .surat-meta td { border: none; padding: 2px 6px 2px 0; vertical-align: top; }
        .surat-meta td:nth-child(2) { padding-right: 10px; color: #666; }

        /* ===== JUDUL ===== */
        .doc-title-wrap { text-align: center; margin: 20px 0 18px; }
        .doc-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 14px; font-weight: 700;
            letter-spacing: 3px; text-transform: uppercase;
            color: #1b3d6e;
            text-decoration: underline; text-underline-offset: 4px;
        }

        /* ===== BODY ===== */
        .salam-pembuka { font-size: 13px; margin-bottom: 12px; }
        .surat-body    { font-size: 12.5px; line-height: 1.8; color: #2a2a2a; text-align: justify; margin-bottom: 14px; }
        .surat-body p  { margin-bottom: 8px; }

        /* ===== BOX METODOLOGI ===== */
        .metode-box {
            background: #f0f4fb;
            border-left: 4px solid #1b3d6e;
            border-radius: 0 5px 5px 0;
            padding: 14px 18px;
            margin: 14px 0 18px;
            font-size: 12px;
            color: #333;
        }
        .metode-box .metode-title {
            font-weight: 700;
            color: #1b3d6e;
            font-size: 12.5px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .metode-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 10px;
        }
        .step-item {
            background: #fff;
            border: 1px solid #d0daf0;
            border-radius: 5px;
            padding: 8px 10px;
            text-align: center;
        }
        .step-num {
            font-size: 16px;
            font-weight: 700;
            color: #1b3d6e;
            line-height: 1;
        }
        .step-label { font-size: 10px; color: #666; margin-top: 3px; line-height: 1.3; }

        /* ===== BOBOT KRITERIA ===== */
        .kriteria-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            margin: 0 0 20px;
        }
        .kriteria-card {
            border: 1px solid #d0daf0;
            border-radius: 5px;
            text-align: center;
            overflow: hidden;
        }
        .kriteria-head {
            background: #1b3d6e;
            color: #fff;
            font-size: 10.5px;
            font-weight: 600;
            padding: 6px 4px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .kriteria-body { padding: 8px 4px; background: #f7f9fd; }
        .kriteria-bobot {
            font-size: 18px;
            font-weight: 700;
            color: #1b3d6e;
            line-height: 1;
        }
        .kriteria-tipe {
            font-size: 9.5px;
            color: #888;
            margin-top: 3px;
        }

        /* ===== STATS ===== */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 0 0 18px;
        }
        .stat-card {
            background: #f0f4fb;
            border: 1px solid #d4dff0;
            border-radius: 5px;
            padding: 10px 12px;
            text-align: center;
        }
        .stat-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #888; margin-bottom: 4px; }
        .stat-value { font-size: 20px; font-weight: 700; color: #1b3d6e; line-height: 1; }
        .stat-sub   { font-size: 10px; color: #999; margin-top: 3px; }

        /* ===== TABEL UTAMA ===== */
        .tabel-saw {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
            margin: 8px 0 10px;
        }
        .tabel-saw thead tr { background: #1b3d6e; color: #fff; }
        .tabel-saw thead th {
            padding: 9px 8px;
            font-weight: 600;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: .5px;
            text-align: center;
            border-right: 1px solid rgba(255,255,255,.15);
        }
        .tabel-saw thead th:nth-child(2) { text-align: left; }
        .tabel-saw thead th:last-child    { border-right: none; }

        /* Ranking rows */
        .tabel-saw tbody tr:nth-child(even) { background: #f2f6fc; }
        .tabel-saw tbody tr:hover           { background: #e6edf8; }

        /* Top 3 highlight */
        .row-rank-1 { background: #fff8e1 !important; }
        .row-rank-2 { background: #f5f5f5 !important; }
        .row-rank-3 { background: #fdf3e7 !important; }

        .tabel-saw td {
            padding: 8px;
            border-bottom: .5px solid #dce3ef;
            text-align: center;
            color: #2a2a2a;
        }
        .tabel-saw td.nama-col { text-align: left; padding-left: 10px; font-weight: 500; }
        .tabel-saw td.no-col   { color: #999; font-size: 11px; }

        /* Rank badge */
        .rank-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px; height: 26px;
            border-radius: 50%;
            font-size: 11.5px;
            font-weight: 700;
        }
        .rank-1  { background: #FFD700; color: #7a5c00; }
        .rank-2  { background: #C0C0C0; color: #444; }
        .rank-3  { background: #cd7f32; color: #fff; }
        .rank-n  { background: #e8eef7; color: #555; font-size: 11px; }

        /* Nilai Vi */
        .nilai-vi {
            font-weight: 700;
            font-size: 12px;
            color: #1b3d6e;
            font-family: 'Courier New', monospace;
        }

        /* Progress bar Vi */
        .vi-bar-wrap {
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .vi-bar {
            flex: 1;
            height: 6px;
            background: #e0e7f3;
            border-radius: 3px;
            overflow: hidden;
        }
        .vi-fill {
            height: 100%;
            background: linear-gradient(90deg, #1b3d6e, #4a7fc1);
            border-radius: 3px;
        }

        /* Keterangan badge */
        .badge {
            display: inline-block;
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 10.5px;
            font-weight: 600;
        }
        .badge-terbaik  { background: #fff3cd; color: #7a5c00; border: 1px solid #FFD700; }
        .badge-unggul   { background: #d4edda; color: #1a6631; }
        .badge-baik     { background: #d1ecf1; color: #0c5460; }
        .badge-cukup    { background: #e8e8e8; color: #555; }

        /* Footer tabel */
        .tabel-saw tfoot td {
            padding: 8px;
            font-size: 11.5px;
            font-weight: 600;
            color: #1b3d6e;
            border-top: 2px solid #1b3d6e;
            background: #eef2fa;
            text-align: center;
        }
        .tabel-saw tfoot td.label-col { text-align: right; padding-right: 12px; }

        /* ===== PENUTUP & TTD ===== */
        .surat-penutup { font-size: 12.5px; line-height: 1.8; color: #2a2a2a; margin-bottom: 8px; }
        .salam-penutup { font-size: 12.5px; margin-bottom: 36px; }
        .ttd-wrapper   { display: flex; justify-content: flex-end; }
        .ttd-block     { text-align: center; min-width: 200px; }
        .ttd-kota      { font-size: 12.5px; color: #333; margin-bottom: 4px; }
        .ttd-jabatan   { font-size: 12.5px; color: #333; margin-bottom: 72px; }
        .ttd-nama      { font-size: 13px; font-weight: 700; color: #1b3d6e; border-top: 1.5px solid #1b3d6e; padding-top: 5px; }
        .ttd-nip       { font-size: 11px; color: #777; margin-top: 2px; }

        /* ===== FOOTER ===== */
        .doc-footer {
            margin-top: 32px;
            padding-top: 10px;
            border-top: .5px solid #ccc;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #aaa;
            font-style: italic;
        }

        /* ===== PRINT ===== */
        @media print {
            body        { background: white; padding: 0; }
            .action-bar { display: none !important; }
            .paper      { box-shadow: none; max-width: 100%; padding: 16mm 20mm; }
            .vi-fill    { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            @page       { size: A4; margin: 0; }
        }
    </style>
</head>
<body>

    {{-- ===== ACTION BAR ===== --}}
    <div class="action-bar no-print">
        <a href="javascript:history.back()" class="btn btn-back">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali
        </a>
        <div class="action-bar-right">
            <button class="btn btn-print" onclick="window.print()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak
            </button>
            <button class="btn btn-pdf" id="btnPdf" onclick="downloadPDF()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="12" y1="18" x2="12" y2="12"/>
                    <line x1="9"  y1="15" x2="15" y2="15"/>
                </svg>
                Unduh PDF
            </button>
        </div>
    </div>

    {{-- ===== KERTAS ===== --}}
    <div class="paper" id="suratResmi">

        {{-- KOP --}}
        <div class="kop">
            @if(file_exists(public_path('images/ALHUSNA.png.png')))
                <img src="{{ asset('images/ALHUSNA.png.png') }}" class="kop-logo" alt="Logo Al-Husna">
            @else
    
            @endif
            <div class="kop-text">
                <div class="kop-yayasan">Yayasan Yaser Arsyil Arafaat</div>
                <div class="kop-sekolah">SMP AL-HUSNA PABUARAN</div>
                <div class="kop-sub">Sistem Pendukung Keputusan &bull; Jl. Pendidikan No.1 Bogor</div>
            </div>
        </div>
        <div class="kop-line"></div>
        <div class="kop-line-thin"></div>

        {{-- META SURAT --}}
        <div class="surat-meta">
            <table>
                <tr>
                    <td>Nomor</td><td>:</td>
                    <td>{{ date('Y') }}/SPK-SAW/SMP-AH/{{ date('m') }}</td>
                </tr>
                <tr>
                    <td>Lampiran</td><td>:</td>
                    <td>1 (satu) berkas</td>
                </tr>
                <tr>
                    <td>Perihal</td><td>:</td>
                    <td><strong>Laporan Hasil Perhitungan Metode SAW — Seleksi Siswa Terbaik Tahfidz Tahun {{ date('Y') }}</strong></td>
                </tr>
            </table>
        </div>

        {{-- JUDUL --}}
        <div class="doc-title-wrap">
            <span class="doc-title">Laporan Hasil Perhitungan Metode SAW</span>
        </div>

        {{-- PEMBUKA --}}
       

        {{-- BOX METODOLOGI SAW --}}
        <div class="metode-box">
            <div class="metode-title">Alur Perhitungan Metode SAW</div>
            <div style="font-size:11.5px; color:#444; line-height:1.7; margin-bottom:10px;">
                SAW menentukan peringkat alternatif dengan cara menghitung nilai preferensi
                <em>V<sub>i</sub></em> melalui penjumlahan terbobot dari nilai normalisasi setiap kriteria.
                Formula: <strong>V<sub>i</sub> = &sum; W<sub>j</sub> &times; r<sub>ij</sub></strong>,
                dengan normalisasi benefit <em>r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)</em>.
            </div>
            <div class="metode-steps">
                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-label">Tentukan Kriteria &amp; Bobot</div>
                </div>
                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-label">Normalisasi Matriks Keputusan</div>
                </div>
                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-label">Hitung Nilai Preferensi V<sub>i</sub></div>
                </div>
                <div class="step-item">
                    <div class="step-num">4</div>
                    <div class="step-label">Peringkat berdasarkan V<sub>i</sub> tertinggi</div>
                </div>
            </div>
        </div>

        {{-- BOBOT KRITERIA --}}
        {{--
            Sesuaikan $kriteria dan bobot dengan data aktual sistem Anda.
            Contoh di bawah menggunakan bobot total = 1.00 (benefit semua).
        --}}
        @php
            $kriteria = [
                ['nama' => 'Naghom',     'bobot' => 0.20, 'tipe' => 'Benefit'],
                ['nama' => 'Adab',       'bobot' => 0.20, 'tipe' => 'Benefit'],
                ['nama' => 'Kelancaran', 'bobot' => 0.25, 'tipe' => 'Benefit'],
                ['nama' => 'Tajwid',     'bobot' => 0.20, 'tipe' => 'Benefit'],
                ['nama' => 'Makhroj',    'bobot' => 0.15, 'tipe' => 'Benefit'],
            ];

            /* Nilai Vi maksimum untuk skala progress bar */
            $maxVi = collect($hasil)->max('nilai');
            $total = count($hasil);

            /* Statistik */
            $terbaik = $hasil[0] ?? null;
        @endphp

        <div style="font-size:11.5px; font-weight:600; color:#1b3d6e; margin-bottom:8px; text-transform:uppercase; letter-spacing:.8px;">
            Kriteria &amp; Bobot Penilaian
        </div>
        <div class="kriteria-row">
            @foreach($kriteria as $k)
            <div class="kriteria-card">
                <div class="kriteria-head">{{ $k['nama'] }}</div>
                <div class="kriteria-body">
                    <div class="kriteria-bobot">{{ number_format($k['bobot'] * 100, 0) }}%</div>
                    <div class="kriteria-tipe">{{ $k['tipe'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- STATISTIK --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value">{{ $total }}</div>
                <div class="stat-sub">alternatif</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">V<sub>i</sub> Tertinggi</div>
                <div class="stat-value">{{ number_format($maxVi, 3) }}</div>
                <div class="stat-sub">nilai preferensi max</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Siswa Terbaik</div>
                <div class="stat-value" style="font-size:14px; padding-top:3px;">
                    {{ $terbaik ? \Illuminate\Support\Str::limit($terbaik['nama'], 14) : '-' }}
                </div>
                <div class="stat-sub">peringkat 1</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Bobot</div>
                <div class="stat-value">{{ number_format(collect($kriteria)->sum('bobot'), 2) }}</div>
                <div class="stat-sub">jumlah = 1.00 ✓</div>
            </div>
        </div>

        <div style="font-size:12.5px; color:#2a2a2a; margin-bottom:10px; line-height:1.7;">
            Adapun hasil perankingan seluruh siswa berdasarkan nilai preferensi
            <em>V<sub>i</sub></em> dari yang tertinggi adalah sebagai berikut:
        </div>

        {{-- TABEL HASIL --}}
        <table class="tabel-saw">
            <thead>
                <tr>
                    <th style="width:44px;">Rank</th>
                    <th style="text-align:left; width:170px;">Nama Siswa</th>
                    <th style="width:65px;">Kelas</th>
                    <th style="width:70px;">Naghom</th>
                    <th style="width:55px;">Adab</th>
                    <th style="width:75px;">Kelancaran</th>
                    <th style="width:62px;">Tajwid</th>
                    <th style="width:65px;">Makhroj</th>
                    <th style="width:130px;">Nilai V<sub>i</sub></th>
                    <th style="width:90px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil as $i => $h)
                @php
                    $rank = $i + 1;
                    $persen = $maxVi > 0 ? ($h['nilai'] / $maxVi) * 100 : 0;

                   if($rank == 1)      { $rowClass = 'row-rank-1'; $badgeClass = 'badge-terbaik'; $ket = '🥇 Terbaik'; }
elseif($rank == 2)  { $rowClass = 'row-rank-2'; $badgeClass = 'badge-unggul';  $ket = '🥈 Unggul';  }
elseif($rank == 3)  { $rowClass = 'row-rank-3'; $badgeClass = 'badge-baik';    $ket = '🥉 Baik';    }

                    $rankBadgeClass = $rank == 1 ? 'rank-1' : ($rank == 2 ? 'rank-2' : ($rank == 3 ? 'rank-3' : 'rank-n'));
                @endphp
                <tr class="{{ $rowClass }}">
                    <td><span class="rank-badge {{ $rankBadgeClass }}">{{ $rank }}</span></td>
                    <td class="nama-col">{{ $h['nama'] }}</td>
                    <td>{{ $h['kelas'] ?? '-' }}</td>
                    <td>{{ $h['naghom']     ?? '-' }}</td>
                    <td>{{ $h['adab']       ?? '-' }}</td>
                    <td>{{ $h['kelancaran'] ?? '-' }}</td>
                    <td>{{ $h['tajwid']     ?? '-' }}</td>
                    <td>{{ $h['makhroj']    ?? '-' }}</td>
                    <td>
                        <div class="vi-bar-wrap">
                            <span class="nilai-vi">{{ number_format($h['nilai'], 4) }}</span>
                            <div class="vi-bar">
                                <div class="vi-fill" style="width:{{ number_format($persen, 1) }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge {{ $badgeClass }}">{{ $ket }}</span></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" class="label-col">Nilai V<sub>i</sub> Tertinggi (Terbaik)</td>
                    <td>{{ number_format($maxVi, 4) }}</td>
                    <td>{{ $total }} siswa</td>
                </tr>
            </tfoot>
        </table>

        {{-- CATATAN --}}
        <div style="font-size:10.5px; color:#777; margin: 4px 0 20px; line-height:1.6; padding: 10px 14px; background:#fffbf0; border-left:3px solid #e6ac00; border-radius:0 4px 4px 0;">
            <strong style="color:#7a5c00;">Catatan:</strong>
            Peringkat ditentukan berdasarkan nilai preferensi <em>V<sub>i</sub></em> tertinggi.
            Semakin tinggi <em>V<sub>i</sub></em>, semakin baik posisi alternatif dalam pengambilan keputusan.
            Seluruh kriteria bersifat <em>benefit</em> (nilai lebih tinggi = lebih baik).
        </div>


        {{-- TANDA TANGAN --}}
        <div class="ttd-wrapper">
            <div class="ttd-block">
                <div class="ttd-kota">Bogor, {{ date('d F Y') }}</div>
                <div class="ttd-jabatan">Kepala Sekolah</div>
                <div class="ttd-nama">Siti Mudzhalifah, M.Pd</div>
                <div class="ttd-nip">NIP. 19780101 200501 2 001</div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="doc-footer">
            <span>SMP Al-Husna Pabuaran &mdash; Dokumen Resmi &bull; Sistem Pendukung Keputusan</span>
            <span>Dicetak: {{ date('d/m/Y H:i') }} WIB</span>
        </div>

    </div>{{-- /.paper --}}

    {{-- ===== SCRIPT PDF ===== --}}
    <script>
        async function downloadPDF() {
            const btn     = document.getElementById('btnPdf');
            const paper   = document.getElementById('suratResmi');
            const origTxt = btn.innerHTML;

            btn.textContent = 'Memproses...';
            btn.disabled    = true;

            try {
                const canvas = await html2canvas(paper, {
                    scale          : 2,
                    useCORS        : true,
                    backgroundColor: '#ffffff',
                    logging        : false
                });

                const { jsPDF } = window.jspdf;
                const pdf       = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                const pdfW      = pdf.internal.pageSize.getWidth();
                const pdfH      = (canvas.height * pdfW) / canvas.width;
                const pageH     = pdf.internal.pageSize.getHeight();

                if (pdfH <= pageH) {
                    pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, pdfW, pdfH);
                } else {
                    let pos = 0, rem = pdfH;
                    while (rem > 0) {
                        pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, -pos, pdfW, pdfH);
                        rem -= pageH; pos += pageH;
                        if (rem > 0) pdf.addPage();
                    }
                }

                const d = new Date();
                pdf.save('Laporan-SAW-' + d.getFullYear() + String(d.getMonth()+1).padStart(2,'0') + '.pdf');

            } catch(err) {
                console.error(err);
                alert('Gagal membuat PDF.\nSilakan gunakan tombol Cetak → simpan sebagai PDF.');
            }

            btn.innerHTML = origTxt;
            btn.disabled  = false;
        }
    </script>

</body>
</html>