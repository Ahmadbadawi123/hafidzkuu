<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Siswa – Rapor Tahfidz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 252px;
            --ink:       #0d1f12;
            --ink-2:     #2d4035;
            --ink-3:     #4a6355;
            --muted:     #7a9285;
            --line:      #e4ede7;
            --surface:   #f6faf7;
            --white:     #ffffff;
            --green-1:   #0a4726;
            --green-2:   #146b38;
            --green-3:   #22a05a;
            --green-4:   #4ec886;
            --green-5:   #c4f0d8;
            --green-6:   #edfaf2;
            --gold:      #c9922a;
            --gold-pale: #fdf5e6;
            --red:       #c53030;
            --radius:    12px;
            --radius-lg: 16px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #eef4ef;
            min-height: 100vh;
            color: var(--ink);
        }

        /* ════ SIDEBAR ════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green-1);
            background-image: linear-gradient(175deg, #0a4726 0%, #0c3d20 60%, #071a0e 100%);
            min-height: 100vh;
            position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 1040;
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            border-right: 1px solid rgb(255, 255, 255);
        }
        .sidebar-brand {
            padding: 26px 20px 22px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            display: flex; align-items: center; gap: 12px;
        }
        .brand-emblem {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, var(--green-3), var(--green-4));
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; color: #fff;
            box-shadow: 0 4px 12px rgba(34,160,90,.35);
            flex-shrink: 0;
        }
        .brand-text strong { display: block; color: #fff; font-size: 15px; font-weight: 600; line-height: 1.2; }
        .brand-text span   { font-size: 11px; color: rgb(255, 255, 255); font-weight: 400; }

        .nav-scroll { flex: 1; overflow-y: auto; padding: 16px 12px 8px; }
        .nav-section-label { font-size: 9.5px; font-weight: 700; letter-spacing: .14em; color: rgb(255, 255, 255); text-transform: uppercase; padding: 16px 10px 6px; display: block; }
        .nav-link { display: flex; align-items: center; gap: 10px; padding: 9px 11px; border-radius: 9px; color: rgb(255, 255, 255); font-size: 13.5px; font-weight: 500; text-decoration: none; transition: all .18s; margin-bottom: 1px; }
        .nav-link i { font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }
        .nav-link:hover { background: rgba(255,255,255,.07); color: rgba(255,255,255,.9); }
        .nav-link.active { background: rgba(78,200,134,.12); color: var(--green-4); font-weight: 600; }

        .nav-parent { cursor: pointer; justify-content: flex-start; }
        .nav-parent span { flex: 1; }
        .nav-arrow { font-size: 11px !important; width: auto !important; color: rgb(255, 255, 255); transition: transform .22s; }
        .nav-parent.open .nav-arrow { transform: rotate(180deg); }
        .nav-parent.open { background: rgb(255, 255, 255); color: rgba(255,255,255,.85); }
        .nav-submenu { max-height: 0; overflow: hidden; transition: max-height .28s ease; padding-left: 8px; }
        .nav-submenu.open { max-height: 300px; }
        .nav-sublink { display: flex; align-items: center; gap: 9px; padding: 7px 11px; border-radius: 7px; color: rgb(255, 255, 255); font-size: 12.5px; font-weight: 500; text-decoration: none; transition: all .18s; margin-bottom: 1px; border-left: 2px solid rgba(255,255,255,.06); margin-left: 8px; }
        .nav-sublink i { font-size: 13px; width: 16px; text-align: center; }
        .nav-sublink:hover { background: rgb(255, 255, 255); color: rgba(255,255,255,.8); border-left-color: rgb(255, 255, 255); }
        .nav-sublink.active { color: var(--green-4); background: rgba(78,200,134,.08); border-left-color: var(--green-4); }

        .sidebar-footer { padding: 14px 16px; border-top: 1px solid rgb(255, 255, 255); display: flex; align-items: center; gap: 10px; }
        .user-av { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--green-2), var(--green-3)); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 12px; flex-shrink: 0; border: 1.5px solid rgba(255,255,255,.15); }
        .user-name { color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.2; }
        .user-role { color: rgb(255, 255, 255); font-size: 10.5px; }
        .btn-logout { margin-left: auto; background: none; border: none; color: rgb(255, 255, 255); cursor: pointer; padding: 7px; border-radius: 8px; font-size: 16px; display: flex; align-items: center; transition: all .18s; }
        .btn-logout:hover { color: #f87171; background: rgba(248,113,113,.1); }

        /* ════ LAYOUT ════ */
        .shell { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: rgba(255,255,255,.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); padding: 0 32px; height: 62px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1030; }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .btn-ham { display: none; background: none; border: none; font-size: 20px; color: var(--ink-2); cursor: pointer; padding: 5px; border-radius: 7px; }
        .btn-ham:hover { background: var(--surface); }
        .topbar-meta h1 { font-size: 17px; font-weight: 600; color: var(--ink); margin: 0; }
        .topbar-meta p  { font-size: 11.5px; color: var(--muted); margin: 0; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .page-badge { display: inline-flex; align-items: center; gap: 6px; background: var(--green-6); border: 1px solid var(--green-5); color: var(--green-2); font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
        .topbar-date { font-size: 12px; color: var(--muted); background: var(--surface); border: 1px solid var(--line); padding: 5px 12px; border-radius: 8px; }

        /* ════ PAGE BODY ════ */
        .page-body { padding: 28px 32px; flex: 1; }

        /* ════ SEARCH BAR ════ */
        .search-bar {
            display: flex; align-items: center; gap: 12px;
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--radius-lg); padding: 14px 20px;
            margin-bottom: 20px;
        }
        .search-wrap { position: relative; flex: 1; max-width: 340px; }
        .search-wrap i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }
        .search-wrap input { width: 100%; border: 1.5px solid var(--line); border-radius: 9px; padding: 9px 13px 9px 34px; font-size: 13px; font-family: inherit; color: var(--ink); background: var(--surface); outline: none; transition: border-color .18s; }
        .search-wrap input:focus { border-color: var(--green-3); background: #fff; box-shadow: 0 0 0 3px rgba(34,160,90,.1); }
        .search-info { font-size: 12.5px; color: var(--muted); margin-left: auto; }
        .search-info strong { color: var(--green-2); }

        /* ════ GRID SISWA ════ */
        .siswa-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
        }

        .siswa-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 20px 18px;
            display: flex; flex-direction: column; align-items: center; gap: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
            position: relative;
            overflow: hidden;
        }
        .siswa-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--green-2), var(--green-4));
            transform: scaleX(0);
            transition: transform .25s;
        }
        .siswa-card:hover { border-color: var(--green-4); box-shadow: 0 6px 24px rgba(34,160,90,.12); transform: translateY(-2px); }
        .siswa-card:hover::before { transform: scaleX(1); }

        .siswa-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, var(--green-5), var(--green-4));
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; font-weight: 700; color: var(--green-1);
            border: 2.5px solid var(--green-5);
            flex-shrink: 0;
        }
        .siswa-card:hover .siswa-avatar { background: linear-gradient(135deg, var(--green-2), var(--green-3)); color: #fff; border-color: var(--green-2); }

        .siswa-info { text-align: center; }
        .siswa-nama { font-size: 14px; font-weight: 700; color: var(--ink); line-height: 1.2; margin-bottom: 4px; }
        .siswa-meta { display: flex; justify-content: center; gap: 6px; flex-wrap: wrap; margin-top: 4px; }
        .siswa-pill { font-size: 10.5px; font-weight: 600; padding: 2px 9px; border-radius: 20px; }
        .pill-kelas { background: var(--green-6); color: var(--green-2); border: 1px solid var(--green-5); }
        .pill-nis   { background: #f0f4fb; color: #1b3d6e; border: 1px solid #d0daf0; }

        .rapor-btn {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 14px;
            background: var(--green-6); color: var(--green-2);
            border: 1px solid var(--green-5);
            border-radius: 8px;
            font-size: 12px; font-weight: 600;
            transition: all .18s;
        }
        .siswa-card:hover .rapor-btn { background: var(--green-2); color: #fff; border-color: var(--green-2); }

        /* EMPTY STATE */
        .empty-state {
            text-align: center; padding: 60px 20px;
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--radius-lg);
        }
        .empty-icon { font-size: 48px; color: var(--line); margin-bottom: 12px; }
        .empty-title { font-size: 16px; font-weight: 700; color: var(--ink-2); margin-bottom: 6px; }
        .empty-sub   { font-size: 13px; color: var(--muted); }

        /* HIDDEN */
        .hidden { display: none !important; }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 840px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .shell { margin-left: 0; }
            .topbar { padding: 0 18px; }
            .btn-ham { display: block; }
            .page-body { padding: 18px 16px; }
        }

        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1039; backdrop-filter: blur(2px); }
        .sidebar-overlay.open { display: block; }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ════════ SIDEBAR ════════ -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-emblem"><i class="bi bi-journal-bookmark-fill"></i></div>
        <div class="brand-text">
            <strong>Tahfidz App</strong>
            <span>Monitoring Sistem</span>
        </div>
    </div>

    <nav class="nav-scroll">
        <span class="nav-section-label">Menu Utama</span>
        <a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
        <a href="{{ route('siswa') }}" class="nav-link"><i class="bi bi-people-fill"></i>Kelola Siswa</a>
        <a href="{{ route('hafalan.index') }}" class="nav-link"><i class="bi bi-book-fill"></i>Input Hafalan</a>

        <div class="nav-group">
            <div class="nav-link nav-parent open" id="laporanToggle" onclick="toggleLaporan()">
                <i class="bi bi-clipboard2-data-fill"></i>
                <span>Laporan</span>
                <i class="bi bi-chevron-down nav-arrow" id="laporanArrow"></i>
            </div>
            <div class="nav-submenu open" id="laporanSubmenu">
                <a href="{{ route('laporan.siswa') }}" class="nav-sublink {{ request()->routeIs('laporan.siswa') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>Laporan Data Siswa
                </a>
                <a href={{ route('laporan.ujian')}}"" class="nav-sublink {{ request()->routeIs('laporan.ujian')}}">
                    <i class="bi bi-journal-check"></i>Laporan Data Ujian
                </a>
                <a href="{{ route('laporan.saw') }}" class="nav-sublink {{ request()->routeIs('laporan.saw') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i>Laporan Hasil SAW
                </a>
                <a href="{{ route('laporan.rapor.pilih') }}" class="nav-sublink active">
                    <i class="bi bi-journal-richtext"></i>Rapor Siswa
                </a>
            </div>
        </div>

        <a href="{{ route('hafalan.saw') }}" class="nav-link"><i class="bi bi-bar-chart-fill"></i>Hasil SAW</a>
        <a href="{{ route('kriteria') }}" class="nav-link"><i class="bi bi-sliders"></i>Kriteria</a>

        <span class="nav-section-label">Pengaturan</span>
        <a href="#" class="nav-link"><i class="bi bi-gear-fill"></i>Pengaturan</a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">Administrator</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout" title="Keluar"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</aside>

<!-- ════════ SHELL ════════ -->
<div class="shell">

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="btn-ham" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
            <div class="topbar-meta">
                <h1>Rapor Penilaian Tahfidz</h1>
                <p>Pilih siswa untuk melihat rapor</p>
            </div>
        </div>
        <div class="topbar-right">
            <div class="page-badge"><i class="bi bi-journal-richtext"></i>Rapor</div>
            <div class="topbar-date" id="topbarDate"></div>
        </div>
    </header>

    <main class="page-body">

        @if(session('success'))
        <div style="display:flex;align-items:center;gap:11px;padding:13px 16px;border-radius:12px;font-size:13.5px;font-weight:500;margin-bottom:20px;background:var(--green-6);border:1px solid var(--green-5);color:var(--green-2);">
            <i class="bi bi-check-circle-fill" style="font-size:18px;"></i>{{ session('success') }}
        </div>
        @endif

        <!-- SEARCH BAR -->
        <div class="search-bar">
            <div class="search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" placeholder="Cari nama atau kelas siswa..."
                       oninput="filterSiswa()" autocomplete="off">
            </div>
            <span class="search-info">
                Menampilkan <strong id="countVis">{{ count($siswa) }}</strong> dari {{ count($siswa) }} siswa
            </span>
        </div>

        <!-- GRID SISWA -->
        @if(count($siswa) > 0)
        <div class="siswa-grid" id="siswaGrid">
            @foreach($siswa as $s)
            <a href="{{ route('laporan.rapor', $s->id) }}"
               class="siswa-card"
               data-nama="{{ strtolower($s->nama) }}"
               data-kelas="{{ strtolower($s->kelas ?? '') }}">

                <div class="siswa-avatar">
                    {{ strtoupper(substr($s->nama, 0, 2)) }}
                </div>

                <div class="siswa-info">
                    <div class="siswa-nama">{{ $s->nama }}</div>
                    <div class="siswa-meta">
                        @if($s->kelas)
                        <span class="siswa-pill pill-kelas"><i class="bi bi-mortarboard-fill" style="font-size:10px"></i> {{ $s->kelas }}</span>
                        @endif
                        @if($s->nis)
                        <span class="siswa-pill pill-nis">{{ $s->nis }}</span>
                        @endif
                    </div>
                </div>

                <div class="rapor-btn">
                    <i class="bi bi-journal-richtext"></i>
                    Lihat Rapor
                </div>
            </a>
            @endforeach
        </div>

        <!-- EMPTY SEARCH STATE -->
        <div class="empty-state hidden" id="emptySearch">
            <div class="empty-icon"><i class="bi bi-search"></i></div>
            <div class="empty-title">Siswa tidak ditemukan</div>
            <div class="empty-sub">Coba kata kunci lain atau periksa ejaan nama</div>
        </div>

        @else
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-people"></i></div>
            <div class="empty-title">Belum ada data siswa</div>
            <div class="empty-sub">Tambahkan siswa terlebih dahulu melalui menu Kelola Siswa</div>
        </div>
        @endif

    </main>
</div>

<script>
    // ── DATE ──
    const d = new Date();
    const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    document.getElementById('topbarDate').textContent =
        days[d.getDay()] + ', ' + d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();

    // ── SIDEBAR ──
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('open');
    }

    // ── LAPORAN DROPDOWN ──
    function toggleLaporan() {
        document.getElementById('laporanSubmenu').classList.toggle('open');
        document.getElementById('laporanToggle').classList.toggle('open');
    }

    // ── FILTER SISWA ──
    function filterSiswa() {
        const q     = document.getElementById('searchInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.siswa-card');
        let vis = 0;

        cards.forEach(card => {
            const nama  = card.dataset.nama  || '';
            const kelas = card.dataset.kelas || '';
            const show  = nama.includes(q) || kelas.includes(q);
            card.style.display = show ? '' : 'none';
            if (show) vis++;
        });

        document.getElementById('countVis').textContent = vis;

        const empty = document.getElementById('emptySearch');
        if (empty) empty.classList.toggle('hidden', vis > 0);
    }
</script>
</body>
</html>