<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Ujian Tahfidz - SMP Al-Husna Pabuaran</title>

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

        .kop-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
        }

        /* ===== ACTION BAR ===== */
        .action-bar {
            max-width: 960px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .action-bar-right { display: flex; gap: 10px; }

        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 20px; border-radius: 5px;
            font-family: 'Source Sans 3', Arial, sans-serif;
            font-size: 13px; font-weight: 500;
            cursor: pointer; border: none;
            transition: opacity .15s, transform .1s;
            text-decoration: none; letter-spacing: .2px;
        }
        .btn:hover  { opacity: .85; }
        .btn:active { transform: scale(.97); }
        .btn-back  { background: #fff; color: #1b3d6e; border: 1.5px solid #1b3d6e; }
        .btn-print { background: #1b3d6e; color: #fff; }
        .btn-pdf   { background: #a52828; color: #fff; }
        .btn-pdf:disabled { opacity: .55; cursor: not-allowed; }

        /* ===== KERTAS ===== */
        .paper {
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            padding: 48px 56px 56px;
            box-shadow: 0 6px 40px rgba(0,0,0,.18);
        }

        /* ===== KOP ===== */
        .kop {
            display: grid;
            grid-template-columns: 80px 1fr;
            gap: 18px; align-items: center; padding-bottom: 12px;
        }
        .kop-logo-placeholder {
            width: 74px; height: 74px; border-radius: 50%;
            background: #1b3d6e;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-family: 'Libre Baskerville', serif;
            font-size: 21px; font-weight: 700; flex-shrink: 0;
        }
        .kop-text      { text-align: center; }
        .kop-yayasan   { font-size: 10.5px; text-transform: uppercase; letter-spacing: 2.5px; color: #666; margin-bottom: 3px; }
        .kop-sekolah   { font-family: 'Libre Baskerville', serif; font-size: 21px; font-weight: 700; color: #1b3d6e; line-height: 1.15; }
        .kop-alamat    { font-size: 11px; color: #777; margin-top: 4px; }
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
            color: #1b3d6e; text-decoration: underline; text-underline-offset: 4px;
        }

        /* ===== BODY SURAT ===== */
        .salam-pembuka { font-size: 13px; margin-bottom: 12px; }
        .surat-body { font-size: 12.5px; line-height: 1.8; color: #2a2a2a; text-align: justify; margin-bottom: 16px; }
        .surat-body p { margin-bottom: 8px; }

        /* ===== STATS ===== */
        .stats-row {
            display: grid; grid-template-columns: repeat(5, 1fr);
            gap: 10px; margin: 16px 0 20px;
        }
        .stat-card {
            background: #f0f4fb; border: 1px solid #d4dff0;
            border-radius: 5px; padding: 10px 14px; text-align: center;
        }
        .stat-label { font-size: 10.5px; text-transform: uppercase; letter-spacing: 1px; color: #7a7a7a; margin-bottom: 4px; }
        .stat-value { font-size: 20px; font-weight: 600; color: #1b3d6e; line-height: 1; }
        .stat-sub   { font-size: 10px; color: #999; margin-top: 3px; }

        /* ===== FILTER TABS ===== */
        .filter-tabs {
            display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap;
        }
        .filter-tab {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 14px; border-radius: 20px;
            font-size: 11.5px; font-weight: 600; cursor: pointer;
            border: 1.5px solid transparent; transition: all .18s;
            font-family: 'Source Sans 3', Arial, sans-serif;
        }
        .filter-tab.all     { background: #1b3d6e; color: #fff; border-color: #1b3d6e; }
        .filter-tab.surat   { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .filter-tab.doa     { background: #fffbeb; color: #92400e; border-color: #fde68a; }
        .filter-tab:hover:not(.all) { opacity: .8; }
        .filter-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
        .filter-dot.surat { background: #3b82f6; }
        .filter-dot.doa   { background: #f59e0b; }

        /* ===== TABEL ===== */
        .tabel-ujian { width: 100%; border-collapse: collapse; font-size: 11.5px; margin: 8px 0 14px; }

        .tabel-ujian thead tr { background: #1b3d6e; color: #fff; }
        .tabel-ujian thead th {
            padding: 9px 8px; font-weight: 600; font-size: 10.5px;
            text-transform: uppercase; letter-spacing: .5px;
            text-align: center; border-right: 1px solid rgba(255,255,255,.15);
        }
        .tabel-ujian thead th:nth-child(2) { text-align: left; }
        .tabel-ujian thead th:last-child    { border-right: none; }

        .tabel-ujian tbody tr:nth-child(even) { background: #f2f6fc; }
        .tabel-ujian tbody tr:hover           { background: #e6edf8; }
        .tabel-ujian tbody tr[data-jenis="doa"]:nth-child(even) { background: #fffdf0; }
        .tabel-ujian tbody tr[data-jenis="doa"]:hover           { background: #fef9e0; }

        .tabel-ujian td {
            padding: 8px; border-bottom: .5px solid #dce3ef;
            text-align: center; color: #2a2a2a;
        }
        .tabel-ujian td.nama-col { text-align: left; padding-left: 10px; font-weight: 500; }
        .tabel-ujian td.no-col   { color: #999; font-size: 11px; }

        .nilai-rata { font-weight: 700; font-size: 12px; color: #1b3d6e; }

        /* ===== BADGE JENIS BARU ===== */
        .badge-jenis {
            display: inline-flex; align-items: center; gap: 5px;
            border-radius: 20px; padding: 3px 10px;
            font-size: 10.5px; font-weight: 700;
            white-space: nowrap;
        }
        .badge-jenis-surat {
            background: #eff6ff; color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .badge-jenis-doa {
            background: #fffbeb; color: #92400e;
            border: 1px solid #fde68a;
        }
        .badge-jenis-dot {
            width: 6px; height: 6px; border-radius: 50%; display: inline-block; flex-shrink: 0;
        }
        .badge-jenis-surat .badge-jenis-dot { background: #3b82f6; }
        .badge-jenis-doa   .badge-jenis-dot { background: #f59e0b; }

        /* ===== BADGE KETERANGAN ===== */
        .badge { display: inline-block; border-radius: 20px; padding: 2px 10px; font-size: 10.5px; font-weight: 600; }
        .badge-sb { background: #d4edda; color: #1a6631; }
        .badge-b  { background: #d1ecf1; color: #0c5460; }
        .badge-c  { background: #fff3cd; color: #856404; }
        .badge-k  { background: #f8d7da; color: #842029; }

        /* ===== TFOOT ===== */
        .tabel-ujian tfoot td {
            padding: 8px; font-size: 11.5px; font-weight: 600;
            color: #1b3d6e; border-top: 2px solid #1b3d6e;
            background: #eef2fa; text-align: center;
        }
        .tabel-ujian tfoot td.label-col { text-align: right; padding-right: 12px; }

        /* ===== HIDDEN ROW ===== */
        .row-hidden { display: none !important; }

        /* ===== CATATAN JENIS ===== */
        .jenis-note {
            background: #f8faff; border: 1px solid #dce8f8;
            border-left: 4px solid #1b3d6e;
            border-radius: 0 5px 5px 0;
            padding: 10px 14px; margin-bottom: 14px;
            font-size: 11.5px; color: #444; line-height: 1.7;
        }
        .jenis-note strong { color: #1b3d6e; }

        /* ===== PENUTUP ===== */
        .surat-penutup { font-size: 12.5px; line-height: 1.8; color: #2a2a2a; margin-bottom: 8px; }
        .salam-penutup { font-size: 12.5px; margin-bottom: 36px; }

        /* ===== TTD ===== */
        .ttd-wrapper { display: flex; justify-content: flex-end; }
        .ttd-block   { text-align: center; min-width: 200px; }
        .ttd-kota    { font-size: 12.5px; color: #333; margin-bottom: 4px; }
        .ttd-jabatan { font-size: 12.5px; color: #333; margin-bottom: 72px; }
        .ttd-nama    { font-size: 13px; font-weight: 700; color: #1b3d6e; border-top: 1.5px solid #1b3d6e; padding-top: 5px; }
        .ttd-nip     { font-size: 11px; color: #777; margin-top: 2px; }

        /* ===== FOOTER ===== */
        .doc-footer {
            margin-top: 32px; padding-top: 10px;
            border-top: .5px solid #ccc;
            display: flex; justify-content: space-between;
            font-size: 10px; color: #aaa; font-style: italic;
        }

        @media print {
            body        { background: white; padding: 0; }
            .action-bar { display: none !important; }
            .filter-tabs { display: none !important; }
            .paper      { box-shadow: none; max-width: 100%; padding: 16mm 20mm; }
            .row-hidden { display: table-row !important; }
            @page       { size: A4 landscape; margin: 0; }
        }
    </style>
</head>
<body>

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

    <div class="paper" id="suratResmi">

        {{-- KOP --}}
        <div class="kop">
            
            
                {{-- Pakai placeholder jika logo belum ada --}}
        @if(file_exists(public_path('images/ALHUSNA.png.png')))
            <img src="{{ asset('images/ALHUSNA.png.png') }}" class="kop-logo" alt="Logo Al-Husna">
        @else
    
        @endif
            <div class="kop-text">
                <div class="kop-yayasan">Yayasan Yaser Arsyil Arafaat</div>
                <div class="kop-sekolah">SMP AL-HUSNA PABUARAN</div>
                <div class="kop-alamat">Jl. Pendidikan No.1 Bogor &bull; Telp. (0251) 000-0000 &bull; Email: info@alhusna.sch.id</div>
            </div>
        </div>
        <div class="kop-line"></div>
        <div class="kop-line-thin"></div>

        {{-- META SURAT --}}
        <div class="surat-meta">
            <table>
                <tr>
                    <td>Nomor</td><td>:</td>
                    <td>{{ date('Y') }}/LDU/SMP-AH/{{ date('m') }}</td>
                </tr>
                <tr>
                    <td>Lampiran</td><td>:</td>
                    <td>1 (satu) berkas</td>
                </tr>
                <tr>
                    <td>Perihal</td><td>:</td>
                    <td><strong>Laporan Hasil Ujian Tahfidz Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</strong></td>
                </tr>
            </table>
        </div>

        {{-- JUDUL --}}
        <div class="doc-title-wrap">
            <span class="doc-title">Laporan Data Ujian Tahfidz</span>
        </div>

        <div class="salam-pembuka">Assalamu'alaikum Warahmatullahi Wabarakatuh,</div>

        <div class="surat-body">
            <p>
                Yang bertanda tangan di bawah ini, Kepala SMP Al-Husna Pabuaran, menyampaikan laporan
                hasil ujian Tahfidz yang mencakup dua jenis hafalan: <strong>Hafalan Surat Al-Qur'an</strong>
                dan <strong>Hafalan Doa Harian</strong>, yang dilaksanakan pada tahun ajaran
                <strong>{{ date('Y') }}/{{ date('Y') + 1 }}</strong>.
            </p>
            <p>
                Penilaian mencakup lima aspek: <strong>Naghom</strong>, <strong>Adab</strong>,
                <strong>Kelancaran</strong>, <strong>Tajwid</strong>, dan <strong>Makhroj</strong>.
                Adapun rekapitulasi hasil ujian adalah sebagai berikut:
            </p>
        </div>

        {{-- ===== STATISTIK ===== --}}
        @php
            $totalSiswa  = count($hafalan);
            $totalSB = 0; $totalB = 0; $totalC = 0; $totalK = 0;
            $sumRata = 0;
            $totalSurat = 0; $totalDoa = 0;

            foreach($hafalan as $h) {
                $r = ($h->naghom + $h->adab + $h->kelancaran + $h->tajwid + $h->makhroj) / 5;
                $sumRata += $r;
                if($r >= 85)      $totalSB++;
                elseif($r >= 70)  $totalB++;
                elseif($r >= 60)  $totalC++;
                else              $totalK++;

                if(isset($h->jenis) && $h->jenis === 'doa') $totalDoa++;
                else $totalSurat++;
            }

            $rataKelas = $totalSiswa > 0 ? $sumRata / $totalSiswa : 0;
        @endphp

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Data</div>
                <div class="stat-value">{{ $totalSiswa }}</div>
                <div class="stat-sub">peserta ujian</div>
            </div>
            <div class="stat-card" style="border-color:#bfdbfe;">
                <div class="stat-label" style="color:#1d4ed8;">Hafalan Surat</div>
                <div class="stat-value" style="color:#1d4ed8;">{{ $totalSurat }}</div>
                <div class="stat-sub">ujian tahfidz</div>
            </div>
            <div class="stat-card" style="border-color:#fde68a;">
                <div class="stat-label" style="color:#92400e;">Hafalan Doa</div>
                <div class="stat-value" style="color:#92400e;">{{ $totalDoa }}</div>
                <div class="stat-sub">doa harian</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Rata-rata Kelas</div>
                <div class="stat-value">{{ number_format($rataKelas, 1) }}</div>
                <div class="stat-sub">nilai keseluruhan</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Sangat Baik</div>
                <div class="stat-value" style="color:#1a6631;">{{ $totalSB }}</div>
                <div class="stat-sub">≥ 85</div>
            </div>
        </div>

        

        {{-- FILTER TABS (hanya muncul di layar, tidak di print) --}}
        <div class="filter-tabs no-print">
            <button class="filter-tab all" onclick="filterJenis('all', this)">
                Semua ({{ $totalSiswa }})
            </button>
            <button class="filter-tab surat" onclick="filterJenis('surat', this)">
                <span class="filter-dot surat"></span>Hafalan Surat ({{ $totalSurat }})
            </button>
            <button class="filter-tab doa" onclick="filterJenis('doa', this)">
                <span class="filter-dot doa"></span>Hafalan Doa ({{ $totalDoa }})
            </button>
        </div>

        {{-- TABEL --}}
        <table class="tabel-ujian" id="tabelUtama">
            <thead>
                <tr>
                    <th style="width:34px;">No</th>
                    <th style="text-align:left; width:150px;">Nama Siswa</th>
                    <th style="width:60px;">Kelas</th>
                    {{-- ★ KOLOM BARU --}}
                    <th style="width:105px;">Jenis Hafalan</th>
                    <th style="width:110px; text-align:left;">Detail Hafalan</th>
                    <th style="width:58px;">Naghom</th>
                    <th style="width:50px;">Adab</th>
                    <th style="width:68px;">Kelancaran</th>
                    <th style="width:55px;">Tajwid</th>
                    <th style="width:58px;">Makhroj</th>
                    <th style="width:66px;">Rata-rata</th>
                    <th style="width:88px;">Keterangan</th>
                </tr>
            </thead>
            <tbody id="tabelBody">
                @foreach($hafalan as $i => $h)
                @php
                    $rata = ($h->naghom + $h->adab + $h->kelancaran + $h->tajwid + $h->makhroj) / 5;

                    if($rata >= 85)      { $ket = 'Sangat Baik'; $badgeClass = 'badge-sb'; }
                    elseif($rata >= 70)  { $ket = 'Baik';        $badgeClass = 'badge-b';  }
                    elseif($rata >= 60)  { $ket = 'Cukup';       $badgeClass = 'badge-c';  }
                    else                 { $ket = 'Kurang';       $badgeClass = 'badge-k';  }

                    // Tentukan jenis hafalan
                    $jenis       = $h->jenis ?? 'surat'; // default 'surat' jika field tidak ada
                    $isSurat     = ($jenis !== 'doa');
                    $jenisBadge  = $isSurat ? 'badge-jenis-surat' : 'badge-jenis-doa';
                    $jenisLabel  = $isSurat ? 'Hafalan Surat' : 'Hafalan Doa';

                    // Detail: nama surat + ayat, atau nama doa
                    if ($isSurat) {
                        $detail = ($h->surat ?? '–');
                        if (!empty($h->ayat_dari) && !empty($h->ayat_sampai)) {
                            $detail .= ' (' . $h->ayat_dari . '–' . $h->ayat_sampai . ')';
                        }
                    } else {
                        $detail = $h->teks_doa ?? ($h->surat ?? '–');
                    }
                @endphp
                <tr data-jenis="{{ $jenis }}">
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td class="nama-col">{{ optional($h->siswa)->nama ?? '-' }}</td>
                    <td>{{ optional($h->siswa)->kelas ?? '-' }}</td>
                    {{-- ★ SEL JENIS HAFALAN --}}
                    <td>
                        <span class="badge-jenis {{ $jenisBadge }}">
                            <span class="badge-jenis-dot"></span>
                            {{ $jenisLabel }}
                        </span>
                    </td>
                    {{-- ★ SEL DETAIL HAFALAN --}}
                    <td style="text-align:left; font-size:11px; color:#444; padding-left:8px;">
                        {{ $detail }}
                    </td>
                    <td>{{ $h->naghom }}</td>
                    <td>{{ $h->adab }}</td>
                    <td>{{ $h->kelancaran }}</td>
                    <td>{{ $h->tajwid }}</td>
                    <td>{{ $h->makhroj }}</td>
                    <td><span class="nilai-rata">{{ number_format($rata, 1) }}</span></td>
                    <td><span class="badge {{ $badgeClass }}">{{ $ket }}</span></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="10" class="label-col">Rata-rata Kelas</td>
                    <td>{{ number_format($rataKelas, 1) }}</td>
                    <td>{{ $totalSiswa }} data</td>
                </tr>
            </tfoot>
        </table>

        {{-- LEGENDA --}}
        <div style="font-size:10.5px; color:#777; margin-bottom:20px; display:flex; gap:14px; flex-wrap:wrap; align-items:center;">
            <strong style="color:#444;">Nilai:</strong>
            <span><span class="badge badge-sb">Sangat Baik</span> ≥ 85</span>
            <span><span class="badge badge-b">Baik</span> 70–84</span>
            <span><span class="badge badge-c">Cukup</span> 60–69</span>
            <span><span class="badge badge-k">Kurang</span> &lt; 60</span>
        </div>

        

        <div class="ttd-wrapper">
            <div class="ttd-block">
                <div class="ttd-kota">Bogor, {{ date('d F Y') }}</div>
                <div class="ttd-jabatan">Kepala Sekolah</div>
                <div class="ttd-nama">Siti Mudzhalifah, M.Pd</div>
                <div class="ttd-nip">NIP. 19780101 200501 2 001</div>
            </div>
        </div>

        <div class="doc-footer">
            <span>SMP Al-Husna Pabuaran &mdash; Dokumen Resmi</span>
            <span>Dicetak: {{ date('d/m/Y H:i') }} WIB</span>
        </div>
    </div>

    <script>
        // ===== FILTER JENIS =====
        function filterJenis(jenis, btn) {
            // update tombol aktif
            document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('all'));
            btn.classList.add('all');

            const rows = document.querySelectorAll('#tabelBody tr[data-jenis]');
            rows.forEach(row => {
                if (jenis === 'all' || row.dataset.jenis === jenis) {
                    row.classList.remove('row-hidden');
                } else {
                    row.classList.add('row-hidden');
                }
            });

            // update nomor urut
            let no = 1;
            rows.forEach(row => {
                if (!row.classList.contains('row-hidden')) {
                    row.querySelector('.no-col').textContent = no++;
                }
            });
        }

        // ===== PDF =====
        async function downloadPDF() {
            const btn     = document.getElementById('btnPdf');
            const paper   = document.getElementById('suratResmi');
            const origTxt = btn.innerHTML;

            btn.textContent = 'Memproses...';
            btn.disabled    = true;

            // tampilkan semua baris sebelum render
            document.querySelectorAll('#tabelBody tr').forEach(r => r.classList.remove('row-hidden'));

            try {
                const canvas = await html2canvas(paper, {
                    scale: 2, useCORS: true, backgroundColor: '#ffffff', logging: false
                });

                const { jsPDF } = window.jspdf;
                const pdf  = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                const pdfW = pdf.internal.pageSize.getWidth();
                const pdfH = (canvas.height * pdfW) / canvas.width;
                const pgH  = pdf.internal.pageSize.getHeight();

                if (pdfH <= pgH) {
                    pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, pdfW, pdfH);
                } else {
                    let pos = 0, rem = pdfH;
                    while (rem > 0) {
                        pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, -pos, pdfW, pdfH);
                        rem -= pgH; pos += pgH;
                        if (rem > 0) pdf.addPage();
                    }
                }

                const d = new Date();
                pdf.save('Laporan-Ujian-Tahfidz-' + d.getFullYear() + String(d.getMonth()+1).padStart(2,'0') + '.pdf');

            } catch (err) {
                console.error(err);
                alert('Gagal membuat PDF.\nSilakan gunakan tombol Cetak → simpan sebagai PDF.');
            }

            btn.innerHTML = origTxt;
            btn.disabled  = false;
        }
    </script>
</body>
</html>