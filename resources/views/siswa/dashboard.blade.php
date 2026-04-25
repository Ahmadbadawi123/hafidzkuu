<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa – Al-Husna</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-900: #0d3d1f;
            --green-800: #145a2e;
            --green-700: #1a6b38;
            --green-600: #22863e;
            --green-500: #2da44e;
            --green-400: #3fb966;
            --green-100: #d6f0df;
            --green-50:  #f0faf3;
            --gold:      #c9930a;
            --gold-lt:   #fef3d4;
            --slate-900: #0f1923;
            --slate-700: #2c3e50;
            --slate-500: #64748b;
            --slate-300: #cbd5e1;
            --slate-100: #f1f5f9;
            --white:     #ffffff;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 22px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md: 0 4px 16px rgba(0,0,0,.10);
            --shadow-lg: 0 12px 40px rgba(13,61,31,.18);
            --sidebar-w: 240px;
            --header-h:  64px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--slate-100);
            color: var(--slate-700);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--green-900);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,.082);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-icon {
            width: 38px; height: 38px;
            background: var(--green-600);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Amiri', serif;
            font-size: 18px; color: #fff; font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,.3);
        }
        .brand-text { line-height: 1.2; }
        .brand-name { font-size: 13px; font-weight: 700; color: #fff; letter-spacing: .2px; }
        .brand-sub  { font-size: 10px; color: rgba(255,255,255,.7); letter-spacing: .3px; }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .nav-label {
            font-size: 9px; font-weight: 700;
            color: rgba(255,255,255,.45);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 10px 8px 4px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            transition: background .18s, color .18s;
            cursor: pointer;
        }
        .nav-item:hover { background: rgba(255,255,255,.08); color: #fff; }
        .nav-item.active {
            background: var(--green-700);
            color: #fff;
            box-shadow: inset 3px 0 0 var(--green-400);
        }
        .nav-icon { width: 18px; height: 18px; opacity: .8; flex-shrink: 0; }
        .nav-item.active .nav-icon { opacity: 1; }

        .sidebar-footer {
            padding: 14px 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: var(--header-h);
            background: var(--white);
            border-bottom: 1px solid var(--slate-300);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .hamburger {
            display: none;
            background: none; border: none;
            cursor: pointer; padding: 4px;
            color: var(--slate-500);
        }
        .page-title { font-size: 16px; font-weight: 700; color: var(--slate-900); }
        .page-breadcrumb { font-size: 11px; color: var(--slate-500); margin-top: 1px; }

        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .topbar-date {
            font-size: 11.5px; color: var(--slate-500);
            padding-right: 14px;
            border-right: 1px solid var(--slate-300);
        }
        .avatar {
            width: 36px; height: 36px;
            background: var(--green-700);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 13px; font-weight: 700;
            cursor: pointer;
            position: relative;
        }
        .avatar-dropdown {
            position: absolute;
            top: calc(100% + 10px); right: 0;
            background: #fff;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            width: 200px;
            overflow: hidden;
            display: none;
            border: 1px solid var(--slate-300);
            z-index: 200;
        }
        .avatar-dropdown.open { display: block; }
        .avatar-info {
            padding: 14px 16px;
            border-bottom: 1px solid var(--slate-100);
        }
        .avatar-info strong { font-size: 13px; font-weight: 700; display: block; }
        .avatar-info span   { font-size: 11px; color: var(--slate-500); }
        .dropdown-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 16px;
            font-size: 13px; color: var(--slate-700);
            cursor: pointer;
            transition: background .15s;
        }
        .dropdown-item:hover { background: var(--slate-100); }
        .dropdown-item.danger { color: #dc2626; }

        /* CONTENT */
        .content { padding: 28px; flex: 1; }

        /* WELCOME BANNER */
        .welcome-banner {
            background: linear-gradient(135deg, var(--green-800) 0%, var(--green-600) 60%, var(--green-400) 100%);
            border-radius: var(--radius-lg);
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            animation: fadeUp .4s ease both;
        }
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }
        .welcome-banner::after {
            content: '';
            position: absolute;
            bottom: -60px; right: 100px;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
        }
        .welcome-text h2 {
            font-family: 'Amiri', serif;
            font-size: 22px; color: #fff;
            margin-bottom: 4px;
        }
        .welcome-text p { font-size: 13px; color: rgba(255,255,255,.75); }
        .welcome-badge {
            background: rgba(255,255,255,.13);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,.4);
            border-radius: var(--radius-md);
            padding: 12px 20px;
            text-align: center;
            color: #fff;
            z-index: 1;
            flex-shrink: 0;
        }
        .welcome-badge .badge-num { font-size: 28px; font-weight: 700; line-height: 1; }
        .welcome-badge .badge-lbl { font-size: 10px; opacity: .8; margin-top: 2px; text-transform: uppercase; letter-spacing: 1px; }

        /* STAT CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
            animation: fadeUp .4s ease .05s both;
        }
        .stat-card {
            background: var(--white);
            border-radius: var(--radius-md);
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(0,0,0,.05);
            transition: box-shadow .2s, transform .2s;
            animation: fadeUp .4s ease both;
        }
        .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
        .stat-card:nth-child(1) { animation-delay: .05s; }
        .stat-card:nth-child(2) { animation-delay: .10s; }
        .stat-card:nth-child(3) { animation-delay: .15s; }
        .stat-card:nth-child(4) { animation-delay: .20s; }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 22px; height: 22px; }
        .si-green { background: var(--green-100); color: var(--green-700); }
        .si-gold  { background: var(--gold-lt);   color: var(--gold); }
        .si-blue  { background: #dbeafe;           color: #1d4ed8; }
        .si-rose  { background: #ffe4e6;           color: #be123c; }

        .stat-val { font-size: 24px; font-weight: 700; color: var(--slate-900); line-height: 1; }
        .stat-lbl { font-size: 11.5px; color: var(--slate-500); margin-top: 4px; }
        .stat-sub { font-size: 10.5px; color: var(--green-600); margin-top: 6px; font-weight: 600; }

        /* SECTION HEADER */
        .section-hd {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 14px;
        }
        .section-hd h3 { font-size: 15px; font-weight: 700; color: var(--slate-900); }
        .section-hd a  { font-size: 12px; color: var(--green-600); text-decoration: none; font-weight: 600; }
        .section-hd a:hover { text-decoration: underline; }

        /* TABLE CARD */
        .table-card {
            background: var(--white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(0,0,0,.05);
            overflow: hidden;
            animation: fadeUp .45s ease .25s both;
        }
        .table-search {
            padding: 14px 20px;
            border-bottom: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-input {
            flex: 1;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-sm);
            padding: 7px 12px 7px 36px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            background: var(--slate-100) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center;
            transition: border-color .2s, background .2s;
        }
        .search-input:focus { border-color: var(--green-500); background-color: #fff; }

        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--green-50); }
        thead th {
            padding: 11px 16px;
            font-size: 10.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .8px;
            color: var(--green-700);
            text-align: left;
            border-bottom: 1px solid var(--green-100);
            white-space: nowrap;
        }
        tbody tr {
            transition: background .15s;
            border-bottom: 1px solid var(--slate-100);
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--green-50); }
        tbody td { padding: 12px 16px; font-size: 13px; vertical-align: middle; }

        .td-date { font-size: 12px; color: var(--slate-500); white-space: nowrap; }
        .td-surah { font-family: 'Amiri', serif; font-size: 15px; color: var(--slate-900); font-weight: 700; }

        .nilai-badge {
            display: inline-flex;
            align-items: center; justify-content: center;
            min-width: 46px; height: 28px;
            border-radius: 20px;
            font-size: 12px; font-weight: 700;
        }
        .nb-a { background: #d1fae5; color: #065f46; }
        .nb-b { background: #dbeafe; color: #1d4ed8; }
        .nb-c { background: #fef3c7; color: #92400e; }
        .nb-d { background: #fee2e2; color: #991b1b; }

        .ayat-chip {
            background: var(--green-100);
            color: var(--green-800);
            font-size: 11px; font-weight: 600;
            padding: 3px 10px; border-radius: 20px;
            display: inline-block;
        }

        /* EMPTY STATE */
        .empty-state { padding: 48px 20px; text-align: center; color: var(--slate-500); }
        .empty-state svg { width: 48px; height: 48px; color: var(--slate-300); margin-bottom: 12px; }
        .empty-state p { font-size: 13px; }

        /* PAGINATION */
        .pagination-bar {
            padding: 12px 20px;
            border-top: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--slate-500);
        }
        .pagination-btns { display: flex; gap: 4px; }
        .pg-btn {
            width: 30px; height: 30px;
            border: 1px solid var(--slate-300);
            border-radius: var(--radius-sm);
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: 12px; color: var(--slate-700);
            text-decoration: none;
            transition: all .15s;
        }
        .pg-btn:hover, .pg-btn.active {
            background: var(--green-700);
            border-color: var(--green-700);
            color: #fff;
        }

        /* LOGOUT */
        .btn-logout {
            width: 100%;
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            background: rgba(220,38,38,.12);
            color: #f87171;
            border: none; cursor: pointer;
            font-family: inherit;
            font-size: 13px; font-weight: 500;
            transition: background .18s;
        }
        .btn-logout:hover { background: rgba(220,38,38,.22); }

        /* OVERLAY */
        .overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 90;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .overlay.open { display: block; }
            .main { margin-left: 0; }
            .hamburger { display: flex; align-items: center; justify-content: center; }
            .content { padding: 16px; }
            .welcome-banner { padding: 20px; flex-direction: column; align-items: flex-start; gap: 16px; }
            .topbar { padding: 0 16px; }
            .topbar-date { display: none; }
            thead th:nth-child(3),
            tbody td:nth-child(3) { display: none; }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
            thead th:nth-child(2),
            tbody td:nth-child(2) { display: none; }
        }
    </style>
</head>
<body>

    {{-- ═══════ SIDEBAR ═══════ --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">ا</div>
            <div class="brand-text">
                <div class="brand-name">Al-Husna</div>
                <div class="brand-sub">Sistem Tahfidz</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>
            <a href="{{ route('siswa.dashboard') }}" class="nav-item active">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
                Dashboard
            </a>
            <a href="#" class="nav-item">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                Penilaian
            </a>
            <a href="#" class="nav-item">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                Rapor
            </a>
            <div class="nav-label" style="margin-top:8px;">Akun</div>
            <a href="#" class="nav-item">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Profil Saya
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('siswa.logout') }}" class="btn-logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Keluar
            </a>
            <form id="logout-form" action="{{ route('siswa.logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </aside>

    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

    {{-- ═══════ MAIN ═══════ --}}
    <div class="main">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="hamburger" onclick="toggleSidebar()" aria-label="Menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div>
                    <div class="page-title">Dashboard</div>
                    <div class="page-breadcrumb">Beranda / Dashboard Siswa</div>
                </div>
            </div>

            <div class="topbar-right">
                <div class="topbar-date" id="topbarDate"></div>

                <div style="position:relative;">
                    {{-- ✅ Ambil inisial nama dari session / $siswa --}}
                    <div class="avatar" id="avatarBtn" onclick="toggleDropdown()">
                        {{ strtoupper(substr($siswa->nama ?? 'S', 0, 1)) }}
                    </div>
                    <div class="avatar-dropdown" id="avatarDropdown">
                        <div class="avatar-info">
                            <strong>{{ $siswa->nama ?? 'Siswa' }}</strong>
                            <span>NIS: {{ $siswa->nis ?? '-' }}</span>
                        </div>
                        <div class="dropdown-item">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Profil
                        </div>
                        <a href="{{ route('siswa.logout') }}"
                           class="dropdown-item danger"
                           style="text-decoration:none;"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Keluar
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="content">

            {{-- ── WELCOME BANNER ── --}}
            <div class="welcome-banner">
                <div class="welcome-text">
                    {{-- ✅ Nama dari $siswa (session-based) --}}
                    <h2>Assalamu'alaikum, {{ $siswa->nama ?? 'Siswa' }} 👋</h2>
                    <p>
                        Kelas {{ $siswa->kelas ?? '-' }}
                        &nbsp;·&nbsp; Tahun {{ date('Y') }}
                    </p>
                </div>
                <div class="welcome-badge">
                    {{-- ✅ $totalHafalan dikirim dari controller --}}
                    <div class="badge-num">{{ $totalHafalan }}</div>
                    <div class="badge-lbl">Total Hafalan</div>
                </div>
            </div>

            {{-- ── STAT CARDS ── --}}
            {{-- ✅ Semua nilai dihitung di controller, bukan di blade --}}
            @php
                /*
                 * Hitung di sini sebagai fallback jika controller belum mengirim variabel.
                 * Idealnya semua ini dikirim dari SiswaAuthController::dashboard()
                 */
                $nilaiList   = $hafalan->pluck('nilai')->filter()->map(fn($v) => (float)$v);
                $rataHafalan = isset($rataHafalan)
                    ? $rataHafalan
                    : ($nilaiList->count() > 0 ? round($nilaiList->avg(), 1) : 0);

                $tuntas = isset($tuntas)
                    ? $tuntas
                    : $hafalan->filter(fn($h) => (float)($h->nilai ?? 0) >= 75)->count();

                // Hafalan terakhir = data pertama karena sudah di-sort DESC di controller
                $lastItem = $hafalan->first();
                $lastDate = isset($lastDate)
                    ? $lastDate
                    : ($lastItem ? \Carbon\Carbon::parse($lastItem->tanggal)->diffForHumans() : 'Belum ada');
            @endphp

            <div class="stats-grid">

                {{-- Card 1: Total Hafalan --}}
                <div class="stat-card">
                    <div class="stat-icon si-green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <div class="stat-body">
                        <div class="stat-val">{{ $totalHafalan }}</div>
                        <div class="stat-lbl">Total Hafalan</div>
                        <div class="stat-sub">↑ Terus semangat!</div>
                    </div>
                </div>

                {{-- Card 2: Rata-rata Nilai (dari kolom `nilai` DB) --}}
                <div class="stat-card">
                    <div class="stat-icon si-gold">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                    <div class="stat-body">
                        <div class="stat-val">{{ $rataHafalan }}</div>
                        <div class="stat-lbl">Rata-rata Nilai</div>
                        <div class="stat-sub" style="color:var(--gold);">Nilai keseluruhan</div>
                    </div>
                </div>

                {{-- Card 3: Hafalan Terakhir (dari kolom `tanggal` DB) --}}
                <div class="stat-card">
                    <div class="stat-icon si-blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8"  y1="2" x2="8"  y2="6"/>
                            <line x1="3"  y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div class="stat-body">
                        <div class="stat-val" style="font-size:14px; padding-top:5px;">{{ $lastDate }}</div>
                        <div class="stat-lbl">Hafalan Terakhir</div>
                    </div>
                </div>

                {{-- Card 4: Hafalan Tuntas (dari kolom `nilai` DB >= 75) --}}
                <div class="stat-card">
                    <div class="stat-icon si-rose">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                    <div class="stat-body">
                        <div class="stat-val">{{ $tuntas }}</div>
                        <div class="stat-lbl">Hafalan Tuntas</div>
                        <div class="stat-sub" style="color:#be123c;">nilai ≥ 75</div>
                    </div>
                </div>

            </div>

            {{-- ── TABEL HAFALAN ── --}}
            <div class="section-hd">
                <h3>Riwayat Hafalan</h3>
                <a href="#">Lihat Semua →</a>
            </div>

            <div class="table-card">
                <div class="table-search">
                    <input
                        type="text"
                        class="search-input"
                        placeholder="Cari surah atau ayat..."
                        id="searchInput"
                        onkeyup="filterTable()"
                    >
                </div>

                <div style="overflow-x:auto;">
                    <table id="hafalanTable">
                        <thead>
                            <tr>
                                <th style="width:44px;">#</th>
                                <th>Tanggal</th>
                                <th>Surah</th>
                                <th>Ayat</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>
                        <tbody>

                           @forelse($hafalan as $h)
@php
    $n  = (float)($h->nilai ?? 0);
    $nc = match(true) {
        $n >= 90 => 'nb-a',
        $n >= 80 => 'nb-b',
        $n >= 70 => 'nb-c',
        default  => 'nb-d',
    };

    // Gabungkan ayat_dari dan ayat_sampai
    $ayatText = ($h->ayat_dari && $h->ayat_sampai)
        ? $h->ayat_dari . ' – ' . $h->ayat_sampai
        : ($h->ayat_dari ?? '-');
@endphp
<tr>
    <td style="color:var(--slate-400); font-size:12px; text-align:center;">
        {{ $loop->iteration }}
    </td>
    <td class="td-date">
        {{ \Carbon\Carbon::parse($h->tanggal)->isoFormat('D MMM YYYY') }}
    </td>

    {{-- ✅ Kolom `surat` (bukan `surah`) --}}
    <td>
        <span class="td-surah">{{ $h->surat ?? '-' }}</span>
    </td>

    {{-- ✅ Gabungan `ayat_dari` dan `ayat_sampai` --}}
    <td>
        <span class="ayat-chip">{{ $ayatText }}</span>
    </td>

    {{-- ✅ Kolom `nilai` --}}
    <td>
        <span class="nilai-badge {{ $nc }}">
            {{ $n > 0 ? number_format($n, 0) : '-' }}
        </span>
    </td>
</tr>
@empty
{{-- ... --}}
@endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination – hanya muncul jika pakai paginate() --}}
                @if($hafalan instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="pagination-bar">
                    <span>
                        Menampilkan {{ $hafalan->firstItem() }}–{{ $hafalan->lastItem() }}
                        dari {{ $hafalan->total() }} data
                    </span>
                    <div class="pagination-btns">
                        {{-- Prev --}}
                        @if($hafalan->onFirstPage())
                            <span class="pg-btn" style="opacity:.4; cursor:default;">‹</span>
                        @else
                            <a href="{{ $hafalan->previousPageUrl() }}" class="pg-btn">‹</a>
                        @endif

                        {{-- Nomor halaman --}}
                        @foreach($hafalan->getUrlRange(1, $hafalan->lastPage()) as $page => $url)
                            <a href="{{ $url }}" class="pg-btn {{ $page == $hafalan->currentPage() ? 'active' : '' }}">
                                {{ $page }}
                            </a>
                        @endforeach

                        {{-- Next --}}
                        @if($hafalan->hasMorePages())
                            <a href="{{ $hafalan->nextPageUrl() }}" class="pg-btn">›</a>
                        @else
                            <span class="pg-btn" style="opacity:.4; cursor:default;">›</span>
                        @endif
                    </div>
                </div>
                @endif

            </div>{{-- /.table-card --}}

        </main>
    </div>{{-- /.main --}}

    <script>
        /* ── Tanggal topbar ── */
        const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        const now    = new Date();
        document.getElementById('topbarDate').textContent =
            days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();

        /* ── Sidebar toggle (mobile) ── */
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('open');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('overlay').classList.remove('open');
        }

        /* ── Avatar dropdown ── */
        function toggleDropdown() {
            document.getElementById('avatarDropdown').classList.toggle('open');
        }
        document.addEventListener('click', function(e) {
            const btn = document.getElementById('avatarBtn');
            if (btn && !btn.contains(e.target)) {
                document.getElementById('avatarDropdown').classList.remove('open');
            }
        });

        /* ── Filter tabel (search) ── */
        function filterTable() {
            const val  = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#hafalanTable tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
            });
        }
    </script>

</body>
</html>