{{-- resources/views/admin/hafalan/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Hafalan – Tahfidz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            background-image:
                radial-gradient(circle at 20% 0%, rgba(34,160,90,.06) 0%, transparent 50%),
                radial-gradient(circle at 80% 100%, rgba(10,71,38,.04) 0%, transparent 50%);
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
            border-right: 1px solid rgba(255,255,255,.04);
        }
        .sidebar::before {
            content: '';
            position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='20' cy='20' r='1' fill='rgba(255,255,255,0.025)'/%3E%3C/svg%3E");
            pointer-events: none;
        }
        .sidebar-brand {
            padding: 26px 20px 22px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            display: flex; align-items: center; gap: 12px;
            position: relative;
        }
        .brand-emblem {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, var(--green-3), var(--green-4));
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; color: #fff;
            box-shadow: 0 4px 12px rgba(34,160,90,.35);
            flex-shrink: 0;
        }
        .brand-text strong { display: block; color: #fff; font-size: 15px; font-weight: 600; line-height: 1.2; letter-spacing: -.01em; }
        .brand-text span   { font-size: 11px; color: rgb(255, 255, 255); font-weight: 400; letter-spacing: .03em; }

        .nav-scroll { flex: 1; overflow-y: auto; padding: 16px 12px 8px; }
        .nav-scroll::-webkit-scrollbar { width: 3px; }
        .nav-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 3px; }

        .nav-section-label {
            font-size: 9.5px; font-weight: 700; letter-spacing: .14em;
            color: rgb(255, 255, 255); text-transform: uppercase;
            padding: 16px 10px 6px; display: block;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 11px; border-radius: 9px;
            color: rgb(255, 255, 255); font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .18s; margin-bottom: 1px;
        }
        .nav-link i { font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }
        .nav-link:hover  { background: rgba(255,255,255,.07); color: rgba(255,255,255,.9); }
        .nav-link.active { background: rgba(78,200,134,.12); color: var(--green-4); font-weight: 600; }
        .nav-link.active i { color: var(--green-4); }

        .nav-parent { cursor: pointer; justify-content: flex-start; }
        .nav-parent span { flex: 1; }
        .nav-arrow { font-size: 11px !important; width: auto !important; color: rgb(255, 255, 255); transition: transform .22s; }
        .nav-parent.open .nav-arrow { transform: rotate(180deg); }
        .nav-parent.open { background: rgba(255,255,255,.05); color: rgba(255,255,255,.85); }
        .nav-submenu { max-height: 0; overflow: hidden; transition: max-height .28s ease; padding-left: 8px; }
        .nav-submenu.open { max-height: 300px; }
        .nav-sublink {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 11px; border-radius: 7px;
            color: rgb(255, 255, 255); font-size: 12.5px; font-weight: 500;
            text-decoration: none; transition: all .18s; margin-bottom: 1px;
            border-left: 2px solid rgba(255,255,255,.06); margin-left: 8px;
        }
        .nav-sublink i { font-size: 13px; width: 16px; text-align: center; }
        .nav-sublink:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.8); border-left-color: rgba(255,255,255,.2); }
        .nav-sublink.active { color: var(--green-4); background: rgba(78,200,134,.08); border-left-color: var(--green-4); }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,.06);
            display: flex; align-items: center; gap: 10px;
        }
        .user-av {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--green-2), var(--green-3));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 12px; flex-shrink: 0;
            border: 1.5px solid rgba(255,255,255,.15);
        }
        .user-name { color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.2; }
        .user-role { color: rgb(255, 255, 255); font-size: 10.5px; }
        .btn-logout {
            margin-left: auto; background: none; border: none;
            color: rgb(255, 255, 255); cursor: pointer; padding: 7px;
            border-radius: 8px; font-size: 16px; display: flex; align-items: center;
            transition: all .18s;
        }
        .btn-logout:hover { color: #f87171; background: rgba(248,113,113,.1); }

        /* ════ LAYOUT ════ */
        .shell { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            padding: 0 32px; height: 62px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .btn-ham { display: none; background: none; border: none; font-size: 20px; color: var(--ink-2); cursor: pointer; padding: 5px; border-radius: 7px; }
        .btn-ham:hover { background: var(--surface); }
        .page-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--green-6); border: 1px solid var(--green-5);
            color: var(--green-2); font-size: 12px; font-weight: 600;
            padding: 4px 12px; border-radius: 20px;
        }
        .topbar-meta h1 { font-size: 17px; font-weight: 600; color: var(--ink); line-height: 1.2; margin: 0; }
        .topbar-meta p  { font-size: 11.5px; color: var(--muted); margin: 0; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .topbar-date { font-size: 12px; color: var(--muted); background: var(--surface); border: 1px solid var(--line); padding: 5px 12px; border-radius: 8px; }

        /* ════ PAGE BODY ════ */
        .page-body { padding: 28px 32px; flex: 1; }

        /* ════ ALERTS ════ */
        .alert-ok, .alert-err {
            display: flex; align-items: center; gap: 11px;
            padding: 13px 16px; border-radius: var(--radius);
            font-size: 13.5px; font-weight: 500; margin-bottom: 20px;
            animation: slideDown .3s ease;
        }
        .alert-ok  { background: var(--green-6); border: 1px solid var(--green-5); color: var(--green-2); }
        .alert-err { background: #fef2f2; border: 1px solid #fca5a5; color: var(--red); }
        .alert-ok i, .alert-err i { font-size: 18px; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

        /* ════ VALIDATION ERRORS ════ */
        .val-errors {
            background: #fef2f2; border: 1px solid #fca5a5; border-radius: var(--radius);
            padding: 13px 16px; margin-bottom: 20px;
        }
        .val-errors ul { margin: 6px 0 0 16px; }
        .val-errors li { font-size: 13px; color: var(--red); margin-bottom: 3px; }
        .val-errors strong { color: var(--red); font-size: 13.5px; }

        /* ════ STEPS ════ */
        .steps {
            display: flex; align-items: center;
            margin-bottom: 24px;
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--radius-lg); padding: 14px 20px;
        }
        .step { display: flex; align-items: center; gap: 9px; font-size: 12.5px; font-weight: 500; color: var(--muted); flex: 1; }
        .step.done   { color: var(--green-3); }
        .step.active { color: var(--ink); }
        .step-num {
            width: 26px; height: 26px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11.5px; font-weight: 700; flex-shrink: 0;
            background: #e9ede9; color: var(--muted); transition: all .2s;
        }
        .step.done   .step-num { background: var(--green-5); color: var(--green-2); }
        .step.active .step-num { background: var(--green-2); color: #fff; box-shadow: 0 0 0 3px rgba(20,107,56,.15); }
        .step-connector { flex: 1; height: 1.5px; background: var(--line); margin: 0 10px; max-width: 40px; }
        .step-connector.done { background: var(--green-5); }

        /* ════ CARDS ════ */
        .card {
            background: var(--white); border: 1px solid var(--line);
            border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 18px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04); transition: box-shadow .2s;
        }
        .card:hover { box-shadow: 0 3px 14px rgba(0,0,0,.07); }
        .card-header {
            padding: 16px 22px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; gap: 12px;
            background: linear-gradient(to right, #f9fcf9, var(--white));
        }
        .card-icon {
            width: 36px; height: 36px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .card-icon.green { background: var(--green-6); color: var(--green-2); border: 1px solid var(--green-5); }
        .card-icon.gold  { background: var(--gold-pale); color: var(--gold); border: 1px solid #f3d9a0; }
        .card-title { font-size: 14.5px; font-weight: 600; color: var(--ink); line-height: 1.2; }
        .card-sub   { font-size: 11.5px; color: var(--muted); margin-top: 1px; }
        .card-body  { padding: 22px; }

        /* ════ FORM CONTROLS ════ */
        .field-label {
            font-size: 12px; font-weight: 600; color: var(--ink-2);
            margin-bottom: 6px; display: flex; align-items: center; gap: 5px; letter-spacing: .01em;
        }
        .field-label i { color: var(--green-3); font-size: 13px; }
        .field-input, .field-select {
            width: 100%; border: 1.5px solid var(--line);
            border-radius: 9px; padding: 10px 13px;
            font-family: inherit; font-size: 13.5px; color: var(--ink);
            background: var(--surface); outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
            appearance: auto;
        }
        .field-input.is-invalid { border-color: #f87171; background: #fff5f5; }
        .field-input::placeholder { color: #b5c5bc; }
        .field-input:focus, .field-select:focus {
            border-color: var(--green-3); background: #fff;
            box-shadow: 0 0 0 3px rgba(34,160,90,.12);
        }
        .field-error { font-size: 11.5px; color: var(--red); margin-top: 4px; display: flex; align-items: center; gap: 4px; }

        /* select+search */
        .select-wrap { position: relative; }
        .select-search {
            width: 100%; border: 1.5px solid var(--line);
            border-radius: 9px 9px 0 0; padding: 9px 12px 9px 34px;
            font-family: inherit; font-size: 13px; color: var(--ink);
            background: var(--surface); outline: none; transition: border-color .18s; border-bottom: none;
        }
        .select-search:focus { border-color: var(--green-3); background: #fff; }
        .select-search-icon { position: absolute; left: 11px; top: 11px; color: var(--muted); font-size: 13px; pointer-events: none; }
        .select-main { border-radius: 0 0 9px 9px !important; }

        /* ════ JENIS TOGGLE ════ */
        .jenis-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .jenis-card {
            border: 2px solid var(--line); border-radius: 13px;
            padding: 20px 16px; cursor: pointer;
            transition: all .2s; text-align: center; background: var(--surface);
            position: relative; overflow: hidden;
        }
        .jenis-card::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, var(--green-6) 0%, transparent 60%);
            opacity: 0; transition: opacity .2s;
        }
        .jenis-card:hover { border-color: var(--green-4); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(34,160,90,.1); }
        .jenis-card:hover::before { opacity: 1; }
        .jenis-card.selected { border-color: var(--green-2); background: var(--white); box-shadow: 0 4px 18px rgba(20,107,56,.12), inset 0 0 0 1px var(--green-5); }
        .jenis-card.selected::before { opacity: 1; }
        .jenis-icon-wrap {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--green-6); border: 1.5px solid var(--green-5);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: var(--green-2);
            margin: 0 auto 12px; position: relative; z-index: 1; transition: all .2s;
        }
        .jenis-card.selected .jenis-icon-wrap { background: var(--green-2); color: #fff; box-shadow: 0 4px 12px rgba(20,107,56,.3); }
        .jenis-card .jenis-title { font-size: 14px; font-weight: 700; color: var(--ink); position: relative; z-index: 1; }
        .jenis-card .jenis-sub   { font-size: 11.5px; color: var(--muted); margin-top: 4px; position: relative; z-index: 1; }
        .jenis-card.selected .jenis-title { color: var(--green-1); }
        .jenis-selected-badge {
            position: absolute; top: 10px; right: 10px;
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--green-2); color: #fff;
            display: none; align-items: center; justify-content: center;
            font-size: 10px; z-index: 2;
        }
        .jenis-card.selected .jenis-selected-badge { display: flex; }

        /* ════ NILAI GRID ════ */
        .nilai-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; }
        .nilai-item label { font-size: 11.5px; font-weight: 600; color: var(--ink-3); margin-bottom: 4px; display: flex; align-items: center; gap: 5px; }
        .nilai-item label i { color: var(--green-3); font-size: 12px; }

        /* progress */
        .progress-box { background: var(--green-6); border: 1px solid var(--green-5); border-radius: 11px; padding: 14px 16px; margin-top: 16px; }
        .progress-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
        .progress-header span { font-size: 12.5px; font-weight: 600; color: var(--ink-2); }
        .progress-value { font-size: 22px; font-weight: 700; color: var(--green-2); font-variant-numeric: tabular-nums; }
        .progress-track { background: rgba(0,0,0,.08); border-radius: 20px; height: 7px; overflow: hidden; }
        .progress-fill  { height: 100%; border-radius: 20px; background: linear-gradient(90deg, var(--green-2), var(--green-3)); transition: width .4s cubic-bezier(.4,0,.2,1); }
        .progress-scale { display: flex; justify-content: space-between; margin-top: 5px; }
        .progress-scale span { font-size: 10px; color: var(--muted); }

        /* ════ DOA CHECKLIST ════ */
        .doa-toolbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .doa-counter { font-size: 13px; color: var(--muted); }
        .doa-counter strong { color: var(--green-2); }
        .doa-item {
            display: flex; align-items: flex-start; gap: 12px;
            border: 1.5px solid var(--line); border-radius: 11px;
            padding: 13px 15px; margin-bottom: 8px;
            cursor: pointer; transition: all .18s; background: var(--surface);
        }
        .doa-item:hover { border-color: var(--green-4); background: var(--white); }
        .doa-item.checked { border-color: var(--green-3); background: var(--green-6); }
        .doa-item input[type="checkbox"] { display: none; }
        .doa-box {
            width: 20px; height: 20px; border-radius: 6px;
            border: 2px solid #c8d8cc; background: #fff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px; transition: all .18s;
        }
        .doa-item.checked .doa-box { background: var(--green-2); border-color: var(--green-2); }
        .doa-check { color: #fff; font-size: 11px; display: none; }
        .doa-item.checked .doa-check { display: block; }
        .doa-name { font-size: 13.5px; font-weight: 600; color: var(--ink); }
        .doa-text { font-size: 12px; color: var(--muted); margin-top: 3px; line-height: 1.55; }

        .divider { height: 1px; background: var(--line); margin: 20px 0; }

        /* ════ SUBMIT ════ */
        .submit-bar { display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-bottom: 24px; }
        .btn-save {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--green-2);
            background-image: linear-gradient(135deg, var(--green-2) 0%, var(--green-1) 100%);
            color: #fff; border: none; padding: 12px 28px;
            border-radius: 10px; font-family: inherit;
            font-size: 14px; font-weight: 700; cursor: pointer;
            transition: all .2s; letter-spacing: -.01em;
            box-shadow: 0 4px 14px rgba(20,107,56,.3);
        }
        .btn-save:hover:not(:disabled) { background-image: linear-gradient(135deg, #1a7d42 0%, #0e3a1e 100%); box-shadow: 0 6px 20px rgba(20,107,56,.4); transform: translateY(-1px); }
        .btn-save:disabled { opacity: .5; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 7px;
            background: #fff; color: var(--ink-2);
            border: 1.5px solid var(--line); padding: 11px 20px;
            border-radius: 10px; font-family: inherit;
            font-size: 13.5px; font-weight: 600; cursor: pointer; transition: all .18s;
        }
        .btn-secondary:hover { background: var(--surface); border-color: #bfd1c4; }

        /* ════ TABLE ════ */
        .table-card { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius-lg); overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.04); }
        .table-header {
            padding: 16px 22px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
            background: linear-gradient(to right, #f9fcf9, var(--white));
        }
        .table-title { font-size: 14.5px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 9px; }
        .table-title i { color: var(--green-2); font-size: 16px; }
        .count-pill { background: var(--green-6); color: var(--green-2); font-size: 11px; font-weight: 700; padding: 3px 11px; border-radius: 20px; border: 1px solid var(--green-5); }
        .search-field { position: relative; }
        .search-field i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 13px; pointer-events: none; }
        .search-field input { border: 1.5px solid var(--line); border-radius: 9px; padding: 8px 13px 8px 32px; font-size: 13px; width: 210px; background: var(--surface); outline: none; font-family: inherit; color: var(--ink); transition: border-color .18s; }
        .search-field input:focus { border-color: var(--green-3); background: #fff; box-shadow: 0 0 0 3px rgba(34,160,90,.1); }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            background: var(--surface); padding: 10px 13px;
            font-size: 10px; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: .07em;
            text-align: left; border-bottom: 1px solid var(--line); white-space: nowrap;
        }
        .data-table tbody td { padding: 11px 13px; font-size: 13px; color: var(--ink); border-bottom: 1px solid #f4f7f4; vertical-align: middle; }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #f9fbf9; }

        .av-sm {
            width: 30px; height: 30px; border-radius: 50%;
            background: var(--green-5); color: var(--green-1);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; flex-shrink: 0;
        }
        .student-name { font-weight: 600; font-size: 13.5px; }

        .pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .pill-blue  { background: #eff6ff; color: #1d4ed8; }
        .pill-amber { background: #fffbeb; color: #92400e; }
        .pill-green { background: var(--green-6); color: var(--green-1); border: 1px solid var(--green-5); }

        .btn-mini { padding: 5px 11px; border-radius: 7px; font-size: 11px; font-weight: 600; border: none; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; gap: 4px; transition: all .15s; }
        .btn-edit { background: var(--green-6); color: var(--green-2); border: 1px solid var(--green-5); }
        .btn-edit:hover { background: var(--green-5); }
        .btn-del  { background: #fef2f2; color: var(--red); border: 1px solid #fecaca; }
        .btn-del:hover { background: #fee2e2; }

        .empty-box { text-align: center; padding: 52px 20px; }
        .empty-icon  { font-size: 42px; color: var(--line); margin-bottom: 10px; }
        .empty-title { font-size: 14.5px; font-weight: 700; color: var(--ink-2); margin-bottom: 4px; }
        .empty-sub   { font-size: 12.5px; color: var(--muted); }

        .table-foot { padding: 11px 20px; border-top: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; color: var(--muted); }

        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        @media (max-width: 840px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .shell { margin-left: 0; }
            .topbar { padding: 0 18px; }
            .btn-ham { display: block; }
            .page-body { padding: 18px 16px; }
        }
        @media (max-width: 640px) {
            .row-2, .row-3 { grid-template-columns: 1fr; }
            .jenis-row { grid-template-columns: 1fr; }
        }

        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1039; backdrop-filter: blur(2px); }
        .sidebar-overlay.open { display: block; }

        .card { animation: fadeUp .3s ease both; }
        .card:nth-child(2) { animation-delay: .06s; }
        .card:nth-child(3) { animation-delay: .12s; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .form-section { animation: fadeIn .25s ease both; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ════ SIDEBAR ════ -->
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
        <a href="{{ route('hafalan.index') }}" class="nav-link active"><i class="bi bi-book-fill"></i>Input Hafalan</a>

        <div class="nav-group">
            <div class="nav-link nav-parent {{ request()->routeIs('laporan.*') ? 'open' : '' }}" id="laporanToggle" onclick="toggleLaporan()">
                <i class="bi bi-clipboard2-data-fill"></i>
                <span>Laporan</span>
                <i class="bi bi-chevron-down nav-arrow"></i>
            </div>
            <div class="nav-submenu {{ request()->routeIs('laporan.*') ? 'open' : '' }}" id="laporanSubmenu">
                <a href="{{ route('laporan.siswa') }}" class="nav-sublink {{ request()->routeIs('laporan.siswa') ? 'active' : '' }}"><i class="bi bi-people-fill"></i>Laporan Data Siswa</a>
                <a href="{{ route('laporan.ujian')}}" class="nav-sublink {{ request()->routeIs('laporan.ujian') ? 'active' : '' }}"><i class="bi bi-journal-check"></i>Laporan Data Ujian</a>
                <a href="{{ route('laporan.saw') }}" class="nav-sublink {{ request()->routeIs('laporan.saw') ? 'active' : '' }}"><i class="bi bi-bar-chart-line-fill"></i>Laporan Hasil SAW</a>
                <a href="{{ route('laporan.rapor')}}"class="nav-sublink {{ request()->routeIs('laporan.rapor') ? 'active' : '' }}><i class="bi bi-book-fill "></i>Laporan Rapor Siswa</a>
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

<!-- ════ SHELL ════ -->
<div class="shell">
    <header class="topbar">
        <div class="topbar-left">
            <button class="btn-ham" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
            <div class="topbar-meta">
                <h1>Input Hafalan</h1>
                <p>Catat dan kelola progress hafalan siswa</p>
            </div>
        </div>
        <div class="topbar-right">
            <div class="page-badge"><i class="bi bi-book-fill"></i>Tahfidz</div>
            <div class="topbar-date" id="topbarDate"></div>
        </div>
    </header>

    <main class="page-body">

        {{-- ALERTS --}}
        @if(session('success'))
        <div class="alert-ok"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert-err"><i class="bi bi-x-circle-fill"></i>{{ session('error') }}</div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
        <div class="val-errors">
            <strong><i class="bi bi-exclamation-triangle-fill"></i> Periksa kembali isian form:</strong>
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- STEP INDICATOR --}}
        <div class="steps">
            <div class="step active" id="step1"><div class="step-num">1</div><span>Pilih Siswa &amp; Jenis</span></div>
            <div class="step-connector" id="conn1"></div>
            <div class="step" id="step2"><div class="step-num">2</div><span>Detail Hafalan</span></div>
            <div class="step-connector" id="conn2"></div>
            <div class="step" id="step3"><div class="step-num">3</div><span>Penilaian</span></div>
        </div>

        {{-- ════ FORM ════ --}}
        {{--
            CATATAN FIELD NAME:
            Surat  → naghom_surat, adab_surat, kelancaran_surat, tajwid_surat, makhroj_surat, nilai_surat
            Doa    → naghom_doa,   adab_doa,   kelancaran_doa,   tajwid_doa,   makhroj_doa
            Sesuai dengan HafalanController@store
        --}}
        <form action="{{ route('hafalan.store') }}" method="POST" id="hafalanForm">
        @csrf
        <input type="hidden" name="jenis" id="jenisInput" value="{{ old('jenis') }}">

        {{-- STEP 1 — Pilih Siswa & Jenis --}}
        <div class="card">
            <div class="card-header">
                <div class="card-icon green"><i class="bi bi-person-check-fill"></i></div>
                <div>
                    <div class="card-title">Langkah 1 — Pilih Siswa &amp; Jenis Hafalan</div>
                    <div class="card-sub">Tentukan siswa dan kategori hafalan yang akan dicatat</div>
                </div>
            </div>
            <div class="card-body">
                <div class="row-2" style="margin-bottom:22px;">
                    <div>
                        <label class="field-label"><i class="bi bi-person-fill"></i>Nama Siswa</label>
                        <select name="siswa_id" class="field-select {{ $errors->has('siswa_id') ? 'is-invalid' : '' }}" required>
                            <option value="">— Pilih Siswa —</option>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama }} — {{ $s->kelas ?? '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="display:flex;align-items:flex-end;padding-bottom:2px;">
                        <div style="background:var(--green-6);border:1px solid var(--green-5);border-radius:10px;padding:10px 14px;width:100%;">
                            <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Metode Seleksi</div>
                            <div style="font-size:14px;font-weight:700;color:var(--green-1);margin-top:2px;">Simple Additive Weighting (SAW)</div>
                        </div>
                    </div>
                </div>

                <label class="field-label" style="margin-bottom:10px;"><i class="bi bi-tag-fill"></i>Jenis Hafalan</label>
                <div class="jenis-row">
                    <div class="jenis-card {{ old('jenis') === 'surat' ? 'selected' : '' }}" id="cardSurat" onclick="selectJenis('surat')">
                        <div class="jenis-selected-badge"><i class="bi bi-check2"></i></div>
                        <div class="jenis-icon-wrap"><i class="bi bi-book-fill"></i></div>
                        <div class="jenis-title">Ujian Tahfidz</div>
                        <div class="jenis-sub">Hafalan surat Al-Qur'an</div>
                    </div>
                    <div class="jenis-card {{ old('jenis') === 'doa' ? 'selected' : '' }}" id="cardDoa" onclick="selectJenis('doa')">
                        <div class="jenis-selected-badge"><i class="bi bi-check2"></i></div>
                        <div class="jenis-icon-wrap"><i class="bi bi-hand-index-thumb-fill"></i></div>
                        <div class="jenis-title">Doa Harian</div>
                        <div class="jenis-sub">Checklist hafalan doa</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════ FORM SURAT ════ --}}
        <div id="formSurat" class="form-section" style="display:{{ old('jenis') === 'surat' ? 'block' : 'none' }};">

            <div class="card">
                <div class="card-header">
                    <div class="card-icon green"><i class="bi bi-book-half"></i></div>
                    <div>
                        <div class="card-title">Langkah 2 — Pilih Surat &amp; Ayat</div>
                        <div class="card-sub">Tentukan surat dan rentang ayat yang diujikan</div>
                    </div>
                </div>
                <div class="card-body">
                    <div style="margin-bottom:16px;">
                        <label class="field-label"><i class="bi bi-search"></i>Surat Al-Qur'an</label>
                        <div class="select-wrap">
                            <i class="bi bi-search select-search-icon"></i>
                            <input type="text" class="select-search" id="searchSurat" placeholder="Ketik nama surat...">
                            {{-- ★ name="surat_surat" sesuai controller --}}
                            <select name="surat_surat" id="listSurat" class="field-select select-main">
                                @php
                                    $daftarSurat = [
                                        'Al-Fatihah','Al-Baqarah','Ali Imran','An-Nisa','Al-Maidah',
                                        'Al-An\'am','Al-A\'raf','Al-Anfal','At-Taubah','Yunus',
                                        'Hud','Yusuf','Ar-Ra\'d','Ibrahim','Al-Hijr','An-Nahl',
                                        'Al-Isra','Al-Kahfi','Maryam','Ta-Ha','Al-Anbiya','Al-Hajj',
                                        'Al-Mu\'minun','An-Nur','Al-Furqan','Ash-Shu\'ara','An-Naml',
                                        'Al-Qasas','Al-\'Ankabut','Ar-Rum','Luqman','As-Sajdah',
                                        'Al-Ahzab','Saba','Fatir','Ya-Sin','As-Saffat','Sad',
                                        'Az-Zumar','Ghafir','Fussilat','Ash-Shura','Az-Zukhruf',
                                        'Ad-Dukhan','Al-Jathiyah','Al-Ahqaf','Muhammad','Al-Fath',
                                        'Al-Hujurat','Qaf','Az-Zariyat','At-Tur','An-Najm','Al-Qamar',
                                        'Ar-Rahman','Al-Waqi\'ah','Al-Hadid','Al-Mujadila','Al-Hashr',
                                        'Al-Mumtahanah','As-Saf','Al-Jumu\'ah','Al-Munafiqun','At-Taghabun',
                                        'At-Talaq','At-Tahrim','Al-Mulk','Al-Qalam','Al-Haqqah',
                                        'Al-Ma\'arij','Nuh','Al-Jinn','Al-Muzzammil','Al-Muddaththir',
                                        'Al-Qiyamah','Al-Insan','Al-Mursalat','An-Naba','An-Nazi\'at',
                                        'Abasa','At-Takwir','Al-Infitar','Al-Mutaffifin','Al-Inshiqaq',
                                        'Al-Buruj','At-Tariq','Al-A\'la','Al-Ghashiyah','Al-Fajr',
                                        'Al-Balad','Ash-Shams','Al-Layl','Ad-Duha','Ash-Sharh',
                                        'At-Tin','Al-\'Alaq','Al-Qadr','Al-Bayyinah','Az-Zalzalah',
                                        'Al-\'Adiyat','Al-Qari\'ah','At-Takathur','Al-\'Asr','Al-Humazah',
                                        'Al-Fil','Quraysh','Al-Ma\'un','Al-Kawthar','Al-Kafirun',
                                        'An-Nasr','Al-Masad','Al-Ikhlas','Al-Falaq','An-Nas',
                                    ];
                                @endphp
                                @foreach($daftarSurat as $namaSurat)
                                    <option value="{{ $namaSurat }}" {{ old('surat_surat') === $namaSurat ? 'selected' : '' }}>
                                        {{ $namaSurat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('surat_surat')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row-3">
                        <div>
                            <label class="field-label"><i class="bi bi-bookmark-fill"></i>Ayat Dari</label>
                            <input type="number" name="ayat_dari" class="field-input {{ $errors->has('ayat_dari') ? 'is-invalid' : '' }}"
                                placeholder="Contoh: 1" min="1" value="{{ old('ayat_dari') }}">
                            @error('ayat_dari')
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="field-label"><i class="bi bi-bookmark-check-fill"></i>Ayat Sampai</label>
                            <input type="number" name="ayat_sampai" class="field-input {{ $errors->has('ayat_sampai') ? 'is-invalid' : '' }}"
                                placeholder="Contoh: 10" min="1" value="{{ old('ayat_sampai') }}">
                            @error('ayat_sampai')
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="field-label"><i class="bi bi-calendar3"></i>Tanggal Ujian</label>
                            <input type="date" name="tanggal_surat" class="field-input" value="{{ old('tanggal_surat', date('Y-m-d')) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-icon gold"><i class="bi bi-star-half"></i></div>
                    <div>
                        <div class="card-title">Langkah 3 — Penilaian Tahfidz</div>
                        <div class="card-sub">Masukkan nilai untuk setiap aspek penilaian (0–100)</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="nilai-grid">
                        {{-- ★ name="naghom_surat" dst. sesuai controller --}}
                        <div class="nilai-item">
                            <label><i class="bi bi-music-note-beamed"></i>Naghom</label>
                            <input type="number" name="naghom_surat" id="s_naghom" class="field-input surat-nilai"
                                placeholder="0–100" min="0" max="100" value="{{ old('naghom_surat') }}">
                        </div>
                        <div class="nilai-item">
                            <label><i class="bi bi-person-arms-up"></i>Adab</label>
                            <input type="number" name="adab_surat" id="s_adab" class="field-input surat-nilai"
                                placeholder="0–100" min="0" max="100" value="{{ old('adab_surat') }}">
                        </div>
                        <div class="nilai-item">
                            <label><i class="bi bi-lightning-fill"></i>Kelancaran</label>
                            <input type="number" name="kelancaran_surat" id="s_kelancaran" class="field-input surat-nilai"
                                placeholder="0–100" min="0" max="100" value="{{ old('kelancaran_surat') }}">
                        </div>
                        <div class="nilai-item">
                            <label><i class="bi bi-rulers"></i>Tajwid</label>
                            <input type="number" name="tajwid_surat" id="s_tajwid" class="field-input surat-nilai"
                                placeholder="0–100" min="0" max="100" value="{{ old('tajwid_surat') }}">
                        </div>
                        <div class="nilai-item">
                            <label><i class="bi bi-chat-quote-fill"></i>Makhroj</label>
                            <input type="number" name="makhroj_surat" id="s_makhroj" class="field-input surat-nilai"
                                placeholder="0–100" min="0" max="100" value="{{ old('makhroj_surat') }}">
                        </div>
                        <div class="nilai-item">
                            <label><i class="bi bi-award-fill"></i>Nilai Akhir <span style="font-size:10px;color:var(--muted);font-weight:400;">(opsional)</span></label>
                            {{-- ★ name="nilai_surat" sesuai controller --}}
                            <input type="number" name="nilai_surat" id="nilaiAkhirSurat" class="field-input"
                                placeholder="Auto" min="0" max="100" value="{{ old('nilai_surat') }}"
                                style="border-color:var(--green-3);font-weight:700;color:var(--green-1);">
                        </div>
                    </div>
                    <div class="progress-box">
                        <div class="progress-header">
                            <span><i class="bi bi-activity" style="margin-right:5px;color:var(--green-3)"></i>Rata-rata Nilai</span>
                            <span class="progress-value" id="rataLabel">—</span>
                        </div>
                        <div class="progress-track"><div class="progress-fill" id="rataBar" style="width:0%"></div></div>
                        <div class="progress-scale"><span>0</span><span>50</span><span>100</span></div>
                    </div>
                </div>
            </div>
        </div>{{-- /formSurat --}}

        {{-- ════ FORM DOA ════ --}}
        <div id="formDoa" class="form-section" style="display:{{ old('jenis') === 'doa' ? 'block' : 'none' }};">
            <div class="card">
                <div class="card-header">
                    <div class="card-icon green"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="card-title">Langkah 2 — Checklist Hafalan Doa</div>
                        <div class="card-sub">Centang doa yang sudah dihafalkan siswa</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="doa-toolbar">
                        <div class="doa-counter"><strong id="doaCount">0</strong> dari {{ count($doaList) }} doa dipilih</div>
                    </div>

                    @foreach($doaList as $doa)
                    <div class="doa-item" onclick="toggleDoa({{ $doa->id }})" id="doaItem{{ $doa->id }}">
                        <input type="checkbox" name="doa_hafal[]" value="{{ $doa->id }}" id="cbDoa{{ $doa->id }}"
                            {{ is_array(old('doa_hafal')) && in_array($doa->id, old('doa_hafal')) ? 'checked' : '' }}>
                        <div class="doa-box" id="box{{ $doa->id }}">
                            <i class="bi bi-check2 doa-check"></i>
                        </div>
                        <div>
                            <div class="doa-name">{{ $doa->nama_doa }}</div>
                            <div class="doa-text">{{ $doa->teks }}</div>
                        </div>
                    </div>
                    @endforeach

                    <div class="divider"></div>

                    <div style="margin-bottom:8px;">
                        <label class="field-label" style="margin-bottom:12px;"><i class="bi bi-star-fill"></i>Penilaian Doa (0–100)</label>
                        <div class="nilai-grid">
                            {{-- ★ name="naghom_doa" dst. sesuai controller --}}
                            <div class="nilai-item">
                                <label><i class="bi bi-music-note-beamed"></i>Naghom</label>
                                <input type="number" name="naghom_doa" class="field-input doa-nilai"
                                    min="0" max="100" placeholder="0–100" value="{{ old('naghom_doa') }}">
                            </div>
                            <div class="nilai-item">
                                <label><i class="bi bi-person-arms-up"></i>Adab</label>
                                <input type="number" name="adab_doa" class="field-input doa-nilai"
                                    min="0" max="100" placeholder="0–100" value="{{ old('adab_doa') }}">
                            </div>
                            <div class="nilai-item">
                                <label><i class="bi bi-lightning-fill"></i>Kelancaran</label>
                                <input type="number" name="kelancaran_doa" class="field-input doa-nilai"
                                    min="0" max="100" placeholder="0–100" value="{{ old('kelancaran_doa') }}">
                            </div>
                            <div class="nilai-item">
                                <label><i class="bi bi-rulers"></i>Tajwid</label>
                                <input type="number" name="tajwid_doa" class="field-input doa-nilai"
                                    min="0" max="100" placeholder="0–100" value="{{ old('tajwid_doa') }}">
                            </div>
                            <div class="nilai-item">
                                <label><i class="bi bi-chat-quote-fill"></i>Makhroj</label>
                                <input type="number" name="makhroj_doa" class="field-input doa-nilai"
                                    min="0" max="100" placeholder="0–100" value="{{ old('makhroj_doa') }}">
                            </div>
                            <div class="nilai-item">
                                <label><i class="bi bi-award-fill"></i>Nilai Akhir <span style="font-size:10px;color:var(--muted);font-weight:400;">(otomatis)</span></label>
                                {{-- READ-ONLY: dihitung JS, dikirim sebagai hidden --}}
                                <input type="number" id="nilaiDoa" class="field-input"
                                    readonly placeholder="Auto"
                                    style="border-color:var(--green-3);font-weight:700;color:var(--green-1);background:#f0fdf4;">
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <label class="field-label"><i class="bi bi-calendar3"></i>Tanggal</label>
                        <input type="date" name="tanggal_doa" class="field-input" style="max-width:220px;"
                            value="{{ old('tanggal_doa', date('Y-m-d')) }}">
                    </div>
                </div>
            </div>
        </div>{{-- /formDoa --}}

        {{-- SUBMIT --}}
        <div class="submit-bar">
            <button type="button" class="btn-secondary" onclick="resetForm()">
                <i class="bi bi-arrow-counterclockwise"></i>Reset
            </button>
            <button type="submit" class="btn-save" id="btnSubmit"
                {{ old('jenis') ? '' : 'disabled' }}>
                <i class="bi bi-floppy-fill"></i>Simpan Hafalan
            </button>
        </div>

        </form>

        {{-- ════ TABEL RIWAYAT ════ --}}
        <div class="table-card">
            <div class="table-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="table-title"><i class="bi bi-clock-history"></i>Riwayat Hafalan</span>
                    <span class="count-pill" id="totalBadge">{{ count($hafalan) }} data</span>
                </div>
                <div class="search-field">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchHafalan" placeholder="Cari nama siswa..." oninput="filterHafalan()">
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table" id="hafalanTable">
                    <thead>
                        <tr>
                            <th style="width:36px">No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis</th>
                            <th>Hafalan / Doa</th>
                            <th>Ayat</th>
                            <th>Naghom</th>
                            <th>Adab</th>
                            <th>Kelancaran</th>
                            <th>Tajwid</th>
                            <th>Makhroj</th>
                            <th>Nilai</th>
                            <th>Tanggal</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="hafalanBody">
                        @forelse($hafalan as $h)
                        @php $nama = $h->siswa->nama ?? 'Tidak ada'; @endphp
                        <tr data-nama="{{ strtolower($nama) }}">
                            <td style="font-size:11px;font-weight:700;color:var(--muted)">{{ $loop->iteration }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:9px;">
                                    <div class="av-sm">{{ strtoupper(substr($nama, 0, 2)) }}</div>
                                    <span class="student-name">{{ $nama }}</span>
                                </div>
                            </td>
                            <td>
                                <span style="font-size:12px;font-weight:600;color:var(--ink-2);">
                                    {{ $h->siswa->kelas ?? '–' }}
                                </span>
                            </td>
                            <td>
                                @if($h->jenis == 'surat')
                                    <span class="pill pill-blue"><i class="bi bi-book-fill"></i>Tahfidz</span>
                                @else
                                    <span class="pill pill-amber"><i class="bi bi-hand-index-thumb-fill"></i>Doa</span>
                                @endif
                            </td>
                            <td style="font-weight:500;max-width:130px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                @if($h->jenis == 'surat')
                                    {{ $h->surat ?? '–' }}
                                @else
                                    <span style="font-size:11.5px;color:var(--muted);">{{ $h->teks_doa ?? '–' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($h->jenis == 'surat')
                                    <span style="font-size:12px;color:var(--muted);">{{ $h->ayat_dari }}–{{ $h->ayat_sampai }}</span>
                                @else
                                    <span style="color:var(--line)">–</span>
                                @endif
                            </td>
                            <td>{{ $h->naghom ?? '–' }}</td>
                            <td>{{ $h->adab ?? '–' }}</td>
                            <td>{{ $h->kelancaran ?? '–' }}</td>
                            <td>{{ $h->tajwid ?? '–' }}</td>
                            <td>{{ $h->makhroj ?? '–' }}</td>
                            <td>
                                @if($h->nilai)
                                    <span class="pill pill-green">{{ $h->nilai }}</span>
                                @else
                                    <span style="color:var(--line)">–</span>
                                @endif
                            </td>
                            <td style="font-size:11.5px;color:var(--muted);white-space:nowrap;">{{ $h->tanggal }}</td>
                            <td>
                                <div style="display:flex;gap:5px;justify-content:center;">
                                    <a href="{{ route('hafalan.edit', $h->id) }}" class="btn-mini btn-edit">
                                        <i class="bi bi-pencil-fill"></i>Edit
                                    </a>
                                    <form action="{{ route('hafalan.destroy', $h->id) }}" method="POST"
                                          style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-mini btn-del">
                                            <i class="bi bi-trash-fill"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="14">
                                <div class="empty-box">
                                    <div class="empty-icon"><i class="bi bi-folder2-open"></i></div>
                                    <div class="empty-title">Belum ada data hafalan</div>
                                    <div class="empty-sub">Data hafalan yang diinput akan tampil di sini</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-foot">
                <span id="hafalanInfo">Menampilkan {{ count($hafalan) }} data</span>
                <span>Riwayat Hafalan Tahfidz</span>
            </div>
        </div>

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

    // ── JENIS HAFALAN ──
    function selectJenis(jenis) {
        document.getElementById('jenisInput').value = jenis;
        ['cardSurat','cardDoa'].forEach(id => document.getElementById(id).classList.remove('selected'));
        ['formSurat','formDoa'].forEach(id => document.getElementById(id).style.display = 'none');

        if (jenis === 'surat') {
            document.getElementById('cardSurat').classList.add('selected');
            document.getElementById('formSurat').style.display = 'block';
        } else {
            document.getElementById('cardDoa').classList.add('selected');
            document.getElementById('formDoa').style.display = 'block';
        }
        document.getElementById('btnSubmit').disabled = false;
        document.getElementById('step1').classList.add('done');
        document.getElementById('step2').classList.add('active');
        document.getElementById('conn1').classList.add('done');
    }

    // Restore jenis dari old() jika ada validasi error
    (function(){
        const oldJenis = document.getElementById('jenisInput').value;
        if (oldJenis) {
            selectJenis(oldJenis);
            // re-check doa checkboxes
            if (oldJenis === 'doa') {
                document.querySelectorAll('[id^="cbDoa"]').forEach(cb => {
                    if (cb.checked) {
                        const id = parseInt(cb.value);
                        document.getElementById('doaItem' + id)?.classList.add('checked');
                        doaChecked.add(id);
                    }
                });
                document.getElementById('doaCount').textContent = doaChecked.size;
            }
        }
    })();

    // ── RESET ──
    function resetForm() {
        document.getElementById('hafalanForm').reset();
        document.getElementById('jenisInput').value = '';
        ['cardSurat','cardDoa'].forEach(id => document.getElementById(id).classList.remove('selected'));
        ['formSurat','formDoa'].forEach(id => document.getElementById(id).style.display = 'none');
        document.getElementById('btnSubmit').disabled = true;
        document.getElementById('rataLabel').textContent = '—';
        document.getElementById('rataBar').style.width = '0%';
        ['step1','step2','step3'].forEach(id => {
            document.getElementById(id).classList.remove('done','active');
        });
        document.getElementById('step1').classList.add('active');
        document.getElementById('conn1').classList.remove('done');
        document.getElementById('conn2').classList.remove('done');
        doaChecked.clear();
        document.getElementById('doaCount').textContent = '0';
        document.querySelectorAll('.doa-item').forEach(el => el.classList.remove('checked'));
    }

    // ── SEARCH SURAT ──
    document.getElementById('searchSurat')?.addEventListener('keyup', function() {
        const q    = this.value.toLowerCase();
        const opts = document.getElementById('listSurat').options;
        for (let o of opts) o.style.display = o.text.toLowerCase().includes(q) ? '' : 'none';
    });

    // ── RATA-RATA SURAT ──
    document.querySelectorAll('.surat-nilai').forEach(el => {
        el.addEventListener('input', calcRataSurat);
    });
    function calcRataSurat() {
        const ids  = ['s_naghom','s_adab','s_kelancaran','s_tajwid','s_makhroj'];
        const vals = ids.map(id => {
            const v = parseFloat(document.getElementById(id)?.value);
            return isNaN(v) ? null : v;
        }).filter(v => v !== null);

        if (!vals.length) {
            document.getElementById('rataLabel').textContent = '—';
            document.getElementById('rataBar').style.width   = '0%';
            return;
        }
        const rata = vals.reduce((a,b) => a+b, 0) / vals.length;
        document.getElementById('rataLabel').textContent = rata.toFixed(1);
        document.getElementById('rataBar').style.width   = Math.min(rata, 100) + '%';

        const na = document.getElementById('nilaiAkhirSurat');
        if (!na.value) na.value = Math.round(rata);

        document.getElementById('step2').classList.add('done');
        document.getElementById('step3').classList.add('active');
        document.getElementById('conn2').classList.add('done');
    }

    // ── RATA-RATA DOA ──
    document.querySelectorAll('.doa-nilai').forEach(inp => {
        inp.addEventListener('input', calcRataDoa);
    });
    function calcRataDoa() {
        let total = 0, count = 0;
        document.querySelectorAll('.doa-nilai').forEach(el => {
            if (el.value !== '') { total += parseFloat(el.value); count++; }
        });
        const rata = count > 0 ? Math.round(total / count) : 0;
        document.getElementById('nilaiDoa').value = count > 0 ? rata : '';
    }

    // ── DOA CHECKLIST ──
    let doaChecked = new Set();
    function toggleDoa(id) {
        const cb   = document.getElementById('cbDoa' + id);
        const item = document.getElementById('doaItem' + id);
        cb.checked = !cb.checked;
        cb.checked ? doaChecked.add(id) : doaChecked.delete(id);
        item.classList.toggle('checked', cb.checked);
        document.getElementById('doaCount').textContent = doaChecked.size;
    }

    // ── SEARCH TABLE ──
    function filterHafalan() {
        const q    = document.getElementById('searchHafalan').value.toLowerCase();
        const rows = document.querySelectorAll('#hafalanBody tr[data-nama]');
        let vis = 0;
        rows.forEach(r => {
            const show = r.dataset.nama.includes(q);
            r.style.display = show ? '' : 'none';
            if (show) vis++;
        });
        document.getElementById('hafalanInfo').textContent = `Menampilkan ${vis} data`;
    }

    // ── LAPORAN TOGGLE ──
    function toggleLaporan() {
        document.getElementById('laporanSubmenu').classList.toggle('open');
        document.getElementById('laporanToggle').classList.toggle('open');
    }
    document.addEventListener('DOMContentLoaded', () => {
        if (document.querySelector('.nav-sublink.active')) {
            document.getElementById('laporanSubmenu').classList.add('open');
            document.getElementById('laporanToggle').classList.add('open');
        }
    });
</script>
</body>
</html>