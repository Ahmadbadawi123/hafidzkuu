<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Siswa - SMP Al-Husna Pabuaran</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- html2canvas + jsPDF untuk download PDF --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Source Sans 3', Arial, sans-serif;
            background: #d6d3cc;
            min-height: 100vh;
            padding: 32px 20px;
            color: #1a1a1a;
        }

        /* ===== ACTION BAR (tombol di luar kertas) ===== */
        .action-bar {
            max-width: 794px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .action-bar-right {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 20px;
            border: none;
            border-radius: 5px;
            font-family: 'Source Sans 3', Arial, sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            text-decoration: none;
            letter-spacing: .2px;
        }
        .btn:hover  { opacity: .86; }
        .btn:active { transform: scale(.97); }

        .btn-back {
            background: #fff;
            color: #1b3d6e;
            border: 1.5px solid #1b3d6e;
        }
        .btn-print {
            background: #1b3d6e;
            color: #fff;
        }
        .btn-pdf {
            background: #b52b2b;
            color: #fff;
        }
        .btn-pdf:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        /* ===== KERTAS / PAPER ===== */
        .paper {
            max-width: 794px;        /* lebar A4 layar */
            margin: 0 auto;
            background: #fff;
            padding: 52px 60px 60px; /* margin surat: atas/kiri/kanan/bawah */
            box-shadow: 0 6px 40px rgba(0,0,0,.18);
            position: relative;
        }

        /* ===== KOP SURAT ===== */
        .kop {
            display: grid;
            grid-template-columns: 80px 1fr;
            gap: 20px;
            align-items: center;
            padding-bottom: 14px;
        }

        .kop-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
        }

        /* Fallback jika gambar tidak ada */
        .kop-logo-placeholder {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: #1b3d6e;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: 'Libre Baskerville', serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            flex-shrink: 0;
        }

        .kop-text {
            text-align: center;
        }

        .kop-yayasan {
            font-size: 11px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            color: #555;
            margin-bottom: 3px;
        }

        .kop-sekolah {
            font-family: 'Libre Baskerville', serif;
            font-size: 22px;
            font-weight: 700;
            color: #1b3d6e;
            line-height: 1.15;
        }

        .kop-alamat {
            font-size: 11.5px;
            color: #666;
            margin-top: 3px;
        }

        /* Garis kop — dua lapis seperti surat dinas resmi */
        .kop-line {
            height: 4px;
            background: #1b3d6e;
            margin-top: 10px;
        }
        .kop-line-thin {
            height: 1.5px;
            background: #b52b2b;
            margin-top: 3px;
            margin-bottom: 24px;
        }

        /* ===== NOMOR & PERIHAL SURAT ===== */
        .surat-meta {
            font-size: 13px;
            color: #333;
            margin-bottom: 18px;
        }

        .surat-meta table {
            border: none;
            width: auto;
        }
        .surat-meta td {
            border: none;
            padding: 2px 6px 2px 0;
            vertical-align: top;
            text-align: left;
        }
        .surat-meta td:nth-child(2) {
            padding-right: 10px;
            color: #555;
        }

        /* ===== JUDUL DOKUMEN ===== */
        .doc-title-wrap {
            text-align: center;
            margin: 22px 0 20px;
        }

        .doc-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #1b3d6e;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        /* ===== BODY SURAT ===== */
        .surat-body {
            font-size: 13px;
            line-height: 1.85;
            color: #2a2a2a;
            text-align: justify;
            margin-bottom: 20px;
        }

        .surat-body p {
            margin-bottom: 10px;
        }

        /* Pembuka salam */
        .salam-pembuka {
            font-size: 13px;
            margin-bottom: 14px;
        }

        /* ===== TABEL DATA SISWA ===== */
        .tabel-siswa {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            margin: 18px 0 24px;
        }

        .tabel-siswa thead tr {
            background: #1b3d6e;
            color: #fff;
        }

        .tabel-siswa thead th {
            padding: 9px 11px;
            font-weight: 600;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: .6px;
            text-align: left;
        }

        .tabel-siswa thead th:first-child,
        .tabel-siswa tbody td:first-child {
            text-align: center;
            width: 46px;
        }

        .tabel-siswa thead th:last-child,
        .tabel-siswa tbody td:last-child {
            text-align: center;
            width: 100px;
        }

        .tabel-siswa tbody tr:nth-child(even) {
            background: #f0f4fb;
        }

        .tabel-siswa tbody td {
            padding: 8.5px 11px;
            border-bottom: .5px solid #dce3ef;
            color: #2a2a2a;
        }

        .tabel-siswa tfoot td {
            padding: 8px 11px;
            font-size: 12px;
            font-weight: 600;
            color: #1b3d6e;
            border-top: 1.5px solid #1b3d6e;
            background: #eef2fa;
        }

        .nis-mono {
            font-family: 'Courier New', monospace;
            font-size: 11.5px;
            color: #555;
        }

        .kelas-badge {
            display: inline-block;
            background: #dce7f8;
            color: #1b3d6e;
            border-radius: 20px;
            padding: 2px 11px;
            font-size: 11.5px;
            font-weight: 600;
        }

        /* ===== PENUTUP SURAT ===== */
        .surat-penutup {
            font-size: 13px;
            line-height: 1.8;
            color: #2a2a2a;
            margin-bottom: 8px;
        }

        .salam-penutup {
            font-size: 13px;
            margin-bottom: 40px;
        }

        /* ===== TANDA TANGAN ===== */
        .ttd-wrapper {
            display: flex;
            justify-content: flex-end;
        }

        .ttd-block {
            text-align: center;
            min-width: 200px;
        }

        .ttd-kota {
            font-size: 13px;
            color: #333;
            margin-bottom: 4px;
        }

        .ttd-jabatan {
            font-size: 13px;
            color: #333;
            margin-bottom: 70px; /* ruang tanda tangan */
        }

        .ttd-nama {
            font-size: 13.5px;
            font-weight: 700;
            color: #1b3d6e;
            border-top: 1.5px solid #1b3d6e;
            padding-top: 6px;
        }

        .ttd-nip {
            font-size: 11.5px;
            color: #666;
            margin-top: 3px;
        }

        /* ===== FOOTER DOKUMEN ===== */
        .doc-footer {
            margin-top: 36px;
            padding-top: 10px;
            border-top: .5px solid #ccc;
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
            color: #aaa;
            font-style: italic;
        }

        /* ===== PRINT STYLES ===== */
        @media print {
            body           { background: white; padding: 0; }
            .action-bar    { display: none !important; }
            .paper         { box-shadow: none; max-width: 100%; padding: 20mm 25mm; }
            @page          { size: A4; margin: 0; }
        }
    </style>
</head>
<body>

    {{-- ===== TOMBOL AKSI ===== --}}
    <div class="action-bar no-print">

        {{-- Tombol Kembali (kiri) --}}
        <a href="javascript:history.back()" class="btn btn-back">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali
        </a>

        {{-- Tombol Cetak & Unduh (kanan) --}}
        <div class="action-bar-right">
        <button class="btn btn-print" onclick="window.print()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Cetak
        </button>

        <button class="btn btn-pdf" id="btnPdf" onclick="downloadPDF()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="12" y1="18" x2="12" y2="12"/>
                <line x1="9"  y1="15" x2="15" y2="15"/>
            </svg>
            Unduh PDF
        </button>
        </div>{{-- /.action-bar-right --}}


    </div>{{-- /.action-bar --}}

    {{-- ===== KERTAS SURAT ===== --}}
    <div class="paper" id="suratResmi">

        {{-- KOP SURAT --}}
        <div class="kop">
           {{-- Pakai placeholder jika logo belum ada --}}
        @if(file_exists(public_path('images/ALHUSNA.png.png')))
            <img src="{{ asset('images/ALHUSNA.png.png') }}" class="kop-logo" alt="Logo Al-Husna">
        @else
            <div class="kop-logo-placeholder">AH</div>
        @endif

            <div class="kop-text">
                <div class="kop-yayasan">Yayasan Yaser Arsyil Arafaat</div>
                <div class="kop-sekolah">SMP AL-HUSNA PABUARAN</div>
                <div class="kop-alamat">Jl. Contoh Alamat Sekolah Alhusna &bull; Telp. (0251) 000-0000 &bull; Email: info@alhusna.sch.id</div>
            </div>
        </div>

        <div class="kop-line"></div>
        <div class="kop-line-thin"></div>

        {{-- NOMOR & PERIHAL --}}
        <div class="surat-meta">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>:</td>
                    <td>{{ date('Y') }}/LDS/SMP-AH/{{ date('m') }}</td>
                </tr>
                <tr>
                    <td>Lampiran</td>
                    <td>:</td>
                    <td>1 (satu) berkas</td>
                </tr>
                <tr>
                    <td>Perihal</td>
                    <td>:</td>
                    <td><strong>Laporan Data Siswa Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</strong></td>
                </tr>
            </table>
        </div>

        {{-- JUDUL --}}
        <div class="doc-title-wrap">
            <span class="doc-title">Laporan Data Siswa</span>
        </div>

       

        <div class="surat-body">
           
            <p>
                Data ini mencakup informasi dasar siswa meliputi Nomor Induk Siswa (NIS), nama lengkap,
                dan kelas yang ditempati. Informasi tersebut dihimpun secara sistematis dan dapat
                digunakan sebagai referensi dalam kegiatan akademik, administrasi, maupun pelaporan
                lainnya. Kami berkomitmen untuk menjaga keakuratan dan kerahasiaan data sesuai dengan
                kebijakan perlindungan data siswa yang berlaku.
            </p>
            <p>Adapun rekapitulasi data siswa adalah sebagai berikut:</p>
        </div>

        {{-- TABEL DATA SISWA --}}
        <table class="tabel-siswa">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswa as $index => $s)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="nis-mono">{{ $s->nis }}</span></td>
                    <td>{{ $s->nama }}</td>
                    <td><span class="kelas-badge">{{ $s->kelas }}</span></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;">Jumlah Siswa</td>
                    <td>{{ count($siswa) }} siswa</td>
                </tr>
            </tfoot>
        </table>

        

        {{-- TANDA TANGAN --}}
        <div class="ttd-wrapper">
            <div class="ttd-block">
                <div class="ttd-kota">Bogor, {{ date('d F Y') }}</div>
                <div class="ttd-jabatan">Kepala Sekolah</div>
                <div class="ttd-nama">Siti Mudzhalifah, M.Pd</div>
                <div class="ttd-nip">NIP. 19780101 200501 2 001</div>
            </div>
        </div>

        {{-- FOOTER DOKUMEN --}}
        <div class="doc-footer">
            <span>SMP Al-Husna Pabuaran &mdash; Dokumen Resmi</span>
            <span>Dicetak: {{ date('d/m/Y H:i') }} WIB</span>
        </div>

    </div>{{-- /.paper --}}

    {{-- ===== SCRIPT: DOWNLOAD PDF ===== --}}
    <script>
        async function downloadPDF() {
            const btn     = document.getElementById('btnPdf');
            const paper   = document.getElementById('suratResmi');
            const origTxt = btn.innerHTML;

            btn.textContent = 'Memproses...';
            btn.disabled    = true;

            try {
                const canvas = await html2canvas(paper, {
                    scale       : 2,
                    useCORS     : true,
                    backgroundColor: '#ffffff',
                    logging     : false
                });

                const { jsPDF }  = window.jspdf;
                const pdf        = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                const pdfW       = pdf.internal.pageSize.getWidth();
                const pdfH       = (canvas.height * pdfW) / canvas.width;

                /* Jika tinggi konten melebihi 1 halaman A4, potong menjadi multi-halaman */
                const pageH = pdf.internal.pageSize.getHeight();
                if (pdfH <= pageH) {
                    pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, pdfW, pdfH);
                } else {
                    let position = 0;
                    let remaining = pdfH;
                    while (remaining > 0) {
                        pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, -position, pdfW, pdfH);
                        remaining -= pageH;
                        position  += pageH;
                        if (remaining > 0) pdf.addPage();
                    }
                }

                const tahun    = new Date().getFullYear();
                const bulan    = String(new Date().getMonth() + 1).padStart(2, '0');
                pdf.save('Laporan-Data-Siswa-' + tahun + bulan + '.pdf');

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