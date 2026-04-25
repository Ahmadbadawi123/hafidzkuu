<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin – Tahfidz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: #f0f7f2;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #0f2318;
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 40;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .sidebar-logo .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 38px; height: 38px;
            background: #16a34a;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            color: #fff;
        }

        .brand-name {
            color: #fff;
            font-weight: 700;
            font-size: 16px;
            line-height: 1.2;
        }
        .brand-sub {
            color: rgb(255, 255, 255);
            font-size: 11px;
            font-weight: 400;
        }

        .nav-section {
            padding: 20px 12px 8px;
            flex: 1;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: rgb(255, 255, 255);
            text-transform: uppercase;
            padding: 0 8px;
            margin-bottom: 8px;
            margin-top: 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: rgb(255, 255, 255);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 2px;
            text-decoration: none;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.07);
            color: #fff;
        }

        .nav-item.active {
            background: rgba(74,222,128,0.13);
            color: #4ade80;
        }

        .nav-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Sidebar footer user */
        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.07);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: #15803d;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .user-info .name {
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .user-info .role {
            color: rgba(255,255,255,0.38);
            font-size: 11px;
        }

        .logout-btn-sidebar {
            margin-left: auto;
            background: none;
            border: none;
            color: rgba(255,255,255,0.35);
            cursor: pointer;
            padding: 7px;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 17px;
            display: flex;
            align-items: center;
        }
        .logout-btn-sidebar:hover {
            color: #f87171;
            background: rgba(248,113,113,0.12);
        }

        /* Main layout */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #d1fae5;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-title h1 {
            font-size: 20px;
            font-weight: 700;
            color: #0f2318;
        }

        .topbar-title p {
            font-size: 13px;
            color: #5f7a68;
            margin-top: 1px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: #15803d;
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-primary:hover { background: #166534; }

        .btn-logout-top {
            background: #fff;
            color: #dc2626;
            border: 1.5px solid #fecaca;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-logout-top:hover {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        /* Page content */
        .page-body {
            padding: 28px 32px;
            flex: 1;
        }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px 22px 20px;
            border: 1px solid #e2ede6;
            position: relative;
            overflow: hidden;
            transition: box-shadow 0.2s;
        }

        .stat-card:hover { box-shadow: 0 4px 20px rgba(22,163,74,0.10); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
            background: #16a34a;
        }

        .stat-card.amber::before { background: #d97706; }
        .stat-card.teal::before  { background: #0891b2; }
        .stat-card.purple::before { background: #7c3aed; }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .stat-card .stat-icon       { background: #f0fdf4; color: #15803d; }
        .stat-card.amber .stat-icon { background: #fffbeb; color: #b45309; }
        .stat-card.teal .stat-icon  { background: #ecfeff; color: #0e7490; }
        .stat-card.purple .stat-icon{ background: #f5f3ff; color: #6d28d9; }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: #5f7a68;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-value        { color: #166534; }
        .stat-card.amber .stat-value  { color: #92400e; }
        .stat-card.teal .stat-value   { color: #164e63; }
        .stat-card.purple .stat-value { color: #4c1d95; }

        .stat-trend {
            margin-top: 10px;
            font-size: 12px;
            color: #5f7a68;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Quick menu */
        .section-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: start;
        }

        /* Table card */
        .card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2ede6;
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f2318;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i { color: #16a34a; font-size: 16px; }

        .card-badge {
            background: #f0fdf4;
            color: #15803d;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #bbf7d0;
        }

        /* Data table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead th {
            background: #f7fbf8;
            padding: 12px 20px;
            font-size: 11px;
            font-weight: 700;
            color: #5f7a68;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-align: left;
            border-bottom: 1px solid #e2ede6;
        }

        .data-table tbody td {
            padding: 14px 20px;
            font-size: 14px;
            color: #374151;
            border-bottom: 1px solid #f7fbf8;
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #f7fbf8; }

        .row-num {
            width: 28px; height: 28px;
            background: #f0fdf4;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: #15803d;
        }

        .student-name {
            font-weight: 600;
            color: #0f2318;
        }

        .nis-badge {
            background: #f8fafd;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
            padding: 2px 10px;
            border-radius: 6px;
            font-family: monospace;
        }

        .kelas-pill {
            background: #f0fdf4;
            color: #15803d;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 20px;
            border: 1px solid #bbf7d0;
        }

        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #5f7a68;
        }

        .empty-icon { font-size: 36px; margin-bottom: 12px; opacity: 0.4; }
        .empty-text { font-size: 14px; }

        /* Quick links sidebar */
        .quick-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2ede6;
            overflow: hidden;
        }

        .quick-header {
            padding: 18px 20px 14px;
            border-bottom: 1px solid #f0fdf4;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quick-header h3 {
            font-size: 14px;
            font-weight: 700;
            color: #0f2318;
        }

        .quick-header i { color: #16a34a; font-size: 15px; }

        .quick-list {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .quick-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #f7fbf8;
            text-decoration: none;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .quick-item:hover {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .quick-item-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .qi-green  { background: #dcfce7; color: #15803d; }
        .qi-amber  { background: #fef3c7; color: #92400e; }
        .qi-blue   { background: #e0f2fe; color: #075985; }
        .qi-purple { background: #f3e8ff; color: #6b21a8; }

        .quick-item-text .title {
            font-size: 13px;
            font-weight: 600;
            color: #0f2318;
        }

        .quick-item-text .desc {
            font-size: 11px;
            color: #5f7a68;
            margin-top: 1px;
        }

        .quick-arrow {
            margin-left: auto;
            color: #a7c4b0;
            font-size: 13px;
        }

        /* Mobile overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 35;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            color: #374151;
            font-size: 20px;
        }
        .hamburger:hover { background: #f0fdf4; }

        /* Responsive */
        @media (max-width: 1024px) {
            .section-grid { grid-template-columns: 1fr; }
            .quick-card { order: -1; }
            .quick-list {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-content { margin-left: 0; }
            .topbar { padding: 14px 20px; }
            .hamburger { display: block; }
            .page-body { padding: 20px 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .stat-value { font-size: 26px; }
            .quick-list { grid-template-columns: 1fr; }
            .data-table thead th:nth-child(3) { display: none; }
            .data-table tbody td:nth-child(3) { display: none; }
            .btn-logout-top span { display: none; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }

        /* ══ NAV GROUP & SUBMENU ══ */
.nav-group { margin-bottom: 2px; }

.nav-parent {
    cursor: pointer;
    user-select: none;
    justify-content: flex-start;
}

.nav-parent span {
    flex: 1;
}

.nav-arrow {
    font-size: 12px !important;
    width: auto !important;
    color: rgb(255, 255, 255);
    transition: transform 0.25s ease;
    margin-left: auto;
}

.nav-parent.open .nav-arrow {
    transform: rotate(180deg);
}

.nav-parent.open {
    background: rgba(255,255,255,0.07);
    color: #fff;
}

.nav-submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    padding-left: 12px;
}

.nav-submenu.open {
    max-height: 300px;
}

.nav-subitem {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 8px;
    color: rgb(255, 255, 255);
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
    margin-bottom: 2px;
    border-left: 2px solid rgba(255,255,255,0.08);
    margin-left: 8px;
}

.nav-subitem:hover {
    background: rgba(255,255,255,0.07);
    color: #fff;
    border-left-color: #4ade80;
}

.nav-subitem.active {
    background: rgba(74,222,128,0.10);
    color: #4ade80;
    border-left-color: #4ade80;
}

.nav-subitem i {
    font-size: 14px;
    width: 18px;
    text-align: center;
    flex-shrink: 0;
}
    </style>
</head>

<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="brand">
            <div class="logo-icon">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <div>
                <div class="brand-name">Tahfidz App</div>
                <div class="brand-sub">Monitoring Sistem</div>
            </div>
        </div>
    </div>

    <nav class="nav-section">
    <div class="nav-label">Menu Utama</div>

    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>
    <a href="{{ route('siswa') }}" class="nav-item {{ request()->routeIs('siswa') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Kelola Siswa
    </a>
    <a href="{{ route('hafalan.index') }}" class="nav-item {{ request()->routeIs('hafalan.*') ? 'active' : '' }}">
        <i class="bi bi-book-fill"></i> Input Hafalan
    </a>

    <!-- LAPORAN dengan submenu -->
    <div class="nav-group">
        <div class="nav-item nav-parent {{ request()->routeIs('laporan.*') ? 'open' : '' }}"
             id="laporanToggle" onclick="toggleLaporan()">
            <i class="bi bi-clipboard2-data-fill"></i>
            <span>Laporan</span>
            <i class="bi bi-chevron-down nav-arrow" id="laporanArrow"></i>
        </div>
        <div class="nav-submenu {{ request()->routeIs('laporan.*') ? 'open' : '' }}" id="laporanSubmenu">

     <a href="{{ route('laporan.siswa') }}"
       class="nav-subitem {{ request()->routeIs('laporan.siswa') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Laporan Data Siswa
    </a>

    <a href="{{ route('laporan.ujian') }}"
       class="nav-subitem {{ request()->routeIs('laporan.ujian.pdf') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Laporan Data Ujian
    </a>

    <a href="{{ route('laporan.saw') }}"
       class="nav-subitem {{ request()->routeIs('laporan.saw') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line-fill"></i> Laporan Hasil SAW
    </a>

    <a href="{{ route('laporan.rapor') }}"
   class="nav-subitem {{ request()->routeIs('laporan.rapor*') ? 'active' : '' }}">
    <i class="bi bi-book-fill"></i> Laporan Rapor Siswa
</a>
    </div>

    <a href="{{ route('hafalan.saw') }}" class="nav-item {{ request()->routeIs('hafalan.saw') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-fill"></i> Hasil SAW
    </a>
    <a href="{{ route('kriteria') }}" class="nav-item {{ request()->routeIs('kriteria') ? 'active' : '' }}">
        <i class="bi bi-sliders"></i> Kriteria
    </a>

    <div class="nav-label">Pengaturan</div>
    <a href="{{ route('pengaturan') }}" class="nav-item {{ request()->routeIs('pengaturan') ? 'active' : '' }}">
        <i class="bi bi-gear-fill"></i> Pengaturan
    </a>
</nav>

    <!-- User info + logout -->
    <div class="sidebar-user">
        <div class="avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div class="user-info">
            <div class="name">{{ auth()->user()->name }}</div>
            <div class="role">Administrator</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn-sidebar" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <header class="topbar">
        <div style="display: flex; align-items: center; gap: 14px;">
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-title">
                <h1>Dashboard</h1>
                <p>Selamat datang kembali, {{ auth()->user()->name }} 👋</p>
            </div>
        </div>

        <div class="topbar-actions">
          <a href="{{ route('siswa') }}" id="btnTambah" class="btn-primary">
            <i class="bi bi-person-plus-fill"></i>
                <span>Tambah Siswa</span>
            </a>

            
            <!-- Tombol Logout Topbar -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout-top">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </header>

    <!-- PAGE BODY -->
    <main class="page-body">

        <!-- STAT CARDS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value">{{ $totalSiswa ?? 0 }}</div>
                <div class="stat-trend">
                    <i class="bi bi-arrow-up-circle-fill" style="color:#16a34a"></i>
                    Siswa terdaftar aktif
                </div>
            </div>

            <div class="stat-card amber">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-label">Total Hafalan</div>
                <div class="stat-value">{{ $totalHafalan ?? 0 }}</div>
                <div class="stat-trend">
                    <i class="bi bi-check-circle-fill" style="color:#d97706"></i>
                    Catatan hafalan tercatat
                </div>
            </div>

            <div class="stat-card teal">
                <div class="stat-icon"><i class="bi bi-building-fill"></i></div>
                <div class="stat-label">Total Kelas</div>
                <div class="stat-value">{{ $totalKelas ?? 0 }}</div>
                <div class="stat-trend">
                    <i class="bi bi-mortarboard-fill" style="color:#0891b2"></i>
                    Kelas aktif
                </div>
            </div>

            <div class="stat-card purple">
                <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="stat-label">Rata-rata Hafalan</div>
                <div class="stat-value">{{ $rataHafalan ?? 0 }}</div>
                <div class="stat-trend">
                    <i class="bi bi-bar-chart-fill" style="color:#7c3aed"></i>
                    Halaman per siswa
                </div>
            </div>

        </div>

        <!-- TABLE + QUICK LINKS -->
        <div class="section-grid">

            <!-- TABLE -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">
                        <i class="bi bi-table"></i>
                        Data Siswa Terbaru
                    </span>
                    <span class="card-badge">
                        {{ count($siswa ?? []) }} siswa
                    </span>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa ?? [] as $i => $s)
                        <tr>
                            <td><div class="row-num">{{ $i + 1 }}</div></td>
                            <td><div class="student-name">{{ $s->nama }}</div></td>
                            <td><span class="nis-badge">{{ $s->nis }}</span></td>
                            <td><span class="kelas-pill">{{ $s->kelas }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-folder2-open"></i>
                                    </div>
                                    <div class="empty-text">Belum ada data siswa</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- QUICK LINKS -->
            <div class="quick-card">
                <div class="quick-header">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <h3>Menu Cepat</h3>
                </div>
                <div class="quick-list">
                    <a href="{{route('siswa')}}" class="quick-item">
                        <div class="quick-item-icon qi-green">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="quick-item-text">
                            <div class="title">Kelola Siswa</div>
                            <div class="desc">Tambah & edit data siswa</div>
                        </div>
                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                    <a href="{{route('hafalan.index')}}" class="quick-item">
                        <div class="quick-item-icon qi-amber">
                            <i class="bi bi-book-fill"></i>
                        </div>
                        <div class="quick-item-text">
                            <div class="title">Input Hafalan</div>
                            <div class="desc">Catat progress hafalan</div>
                        </div>
                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                    <a href="#" class="quick-item">
                        <div class="quick-item-icon qi-blue">
                            <i class="bi bi-clipboard2-data-fill"></i>
                        </div>
                        <div class="quick-item-text">
                            <div class="title">Laporan</div>
                            <div class="desc">Lihat & unduh laporan</div>
                        </div>
                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                    <a href="#" class="quick-item">
                        <div class="quick-item-icon qi-purple">
                            <i class="bi bi-gear-fill"></i>
                        </div>
                        <div class="quick-item-text">
                            <div class="title">Pengaturan</div>
                            <div class="desc">Konfigurasi sistem</div>
                        </div>
                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    }


    function toggleLaporan() {
    const submenu = document.getElementById('laporanSubmenu');
    const toggle  = document.getElementById('laporanToggle');

    submenu.classList.toggle('open');
    toggle.classList.toggle('open');
}

// Auto-buka submenu jika halaman aktif adalah salah satu sub-laporan
document.addEventListener('DOMContentLoaded', function () {
    const activeSubItem = document.querySelector('.nav-subitem.active');
    if (activeSubItem) {
        document.getElementById('laporanSubmenu').classList.add('open');
        document.getElementById('laporanToggle').classList.add('open');
    }
});
</script>

</body>
</html>