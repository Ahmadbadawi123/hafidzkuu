<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kriteria & Bobot – Tahfidz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark:   #0f2318;
            --green-main:   #166534;
            --green-mid:    #16a34a;
            --green-light:  #22c55e;
            --green-pale:   #dcfce7;
            --green-50:     #f0fdf4;
            --green-accent: #86efac;
            --border:       #d1e7d9;
            --sidebar-w:    260px;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
        body { background: #f0f7f2; min-height: 100vh; margin: 0; }

        /* ══ SIDEBAR ══ */
        .sidebar {
            width: var(--sidebar-w); background: var(--green-dark);
            min-height: 100vh; position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 40; transition: transform 0.3s ease;
        }
        .sidebar-logo { padding: 28px 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.07); }
        .sidebar-logo .brand { display: flex; align-items: center; gap: 10px; }
        .logo-icon {
            width: 38px; height: 38px; background: var(--green-mid);
            border-radius: 10px; display: flex; align-items: center;
            justify-content: center; font-size: 18px; color: #fff;
        }
        .brand-name { color: #fff; font-weight: 700; font-size: 16px; line-height: 1.2; }
        .brand-sub  { color: rgb(255, 255, 255); font-size: 11px; }
        .nav-section { padding: 20px 12px 8px; flex: 1; }
        .nav-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.1em;
            color: rgb(255, 255, 255); text-transform: uppercase;
            padding: 0 8px; margin-bottom: 8px; margin-top: 16px; display: block;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            color: rgb(255, 255, 255); font-size: 14px; font-weight: 500;
            cursor: pointer; transition: all 0.2s; margin-bottom: 2px; text-decoration: none;
        }
        .nav-item:hover  { background: rgba(255,255,255,0.07); color: #fff; }
        .nav-item.active { background: rgba(74,222,128,0.13); color: #4ade80; }
        .nav-item i { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
        .sidebar-user {
            padding: 16px; border-top: 1px solid rgba(255,255,255,0.07);
            display: flex; align-items: center; gap: 10px;
        }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%; background: var(--green-main);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 13px; flex-shrink: 0;
        }
        .user-info .name { color: #fff; font-size: 13px; font-weight: 600; }
        .user-info .role { color: rgb(255, 255, 255); font-size: 11px; }
        .logout-btn-sidebar {
            margin-left: auto; background: none; border: none;
            color: rgba(255,255,255,0.35); cursor: pointer; padding: 7px;
            border-radius: 8px; transition: all 0.2s; font-size: 17px;
            display: flex; align-items: center;
        }
        .logout-btn-sidebar:hover { color: #f87171; background: rgba(248,113,113,0.12); }
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5); z-index: 35;
        }
        .sidebar-overlay.open { display: block; }

        /* ══ HAMBURGER ══ */
        .hamburger {
            display: none; flex-direction: column; justify-content: center;
            align-items: center; gap: 5px; width: 38px; height: 38px;
            background: #fff; border: 1.5px solid var(--border);
            border-radius: 10px; cursor: pointer; padding: 0; transition: all 0.2s; flex-shrink: 0;
        }
        .hamburger:hover { background: var(--green-50); border-color: var(--green-accent); }
        .hamburger .bar {
            width: 16px; height: 2px; background: var(--green-main);
            border-radius: 2px; transition: all 0.3s ease; transform-origin: center;
        }
        .hamburger.is-open .bar:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.is-open .bar:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .hamburger.is-open .bar:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* ══ MAIN LAYOUT ══ */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            background: #fff; border-bottom: 1px solid #d1fae5;
            padding: 14px 28px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 30;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-title h1 { font-size: 20px; font-weight: 700; color: var(--green-dark); margin: 0; }
        .topbar-title p  { font-size: 13px; color: #5f7a68; margin: 2px 0 0; }
        .page-body { padding: 28px 32px; flex: 1; }

        /* ══ ALERT ══ */
        .alert-green { background: var(--green-50); border: 1px solid var(--green-accent); border-radius: 12px; padding: 13px 18px; color: var(--green-main); font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .alert-red   { background: #fef2f2; border: 1px solid #fca5a5; border-radius: 12px; padding: 13px 18px; color: #dc2626; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }

        /* ══ INFO BOBOT CARD ══ */
        .bobot-info {
            background: linear-gradient(135deg, var(--green-dark) 0%, var(--green-main) 100%);
            border-radius: 18px; padding: 24px 28px; margin-bottom: 24px;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 16px; position: relative; overflow: hidden;
        }
        .bobot-info::before {
            content: ''; position: absolute; right: -20px; top: -30px;
            width: 180px; height: 180px; border-radius: 50%;
            background: rgba(255,255,255,0.05); pointer-events: none;
        }
        .bobot-info-text h2 { color: #fff; font-size: 18px; font-weight: 700; margin: 0 0 4px; }
        .bobot-info-text p  { color: rgba(255,255,255,0.65); font-size: 13px; margin: 0; }
        .bobot-chips { display: flex; gap: 8px; flex-wrap: wrap; }
        .bobot-chip {
            background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px; padding: 5px 14px;
            font-size: 12px; font-weight: 600; color: #fff;
            display: flex; align-items: center; gap: 5px;
        }
        .bobot-chip.valid   { background: rgba(34,197,94,0.25); border-color: rgba(34,197,94,0.4); }
        .bobot-chip.invalid { background: rgba(239,68,68,0.25); border-color: rgba(239,68,68,0.4); }

        /* ══ TWO COLUMN LAYOUT ══ */
        .content-grid { display: grid; grid-template-columns: 340px 1fr; gap: 24px; align-items: start; }

        /* ══ FORM CARD (TAMBAH) ══ */
        .form-card { background: #fff; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; }
        .form-card-head { padding: 18px 22px; border-bottom: 1px solid #edf7f0; display: flex; align-items: center; gap: 10px; }
        .fhead-icon { width: 36px; height: 36px; border-radius: 10px; background: var(--green-pale); color: var(--green-main); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .fhead-title { font-size: 14px; font-weight: 700; color: var(--green-dark); }
        .fhead-sub   { font-size: 12px; color: #9ca3af; }
        .form-card-body { padding: 22px; }

        .label-custom { font-size: 12px; font-weight: 700; color: #4b5563; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; display: block; }
        .input-custom {
            border: 1.5px solid var(--border); border-radius: 10px;
            padding: 10px 14px; font-size: 14px; font-family: inherit;
            width: 100%; outline: none; background: #f6faf7; color: var(--green-dark);
            transition: border 0.2s, box-shadow 0.2s;
        }
        .input-custom:focus { border-color: var(--green-light); box-shadow: 0 0 0 3px rgba(34,197,94,0.14); background: #fff; }
        .input-custom::placeholder { color: #c4ccca; }

        /* bobot slider */
        .bobot-slider-wrap { margin-top: 8px; }
        .bobot-range {
            width: 100%; height: 6px; appearance: none;
            background: linear-gradient(90deg, var(--green-mid) 0%, var(--border) 0%);
            border-radius: 4px; outline: none; cursor: pointer;
            transition: background 0.2s;
        }
        .bobot-range::-webkit-slider-thumb { appearance: none; width: 18px; height: 18px; border-radius: 50%; background: var(--green-mid); cursor: pointer; border: 3px solid #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.15); }
        .bobot-range::-moz-range-thumb    { width: 18px; height: 18px; border-radius: 50%; background: var(--green-mid); cursor: pointer; border: 3px solid #fff; }
        .bobot-display { display: flex; align-items: center; justify-content: space-between; margin-top: 6px; }
        .bobot-val { font-size: 22px; font-weight: 800; color: var(--green-mid); }
        .bobot-pct { font-size: 12px; color: #9ca3af; font-weight: 600; }

        .btn-green {
            background: var(--green-mid); color: #fff; border: none;
            padding: 11px 22px; border-radius: 10px; font-size: 14px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; gap: 8px;
            font-family: inherit; transition: all 0.2s; width: 100%; justify-content: center;
        }
        .btn-green:hover { background: var(--green-main); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,163,74,0.25); }

        /* ══ TABLE CARD ══ */
        .table-card { background: #fff; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; }
        .table-card-head {
            padding: 18px 22px; border-bottom: 1px solid #edf7f0;
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
        }
        .table-title { font-size: 15px; font-weight: 700; color: var(--green-dark); display: flex; align-items: center; gap: 8px; }
        .table-title i { color: var(--green-mid); }
        .badge-count { background: var(--green-pale); color: var(--green-main); font-size: 11px; font-weight: 700; padding: 3px 11px; border-radius: 20px; border: 1px solid var(--green-accent); }

        .kriteria-table { width: 100%; border-collapse: collapse; }
        .kriteria-table thead th {
            background: #f4faf6; padding: 12px 18px; font-size: 10px; font-weight: 800;
            color: #6b7280; text-transform: uppercase; letter-spacing: 0.07em;
            text-align: left; border-bottom: 1.5px solid var(--border); white-space: nowrap;
        }
        .kriteria-table tbody td { padding: 0; border-bottom: 1px solid #f4faf6; vertical-align: middle; }
        .kriteria-table tbody tr:last-child td { border-bottom: none; }
        .kriteria-table tbody tr:hover td { background: #f9fefb; }
        .td-inner { padding: 13px 18px; display: flex; align-items: center; }

        /* inline edit form */
        .edit-form { display: contents; }
        .edit-input {
            border: 1.5px solid var(--border); border-radius: 9px;
            padding: 7px 12px; font-size: 13px; font-family: inherit;
            background: #f6faf7; color: var(--green-dark); outline: none;
            transition: border 0.2s, box-shadow 0.2s; width: 100%;
        }
        .edit-input:focus { border-color: var(--green-light); box-shadow: 0 0 0 3px rgba(34,197,94,0.12); background: #fff; }

        /* row number */
        .row-num { width: 28px; height: 28px; background: var(--green-50); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: var(--green-mid); flex-shrink: 0; }

        /* bobot bar in table */
        .bobot-cell { min-width: 150px; }
        .bobot-cell-val { font-size: 14px; font-weight: 700; color: var(--green-dark); margin-bottom: 4px; }
        .bobot-bar-track { background: #e5e7eb; border-radius: 6px; height: 6px; overflow: hidden; }
        .bobot-bar-fill  { height: 100%; border-radius: 6px; background: linear-gradient(90deg, var(--green-light), var(--green-mid)); transition: width 0.4s; }

        /* action buttons */
        .btn-act { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; border: 1.5px solid transparent; cursor: pointer; transition: all 0.15s; font-family: inherit; white-space: nowrap; }
        .btn-save { background: var(--green-50); color: var(--green-main); border-color: var(--green-accent); }
        .btn-save:hover { background: var(--green-pale); }
        .btn-del  { background: #fff5f5; color: #dc2626; border-color: #fecaca; }
        .btn-del:hover  { background: #fee2e2; }

        .table-foot { padding: 12px 22px; border-top: 1px solid #edf7f0; background: #fafcfb; display: flex; align-items: center; justify-content: space-between; }
        .table-foot span { font-size: 12px; color: #9ca3af; font-weight: 500; }

        /* total bobot indicator */
        .total-bobot-bar {
            background: var(--green-50); border: 1px solid var(--border);
            border-radius: 14px; padding: 16px 20px; margin-bottom: 20px;
        }
        .total-bar-track { background: #d1e7d9; border-radius: 20px; height: 10px; overflow: hidden; margin-top: 8px; }
        .total-bar-fill  { height: 100%; border-radius: 20px; transition: width 0.4s, background 0.4s; }
        .bar-ok   { background: linear-gradient(90deg, var(--green-light), var(--green-mid)); }
        .bar-over { background: linear-gradient(90deg, #f87171, #dc2626); }
        .bar-under { background: linear-gradient(90deg, #fbbf24, #d97706); }

        /* empty state */
        .empty-box { text-align: center; padding: 52px 20px; }
        .empty-icon-wrap { width: 68px; height: 68px; background: var(--green-50); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 28px; color: var(--green-accent); }
        .empty-title { font-size: 14px; font-weight: 700; color: #374151; margin-bottom: 4px; }
        .empty-sub   { font-size: 12px; color: #9ca3af; }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 1100px) { .content-grid { grid-template-columns: 1fr; } }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .topbar { padding: 12px 16px; }
            .hamburger { display: flex; }
            .page-body { padding: 16px; }
            .kriteria-table thead th:nth-child(3),
            .kriteria-table tbody td:nth-child(3) { display: none; }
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

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="brand">
            <div class="logo-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div>
                <div class="brand-name">Tahfidz App</div>
                <div class="brand-sub">Monitoring Sistem</div>
            </div>
        </div>
    </div>

    <nav class="nav-section">
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}"    class="nav-item"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
        <a href="{{ route('siswa') }}"        class="nav-item"><i class="bi bi-people-fill"></i> Kelola Siswa</a>
        <a href="{{ route('hafalan.index') }}" class="nav-item"><i class="bi bi-book-fill"></i> Input Hafalan</a>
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

<a href="{{route('laporan.ujian')}}"
   class="nav-subitem {{ request()->routeIs('laporan.ujian') ? 'active' : '' }}">
    <i class="bi bi-journal-check"></i> Laporan Data Ujian
</a>

<a href="{{route('laporan.saw')}}"
   class="nav-subitem {{ request()->routeIs('laporan.saw') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-line-fill"></i> Laporan Hasil SAW
</a>

<a href=""
   class="nav-subitem {{ request()->routeIs('laporan.rapor') ? 'active' : '' }}">
    <i class="bi bi-book-fill"></i> Laporan Rapor Siswa
</a>

</div>
    </div>
        <a href="{{ route('hafalan.saw') }}"  class="nav-item"><i class="bi bi-bar-chart-fill"></i> Hasil SAW</a>
        <a href="{{ route('kriteria') }}"     class="nav-item active"><i class="bi bi-sliders"></i> Kriteria</a>
        <div class="nav-label">Pengaturan</div>
        <a href="{{ route('pengaturan') }}"   class="nav-item"><i class="bi bi-gear-fill"></i> Pengaturan</a>
    </nav>

    <div class="sidebar-user">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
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

<!-- MAIN -->
<div class="main-content">
    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
            <div class="topbar-title">
                <h1>Kriteria &amp; Bobot</h1>
                <p>Kelola kriteria dan bobot penilaian metode SAW</p>
            </div>
        </div>
        <a href="{{ route('hafalan.saw') }}" style="background:#15803d;color:#fff;border:none;padding:9px 18px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:7px;text-decoration:none;transition:background 0.2s;">
            <i class="bi bi-trophy-fill"></i> Lihat Ranking SAW
        </a>
    </header>

    <main class="page-body">

        @if(session('success'))
        <div class="alert-green"><i class="bi bi-check-circle-fill fs-5"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert-red"><i class="bi bi-x-circle-fill fs-5"></i> {{ session('error') }}</div>
        @endif

        {{-- HERO BOBOT INFO --}}
        <div class="bobot-info">
            <div class="bobot-info-text">
                <h2><i class="bi bi-sliders me-2"></i> Manajemen Kriteria SAW</h2>
                <p>Total bobot semua kriteria harus berjumlah <strong style="color:#86efac">1.0 (100%)</strong> agar perhitungan SAW valid</p>
            </div>
            <div class="bobot-chips">
                @php $totalBobot = collect($kriteria)->sum('bobot'); @endphp
                <div class="bobot-chip {{ abs($totalBobot - 1) < 0.001 ? 'valid' : 'invalid' }}">
                    <i class="bi bi-{{ abs($totalBobot - 1) < 0.001 ? 'check-circle-fill' : 'exclamation-circle-fill' }}"></i>
                    Total: {{ number_format($totalBobot, 2) }}
                </div>
                <div class="bobot-chip">
                    <i class="bi bi-list-check"></i>
                    {{ count($kriteria) }} Kriteria
                </div>
                <div class="bobot-chip">
                    <i class="bi bi-calculator"></i>
                    Metode SAW
                </div>
            </div>
        </div>

        <div class="content-grid">

            {{-- ══ FORM TAMBAH ══ --}}
            <div>
                <div class="form-card">
                    <div class="form-card-head">
                        <div class="fhead-icon"><i class="bi bi-plus-circle-fill"></i></div>
                        <div>
                            <div class="fhead-title">Tambah Kriteria Baru</div>
                            <div class="fhead-sub">Isi nama dan bobot kriteria</div>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <form action="/admin/kriteria/store" method="POST" id="formTambah">
                            @csrf

                            <div class="mb-3">
                                <label class="label-custom"><i class="bi bi-tag me-1"></i> Nama Kriteria</label>
                                <input type="text" name="nama_kriteria" class="input-custom"
                                    placeholder="Contoh: Naghom, Tajwid…"
                                    value="{{ old('nama_kriteria') }}" required>
                                @error('nama_kriteria')
                                    <small style="color:#dc2626;font-size:12px;margin-top:4px;display:block">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="label-custom"><i class="bi bi-percent me-1"></i> Bobot (0.0 – 1.0)</label>
                                <div class="bobot-slider-wrap">
                                    <input type="range" class="bobot-range" id="bobotSlider"
                                        min="0" max="1" step="0.01" value="{{ old('bobot', 0.2) }}"
                                        oninput="updateSlider(this)">
                                    <div class="bobot-display">
                                        <div>
                                            <div class="bobot-val" id="sliderVal">{{ old('bobot', '0.20') }}</div>
                                            <div class="bobot-pct" id="sliderPct">20%</div>
                                        </div>
                                        <input type="number" name="bobot" id="bobotInput"
                                            class="input-custom" style="width:100px;text-align:center;"
                                            value="{{ old('bobot', '0.20') }}" min="0" max="1" step="0.01"
                                            oninput="syncFromInput(this)" required>
                                    </div>
                                </div>
                                @error('bobot')
                                    <small style="color:#dc2626;font-size:12px;margin-top:4px;display:block">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- TOTAL BOBOT PREVIEW --}}
                            <div class="total-bobot-bar mb-4" id="totalBobotWrap">
                                <div style="display:flex;align-items:center;justify-content:space-between;">
                                    <span style="font-size:13px;font-weight:700;color:var(--green-dark)">
                                        <i class="bi bi-bar-chart-line me-1 text-success"></i> Total Bobot Setelah Ditambah
                                    </span>
                                    <span style="font-size:16px;font-weight:800;color:var(--green-mid)" id="totalAfter">–</span>
                                </div>
                                <div class="total-bar-track">
                                    <div class="total-bar-fill bar-ok" id="totalAfterBar" style="width:0%"></div>
                                </div>
                                <div style="display:flex;justify-content:space-between;margin-top:5px;">
                                    <small class="text-muted">Saat ini: {{ number_format($totalBobot, 2) }}</small>
                                    <small class="text-muted">Target: 1.00</small>
                                </div>
                            </div>

                            <button type="submit" class="btn-green">
                                <i class="bi bi-plus-lg"></i> Tambah Kriteria
                            </button>
                        </form>
                    </div>
                </div>

                {{-- BOBOT GUIDE --}}
                <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:18px 20px;margin-top:16px;">
                    <div style="font-size:13px;font-weight:700;color:var(--green-dark);margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                        <i class="bi bi-lightbulb-fill" style="color:#f59e0b"></i> Tips Bobot
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:13px;">
                            <span style="color:#6b7280;">5 Kriteria Merata</span>
                            <span style="font-weight:700;color:var(--green-mid);background:var(--green-50);padding:2px 10px;border-radius:20px;font-size:12px;">0.20 × 5 = 1.00</span>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:13px;">
                            <span style="color:#6b7280;">4 Kriteria Merata</span>
                            <span style="font-weight:700;color:#0e7490;background:#ecfeff;padding:2px 10px;border-radius:20px;font-size:12px;">0.25 × 4 = 1.00</span>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:13px;">
                            <span style="color:#6b7280;">2 Kriteria Merata</span>
                            <span style="font-weight:700;color:#6d28d9;background:#f5f3ff;padding:2px 10px;border-radius:20px;font-size:12px;">0.50 × 2 = 1.00</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══ TABLE ══ --}}
            <div class="table-card">
                <div class="table-card-head">
                    <div>
                        <div class="table-title"><i class="bi bi-table"></i> Data Kriteria</div>
                    </div>
                    <span class="badge-count" id="kriteriaCount">{{ count($kriteria) }} kriteria</span>
                </div>

                <div class="table-responsive">
                    <table class="kriteria-table">
                        <thead>
                            <tr>
                                <th style="width:52px">No</th>
                                <th>Nama Kriteria</th>
                                <th style="min-width:160px">Bobot</th>
                                <th style="min-width:160px">Distribusi</th>
                                <th class="text-center" style="width:160px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kriteria as $i => $d)
                            <tr>
                                <td>
                                    <div class="td-inner">
                                        <div class="row-num">{{ $i + 1 }}</div>
                                    </div>
                                </td>

                                {{-- INLINE EDIT FORM --}}
                                <form action="/admin/kriteria/update/{{ $d->id }}" method="POST" class="edit-form">
                                    @csrf

                                    <td>
                                        <div class="td-inner">
                                            <input type="text" name="nama_kriteria"
                                                class="edit-input"
                                                value="{{ $d->nama_kriteria }}" required>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="td-inner">
                                            <input type="number" name="bobot"
                                                class="edit-input"
                                                value="{{ $d->bobot }}"
                                                min="0" max="1" step="0.01"
                                                style="width:90px" required>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="td-inner">
                                            <div class="bobot-cell" style="width:100%">
                                                <div class="bobot-cell-val">{{ number_format($d->bobot * 100, 0) }}%</div>
                                                <div class="bobot-bar-track">
                                                    <div class="bobot-bar-fill" style="width:{{ $d->bobot * 100 }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="td-inner" style="justify-content:center;gap:6px;">
                                            <button type="submit" class="btn-act btn-save">
                                                <i class="bi bi-floppy-fill"></i> Simpan
                                            </button>
                                        </div>
                                    </td>
                                </form>

                                {{-- Hapus di form terpisah --}}
                                {{-- Note: pakai route GET sesuai pattern dari view asal --}}
                                {{-- Ganti ke DELETE method jika controller sudah mendukung --}}
                                @if(false) {{-- placeholder; uncomment sesuai kebutuhan --}} @endif
                                <script>
                                    // patch: hapus button diinjek di bawah setelah render
                                </script>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-box">
                                        <div class="empty-icon-wrap"><i class="bi bi-sliders"></i></div>
                                        <div class="empty-title">Belum ada kriteria</div>
                                        <div class="empty-sub">Tambah kriteria baru menggunakan form di samping</div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- INJECT hapus button secara terpisah menggunakan JS --}}
                @foreach($kriteria as $d)
                <script>
                    (function() {
                        const rows = document.querySelectorAll('.kriteria-table tbody tr');
                        const idx  = {{ $loop->index }};
                        const row  = rows[idx];
                        if (!row) return;
                        const actionCell = row.querySelector('.td-inner:last-of-type');
                        if (!actionCell) return;
                        const form = document.createElement('form');
                        form.action = '/admin/kriteria/delete/{{ $d->id }}';
                        form.method = 'GET'; // sesuai pattern asal; ganti ke POST+_method DELETE jika perlu
                        form.innerHTML = `<button type="button" class="btn-act btn-del" onclick="if(confirm('Yakin hapus kriteria ini?')) this.closest('form').submit()">
                            <i class="bi bi-trash"></i>
                        </button>`;
                        actionCell.appendChild(form.querySelector('button'));
                        // tambahkan handler form secara manual
                        const btn = actionCell.querySelector('.btn-del');
                        btn.onclick = function() {
                            if (!confirm('Yakin ingin menghapus kriteria "{{ $d->nama_kriteria }}"?')) return;
                            window.location.href = '/admin/kriteria/delete/{{ $d->id }}';
                        };
                    })();
                </script>
                @endforeach

                <div class="table-foot">
                    <span>Total Bobot: <strong style="color:{{ abs($totalBobot - 1) < 0.001 ? 'var(--green-mid)' : '#dc2626' }}">{{ number_format($totalBobot, 2) }}</strong>
                        @if(abs($totalBobot - 1) < 0.001)
                            <i class="bi bi-check-circle-fill text-success ms-1"></i>
                        @else
                            <i class="bi bi-exclamation-circle-fill text-danger ms-1"></i> (Harus = 1.00)
                        @endif
                    </span>
                    <span>{{ count($kriteria) }} kriteria terdaftar</span>
                </div>
            </div>

        </div>{{-- end content-grid --}}
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /* ── HAMBURGER ── */
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
        document.getElementById('hamburgerBtn').classList.toggle('is-open');
    }

    /* ── SLIDER SYNC ── */
    const currentTotal = {{ $totalBobot }};

    function updateSlider(slider) {
        const val = parseFloat(slider.value);
        document.getElementById('sliderVal').textContent = val.toFixed(2);
        document.getElementById('sliderPct').textContent = Math.round(val * 100) + '%';
        document.getElementById('bobotInput').value      = val.toFixed(2);
        slider.style.background = `linear-gradient(90deg, var(--green-mid) ${val * 100}%, var(--border) ${val * 100}%)`;
        updateTotalPreview(val);
    }

    function syncFromInput(input) {
        const val = Math.min(1, Math.max(0, parseFloat(input.value) || 0));
        document.getElementById('bobotSlider').value     = val;
        document.getElementById('sliderVal').textContent  = val.toFixed(2);
        document.getElementById('sliderPct').textContent  = Math.round(val * 100) + '%';
        document.getElementById('bobotSlider').style.background = `linear-gradient(90deg, var(--green-mid) ${val * 100}%, var(--border) ${val * 100}%)`;
        updateTotalPreview(val);
    }

    function updateTotalPreview(newBobot) {
        const after = currentTotal + newBobot;
        const pct   = Math.min(after * 100, 100);
        const el    = document.getElementById('totalAfter');
        const bar   = document.getElementById('totalAfterBar');
        if (el)  el.textContent  = after.toFixed(2);
        if (bar) {
            bar.style.width = pct + '%';
            bar.className   = 'total-bar-fill ' + (Math.abs(after - 1) < 0.001 ? 'bar-ok' : after > 1 ? 'bar-over' : 'bar-under');
        }
    }

    /* init on load */
    const initSlider = document.getElementById('bobotSlider');
    if (initSlider) updateSlider(initSlider);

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