{{-- resources/views/admin/laporan/pilih/rapor.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Siswa – Rapor Tahfidz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 252px;
            --ink:   #0d1f12; --ink-2: #2d4035; --ink-3: #4a6355;
            --muted: #7a9285; --line:  #e4ede7;  --surf:  #f6faf7;
            --white: #ffffff;
            --g1: #0a4726; --g2: #146b38; --g3: #22a05a;
            --g4: #4ec886; --g5: #c4f0d8; --g6: #edfaf2;
            --red: #c53030; --r: 12px; --rl: 16px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #eef4ef;
            background-image:
                radial-gradient(circle at 15% 0%, rgba(34,160,90,.06) 0%, transparent 50%),
                radial-gradient(circle at 85% 100%, rgba(10,71,38,.04) 0%, transparent 50%);
            min-height: 100vh; color: var(--ink);
        }

        /* ════ SIDEBAR ════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--g1);
            background-image: linear-gradient(175deg, #0a4726 0%, #0c3d20 60%, #071a0e 100%);
            min-height: 100vh; position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column; z-index: 1040;
            transition: transform .28s cubic-bezier(.4,0,.2,1);
        }
        .sidebar::before {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='20' cy='20' r='1' fill='rgba(255,255,255,0.025)'/%3E%3C/svg%3E");
            pointer-events: none;
        }
        .sb-brand { padding: 26px 20px 22px; border-bottom: 1px solid rgba(255,255,255,.07); display: flex; align-items: center; gap: 12px; position: relative; }
        .sb-emblem { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, var(--g3), var(--g4)); display: flex; align-items: center; justify-content: center; font-size: 19px; color: #fff; box-shadow: 0 4px 12px rgba(34,160,90,.35); flex-shrink: 0; }
        .sb-text strong { display: block; color: #fff; font-size: 15px; font-weight: 600; line-height: 1.2; }
        .sb-text span   { font-size: 11px; color: rgb(255, 255, 255); }

        .sb-nav { flex: 1; overflow-y: auto; padding: 16px 12px 8px; }
        .sb-nav::-webkit-scrollbar { width: 3px; }
        .sb-nav::-webkit-scrollbar-thumb { background: rgb(255, 255, 255); border-radius: 3px; }
        .sb-section { font-size: 9.5px; font-weight: 700; letter-spacing: .14em; color: rgb(255, 255, 255); text-transform: uppercase; padding: 16px 10px 6px; display: block; }
        .sb-link { display: flex; align-items: center; gap: 10px; padding: 9px 11px; border-radius: 9px; color: rgba(255,255,255,.65); font-size: 13.5px; font-weight: 500; text-decoration: none; transition: all .18s; margin-bottom: 1px; }
        .sb-link i { font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }
        .sb-link:hover  { background: rgba(255,255,255,.07); color: rgba(255,255,255,.9); }
        .sb-link.active { background: rgba(78,200,134,.12); color: var(--g4); font-weight: 600; }
        .sb-link.active i { color: var(--g4); }

        .sb-parent { cursor: pointer; justify-content: flex-start; }
        .sb-parent span { flex: 1; }
        .sb-arrow { font-size: 11px !important; width: auto !important; color: rgb(255, 255, 255); transition: transform .22s; }
        .sb-parent.open .sb-arrow { transform: rotate(180deg); }
        .sb-parent.open { background: rgba(255,255,255,.05); color: rgba(255,255,255,.85); }
        .sb-sub { max-height: 0; overflow: hidden; transition: max-height .28s ease; padding-left: 8px; }
        .sb-sub.open { max-height: 300px; }
        .sb-sublink { display: flex; align-items: center; gap: 9px; padding: 7px 11px; border-radius: 7px; color: rgb(255, 255, 255); font-size: 12.5px; font-weight: 500; text-decoration: none; transition: all .18s; margin-bottom: 1px; border-left: 2px solid rgba(255,255,255,.06); margin-left: 8px; }
        .sb-sublink i { font-size: 13px; width: 16px; text-align: center; }
        .sb-sublink:hover  { background: rgba(255,255,255,.06); color: rgba(255,255,255,.8); border-left-color: rgb(255, 255, 255); }
        .sb-sublink.active { color: var(--g4); background: rgba(78,200,134,.08); border-left-color: var(--g4); }

        .sb-footer { padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.06); display: flex; align-items: center; gap: 10px; }
        .sb-av { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--g2), var(--g3)); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 12px; flex-shrink: 0; border: 1.5px solid rgba(255,255,255,.15); }
        .sb-uname { color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.2; }
        .sb-urole { color: rgb(255, 255, 255); font-size: 10.5px; }
        .sb-logout { margin-left: auto; background: none; border: none; color: rgb(255, 255, 255); cursor: pointer; padding: 7px; border-radius: 8px; font-size: 16px; display: flex; align-items: center; transition: all .18s; }
        .sb-logout:hover { color: #f87171; background: rgba(248,113,113,.1); }

        /* ════ LAYOUT ════ */
        .shell { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: rgba(255,255,255,.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); padding: 0 32px; height: 62px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1030; }
        .topbar-l { display: flex; align-items: center; gap: 14px; }
        .btn-ham { display: none; background: none; border: none; font-size: 20px; color: var(--ink-2); cursor: pointer; padding: 5px; border-radius: 7px; }
        .btn-ham:hover { background: var(--surf); }
        .tb-title h1 { font-size: 17px; font-weight: 600; color: var(--ink); margin: 0; }
        .tb-title p  { font-size: 11.5px; color: var(--muted); margin: 0; }
        .page-badge { display: inline-flex; align-items: center; gap: 6px; background: var(--g6); border: 1px solid var(--g5); color: var(--g2); font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }

        .page-body { padding: 28px 32px; flex: 1; }

        /* ════ BREADCRUMB ════ */
        .breadcrumb {
            display: flex; align-items: center; gap: 6px;
            font-size: 12.5px; color: var(--muted); margin-bottom: 20px;
        }
        .breadcrumb a { color: var(--g2); text-decoration: none; font-weight: 500; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb i { font-size: 11px; }

        /* ════ HERO ════ */
        .hero {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--rl); padding: 24px 28px; margin-bottom: 22px;
            display: flex; align-items: center; gap: 18px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }
        .hero-icon {
            width: 56px; height: 56px; border-radius: 14px;
            background: linear-gradient(135deg, var(--g2), var(--g3));
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: #fff; flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(20,107,56,.25);
        }
        .hero-title { font-size: 18px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
        .hero-desc  { font-size: 13.5px; color: var(--muted); line-height: 1.6; }
        .hero-stat  { margin-left: auto; text-align: center; flex-shrink: 0; }
        .hero-stat-val { font-size: 28px; font-weight: 700; color: var(--g2); line-height: 1; }
        .hero-stat-lbl { font-size: 11.5px; color: var(--muted); margin-top: 3px; }

        /* ════ SEARCH & FILTER ════ */
        .toolbar {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 18px; flex-wrap: wrap;
        }
        .search-box { position: relative; flex: 1; min-width: 200px; max-width: 340px; }
        .search-box i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }
        .search-box input { width: 100%; border: 1.5px solid var(--line); border-radius: 10px; padding: 10px 13px 10px 36px; font-size: 13.5px; background: var(--white); outline: none; font-family: inherit; color: var(--ink); transition: border-color .18s; }
        .search-box input:focus { border-color: var(--g3); box-shadow: 0 0 0 3px rgba(34,160,90,.1); }
        .search-box input::placeholder { color: #b5c5bc; }

        .filter-kelas { border: 1.5px solid var(--line); border-radius: 10px; padding: 10px 13px; font-size: 13.5px; background: var(--white); outline: none; font-family: inherit; color: var(--ink); cursor: pointer; transition: border-color .18s; }
        .filter-kelas:focus { border-color: var(--g3); box-shadow: 0 0 0 3px rgba(34,160,90,.1); }

        .result-count { font-size: 12.5px; color: var(--muted); margin-left: auto; }
        .result-count strong { color: var(--g2); }

        /* ════ GRID SISWA ════ */
        .siswa-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
        }

        .siswa-card {
            background: var(--white); border: 1.5px solid var(--line);
            border-radius: var(--rl); padding: 20px 16px;
            text-align: center; cursor: pointer;
            text-decoration: none; color: inherit;
            transition: all .2s; position: relative; overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
            display: block;
        }
        .siswa-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 3px; background: linear-gradient(90deg, var(--g2), var(--g3));
            transform: scaleX(0); transform-origin: left;
            transition: transform .2s;
        }
        .siswa-card:hover {
            border-color: var(--g3); transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(20,107,56,.12);
        }
        .siswa-card:hover::before { transform: scaleX(1); }

        .card-av {
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, var(--g5), var(--g6));
            border: 2.5px solid var(--g5);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; font-weight: 700; color: var(--g1);
            margin: 0 auto 12px;
            transition: all .2s;
        }
        .siswa-card:hover .card-av { background: linear-gradient(135deg, var(--g2), var(--g3)); color: #fff; border-color: var(--g2); }

        .card-nama  { font-size: 13.5px; font-weight: 700; color: var(--ink); margin-bottom: 5px; line-height: 1.3; }
        .card-kelas {
            display: inline-flex; align-items: center; gap: 4px;
            background: var(--g6); color: var(--g2);
            font-size: 11px; font-weight: 700;
            padding: 3px 10px; border-radius: 20px; border: 1px solid var(--g5);
            margin-bottom: 12px;
        }
        .card-nis { font-size: 11.5px; color: var(--muted); margin-bottom: 14px; font-family: monospace; }

        .card-btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--g6); color: var(--g2);
            border: 1px solid var(--g5);
            padding: 7px 16px; border-radius: 8px;
            font-size: 12.5px; font-weight: 700;
            transition: all .18s; width: 100%; justify-content: center;
        }
        .siswa-card:hover .card-btn {
            background: var(--g2); color: #fff; border-color: var(--g2);
        }

        /* ════ EMPTY STATE ════ */
        .empty-box { text-align: center; padding: 52px 20px; grid-column: 1/-1; }
        .empty-ico   { font-size: 48px; color: var(--line); margin-bottom: 12px; }
        .empty-title { font-size: 15px; font-weight: 700; color: var(--ink-2); margin-bottom: 6px; }
        .empty-sub   { font-size: 13px; color: var(--muted); }

        /* ════ OVERLAY ════ */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1039; backdrop-filter: blur(2px); }
        .overlay.open { display: block; }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 840px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .shell { margin-left: 0; }
            .topbar { padding: 0 18px; }
            .btn-ham { display: block; }
            .page-body { padding: 18px 16px; }
        }
        @media (max-width: 500px) {
            .hero { flex-direction: column; text-align: center; }
            .hero-stat { margin-left: 0; }
            .siswa-grid { grid-template-columns: 1fr 1fr; }
        }

        .fade-in { animation: fadeUp .3s ease both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ════ SIDEBAR ════ -->
<aside class="sidebar" id="sidebar">
    <div class="sb-brand">
        <div class="sb-emblem"><i class="bi bi-journal-bookmark-fill"></i></div>
        <div class="sb-text">
            <strong>Tahfidz App</strong>
            <span>Monitoring Sistem</span>
        </div>
    </div>
    <nav class="sb-nav">
        <span class="sb-section">Menu Utama</span>
        <a href="{{ route('dashboard') }}"    class="sb-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
        <a href="{{ route('siswa') }}"         class="sb-link"><i class="bi bi-people-fill"></i>Kelola Siswa</a>
        <a href="{{ route('hafalan.index') }}" class="sb-link"><i class="bi bi-book-fill"></i>Input Hafalan</a>

        <div>
            <div class="sb-link sb-parent open" id="laporanToggle" onclick="toggleLaporan()">
                <i class="bi bi-clipboard2-data-fill"></i>
                <span>Laporan</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </div>
            <div class="sb-sub open" id="laporanSub">
                <a href="{{ route('laporan.siswa') }}" class="sb-sublink {{ request()->routeIs('laporan.siswa') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>Laporan Data Siswa
                </a>
                <a href="" class="sb-sublink"><i class="bi bi-journal-check"></i>Laporan Data Ujian</a>
                <a href="{{ route('laporan.saw') }}" class="sb-sublink {{ request()->routeIs('laporan.saw') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i>Laporan Hasil SAW
                </a>
                <a href="{{ route('laporan.rapor') }}" class="sb-sublink active">
                    <i class="bi bi-book-fill"></i>Laporan Rapor Siswa
                </a>
            </div>
        </div>

        <a href="{{ route('hafalan.saw') }}" class="sb-link"><i class="bi bi-bar-chart-fill"></i>Hasil SAW</a>
        <a href="{{ route('kriteria') }}"    class="sb-link"><i class="bi bi-sliders"></i>Kriteria</a>
        <span class="sb-section">Pengaturan</span>
        <a href="#" class="sb-link"><i class="bi bi-gear-fill"></i>Pengaturan</a>
    </nav>
    <div class="sb-footer">
        <div class="sb-av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div>
            <div class="sb-uname">{{ auth()->user()->name }}</div>
            <div class="sb-urole">Administrator</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sb-logout" title="Keluar"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</aside>

<!-- ════ SHELL ════ -->
<div class="shell">
    <header class="topbar">
        <div class="topbar-l">
            <button class="btn-ham" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
            <div class="tb-title">
                <h1>Laporan Rapor Siswa</h1>
                <p>Pilih siswa untuk mencetak rapor penilaian Tahfidz</p>
            </div>
        </div>
        <div class="page-badge"><i class="bi bi-book-fill"></i>Rapor Tahfidz</div>
    </header>

    <main class="page-body fade-in">

        {{-- BREADCRUMB --}}
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <i class="bi bi-chevron-right"></i>
            <a href="#">Laporan</a>
            <i class="bi bi-chevron-right"></i>
            <span>Rapor Siswa</span>
        </div>

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
            <div>
                <div class="hero-title">Cetak Rapor Penilaian Tahfidz</div>
                <div class="hero-desc">
                    Pilih nama siswa di bawah untuk melihat dan mencetak rapor penilaian Tahfidz.
                    Rapor mencakup nilai Naghom, Adab, Kelancaran, Tajwid, dan Makhroj.
                </div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-val">{{ count($siswa) }}</div>
                <div class="hero-stat-lbl">Total Siswa</div>
            </div>
        </div>

        {{-- TOOLBAR --}}
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchSiswa" placeholder="Cari nama siswa..." oninput="filterSiswa()">
            </div>

            {{-- Filter kelas --}}
            @php
                $kelasList = $siswa->pluck('kelas')->filter()->unique()->sort()->values();
            @endphp
            @if($kelasList->count() > 1)
            <select class="filter-kelas" id="filterKelas" onchange="filterSiswa()">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k }}">{{ $k }}</option>
                @endforeach
            </select>
            @endif

            <div class="result-count">
                Menampilkan <strong id="countShow">{{ count($siswa) }}</strong> siswa
            </div>
        </div>

        {{-- GRID SISWA --}}
        <div class="siswa-grid" id="siswaGrid">
            @forelse($siswa as $s)
            <a href="{{ route('laporan.rapor.pdf', $s->id) }}"
               class="siswa-card"
               data-nama="{{ strtolower($s->nama) }}"
               data-kelas="{{ $s->kelas ?? '' }}">
                <div class="card-av">{{ strtoupper(substr($s->nama, 0, 2)) }}</div>
                <div class="card-nama">{{ $s->nama }}</div>
                <div class="card-kelas"><i class="bi bi-mortarboard-fill"></i>{{ $s->kelas ?? 'Kelas –' }}</div>
                @if(isset($s->nis) && $s->nis)
                <div class="card-nis">NIS: {{ $s->nis }}</div>
                @else
                <div class="card-nis" style="visibility:hidden;">–</div>
                @endif
                <div class="card-btn">
                    <i class="bi bi-file-earmark-text"></i>Lihat Rapor
                </div>
            </a>
            @empty
            <div class="empty-box">
                <div class="empty-ico"><i class="bi bi-people"></i></div>
                <div class="empty-title">Belum ada data siswa</div>
                <div class="empty-sub">Tambahkan data siswa terlebih dahulu melalui menu Kelola Siswa</div>
            </div>
            @endforelse
        </div>

    </main>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('open');
    }

    function toggleLaporan() {
        document.getElementById('laporanSub').classList.toggle('open');
        document.getElementById('laporanToggle').classList.toggle('open');
    }

    function filterSiswa() {
        const q      = document.getElementById('searchSiswa').value.toLowerCase();
        const kelas  = (document.getElementById('filterKelas')?.value || '').toLowerCase();
        const cards  = document.querySelectorAll('#siswaGrid .siswa-card');
        let vis = 0;

        cards.forEach(card => {
            const nama  = card.dataset.nama || '';
            const kls   = (card.dataset.kelas || '').toLowerCase();
            const showQ = nama.includes(q);
            const showK = !kelas || kls === kelas;

            if (showQ && showK) {
                card.style.display = '';
                vis++;
            } else {
                card.style.display = 'none';
            }
        });

        const countEl = document.getElementById('countShow');
        if (countEl) countEl.textContent = vis;

        // tampilkan empty state jika tidak ada hasil
        let empty = document.querySelector('#siswaGrid .empty-box');
        if (vis === 0 && cards.length > 0) {
            if (!empty) {
                empty = document.createElement('div');
                empty.className = 'empty-box js-empty';
                empty.innerHTML = `
                    <div class="empty-ico"><i class="bi bi-search"></i></div>
                    <div class="empty-title">Siswa tidak ditemukan</div>
                    <div class="empty-sub">Coba kata kunci atau filter lain</div>`;
                document.getElementById('siswaGrid').appendChild(empty);
            }
            empty.style.display = '';
        } else if (empty && empty.classList.contains('js-empty')) {
            empty.style.display = 'none';
        }
    }
</script>
</body>
</html>