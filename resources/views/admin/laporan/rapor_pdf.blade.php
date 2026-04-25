<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapor Penilaian Tahfidz - {{ $siswa->nama ?? 'Siswa' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Source Sans 3', Arial, sans-serif;
            background: #d0cdc6;
            padding: 28px 20px;
            color: #1a1a1a;
        }

        /* ===== ACTION BAR ===== */
        .action-bar {
            max-width: 760px;
            margin: 0 auto 18px;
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

        /* ===== KERTAS A4 ===== */
        .paper {
            max-width: 760px;
            margin: 0 auto;
            background: #fff;
            padding: 0;
            box-shadow: 0 6px 40px rgba(0,0,0,.18);
            /* Simulasi proporsi A4 */
            min-height: 1050px;
            display: flex;
            flex-direction: column;
        }

        /* ===== KOP SURAT ===== */
        .kop {
            display: grid;
            grid-template-columns: 85px 1fr 85px;
            gap: 8px;
            align-items: center;
            padding: 10px 20px 8px;
            border-bottom: 3px double #1b3d6e;
        }
        .kop-logo {
            width: 75px; height: 75px;
            object-fit: contain;
        }
        .kop-logo-placeholder {
            width: 75px; height: 75px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #ccc;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .kop-logo-placeholder img { width: 100%; height: 100%; object-fit: contain; }
        /* Jika logo tidak ada, tampilkan initial */
        .kop-logo-fallback {
            width: 75px; height: 75px;
            border-radius: 50%;
            background: #1b3d6e;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-family: 'Libre Baskerville', serif;
            font-size: 18px; font-weight: 700;
        }
        .kop-logo2 {
            width: 75px; height: 75px;
            justify-self: end;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #ccc;
            display: flex; align-items: center; justify-content: center;
            background: #fff;
        }
        .kop-logo2 img { width: 100%; height: 100%; object-fit: contain; }
        .kop-logo2-fallback {
            width: 75px; height: 75px;
            justify-self: end;
            border-radius: 50%;
            background: #8b6914;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 11px; font-weight: 700;
            text-align: center; line-height: 1.3;
        }

        .kop-text { text-align: center; }
        .kop-nama-yayasan {
            font-size: 10px; font-weight: 600;
            color: #333; text-transform: uppercase;
            letter-spacing: .5px; margin-bottom: 1px;
        }
        .kop-nama-sekolah {
            font-family: 'Libre Baskerville', serif;
            font-size: 17px; font-weight: 700;
            color: #1b3d6e; line-height: 1.1; margin-bottom: 2px;
        }
        .kop-jurusan { font-size: 10px; color: #333; margin-bottom: 2px; }
        .kop-alamat  { font-size: 9.5px; color: #555; line-height: 1.5; }

        /* ===== JUDUL RAPOR ===== */
        .rapor-title {
            text-align: center;
            padding: 7px 20px 5px;
            background: #fff;
            border-bottom: 1px solid #bbb;
        }
        .rapor-title h2 {
            font-family: 'Libre Baskerville', serif;
            font-size: 13px; font-weight: 700;
            color: #1a1a1a;
            text-decoration: underline;
            text-underline-offset: 3px;
            letter-spacing: 1px;
        }

        /* ===== IDENTITAS SISWA ===== */
        .identitas {
            padding: 7px 20px;
            border-bottom: 1px solid #ccc;
        }
        .identitas-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 30px;
        }
        .identitas-row {
            display: flex;
            align-items: baseline;
            font-size: 11px;
            padding: 2px 0;
        }
        .identitas-label {
            width: 95px; color: #333; flex-shrink: 0;
            font-size: 10.5px;
        }
        .identitas-sep { margin: 0 5px; color: #888; }
        .identitas-value { font-weight: 600; color: #1a1a1a; font-size: 11px; }
        .identitas-value.highlight {
            background: #1b3d6e; color: #fff;
            padding: 1px 8px; border-radius: 3px; font-size: 10.5px;
        }

        /* ===== PENCAPAIAN HAFALAN ===== */
        .pencapaian-bar {
            padding: 5px 20px;
            font-size: 11px; color: #333;
            border-bottom: 1px solid #ddd;
        }
        .pencapaian-bar strong { color: #1b3d6e; }

        /* ===== SECTION HEADER ===== */
        .section-header {
            background: #1b3d6e; color: #fff;
            font-size: 11px; font-weight: 700;
            padding: 5px 20px;
            letter-spacing: .3px;
        }

        /* ===== SUB-SECTION HEADER ===== */
        .sub-section-header {
            background: #dce7f8;
            font-size: 10.5px; font-weight: 700;
            color: #1b3d6e;
            padding: 4px 10px 4px 20px;
            border-bottom: .5px solid #d0daf0;
            border-top: .5px solid #d0daf0;
            letter-spacing: .2px;
        }

        /* ===== TABEL PENILAIAN ===== */
        .tabel-rapor {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }
        .tabel-rapor thead th {
            background: #2a4f82; color: #fff;
            padding: 5px 8px;
            font-weight: 600; font-size: 10px;
            text-transform: uppercase; letter-spacing: .3px;
            text-align: center;
            border-right: 1px solid rgba(255,255,255,.15);
        }
        .tabel-rapor thead th.th-left { text-align: left; }
        .tabel-rapor thead th:last-child { border-right: none; }

        .tabel-rapor tbody td {
            padding: 5px 8px;
            border-bottom: .5px solid #e4eaf5;
            vertical-align: middle; color: #2a2a2a;
        }
        .tabel-rapor tbody tr:nth-child(even) { background: #f5f8fd; }

        .tabel-rapor tbody td.no-col       { text-align: center; width: 28px; color: #888; font-size: 10px; }
        .tabel-rapor tbody td.nilai-col    { text-align: center; width: 70px; }
        .tabel-rapor tbody td.ket-col      { text-align: center; width: 120px; }
        .tabel-rapor tbody td.predikat-col { text-align: center; width: 65px; font-weight: 700; font-size: 12px; }

        /* Predikat warna */
        .pred-a { color: #1a6631; }
        .pred-b { color: #1b3d6e; }
        .pred-c { color: #92400e; }
        .pred-d { color: #a52828; }

        /* Keterangan badge */
        .ket-badge {
            display: inline-block;
            padding: 1px 8px; border-radius: 20px;
            font-size: 9.5px; font-weight: 700;
        }
        .ket-sangat-baik  { background: #d4edda; color: #1a6631; }
        .ket-baik-sekali  { background: #cce5ff; color: #004085; }
        .ket-baik         { background: #d1ecf1; color: #0c5460; }
        .ket-cukup        { background: #fff3cd; color: #856404; }
        .ket-kurang       { background: #f8d7da; color: #842029; }
        .ket-tuntas       { background: #d4edda; color: #1a6631; }
        .ket-tidak-tuntas { background: #f8d7da; color: #842029; }

        /* ===== NILAI BADGE ===== */
        .nilai-badge {
            display: inline-flex;
            align-items: center; justify-content: center;
            min-width: 44px; height: 28px;
            border-radius: 5px;
            font-size: 13px; font-weight: 700;
            font-family: 'Courier New', monospace;
            color: #fff;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
        .nb-hijau  { background: #1a6631; }
        .nb-biru   { background: #1b3d6e; }
        .nb-coklat { background: #92400e; }
        .nb-merah  { background: #a52828; }
        .nb-abu    { background: #6c757d; }

        /* ===== RATA-RATA BOX ===== */
        .rata-box {
            padding: 6px 16px;
            background: #eef2fa;
            border-top: 2px solid #1b3d6e;
            border-bottom: 1px solid #d0daf0;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 11px;
        }
        .rata-label { font-weight: 700; color: #1b3d6e; font-size: 11.5px; }
        .rata-nilai-wrap { display: flex; align-items: center; gap: 10px; }
        .rata-value-box {
            background: #1b3d6e; color: #fff;
            font-size: 15px; font-weight: 700;
            font-family: 'Courier New', monospace;
            padding: 3px 16px; border-radius: 5px;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
        .rata-sub { font-size: 10px; color: #777; }

        /* ===== DESKRIPSI (Fiqih / Sholat) ===== */
        .deskripsi-row {
            padding: 6px 20px;
            display: flex; align-items: baseline; gap: 8px;
            border-bottom: .5px solid #e4eaf5;
            font-size: 11px; background: #fafcff;
        }
        .deskripsi-label {
            font-weight: 600; color: #555; white-space: nowrap;
            font-size: 10.5px; min-width: 160px;
        }
        .deskripsi-sep   { color: #aaa; }
        .deskripsi-value { color: #1a1a1a; line-height: 1.5; }

        /* ===== TANDA TANGAN ===== */
        .ttd-section {
            padding: 10px 24px 14px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: auto;
        }
        .ttd-block { text-align: center; }
        .ttd-label { font-size: 10.5px; color: #333; margin-bottom: 2px; }
        .ttd-space { height: 52px; }
        .ttd-nama {
            font-size: 11px; font-weight: 700; color: #1b3d6e;
            border-top: 1.5px solid #1b3d6e; padding-top: 4px;
            display: inline-block; min-width: 150px;
        }
        .ttd-nip { font-size: 9.5px; color: #777; margin-top: 2px; }

        /* ===== FOOTER ===== */
        .rapor-footer {
            background: #1b3d6e; color: rgba(255,255,255,.75);
            font-size: 9px; padding: 5px 20px;
            display: flex; justify-content: space-between;
        }

        /* ===== SPACER ===== */
        .flex-spacer { flex: 1; }

        /* ===== PRINT ===== */
        @media print {
            body        { background: white; padding: 0; }
            .action-bar { display: none !important; }
            .paper      { box-shadow: none; max-width: 100%; min-height: auto; }
            @page       { size: A4; margin: 8mm; }
        }
    </style>
</head>
<body>

@php
/**
 * HELPER: Ambil field dari item (array ATAU object)
 */
function nilaiGet($item, string $key, string $key2 = '', $default = null)
{
    if (is_array($item)) {
        if (array_key_exists($key, $item))  return $item[$key];
        if ($key2 && array_key_exists($key2, $item)) return $item[$key2];
        return $default;
    }
    if (isset($item->{$key}))  return $item->{$key};
    if ($key2 && isset($item->{$key2})) return $item->{$key2};
    return $default;
}

/**
 * HELPER: Tentukan badge warna, keterangan, predikat
 * $mode: 'tahfidz' | 'tuntas'
 */
function nilaiInfo($nilai, string $mode = 'tahfidz'): array
{
    $n = (float) $nilai;

    if ($mode === 'tahfidz') {
        if ($n >= 90) return ['nb-hijau',  'ket-sangat-baik', 'Sangat Baik', 'A',  'pred-a'];
        if ($n >= 80) return ['nb-hijau',  'ket-baik-sekali', 'Baik Sekali', 'A-', 'pred-a'];
        if ($n >= 70) return ['nb-biru',   'ket-baik',        'Baik',        'B',  'pred-b'];
        if ($n >= 60) return ['nb-coklat', 'ket-cukup',       'Cukup',       'C',  'pred-c'];
        return             ['nb-merah',  'ket-kurang',      'Kurang',      'D',  'pred-d'];
    }

    // mode = tuntas (Tajwid / Naghom)
    $tuntas    = $n >= 75;
    $ketLabel  = $tuntas ? 'Tuntas' : 'Tidak Tuntas';
    $ketClass  = $tuntas ? 'ket-tuntas' : 'ket-tidak-tuntas';
    if ($n >= 90) return ['nb-hijau',  $ketClass, $ketLabel, 'A',  'pred-a'];
    if ($n >= 80) return ['nb-hijau',  $ketClass, $ketLabel, 'B+', 'pred-b'];
    if ($n >= 70) return ['nb-biru',   $ketClass, $ketLabel, 'B',  'pred-b'];
    return             ['nb-merah',  $ketClass, $ketLabel, 'C',  'pred-c'];
}

function hasData($var): bool
{
    if (is_null($var)) return false;
    if (is_array($var)) return count($var) > 0;
    if ($var instanceof \Illuminate\Support\Collection) return $var->isNotEmpty();
    if ($var instanceof \Countable) return count($var) > 0;
    return false;
}
@endphp

    {{-- ===== ACTION BAR ===== --}}
    <div class="action-bar">
        <a href="javascript:history.back()" class="btn btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali
        </a>
        <div class="action-bar-right">
            <button class="btn btn-print" onclick="window.print()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak
            </button>
            <button class="btn btn-pdf" id="btnPdf" onclick="downloadPDF()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="12" y1="18" x2="12" y2="12"/>
                    <line x1="9"  y1="15" x2="15" y2="15"/>
                </svg>
                Unduh PDF
            </button>
        </div>
    </div>

    {{-- ===== KERTAS RAPOR ===== --}}
    <div class="paper" id="raporResmi">

        {{-- ══ KOP ══ --}}
        <div class="kop">
            {{-- Logo kiri --}}
            @if(file_exists(public_path('images/ALHUSNA.png')))
                <img src="{{ asset('images/ALHUSNA.png') }}" class="kop-logo" alt="Logo Al-Husna">
            @else
                <div class="kop-logo-fallback">AH</div>
            @endif

            <div class="kop-text">
                <div class="kop-nama-yayasan">Yayasan Pendidikan Yasser Arsyil Arafat</div>
                <div class="kop-nama-sekolah">SMK AL-HUSNA PABUARAN</div>
                <div class="kop-jurusan">Kompetensi Keahlian: Teknik Komputer dan Jaringan</div>
                <div class="kop-alamat">
                    Jl. Raya Aruk, Pabuaran, Kec. Bojonggede, Kab. Bogor 16850<br>
                    smk@alhusnapabuaran.sch.id &bull; https://www.alhusnapabuaran.sch.id
                </div>
            </div>

            {{-- Logo kanan --}}
            @if(file_exists(public_path('images/logo2.png')))
                <div class="kop-logo2"><img src="{{ asset('images/logo2.png') }}" alt="Logo 2"></div>
            @else
                <div class="kop-logo2-fallback">SMK<br>AL-HUSNA</div>
            @endif
        </div>

        {{-- ══ JUDUL ══ --}}
        <div class="rapor-title">
            <h2>Rapor Penilaian Tahfidz</h2>
        </div>

        {{-- ══ IDENTITAS SISWA ══ --}}
        <div class="identitas">
            <div class="identitas-grid">
                {{-- Kolom kiri --}}
                <div>
                    <div class="identitas-row">
                        <span class="identitas-label">Nama Siswa</span>
                        <span class="identitas-sep">:</span>
                        <span class="identitas-value highlight">
                            {{ strtoupper($siswa->nama ?? '-') }}
                        </span>
                    </div>
                    <div class="identitas-row">
                        <span class="identitas-label">Kelas</span>
                        <span class="identitas-sep">:</span>
                        <span class="identitas-value">
                            @php $kelasVal = $siswa->kelas ?? null; @endphp
                            @if(is_object($kelasVal))
                                {{ $kelasVal->nama_kelas ?? $kelasVal->nama ?? '-' }}
                            @else
                                {{ $kelasVal ?? '-' }}
                            @endif
                        </span>
                    </div>
                    <div class="identitas-row">
                        <span class="identitas-label">NIS</span>
                        <span class="identitas-sep">:</span>
                        <span class="identitas-value">{{ $siswa->nis ?? '-' }}</span>
                    </div>
                </div>
                {{-- Kolom kanan --}}
                <div>
                    <div class="identitas-row">
                        <span class="identitas-label">Semester</span>
                        <span class="identitas-sep">:</span>
                        <span class="identitas-value">{{ $semester ?? 'Ganjil' }}</span>
                    </div>
                    <div class="identitas-row">
                        <span class="identitas-label">Tahun Ajaran</span>
                        <span class="identitas-sep">:</span>
                        <span class="identitas-value">{{ $tahunAjaran ?? date('Y') . '/' . (date('Y') + 1) }}</span>
                    </div>
                    <div class="identitas-row">
                        <span class="identitas-label">Wali Kelas</span>
                        <span class="identitas-sep">:</span>
                        <span class="identitas-value">{{ $waliKelas ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ PENCAPAIAN HAFALAN ══ --}}
        @if(!empty($pencapaianSurat))
        <div class="pencapaian-bar">
            <strong>Pencapaian Hafalan:</strong> {{ $pencapaianSurat }}
        </div>
        @endif

        {{-- ════════════════════════════════════════════ --}}
        {{--              T A H F I D Z                  --}}
        {{-- ════════════════════════════════════════════ --}}
        @if(hasData($hafalanTahfidz ?? null))
        <div class="section-header">Tahfidz</div>
        <table class="tabel-rapor">
            <thead>
                <tr>
                    <th style="width:28px">No</th>
                    <th class="th-left">Materi Penilaian</th>
                    <th style="width:70px">Nilai</th>
                    <th style="width:120px">Keterangan</th>
                    <th style="width:65px">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hafalanTahfidz as $i => $item)
                @php
                    $nilai  = (float) nilaiGet($item, 'nilai', 'score', 0);
                    $materi = nilaiGet($item, 'materi', 'nama_materi', '-');
                    [$nbClass, $ketClass, $ketLabel, $pred, $predClass] = nilaiInfo($nilai, 'tahfidz');
                @endphp
                <tr>
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td>{{ $materi }}</td>
                    <td class="nilai-col">
                        <span class="nilai-badge {{ $nbClass }}">
                            {{ $nilai > 0 ? number_format($nilai, 0) : '-' }}
                        </span>
                    </td>
                    <td class="ket-col"><span class="ket-badge {{ $ketClass }}">{{ $ketLabel }}</span></td>
                    <td class="predikat-col {{ $predClass }}">{{ $pred }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- ════════════════════════════════════════════ --}}
        {{--               T A J W I D                   --}}
        {{-- ════════════════════════════════════════════ --}}
        @if(hasData($hafalanTajwid ?? null))
        <div class="sub-section-header">Tajwid</div>
        <table class="tabel-rapor">
            <thead>
                <tr>
                    <th style="width:28px">No</th>
                    <th class="th-left">Materi Penilaian</th>
                    <th style="width:70px">Nilai</th>
                    <th style="width:120px">Keterangan</th>
                    <th style="width:65px">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hafalanTajwid as $i => $item)
                @php
                    $nilai  = (float) nilaiGet($item, 'nilai', 'score', 0);
                    $materi = nilaiGet($item, 'materi', 'nama_materi', '-');
                    [$nbClass, $ketClass, $ketLabel, $pred, $predClass] = nilaiInfo($nilai, 'tuntas');
                @endphp
                <tr>
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td>{{ $materi }}</td>
                    <td class="nilai-col">
                        <span class="nilai-badge {{ $nbClass }}">
                            {{ $nilai > 0 ? number_format($nilai, 0) : '-' }}
                        </span>
                    </td>
                    <td class="ket-col"><span class="ket-badge {{ $ketClass }}">{{ $ketLabel }}</span></td>
                    <td class="predikat-col {{ $predClass }}">{{ $pred }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- ════════════════════════════════════════════ --}}
        {{--         N A G H O M   &   A D A B           --}}
        {{-- ════════════════════════════════════════════ --}}
        @if(hasData($hafalanNaghomAdab ?? null))
        <div class="sub-section-header">Naghom dan Adab</div>
        <table class="tabel-rapor">
            <thead>
                <tr>
                    <th style="width:28px">No</th>
                    <th class="th-left">Materi Penilaian</th>
                    <th style="width:70px">Nilai</th>
                    <th style="width:120px">Keterangan</th>
                    <th style="width:65px">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hafalanNaghomAdab as $i => $item)
                @php
                    $nilai  = (float) nilaiGet($item, 'nilai', 'score', 0);
                    $materi = nilaiGet($item, 'materi', 'nama_materi', '-');
                    [$nbClass, $ketClass, $ketLabel, $pred, $predClass] = nilaiInfo($nilai, 'tuntas');
                @endphp
                <tr>
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td>{{ $materi }}</td>
                    <td class="nilai-col">
                        <span class="nilai-badge {{ $nbClass }}">
                            {{ $nilai > 0 ? number_format($nilai, 0) : '-' }}
                        </span>
                    </td>
                    <td class="ket-col"><span class="ket-badge {{ $ketClass }}">{{ $ketLabel }}</span></td>
                    <td class="predikat-col {{ $predClass }}">{{ $pred }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- ════════════════════════════════════════════ --}}
        {{--   R A T A - R A T A  /  D E S K R I P S I  --}}
        {{-- ════════════════════════════════════════════ --}}
        @php
            /*
             * Hitung rata-rata otomatis dari semua item jika $rataRata tidak disuplai controller.
             * Kumpulkan semua nilai dari ke-3 kelompok:
             */
            if (!isset($rataRata) || $rataRata === null) {
                $allNilai = [];
                foreach (($hafalanTahfidz ?? []) as $it) {
                    $v = (float) nilaiGet($it, 'nilai', 'score', 0);
                    if ($v > 0) $allNilai[] = $v;
                }
                foreach (($hafalanTajwid ?? []) as $it) {
                    $v = (float) nilaiGet($it, 'nilai', 'score', 0);
                    if ($v > 0) $allNilai[] = $v;
                }
                foreach (($hafalanNaghomAdab ?? []) as $it) {
                    $v = (float) nilaiGet($it, 'nilai', 'score', 0);
                    if ($v > 0) $allNilai[] = $v;
                }
                $rataRataHitung = count($allNilai) > 0
                    ? array_sum($allNilai) / count($allNilai)
                    : null;
            } else {
                $rataRataHitung = (float) $rataRata;
            }
        @endphp

        @if($rataRataHitung !== null)
        <div class="rata-box">
            <span class="rata-label">Deskripsi Peserta Didik (Rata-rata)</span>
            <div class="rata-nilai-wrap">
                <span class="rata-sub">Nilai akhir keseluruhan</span>
                <span class="rata-value-box">{{ number_format($rataRataHitung, 2) }}</span>
            </div>
        </div>
        @endif

        {{-- ════════════════════════════════════════════ --}}
        {{--                F I Q I H                    --}}
        {{-- ════════════════════════════════════════════ --}}
        @if(!empty($deskrFiqih) || hasData($hafalanFiqih ?? null))
        <div class="section-header" style="background:#4a6b3a;">Fiqih</div>
        @if(!empty($deskrFiqih))
        <div class="deskripsi-row">
            <span class="deskripsi-label">Pencapaian Hafalan</span>
            <span class="deskripsi-sep">:</span>
            <span class="deskripsi-value">{{ $deskrFiqih }}</span>
        </div>
        @endif
        {{-- Jika ada tabel nilai Fiqih --}}
        @if(hasData($hafalanFiqih ?? null))
        <table class="tabel-rapor">
            <thead>
                <tr>
                    <th style="width:28px">No</th>
                    <th class="th-left">Materi Penilaian</th>
                    <th style="width:70px">Nilai</th>
                    <th style="width:120px">Keterangan</th>
                    <th style="width:65px">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hafalanFiqih as $i => $item)
                @php
                    $nilai  = (float) nilaiGet($item, 'nilai', 'score', 0);
                    $materi = nilaiGet($item, 'materi', 'nama_materi', '-');
                    [$nbClass, $ketClass, $ketLabel, $pred, $predClass] = nilaiInfo($nilai, 'tahfidz');
                @endphp
                <tr>
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td>{{ $materi }}</td>
                    <td class="nilai-col">
                        <span class="nilai-badge {{ $nbClass }}">
                            {{ $nilai > 0 ? number_format($nilai, 0) : '-' }}
                        </span>
                    </td>
                    <td class="ket-col"><span class="ket-badge {{ $ketClass }}">{{ $ketLabel }}</span></td>
                    <td class="predikat-col {{ $predClass }}">{{ $pred }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @endif

        {{-- ════════════════════════════════════════════ --}}
        {{--               S H O L A T                   --}}
        {{-- ════════════════════════════════════════════ --}}
        @if(!empty($deskrSholat) || hasData($hafalanSholat ?? null))
        <div class="section-header" style="background:#4a6b3a;">Sholat</div>
        @if(!empty($deskrSholat))
        <div class="deskripsi-row">
            <span class="deskripsi-label">Pencapaian Hafalan</span>
            <span class="deskripsi-sep">:</span>
            <span class="deskripsi-value">{{ $deskrSholat }}</span>
        </div>
        @endif
        {{-- Jika ada tabel nilai Sholat --}}
        @if(hasData($hafalanSholat ?? null))
        <table class="tabel-rapor">
            <thead>
                <tr>
                    <th style="width:28px">No</th>
                    <th class="th-left">Materi Penilaian</th>
                    <th style="width:70px">Nilai</th>
                    <th style="width:120px">Keterangan</th>
                    <th style="width:65px">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hafalanSholat as $i => $item)
                @php
                    $nilai  = (float) nilaiGet($item, 'nilai', 'score', 0);
                    $materi = nilaiGet($item, 'materi', 'nama_materi', '-');
                    [$nbClass, $ketClass, $ketLabel, $pred, $predClass] = nilaiInfo($nilai, 'tahfidz');
                @endphp
                <tr>
                    <td class="no-col">{{ $i + 1 }}</td>
                    <td>{{ $materi }}</td>
                    <td class="nilai-col">
                        <span class="nilai-badge {{ $nbClass }}">
                            {{ $nilai > 0 ? number_format($nilai, 0) : '-' }}
                        </span>
                    </td>
                    <td class="ket-col"><span class="ket-badge {{ $ketClass }}">{{ $ketLabel }}</span></td>
                    <td class="predikat-col {{ $predClass }}">{{ $pred }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @endif

        <div class="flex-spacer"></div>

        {{-- ════════════════════════════════════════════ --}}
        {{--          T A N D A   T A N G A N            --}}
        {{-- ════════════════════════════════════════════ --}}
        <div class="ttd-section">
            {{-- Kiri: Orang Tua / Wali --}}
            <div class="ttd-block">
                <div class="ttd-label">Mengetahui,</div>
                <div class="ttd-label">Orang Tua / Wali Murid</div>
                <div class="ttd-space"></div>
                <span class="ttd-nama">(................................)</span>
            </div>

            {{-- Kanan: Ustadz --}}
            <div class="ttd-block">
                <div class="ttd-label">Mengetahui,</div>
                <div class="ttd-label">{{ $kotaTtd ?? 'Bojonggede' }}, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</div>
                <div class="ttd-space"></div>
                <span class="ttd-nama">{{ $namaTtd ?? 'Ustadz Luqman' }}</span>
                @if(!empty($nipTtd))
                <div class="ttd-nip">{{ $nipTtd }}</div>
                @endif
            </div>
        </div>

        {{-- ══ FOOTER ══ --}}
        <div class="rapor-footer">
            <span>SMK Al-Husna Pabuaran &mdash; Dokumen Resmi</span>
            <span>Tahun Ajaran {{ $tahunAjaran ?? date('Y') . '/' . (date('Y') + 1) }}</span>
        </div>

    </div>{{-- /.paper --}}

    {{-- ===== SCRIPT PDF ===== --}}
    <script>
        async function downloadPDF() {
            const btn   = document.getElementById('btnPdf');
            const paper = document.getElementById('raporResmi');
            const orig  = btn.innerHTML;

            btn.textContent = 'Memproses...';
            btn.disabled    = true;

            try {
                const canvas = await html2canvas(paper, {
                    scale: 2, useCORS: true,
                    backgroundColor: '#ffffff', logging: false
                });
                const { jsPDF } = window.jspdf;
                const pdf  = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                const pdfW = pdf.internal.pageSize.getWidth();
                const pdfH = (canvas.height * pdfW) / canvas.width;
                const pgH  = pdf.internal.pageSize.getHeight();

                if (pdfH <= pgH) {
                    pdf.addImage(canvas.toDataURL('image/jpeg', .95), 'JPEG', 0, 0, pdfW, pdfH);
                } else {
                    let pos = 0, rem = pdfH;
                    while (rem > 0) {
                        pdf.addImage(canvas.toDataURL('image/jpeg', .95), 'JPEG', 0, -pos, pdfW, pdfH);
                        rem -= pgH; pos += pgH;
                        if (rem > 0) pdf.addPage();
                    }
                }
                const nama = '{{ addslashes($siswa->nama ?? "siswa") }}'.replace(/\s+/g, '-');
                pdf.save('Rapor-Tahfidz-' + nama + '.pdf');
            } catch (e) {
                console.error(e);
                alert('Gagal membuat PDF. Gunakan tombol Cetak → simpan sebagai PDF.');
            }
            btn.innerHTML = orig;
            btn.disabled  = false;
        }
    </script>
</body>
</html>