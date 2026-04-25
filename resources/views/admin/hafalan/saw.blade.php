{{-- resources/views/admin/hafalan/saw.blade.php --}}
{{-- Pastikan controller mengirim: return view('admin.hafalan.saw', ['hasil' => $ranking]); --}}
@php
    // Fallback aman: support $hasil ATAU $ranking dari controller
    $hasil = $hasil ?? $ranking ?? [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil SAW – Tahfidz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 252px;
            --ink:    #0d1f12;
            --ink-2:  #2d4035;
            --ink-3:  #4a6355;
            --muted:  #7a9285;
            --line:   #e4ede7;
            --surf:   #f6faf7;
            --white:  #ffffff;
            --g1: #0a4726; --g2: #146b38; --g3: #22a05a;
            --g4: #4ec886; --g5: #c4f0d8; --g6: #edfaf2;
            --gold:   #c9922a;
            --silver: #64748b;
            --bronze: #a16207;
            --red:    #c53030;
            --r: 12px; --rl: 16px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #eef4ef;
            background-image:
                radial-gradient(circle at 15% 0%, rgba(34,160,90,.06) 0%, transparent 50%),
                radial-gradient(circle at 85% 100%, rgba(10,71,38,.04) 0%, transparent 50%);
            min-height: 100vh;
            color: var(--ink);
        }

        /* ════ SIDEBAR ════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--g1);
            background-image: linear-gradient(175deg, #0a4726 0%, #0c3d20 60%, #071a0e 100%);
            min-height: 100vh;
            position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 1040;
            transition: transform .28s cubic-bezier(.4,0,.2,1);
        }
        .sidebar::before {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='20' cy='20' r='1' fill='rgba(255,255,255,0.025)'/%3E%3C/svg%3E");
            pointer-events: none;
        }
        .sb-brand {
            padding: 26px 20px 22px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            display: flex; align-items: center; gap: 12px; position: relative;
        }
        .sb-emblem {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, var(--g3), var(--g4));
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; color: #fff;
            box-shadow: 0 4px 12px rgba(34,160,90,.35); flex-shrink: 0;
        }
        .sb-text strong { display: block; color: #fff; font-size: 15px; font-weight: 600; line-height: 1.2; }
        .sb-text span   { font-size: 11px; color: rgb(255, 255, 255); }

        .sb-nav { flex: 1; overflow-y: auto; padding: 16px 12px 8px; }
        .sb-nav::-webkit-scrollbar { width: 3px; }
        .sb-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 3px; }

        .sb-section {
            font-size: 9.5px; font-weight: 700; letter-spacing: .14em;
            color: rgb(255, 255, 255); text-transform: uppercase;
            padding: 16px 10px 6px; display: block;
        }
        .sb-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 11px; border-radius: 9px;
            color: rgb(255, 255, 255); font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .18s; margin-bottom: 1px;
        }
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
        .sb-sublink {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 11px; border-radius: 7px;
            color: rgb(255, 255, 255); font-size: 12.5px; font-weight: 500;
            text-decoration: none; transition: all .18s; margin-bottom: 1px;
            border-left: 2px solid rgba(255,255,255,.06); margin-left: 8px;
        }
        .sb-sublink i { font-size: 13px; width: 16px; text-align: center; }
        .sb-sublink:hover  { background: rgba(255,255,255,.06); color: rgba(255,255,255,.8); border-left-color: rgba(255,255,255,.2); }
        .sb-sublink.active { color: var(--g4); background: rgba(78,200,134,.08); border-left-color: var(--g4); }

        .sb-footer {
            padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.06);
            display: flex; align-items: center; gap: 10px;
        }
        .sb-av {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--g2), var(--g3));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 12px; flex-shrink: 0;
            border: 1.5px solid rgba(255,255,255,.15);
        }
        .sb-uname { color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.2; }
        .sb-urole { color: rgb(255, 255, 255); font-size: 10.5px; }
        .sb-logout {
            margin-left: auto; background: none; border: none;
            color: rgb(255, 255, 255); cursor: pointer; padding: 7px;
            border-radius: 8px; font-size: 16px; display: flex; align-items: center; transition: all .18s;
        }
        .sb-logout:hover { color: #f87171; background: rgba(248,113,113,.1); }

        /* ════ LAYOUT ════ */
        .shell { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            background: rgba(255,255,255,.92); backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            padding: 0 32px; height: 62px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .topbar-l { display: flex; align-items: center; gap: 14px; }
        .btn-ham { display: none; background: none; border: none; font-size: 20px; color: var(--ink-2); cursor: pointer; padding: 5px; border-radius: 7px; }
        .btn-ham:hover { background: var(--surf); }
        .tb-title h1 { font-size: 17px; font-weight: 600; color: var(--ink); margin: 0; }
        .tb-title p  { font-size: 11.5px; color: var(--muted); margin: 0; }

        .btn-laporan {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--g2);
            background-image: linear-gradient(135deg, var(--g2), var(--g1));
            color: #fff; border: none; padding: 9px 20px;
            border-radius: 9px; font-family: inherit;
            font-size: 13px; font-weight: 700; cursor: pointer;
            text-decoration: none; transition: all .2s;
            box-shadow: 0 3px 12px rgba(20,107,56,.25);
        }
        .btn-laporan:hover { box-shadow: 0 5px 18px rgba(20,107,56,.35); transform: translateY(-1px); color: #fff; }

        /* ════ PAGE BODY ════ */
        .page-body { padding: 28px 32px; flex: 1; }

        /* ════ INFO BANNER ════ */
        .info-banner {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--rl); padding: 18px 22px; margin-bottom: 22px;
            display: flex; align-items: flex-start; gap: 14px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }
        .info-icon {
            width: 42px; height: 42px; border-radius: 10px;
            background: var(--g6); border: 1px solid var(--g5);
            color: var(--g2); display: flex; align-items: center; justify-content: center;
            font-size: 19px; flex-shrink: 0;
        }
        .info-title { font-size: 14.5px; font-weight: 700; color: var(--ink); margin-bottom: 5px; }
        .info-desc  { font-size: 13px; color: var(--muted); line-height: 1.65; }
        .info-desc strong { color: var(--g2); }

        /* ════ STATS ROW ════ */
        .stats-row {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 12px; margin-bottom: 22px;
        }
        .stat-card {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--r); padding: 14px 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }
        .stat-label { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .07em; margin-bottom: 6px; }
        .stat-val   { font-size: 22px; font-weight: 700; color: var(--g1); line-height: 1; }
        .stat-sub   { font-size: 11px; color: var(--muted); margin-top: 4px; }

        /* ════ BOBOT GRID ════ */
        .bobot-row {
            display: grid; grid-template-columns: repeat(5, 1fr);
            gap: 10px; margin-bottom: 22px;
        }
        .bobot-card {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--r); padding: 14px 12px; text-align: center;
            transition: box-shadow .2s, transform .2s;
        }
        .bobot-card:hover { box-shadow: 0 4px 16px rgba(34,160,90,.1); transform: translateY(-2px); }
        .bobot-ico {
            width: 34px; height: 34px; border-radius: 9px;
            background: var(--g6); border: 1px solid var(--g5);
            color: var(--g2); display: flex; align-items: center; justify-content: center;
            font-size: 15px; margin: 0 auto 10px;
        }
        .bobot-label { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; }
        .bobot-pct   { font-size: 20px; font-weight: 700; color: var(--g1); margin-top: 4px; }
        .bobot-bar   { height: 4px; border-radius: 4px; background: var(--g5); margin-top: 8px; overflow: hidden; }
        .bobot-bar-fill { height: 100%; border-radius: 4px; background: var(--g3); }

        /* ════ PODIUM ════ */
        .podium-section {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 14px; margin-bottom: 22px;
        }
        .podium-card {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--rl); padding: 22px 18px; text-align: center;
            position: relative; overflow: hidden;
            transition: box-shadow .2s;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }
        .podium-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.1); }
        .podium-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 4px; border-radius: var(--rl) var(--rl) 0 0;
        }
        .podium-card.gold::before   { background: linear-gradient(90deg, #f59e0b, #fcd34d); }
        .podium-card.silver::before { background: linear-gradient(90deg, #94a3b8, #cbd5e1); }
        .podium-card.bronze::before { background: linear-gradient(90deg, #d97706, #fbbf24); }

        .podium-medal { font-size: 30px; margin-bottom: 12px; }
        .podium-av {
            width: 54px; height: 54px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; font-weight: 700; margin: 0 auto 10px;
        }
        .podium-card.gold   .podium-av { background: #fef9c3; color: #854d0e; border: 2px solid #fcd34d; }
        .podium-card.silver .podium-av { background: #f1f5f9; color: #475569; border: 2px solid #cbd5e1; }
        .podium-card.bronze .podium-av { background: #fff7ed; color: #9a3412; border: 2px solid #fbbf24; }

        .podium-name  { font-size: 14px; font-weight: 700; color: var(--ink); margin-bottom: 3px; }
        .podium-kelas {
            font-size: 11.5px; font-weight: 600;
            display: inline-flex; align-items: center; padding: 2px 10px;
            border-radius: 20px; background: var(--g6);
            border: 1px solid var(--g5); color: var(--g2);
            margin-bottom: 12px;
        }
        .podium-score       { font-size: 24px; font-weight: 700; color: var(--g1); }
        .podium-score-label { font-size: 10.5px; color: var(--muted); margin-top: 2px; }

        /* ════ TABLE CARD ════ */
        .data-card {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--rl); overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }
        .card-head {
            padding: 16px 22px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
            background: linear-gradient(to right, #f9fcf9, var(--white));
        }
        .card-title { font-size: 14.5px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 9px; }
        .card-title i { color: var(--g2); font-size: 16px; }
        .count-pill {
            background: var(--g6); color: var(--g2); font-size: 11px; font-weight: 700;
            padding: 3px 11px; border-radius: 20px; border: 1px solid var(--g5);
        }
        .search-box { position: relative; }
        .search-box i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 13px; pointer-events: none; }
        .search-box input {
            border: 1.5px solid var(--line); border-radius: 9px;
            padding: 8px 13px 8px 32px; font-size: 13px;
            width: 210px; background: var(--surf); outline: none;
            font-family: inherit; color: var(--ink); transition: border-color .18s;
        }
        .search-box input:focus { border-color: var(--g3); background: #fff; box-shadow: 0 0 0 3px rgba(34,160,90,.1); }

        /* ════ TABLE ════ */
        .saw-table { width: 100%; border-collapse: collapse; }
        .saw-table thead th {
            background: var(--surf); padding: 10px 14px;
            font-size: 10px; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: .07em;
            text-align: left; border-bottom: 1px solid var(--line); white-space: nowrap;
        }
        .saw-table thead th.tc { text-align: center; }
        .saw-table tbody td {
            padding: 12px 14px; font-size: 13px; color: var(--ink);
            border-bottom: 1px solid #f4f7f4; vertical-align: middle;
        }
        .saw-table tbody tr:last-child td { border-bottom: none; }
        .saw-table tbody tr:hover td { background: #f9fbf9; }

        /* top row highlights */
        .saw-table tbody tr.row-1 td { background: #fffdf5; }
        .saw-table tbody tr.row-2 td { background: #fafbfc; }
        .saw-table tbody tr.row-3 td { background: #fffaf4; }
        .saw-table tbody tr.row-1:hover td { background: #fff9e6; }

        /* rank badge */
        .rank-b {
            width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700;
        }
        .rb-1 { background: #fef9c3; color: #854d0e; border: 1.5px solid #fcd34d; }
        .rb-2 { background: #f1f5f9; color: #475569; border: 1.5px solid #cbd5e1; }
        .rb-3 { background: #fff7ed; color: #9a3412; border: 1.5px solid #fbbf24; }
        .rb-n { background: var(--g6);  color: var(--g2);  border: 1.5px solid var(--g5); }

        .st-av {
            width: 30px; height: 30px; border-radius: 50%;
            background: var(--g5); color: var(--g1);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; flex-shrink: 0;
        }
        .st-name { font-weight: 600; font-size: 13.5px; color: var(--ink); }

        .kelas-pill {
            background: var(--g6); color: var(--g2);
            font-size: 11.5px; font-weight: 700;
            padding: 3px 11px; border-radius: 20px; border: 1px solid var(--g5);
        }

        .nilai-c { font-size: 12.5px; font-weight: 600; color: var(--ink-2); text-align: center; }

        /* score bar cell */
        .score-wrap { min-width: 120px; }
        .score-val  { font-size: 13.5px; font-weight: 700; color: var(--g1); }
        .score-track { height: 6px; background: #dde9e0; border-radius: 20px; overflow: hidden; margin-top: 5px; }
        .score-fill  { height: 100%; border-radius: 20px; background: linear-gradient(90deg, var(--g2), var(--g3)); transition: width .4s; }

        /* empty */
        .empty-box { text-align: center; padding: 52px 20px; }
        .empty-ico   { font-size: 42px; color: var(--line); margin-bottom: 10px; }
        .empty-title { font-size: 14.5px; font-weight: 700; color: var(--ink-2); margin-bottom: 4px; }
        .empty-sub   { font-size: 12.5px; color: var(--muted); }

        .card-foot {
            padding: 11px 20px; border-top: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between;
            font-size: 11.5px; color: var(--muted);
        }

        /* ════ OVERLAY ════ */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1039; backdrop-filter: blur(2px); }
        .overlay.open { display: block; }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 900px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .bobot-row  { grid-template-columns: repeat(3, 1fr); }
            .podium-section { grid-template-columns: 1fr; max-width: 300px; margin-left: auto; margin-right: auto; }
        }
        @media (max-width: 840px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .shell { margin-left: 0; }
            .topbar { padding: 0 18px; }
            .btn-ham { display: block; }
            .page-body { padding: 18px 16px; }
        }
        @media (max-width: 600px) {
            .bobot-row  { grid-template-columns: repeat(2, 1fr); }
            .stats-row  { grid-template-columns: repeat(2, 1fr); }
        }

        /* animations */
        .data-card, .info-banner, .podium-section { animation: fadeUp .3s ease both; }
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
            <div class="sb-link sb-parent {{ request()->routeIs('laporan.*') ? 'open' : '' }}"
                 id="laporanToggle" onclick="toggleLaporan()">
                <i class="bi bi-clipboard2-data-fill"></i>
                <span>Laporan</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </div>
            <div class="sb-sub {{ request()->routeIs('laporan.*') ? 'open' : '' }}" id="laporanSub">
                <a href="{{ route('laporan.siswa') }}" class="sb-sublink {{ request()->routeIs('laporan.siswa') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>Laporan Data Siswa
                </a>
                <a href="{{ route('laporan.ujian')}}" class="sb-sublink{{ request()->routeIs('laporan.ujian')}}"><i class="bi bi-journal-check"></i>Laporan Data Ujian</a>
                <a href="{{ route('laporan.saw') }}" class="sb-sublink {{ request()->routeIs('laporan.saw') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i>Laporan Hasil SAW
                </a>
                <a href="{{ route('laporan.rapor')}}" class="sb-sublink{{ request()->routeIs('laporan.rapor')}}">
                    <i class="bi bi-book-fill"></i>Laporan Rapor Siswa</a>
            </div>
        </div>

        <a href="{{ route('hafalan.saw') }}" class="sb-link active"><i class="bi bi-bar-chart-fill"></i>Hasil SAW</a>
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
                <h1>Hasil Penilaian SAW</h1>
                <p>Ranking siswa berdasarkan metode Simple Additive Weighting</p>
            </div>
        </div>
        <a href="{{ route('laporan.saw') }}" class="btn-laporan">
            <i class="bi bi-file-earmark-text-fill"></i>Unduh Laporan
        </a>
    </header>

    <main class="page-body">

        {{-- INFO BANNER --}}
        <div class="info-banner">
            <div class="info-icon"><i class="bi bi-info-circle-fill"></i></div>
            <div>
                <div class="info-title">Tentang Metode SAW</div>
                <div class="info-desc">
                    <strong>Simple Additive Weighting (SAW)</strong> adalah metode pengambilan keputusan multi-kriteria.
                    Nilai preferensi <em>Vᵢ = Σ Wⱼ × rᵢⱼ</em> dihitung dari normalisasi setiap aspek.
                    Bobot: Naghom <strong>20%</strong> · Adab <strong>20%</strong> · Kelancaran <strong>25%</strong> · Tajwid <strong>20%</strong> · Makhroj <strong>15%</strong>.
                </div>
            </div>
        </div>

        {{-- STATISTIK RINGKASAN --}}
        @php
            $total    = count($hasil);
            $maxSkor  = $total > 0 ? max(array_column($hasil, 'nilai')) : 0;
            $minSkor  = $total > 0 ? min(array_column($hasil, 'nilai')) : 0;
            $avgSkor  = $total > 0 ? array_sum(array_column($hasil, 'nilai')) / $total : 0;
            $terbaik  = $hasil[0] ?? null;
        @endphp

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Siswa</div>
                <div class="stat-val">{{ $total }}</div>
                <div class="stat-sub">data dinilai</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Skor Tertinggi</div>
                <div class="stat-val" style="color:var(--g2)">{{ number_format($maxSkor * 100, 2) }}</div>
                <div class="stat-sub">nilai SAW maks</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Rata-rata Skor</div>
                <div class="stat-val">{{ number_format($avgSkor * 100, 2) }}</div>
                <div class="stat-sub">seluruh siswa</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Siswa Terbaik</div>
                <div class="stat-val" style="font-size:14px;padding-top:3px;">{{ $terbaik ? \Illuminate\Support\Str::limit($terbaik['nama'], 14) : '–' }}</div>
                <div class="stat-sub">peringkat 1</div>
            </div>
        </div>

        {{-- BOBOT KRITERIA --}}
        <div class="bobot-row">
            @php
                $bobotData = [
                    ['icon' => 'bi-music-note-beamed', 'label' => 'Naghom',     'pct' => 20],
                    ['icon' => 'bi-person-arms-up',    'label' => 'Adab',       'pct' => 20],
                    ['icon' => 'bi-lightning-fill',    'label' => 'Kelancaran', 'pct' => 25],
                    ['icon' => 'bi-rulers',            'label' => 'Tajwid',     'pct' => 20],
                    ['icon' => 'bi-chat-quote-fill',   'label' => 'Makhroj',    'pct' => 15],
                ];
            @endphp
            @foreach($bobotData as $b)
            <div class="bobot-card">
                <div class="bobot-ico"><i class="bi {{ $b['icon'] }}"></i></div>
                <div class="bobot-label">{{ $b['label'] }}</div>
                <div class="bobot-pct">{{ $b['pct'] }}%</div>
                <div class="bobot-bar"><div class="bobot-bar-fill" style="width:{{ $b['pct'] }}%"></div></div>
            </div>
            @endforeach
        </div>

        {{-- PODIUM TOP 3 --}}
        @if($total >= 1)
        <div class="podium-section">
            @foreach(array_slice($hasil, 0, min(3, $total)) as $idx => $h)
            @php
                $pClass = ['gold','silver','bronze'][$idx] ?? 'gold';
                $medal  = ['🥇','🥈','🥉'][$idx] ?? '🏅';
            @endphp
            <div class="podium-card {{ $pClass }}">
                <div class="podium-medal">{{ $medal }}</div>
                <div class="podium-av">{{ strtoupper(substr($h['nama'] ?? '-', 0, 2)) }}</div>
                <div class="podium-name">{{ $h['nama'] ?? '–' }}</div>
                <div class="podium-kelas">{{ $h['kelas'] ?? '–' }}</div>
                <div class="podium-score">{{ number_format(($h['nilai'] ?? 0) * 100, 2) }}</div>
                <div class="podium-score-label">Skor SAW</div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- TABLE RANKING --}}
        <div class="data-card">
            <div class="card-head">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="card-title"><i class="bi bi-trophy-fill"></i>Ranking Seluruh Siswa</span>
                    <span class="count-pill" id="countPill">{{ $total }} siswa</span>
                </div>
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchSAW" placeholder="Cari nama siswa..." oninput="filterSAW()">
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="saw-table" id="sawTable">
                    <thead>
                        <tr>
                            <th style="width:46px">Rank</th>
                            <th>Nama Siswa</th>
                            <th style="width:80px">Kelas</th>
                            <th class="tc" style="width:72px">Naghom</th>
                            <th class="tc" style="width:65px">Adab</th>
                            <th class="tc" style="width:82px">Kelancaran</th>
                            <th class="tc" style="width:68px">Tajwid</th>
                            <th class="tc" style="width:70px">Makhroj</th>
                            <th style="width:140px">Skor SAW</th>
                        </tr>
                    </thead>
                    <tbody id="sawBody">
                        @forelse($hasil as $index => $h)
                        @php
                            $rank     = $index + 1;
                            $rClass   = $rank === 1 ? 'rb-1' : ($rank === 2 ? 'rb-2' : ($rank === 3 ? 'rb-3' : 'rb-n'));
                            $rowClass = $rank === 1 ? 'row-1' : ($rank === 2 ? 'row-2' : ($rank === 3 ? 'row-3' : ''));
                            $persen   = min(($h['nilai'] ?? 0) * 100, 100);

                            // warna nilai per aspek
                            $warna = fn($v) => $v >= 85
                                ? 'color:var(--g2);font-weight:700'
                                : ($v >= 70 ? 'color:var(--ink-2)' : 'color:var(--red);font-weight:700');
                        @endphp
                        <tr class="{{ $rowClass }}" data-nama="{{ strtolower($h['nama'] ?? '') }}">
                            <td>
                                <div class="rank-b {{ $rClass }}">{{ $rank }}</div>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:9px;">
                                    <div class="st-av">{{ strtoupper(substr($h['nama'] ?? '-', 0, 2)) }}</div>
                                    <span class="st-name">{{ $h['nama'] ?? '–' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="kelas-pill">{{ $h['kelas'] ?? '–' }}</span>
                            </td>
                            <td class="nilai-c"><span style="{{ $warna($h['naghom']    ?? 0) }}">{{ $h['naghom']    ?? '–' }}</span></td>
                            <td class="nilai-c"><span style="{{ $warna($h['adab']       ?? 0) }}">{{ $h['adab']      ?? '–' }}</span></td>
                            <td class="nilai-c"><span style="{{ $warna($h['kelancaran'] ?? 0) }}">{{ $h['kelancaran'] ?? '–' }}</span></td>
                            <td class="nilai-c"><span style="{{ $warna($h['tajwid']     ?? 0) }}">{{ $h['tajwid']    ?? '–' }}</span></td>
                            <td class="nilai-c"><span style="{{ $warna($h['makhroj']    ?? 0) }}">{{ $h['makhroj']   ?? '–' }}</span></td>
                            <td>
                                <div class="score-wrap">
                                    <div class="score-val">{{ number_format(($h['nilai'] ?? 0) * 100, 4) }}</div>
                                    <div class="score-track">
                                        <div class="score-fill" style="width:{{ number_format($persen, 1) }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-box">
                                    <div class="empty-ico"><i class="bi bi-bar-chart"></i></div>
                                    <div class="empty-title">Belum ada data penilaian</div>
                                    <div class="empty-sub">Input hafalan siswa terlebih dahulu untuk melihat hasil SAW</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-foot">
                <span id="sawInfo">Menampilkan {{ $total }} siswa</span>
                <span>Hasil SAW · Tahfidz App</span>
            </div>
        </div>

    </main>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('open');
    }

    function filterSAW() {
        const q    = document.getElementById('searchSAW').value.toLowerCase();
        const rows = document.querySelectorAll('#sawBody tr[data-nama]');
        let vis = 0;
        rows.forEach(r => {
            const show = r.dataset.nama.includes(q);
            r.style.display = show ? '' : 'none';
            if (show) vis++;
        });
        document.getElementById('sawInfo').textContent    = `Menampilkan ${vis} siswa`;
        document.getElementById('countPill').textContent  = `${vis} siswa`;
    }

    function toggleLaporan() {
        document.getElementById('laporanSub').classList.toggle('open');
        document.getElementById('laporanToggle').classList.toggle('open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (document.querySelector('.sb-sublink.active')) {
            document.getElementById('laporanSub').classList.add('open');
            document.getElementById('laporanToggle').classList.add('open');
        }
    });
</script>
</body>
</html>