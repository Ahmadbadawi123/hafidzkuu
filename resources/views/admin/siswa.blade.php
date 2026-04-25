<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa – Tahfidz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:   #0f2318;
            --green-main:   #166534;
            --green-mid:    #16a34a;
            --green-light:  #22c55e;
            --green-pale:   #f0fdf4;
            --green-accent: #4ade80;
            --sidebar-w:    260px;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f0f7f2; min-height: 100vh; }

        /* ══ SIDEBAR ══ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green-dark);
            min-height: 100vh;
            position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 1040;
            transition: transform .3s ease;
        }

        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .logo-icon {
            width: 38px; height: 38px;
            background: #16a34a;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff; flex-shrink: 0;
        }

        .brand-name { color: #fff; font-weight: 700; font-size: 16px; line-height: 1.2; }
        .brand-sub  { color: rgb(255, 255, 255); font-size: 11px; }

        .nav-section { padding: 20px 12px 8px; flex: 1; overflow-y: auto; }

        .nav-label {
            font-size: 10px; font-weight: 700; letter-spacing: .1em;
            color: rgb(255, 255, 255); text-transform: uppercase;
            padding: 0 8px; margin-bottom: 8px; margin-top: 16px; display: block;
        }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            color: rgb(255, 255, 255); font-size: 14px; font-weight: 500;
            text-decoration: none; transition: all .2s; margin-bottom: 2px;
        }
        .nav-item:hover  { background: rgba(255,255,255,.07); color: #fff; }
        .nav-item.active { background: rgba(74,222,128,.13); color: var(--green-accent); }

        .nav-item i {
            font-size: 16px; width: 20px;
            text-align: center; flex-shrink: 0;
        }

        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,.07);
            display: flex; align-items: center; gap: 10px;
        }

        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: #15803d;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 13px; flex-shrink: 0;
        }

        .user-name { color: #fff; font-size: 13px; font-weight: 600; }
        .user-role { color: rgba(255,255,255,.38); font-size: 11px; }

        .btn-logout {
            margin-left: auto; background: none; border: none;
            color: rgba(255,255,255,.35); cursor: pointer;
            padding: 7px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s; font-size: 17px;
        }
        .btn-logout:hover { color: #f87171; background: rgba(248,113,113,.12); }

        /* ══ LAYOUT ══ */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #d1e7d9;
            padding: 16px 32px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }

        .topbar-title h1 { font-size: 19px; font-weight: 700; color: var(--green-dark); margin: 0; }
        .topbar-title p  { font-size: 12px; color: #5f7a68; margin: 0; }

        .btn-hamburger {
            display: none; background: none; border: none;
            font-size: 20px; color: #374151; cursor: pointer;
            padding: 6px; border-radius: 8px;
        }
        .btn-hamburger:hover { background: #f0fdf4; }

        /* PAGE BODY */
        .page-body { padding: 26px 32px; flex: 1; }

        /* ══ DATA CARD ══ */
        .data-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2ede6;
            overflow: hidden;
        }

        .card-head {
            padding: 18px 22px 14px;
            border-bottom: 1px solid #f0fdf4;
            display: flex; align-items: center;
            justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
        }

        .card-title-text {
            font-size: 15px; font-weight: 700; color: var(--green-dark);
            display: flex; align-items: center; gap: 8px;
        }
        .card-title-text i { color: #16a34a; font-size: 16px; }

        .badge-count {
            background: #f0fdf4; color: #15803d;
            font-size: 11px; font-weight: 700;
            padding: 3px 11px; border-radius: 20px;
            border: 1px solid #bbf7d0;
        }

        /* Search */
        .search-wrap { position: relative; }
        .search-wrap .bi-search {
            position: absolute; left: 11px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; font-size: 14px; pointer-events: none;
        }
        .search-input {
            border: 1.5px solid #e2ede6; border-radius: 10px;
            padding: 8px 14px 8px 34px; font-size: 13px;
            width: 230px; background: #f7fbf8;
            outline: none; font-family: inherit;
            transition: border .2s, box-shadow .2s; color: #374151;
        }
        .search-input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,.15);
            background: #fff;
        }

        /* ══ TABLE ══ */
        .siswa-table { width: 100%; border-collapse: collapse; }

        .siswa-table thead th {
            background: #f7fbf8; padding: 12px 20px;
            font-size: 11px; font-weight: 700;
            color: #5f7a68; text-transform: uppercase;
            letter-spacing: .06em; text-align: left;
            border-bottom: 1px solid #e2ede6;
        }

        .siswa-table tbody td {
            padding: 14px 20px; font-size: 14px;
            color: #374151; border-bottom: 1px solid #f7fbf8;
            vertical-align: middle;
        }
        .siswa-table tbody tr:last-child td { border-bottom: none; }
        .siswa-table tbody tr:hover td { background: #f7fbf8; }

        .row-num {
            width: 28px; height: 28px; background: #f0fdf4;
            border-radius: 8px; display: flex;
            align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #15803d;
        }

        .student-ava {
            width: 33px; height: 33px; border-radius: 50%;
            background: #dcfce7;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #15803d;
            flex-shrink: 0;
        }

        .student-name { font-weight: 600; color: var(--green-dark); }

        .badge-nis {
            background: #f8fafd; border: 1px solid #e2e8f0;
            color: #64748b; font-size: 12px; font-weight: 500;
            padding: 2px 10px; border-radius: 6px;
            font-family: monospace;
        }

        .badge-kelas {
            background: #f0fdf4; color: #15803d;
            font-size: 12px; font-weight: 700;
            padding: 3px 12px; border-radius: 20px;
            border: 1px solid #bbf7d0;
        }

        .btn-act {
            padding: 5px 13px; border-radius: 8px;
            font-size: 12px; font-weight: 600; border: none;
            cursor: pointer; transition: all .18s;
            font-family: inherit;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .btn-act-edit { background: #f0fdf4; color: var(--green-main); }
        .btn-act-edit:hover { background: #dcfce7; }
        .btn-act-del  { background: #fef2f2; color: #dc2626; }
        .btn-act-del:hover { background: #fee2e2; }

        /* Empty */
        .empty-state { text-align: center; padding: 54px 20px; color: #5f7a68; }
        .empty-icon  { font-size: 42px; margin-bottom: 10px; opacity: .4; }
        .empty-title { font-size: 15px; font-weight: 600; color: #374151; margin-bottom: 4px; }
        .empty-sub   { font-size: 13px; color: #9ca3af; }

        /* Table footer */
        .table-foot {
            padding: 12px 20px;
            border-top: 1px solid #f0fdf4;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12px; color: #9ca3af;
        }

        /* ══ MODAL ══ */
        .modal-content {
            border-radius: 18px; border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
            overflow: hidden;
        }

        .modal-header-custom {
            background: var(--green-dark);
            padding: 18px 22px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .modal-title-text { color: #fff; font-weight: 700; font-size: 16px; }

        .btn-modal-close {
            background: rgba(255,255,255,.12); border: none;
            color: #fff; width: 30px; height: 30px;
            border-radius: 8px; font-size: 15px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: background .2s;
        }
        .btn-modal-close:hover { background: rgba(248,113,113,.3); }

        .modal-body { padding: 22px 22px 8px; }

        .form-label-custom {
            font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 5px; display: block;
        }

        .form-control-custom {
            border: 1.5px solid #e2ede6; border-radius: 10px;
            padding: 10px 14px; font-size: 14px;
            font-family: inherit; width: 100%;
            outline: none; transition: border .2s, box-shadow .2s;
            background: #f7fbf8; color: var(--green-dark);
        }
        .form-control-custom:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,.18);
            background: #fff;
        }
        .form-control-custom::placeholder { color: #c4ccca; }

        .modal-footer-custom {
            padding: 12px 22px 20px;
            display: flex; justify-content: flex-end; gap: 8px;
        }

        /* ══ BUTTONS ══ */
        .btn-green {
            background: #15803d; color: #fff;
            border: none; padding: 9px 18px; border-radius: 10px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 7px;
            font-family: inherit; transition: background .2s;
        }
        .btn-green:hover { background: #166534; }
        .btn-green:disabled { opacity: .65; cursor: not-allowed; }

        .btn-cancel {
            background: #f3f4f6; color: #374151;
            border: none; padding: 10px 20px; border-radius: 10px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            font-family: inherit; transition: background .2s;
        }
        .btn-cancel:hover { background: #e5e7eb; }

        /* ══ TOAST ══ */
        .toast-custom {
            position: fixed; bottom: 26px; right: 26px;
            background: var(--green-dark); color: #fff;
            padding: 13px 18px; border-radius: 12px;
            font-size: 14px; font-weight: 500;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,.2);
            transform: translateY(80px); opacity: 0;
            transition: all .35s cubic-bezier(.34,1.56,.64,1);
            z-index: 9999;
        }
        .toast-custom.show    { transform: translateY(0); opacity: 1; }
        .toast-custom.success { border-left: 4px solid #22c55e; }
        .toast-custom.error   { border-left: 4px solid #ef4444; }

        /* ══ OVERLAY ══ */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.5); z-index: 1039;
        }
        .sidebar-overlay.open { display: block; }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .topbar { padding: 14px 20px; }
            .btn-hamburger { display: block; }
            .page-body { padding: 16px; }
            .search-input { width: 100%; }
            .siswa-table thead th:nth-child(3),
            .siswa-table tbody td:nth-child(3) { display: none; }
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

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="d-flex align-items-center gap-2">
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
        <span class="nav-label">Menu Utama</span>
        <a href="{{ route('dashboard') }}" class="nav-item">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>
        <a href="{{route('siswa')}}" class="nav-item active">
            <i class="bi bi-people-fill"></i>
            Kelola Siswa
        </a>
        <a href="{{route('hafalan.index')}}" class="nav-item">
            <i class="bi bi-book-fill"></i>
            Input Hafalan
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

<a href=""
   class="nav-subitem {{ request()->routeIs('laporan.ujian') ? 'active' : '' }}">
    <i class="bi bi-journal-check"></i> Laporan Data Ujian
</a>

<a href="{{('laporan_saw_pdf')}}"
   class="nav-subitem {{ request()->routeIs('laporan.saw') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-line-fill"></i> Laporan Hasil SAW
</a>

<a href=""
   class="nav-subitem {{ request()->routeIs('laporan.rapor') ? 'active' : '' }}">
    <i class="bi bi-book-fill"></i> Laporan Rapor Siswa
</a>

</div>
    </div>


         <a href="{{ route('hafalan.saw') }}" class="nav-item">
            <i class="bi bi-bar-chart-fill"></i>
                Hasil SAW
        </a>

        </a>
    <a href="{{ route('kriteria') }}" class="nav-item {{ request()->routeIs('kriteria') ? 'active' : '' }}">
        <i class="bi bi-sliders"></i> Kriteria
    </a>
        <span class="nav-label">Pengaturan</span>
        <a href="#" class="nav-item">
            <i class="bi bi-gear-fill"></i>
            Pengaturan
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">Administrator</div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="ms-auto">
            @csrf
            <button type="submit" class="btn-logout" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</aside>

<!-- ══ MAIN ══ -->
<div class="main-content">

    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-hamburger" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-title">
                <h1>Kelola Siswa</h1>
                <p>Manajemen data seluruh siswa tahfidz</p>
            </div>
        </div>
        <button class="btn-green" onclick="openModal()">
            <i class="bi bi-person-plus-fill"></i> Tambah Siswa
        </button>
    </header>

    <main class="page-body">
        <div class="data-card">

            <div class="card-head">
                <div class="d-flex align-items-center gap-2">
                    <span class="card-title-text">
                        <i class="bi bi-table"></i>
                        Data Siswa
                    </span>
                    <span class="badge-count" id="studentCount">{{ count($siswa) }} siswa</span>
                </div>
                <div class="search-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" class="search-input" id="searchInput"
                        placeholder="Cari nama atau NIS..." oninput="filterTable()">
                </div>
            </div>

            <div class="table-responsive">
                <table class="siswa-table" id="siswaTable">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($siswa as $index => $s)
                        <tr data-nama="{{ strtolower($s->nama) }}" data-nis="{{ $s->nis }}">
                            <td><div class="row-num">{{ $index + 1 }}</div></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="student-ava">{{ strtoupper(substr($s->nama, 0, 2)) }}</div>
                                    <span class="student-name">{{ $s->nama }}</span>
                                </div>
                            </td>
                            <td><span class="badge-nis">{{ $s->nis }}</span></td>
                            <td><span class="badge-kelas">{{ $s->kelas }}</span></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn-act btn-act-edit"
                                        onclick="editSiswa({{ $s->id }}, '{{ $s->nama }}', '{{ $s->nis }}', '{{ $s->kelas }}')">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </button>
                                    <button class="btn-act btn-act-del" onclick="deleteSiswa({{ $s->id }})">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-folder2-open"></i>
                                    </div>
                                    <div class="empty-title">Belum ada data siswa</div>
                                    <div class="empty-sub">Klik "Tambah Siswa" untuk menambahkan data pertama</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-foot">
                <span id="footerInfo">Menampilkan {{ count($siswa) }} data</span>
                <span>Data Siswa Tahfidz</span>
            </div>
        </div>
    </main>
</div>

<!-- ══ MODAL ══ -->
<div class="modal fade" id="modalSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header-custom">
                <span class="modal-title-text" id="modalTitle">Tambah Siswa Baru</span>
                <button class="btn-modal-close" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body">
                <form id="formSiswa">
                    <input type="hidden" id="siswaId" value="">

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-person-fill me-1"></i>Nama Lengkap
                        </label>
                        <input class="form-control-custom" type="text" id="inputNama"
                            placeholder="Masukkan nama lengkap siswa">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="bi bi-credit-card-fill me-1"></i>NIS
                        </label>
                        <input class="form-control-custom" type="text" id="inputNIS"
                            placeholder="Nomor Induk Siswa">
                    </div>

                    <div class="mb-1">
                        <label class="form-label-custom">
                            <i class="bi bi-mortarboard-fill me-1"></i>Kelas
                        </label>
                        <input class="form-control-custom" type="text" id="inputKelas"
                            placeholder="Contoh: VII A, VIII B">
                    </div>
                </form>
            </div>

            <div class="modal-footer-custom">
                <button class="btn-cancel" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
                <button class="btn-green" onclick="submitForm()" id="btnSimpan">
                    <i class="bi bi-floppy-fill me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ══ TOAST ══ -->
<div class="toast-custom" id="toast">
    <span id="toastIcon"><i class="bi bi-check-circle-fill"></i></span>
    <span id="toastMsg">Berhasil disimpan</span>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const bsModal   = new bootstrap.Modal(document.getElementById('modalSiswa'));

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }

    function openModal(isEdit = false) {
        document.getElementById('modalTitle').textContent = isEdit ? 'Edit Data Siswa' : 'Tambah Siswa Baru';
        bsModal.show();
    }

    document.getElementById('modalSiswa').addEventListener('hidden.bs.modal', () => {
        document.getElementById('formSiswa').reset();
        document.getElementById('siswaId').value = '';
    });

    function editSiswa(id, nama, nis, kelas) {
        document.getElementById('siswaId').value   = id;
        document.getElementById('inputNama').value  = nama;
        document.getElementById('inputNIS').value   = nis;
        document.getElementById('inputKelas').value = kelas;
        openModal(true);
    }

    function deleteSiswa(id) {
        if (!confirm('Yakin ingin menghapus data siswa ini?')) return;
        fetch(`/admin/siswa/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                showToast('Data siswa berhasil dihapus', 'success');
                setTimeout(() => location.reload(), 1300);
            } else showToast('Gagal: ' + res.message, 'error');
        })
        .catch(() => showToast('Terjadi kesalahan jaringan', 'error'));
    }

    function submitForm() {
        const id    = document.getElementById('siswaId').value;
        const nama  = document.getElementById('inputNama').value.trim();
        const nis   = document.getElementById('inputNIS').value.trim();
        const kelas = document.getElementById('inputKelas').value.trim();

        if (!nama || !nis || !kelas) { showToast('Semua field harus diisi', 'error'); return; }

        const isEdit = id !== '';
        const url    = isEdit ? `/admin/siswa/update/${id}` : '/admin/siswa/store';
        const method = 'POST';

        const btn = document.getElementById('btnSimpan');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
        btn.disabled  = true;

        fetch(url, {
            method,
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ nama, nis, kelas })
        })
        .then(r => r.json())
        .then(res => {
            btn.innerHTML = '<i class="bi bi-floppy-fill me-1"></i>Simpan';
            btn.disabled  = false;
            if (res.status === 'success') {
                showToast(isEdit ? 'Data berhasil diperbarui' : 'Siswa berhasil ditambahkan', 'success');
                bsModal.hide();
                setTimeout(() => location.reload(), 1300);
            } else showToast('Error: ' + res.message, 'error');
        })
        .catch(() => {
            btn.innerHTML = '<i class="bi bi-floppy-fill me-1"></i>Simpan';
            btn.disabled  = false;
            showToast('Terjadi kesalahan jaringan', 'error');
        });
    }

    function filterTable() {
        const q    = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#tableBody tr[data-nama]');
        let visible = 0;
        rows.forEach(row => {
            const match = row.dataset.nama.includes(q) || row.dataset.nis.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        document.getElementById('footerInfo').textContent = `Menampilkan ${visible} data`;
    }

    function showToast(msg, type = 'success') {
        const el = document.getElementById('toast');
        document.getElementById('toastMsg').textContent = msg;
        document.getElementById('toastIcon').innerHTML = type === 'success'
            ? '<i class="bi bi-check-circle-fill"></i>'
            : '<i class="bi bi-x-circle-fill"></i>';
        el.className = `toast-custom ${type} show`;
        setTimeout(() => el.classList.remove('show'), 3200);
    }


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