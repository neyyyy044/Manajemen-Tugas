@php
    // Pakai nama route kalau ada, kalau tidak pakai URL biasa
    $go = function (array $names, string $fallback) {
        foreach ($names as $name) {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                return route($name);
            }
        }
        return url($fallback);
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas | Manajemen Tugas</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --red-1: #e0002d;
            --red-2: #bd0028;
            --red-3: #a90020;
            --wine: #26090e;
            --ink: #171313;
            --pink-1: #fff0f2;
            --pink-2: #fdd5da;
            --pink-3: #f9dfe5;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fffafa;
            color: var(--ink);
            min-height: 100vh;
        }

        .app {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: white;
        }

        /* ============ SIDEBAR ============ */
        .sidebar {
            width: 290px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 50;
            overflow: hidden;
            padding: 34px 20px 30px;
            color: white;
            background: linear-gradient(160deg, #1a080b, #3d0a14, #7a0a1e, #26090e, #1a080b);
            background-size: 300% 300%;
            animation: gradShift 12s ease-in-out infinite;
            display: flex;
            flex-direction: column;
        }

        /* gelombang dekoratif (SVG di dalam sidebar) */
        .wave {
            position: absolute;
            left: 0;
            width: 100%;
            pointer-events: none;
        }

        .wave-top {
            top: 0;
            height: 190px;
            opacity: .9;
        }

        .wave-bottom {
            bottom: 0;
            height: 380px;
        }

        @keyframes gradShift {
            0%   { background-position: 0% 0%; }
            50%  { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        @keyframes floaty {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }

        .sidebar > *:not(.wave) {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 22px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 30px;
            background: linear-gradient(135deg, #ff2448, #a90020);
            box-shadow: 0 6px 14px rgba(0,0,0,.3);
        }

        .brand-name {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
        }

        .menu {
            list-style: none;
            margin-top: 26px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a,
        .menu button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 18px;
            border: none;
            border-radius: 14px;
            background: transparent;
            color: #f1e4e7;
            font-family: inherit;
            font-size: 15px;
            font-weight: 500;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .menu .ico {
            width: 24px;
            text-align: center;
            font-size: 19px;
        }

        .menu a:hover,
        .menu button:hover {
            background: rgba(255,255,255,.14);
            transform: translateX(5px);
        }

        .menu a:focus-visible,
        .menu button:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }

        .menu a.active {
            color: white;
            font-weight: 600;
            background: linear-gradient(120deg, #ff2448, #a90024, #e0002d);
            background-size: 250% 250%;
            animation: gradShift 6s ease infinite;
            box-shadow: 0 8px 18px rgba(190,0,35,.35);
        }

        .sidebar-footer {
            margin-top: auto;
            text-align: center;
        }

        .sidebar-footer .illustration {
            font-size: 96px;
            filter: drop-shadow(0 12px 12px rgba(0,0,0,.35));
            animation: floaty 4s ease-in-out infinite;
        }

        .sidebar-footer .tagline {
            margin-top: 8px;
            font-size: 15px;
            font-style: italic;
            font-weight: 500;
            color: #fff;
        }

        /* ============ AREA KANAN ============ */
        .main {
            flex: 1;
            min-width: 0;
            padding: 28px 34px 34px;
            position: relative;
            background:
                radial-gradient(circle at 100% 0%, var(--pink-3) 0, var(--pink-3) 150px, transparent 151px),
                #fffafa;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 18px;
            margin-bottom: 26px;
        }

        .bell {
            font-size: 20px;
            cursor: pointer;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #bd0028, #26090e);
            color: white;
            font-size: 19px;
        }

        /* Banner judul dengan gelombang + gradasi */
        .page-banner {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 20px;
            min-height: 150px;
            padding: 26px 32px;
            margin-bottom: 28px;
            border-radius: 22px;
            background: linear-gradient(100deg, #fdd5da, #fbe3e7, #f7c4cc, #fdd5da);
            background-size: 300% 300%;
            animation: gradShift 10s ease-in-out infinite;
        }

        .page-banner .banner-wave {
            position: absolute;
            right: 0;
            bottom: 0;
            height: 100%;
            width: 58%;
            pointer-events: none;
        }

        .page-banner > *:not(.banner-wave) {
            position: relative;
            z-index: 1;
        }

        .heading-icon {
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            border-radius: 24px;
            background: white;
            display: grid;
            place-items: center;
            color: #b90025;
            font-size: 36px;
            box-shadow: 0 8px 20px rgba(175,0,35,.15);
        }

        .page-banner h2 {
            font-size: clamp(26px, 3vw, 38px);
            font-weight: 800;
        }

        .page-banner h2 span {
            color: #bd0028;
        }

        .page-banner p {
            color: #6d5a60;
            font-size: 14px;
            margin-top: 4px;
        }

        .banner-clip {
            position: absolute;
            right: 38px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 78px;
            z-index: 1;
            filter: drop-shadow(0 10px 12px rgba(0,0,0,.35));
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .add-btn {
            border: none;
            border-radius: 15px;
            padding: 15px 22px;
            background: linear-gradient(120deg, #e0002d, #a90024, #ff2448);
            background-size: 250% 250%;
            animation: gradShift 6s ease infinite;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 7px 15px rgba(190,0,35,.20);
            transition: .2s;
        }

        .add-btn:hover {
            transform: translateY(-2px);
        }

        .search-box {
            flex: 1;
            min-width: 180px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            border: 1px solid #e5e1e5;
            border-radius: 15px;
            background: white;
        }

        .search-box span {
            font-size: 20px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            background: transparent;
        }

        .filters {
            display: flex;
            gap: 8px;
        }

        .filter-btn {
            border: 1px solid #e9e6e9;
            border-radius: 30px;
            padding: 12px 16px;
            background: #f5f4f6;
            color: #272127;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .filter-btn.active {
            color: white;
            background: linear-gradient(120deg, #d3002b, #a90024, #ff2448);
            background-size: 250% 250%;
            animation: gradShift 6s ease infinite;
            border-color: #bd0028;
        }

        /* TABEL */
        .table-wrap {
            position: relative;
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e9e4e8;
            border-radius: 20px;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: linear-gradient(90deg, #f6eef0, #fbe6ea);
        }

        th {
            padding: 18px 13px;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
        }

        td {
            padding: 17px 13px;
            border-top: 1px solid #eee9ed;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fff7f8;
        }

        th:first-child, td:first-child {
            text-align: center;
            width: 55px;
        }

        .task-title {
            font-weight: 600;
            color: #211a1d;
        }

        .task-description {
            color: #82767b;
            font-size: 11px;
            margin-top: 4px;
        }

        .deadline {
            white-space: nowrap;
            color: #4d4146;
        }

        .status {
            display: inline-block;
            border-radius: 30px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pending  { color: #c00027; background: #ffe2e7; }
        .progress { color: #d87900; background: #fff0d9; }
        .done     { color: #168044; background: #dff2e6; }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            border: none;
            border-radius: 10px;
            width: 38px;
            height: 38px;
            cursor: pointer;
            font-size: 16px;
            background: #f0eff3;
            transition: .2s;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        .delete-btn {
            color: #c00027;
            background: #ffe3e7;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            color: #716b75;
            font-size: 12px;
            border-top: 1px solid #eee9ed;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-btn {
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 11px;
            background: #f0eff3;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .page-btn.current {
            background: linear-gradient(120deg, #d3002b, #a90024);
            color: white;
        }

        /* ============ MODAL ============ */
        .modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(23, 9, 12, .55);
            z-index: 100;
        }

        .modal.show {
            display: flex;
        }

        .modal-card {
            width: 100%;
            max-width: 460px;
            padding: 28px;
            border-radius: 22px;
            background: white;
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
        }

        .modal-card h3 {
            font-size: 20px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #e5e1e5;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #bd0028;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        .cancel-btn, .save-btn {
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .cancel-btn {
            background: #f0eff3;
        }

        .save-btn {
            color: white;
            background: linear-gradient(120deg, #e0002d, #a90024);
        }

        /* ============ RESPONSIF ============ */
        @media (max-width: 1000px) {
            .sidebar {
                width: 230px;
                padding: 26px 14px;
            }

            .menu a, .menu button { font-size: 14px; padding: 13px 14px; }

            .main { padding: 24px 20px; }

            .filters { width: 100%; }
            .filter-btn { flex: 1; }
            .banner-clip { font-size: 56px; right: 20px; }
        }

        @media (max-width: 700px) {
            .app {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                height: auto;
                width: 100%;
                padding: 20px 16px 24px;
            }

            .wave-bottom { height: 180px; }

            .menu {
                flex-direction: row;
                overflow-x: auto;
                margin-top: 16px;
            }

            .menu li { flex-shrink: 0; }

            .menu a, .menu button {
                white-space: nowrap;
                padding: 10px 14px;
            }

            .sidebar-footer { display: none; }

            .main { padding: 20px 14px; }

            .page-banner { padding: 20px; }
            .banner-clip { display: none; }
            .heading-icon { width: 58px; height: 58px; font-size: 28px; }

            .toolbar { align-items: stretch; }
            .add-btn, .search-box { width: 100%; }
            .filters { overflow-x: auto; }
        }
    </style>

    <!-- Transisi & animasi halaman (public/css/style.css) -->
    <link rel="stylesheet" href="{{ asset('css/transisi.css') }}">
</head>

<body>
<div class="app">

    <!-- ============ SIDEBAR ============ -->
    <aside class="sidebar">

        <!-- Gelombang atas (bergerak) -->
        <svg class="wave wave-top" viewBox="0 0 250 190" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="gTop" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#e0002d">
                        <animate attributeName="stop-color" values="#e0002d;#ff2448;#a90020;#e0002d" dur="8s" repeatCount="indefinite"/>
                    </stop>
                    <stop offset="100%" stop-color="#5a0a1a" stop-opacity=".2"/>
                </linearGradient>
            </defs>
            <path fill="url(#gTop)" d="M0 0H250V40C200 30 170 80 120 100C80 116 40 100 0 150Z">
                <animate attributeName="d" dur="7s" repeatCount="indefinite" calcMode="spline"
                    keyTimes="0;0.5;1" keySplines="0.45 0 0.55 1;0.45 0 0.55 1"
                    values="M0 0H250V40C200 30 170 80 120 100C80 116 40 100 0 150Z;
                            M0 0H250V70C210 90 170 50 120 80C80 105 40 140 0 120Z;
                            M0 0H250V40C200 30 170 80 120 100C80 116 40 100 0 150Z"/>
            </path>
        </svg>

        <!-- Gelombang bawah (dua lapis, bergerak) -->
        <svg class="wave wave-bottom" viewBox="0 0 250 380" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="gW1" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#7a0a1e">
                        <animate attributeName="stop-color" values="#7a0a1e;#a90020;#5a0a1a;#7a0a1e" dur="9s" repeatCount="indefinite"/>
                    </stop>
                    <stop offset="100%" stop-color="#d3002b"/>
                </linearGradient>
                <linearGradient id="gW2" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#ff2448" stop-opacity=".9">
                        <animate attributeName="stop-color" values="#ff2448;#e0002d;#ff5a73;#ff2448" dur="6s" repeatCount="indefinite"/>
                    </stop>
                    <stop offset="100%" stop-color="#a90020">
                        <animate attributeName="stop-color" values="#a90020;#7a0a1e;#c5092b;#a90020" dur="7s" repeatCount="indefinite"/>
                    </stop>
                </linearGradient>
            </defs>

            <path fill="url(#gW1)" opacity=".8" d="M-30 170C30 120 90 110 150 150C200 182 240 200 290 160V380H-30Z">
                <animate attributeName="d" dur="8s" repeatCount="indefinite" calcMode="spline"
                    keyTimes="0;0.5;1" keySplines="0.45 0 0.55 1;0.45 0 0.55 1"
                    values="M-30 170C30 120 90 110 150 150C200 182 240 200 290 160V380H-30Z;
                            M-30 150C30 200 90 200 150 160C200 130 240 120 290 170V380H-30Z;
                            M-30 170C30 120 90 110 150 150C200 182 240 200 290 160V380H-30Z"/>
            </path>

            <path fill="url(#gW2)" d="M-30 240C40 190 100 220 160 250C210 275 250 260 290 230V380H-30Z">
                <animate attributeName="d" dur="6s" repeatCount="indefinite" calcMode="spline"
                    keyTimes="0;0.5;1" keySplines="0.45 0 0.55 1;0.45 0 0.55 1"
                    values="M-30 240C40 190 100 220 160 250C210 275 250 260 290 230V380H-30Z;
                            M-30 220C40 270 100 260 160 230C210 205 250 215 290 255V380H-30Z;
                            M-30 240C40 190 100 220 160 250C210 275 250 260 290 230V380H-30Z"/>
            </path>
        </svg>

        <div class="brand">
            <div class="brand-icon">✔</div>
            <div class="brand-name">Manajemen<br>Tugas</div>
        </div>

        <!-- Sesuaikan URL di bawah dengan route di web.php milik Anda -->
        <ul class="menu">
            <li><a href="{{ $go(['dashboard','home'], '/dashboard') }}"><span class="ico">⌂</span> Dashboard</a></li>
            <li><a href="{{ $go(['tasks.index','tugas.index','tasks'], '/tasks') }}" class="active"><span class="ico">▤</span> Tugas Saya</a></li>
            <li><a href="#" onclick="openModal(); return false;"><span class="ico">＋</span> Tambah Tugas</a></li>
            <li><a href="{{ $go(['kalender','calendar','kalender.index','calendar.index'], '/kalender') }}"><span class="ico">▦</span> Kalender</a></li>
            <li><a href="{{ $go(['pengaturan','settings','pengaturan.index','settings.index'], '/pengaturan') }}"><span class="ico">⚙</span> Pengaturan</a></li>
            <li>
                <form method="POST" action="{{ $go(['logout'], '/logout') }}">
                    @csrf
                    <button type="submit"><span class="ico">⇥</span> Logout</button>
                </form>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="illustration">📋</div>
            <div class="tagline">Kelola tugasmu<br>dengan mudah!</div>
        </div>
    </aside>

    <!-- ============ AREA KANAN ============ -->
    <main class="main">

        <div class="topbar">
            <span class="bell">🔔</span>
            <div class="profile">
                <div class="avatar">Z</div>
                <span>Zahra</span>
                <span>⌄</span>
            </div>
        </div>

        <!-- Banner judul bergelombang -->
        <div class="page-banner">
            <svg class="banner-wave" viewBox="0 0 600 150" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="gB1" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#e0002d" stop-opacity=".25"/>
                        <stop offset="100%" stop-color="#b30026">
                            <animate attributeName="stop-color" values="#b30026;#ff2448;#8a001c;#b30026" dur="8s" repeatCount="indefinite"/>
                        </stop>
                    </linearGradient>
                    <linearGradient id="gB2" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#7a0a1e"/>
                        <stop offset="100%" stop-color="#26090e"/>
                    </linearGradient>
                </defs>
                <path fill="url(#gB1)" d="M0 150C60 60 140 10 260 20C380 30 420 80 600 40V150Z">
                    <animate attributeName="d" dur="7s" repeatCount="indefinite" calcMode="spline"
                        keyTimes="0;0.5;1" keySplines="0.45 0 0.55 1;0.45 0 0.55 1"
                        values="M0 150C60 60 140 10 260 20C380 30 420 80 600 40V150Z;
                                M0 150C60 100 140 50 260 60C380 70 420 20 600 70V150Z;
                                M0 150C60 60 140 10 260 20C380 30 420 80 600 40V150Z"/>
                </path>
                <path fill="url(#gB2)" d="M200 150C260 90 330 70 420 80C500 90 550 60 600 70V150Z">
                    <animate attributeName="d" dur="5s" repeatCount="indefinite" calcMode="spline"
                        keyTimes="0;0.5;1" keySplines="0.45 0 0.55 1;0.45 0 0.55 1"
                        values="M200 150C260 90 330 70 420 80C500 90 550 60 600 70V150Z;
                                M200 150C260 110 330 100 420 60C500 40 550 90 600 50V150Z;
                                M200 150C260 90 330 70 420 80C500 90 550 60 600 70V150Z"/>
                </path>
            </svg>

            <div class="heading-icon">✓</div>
            <div>
                <h2>Daftar <span>Tugas</span></h2>
                <p>Kelola dan pantau tugas-tugasmu di sini.</p>
            </div>
            <div class="banner-clip">📋</div>
        </div>

        <!-- TOMBOL, PENCARIAN, FILTER -->
        <div class="toolbar">
            <button class="add-btn" onclick="openModal()">＋ Tambah Tugas</button>

            <div class="search-box">
                <span>⌕</span>
                <input type="text" id="searchInput" placeholder="Cari tugas..." oninput="filterTasks()">
            </div>

            <div class="search-box" style="flex: 0 1 230px;">
    <span>▾</span>
    <select id="filterMatkul"
            style="width: 100%; border: none; outline: none;
                   background: transparent; font-family: inherit;
                   font-size: 13px; color: #333; cursor: pointer;">
        <option value="">Semua Mata Kuliah</option>
        <option value="Sistem Basis Data">Sistem Basis Data</option>
        <option value="Pemrograman Web Framework">Pemrograman Web Framework</option>
        <option value="Sistem Operasi">Sistem Operasi</option>
        <option value="Interaksi Manusia dan Komputer">Interaksi Manusia dan Komputer</option>
        <option value="Pemrograman Berorientasi Objek">Pemrograman Berorientasi Objek</option>
        <option value="Struktur Data">Struktur Data</option>
        <option value="Matematika Diskrit">Matematika Diskrit</option>
        <option value="Sistem Digital">Sistem Digital</option>
    </select>
</div>

            <div class="filters">
                <button class="filter-btn active" onclick="setFilter('semua', this)">Semua</button>
                <button class="filter-btn" onclick="setFilter('belum', this)">◯ Belum Selesai</button>
                <button class="filter-btn" onclick="setFilter('selesai', this)">✓ Selesai</button>
            </div>
        </div>

        <!-- TABEL DAFTAR TUGAS -->
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Tugas</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="taskTable">
                    <tr data-status="belum" data-deadline="2026-12-10">
                        <td>1</td>
                        <td>
                            <div class="task-title">Membuat laporan praktikum Database</div>
                            <div class="task-description">Laporan harus berisi hasil pengujian CRUD.</div>
                        </td>
                        <td class="deadline">▦ 10 Des 2026</td>
                        <td><span class="status pending">● Belum Selesai</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="proses" data-deadline="2026-12-12">
                        <td>2</td>
                        <td>
                            <div class="task-title">Belajar materi Pemrograman Web</div>
                            <div class="task-description">Review materi Laravel dan Blade.</div>
                        </td>
                        <td class="deadline">▦ 12 Des 2026</td>
                        <td><span class="status progress">● Dalam Proses</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="selesai" data-deadline="2026-12-14">
                        <td>3</td>
                        <td>
                            <div class="task-title">Mengerjakan tugas Algoritma</div>
                            <div class="task-description">Latihan soal struktur data.</div>
                        </td>
                        <td class="deadline">▦ 14 Des 2026</td>
                        <td><span class="status done">✓ Selesai</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="belum" data-deadline="2026-12-16">
                        <td>4</td>
                        <td>
                            <div class="task-title">Persiapan presentasi</div>
                            <div class="task-description">Buat slide sesuai topik yang diberikan.</div>
                        </td>
                        <td class="deadline">▦ 16 Des 2026</td>
                        <td><span class="status pending">● Belum Selesai</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="table-footer">
                <span id="taskCount">Menampilkan 4 dari 4 tugas</span>
                <div class="pagination">
                    <button class="page-btn">‹</button>
                    <button class="page-btn current">1</button>
                    <button class="page-btn">›</button>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL TAMBAH / EDIT -->
<div class="modal" id="taskModal">
    <div class="modal-card">
        <h3 id="modalTitle">Tambah Tugas</h3>

        <form id="taskForm">
            <div class="form-group">
                <label>Judul Tugas</label>
                <input type="text" id="taskTitle" placeholder="Masukkan judul tugas" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="taskDescription" rows="3" placeholder="Masukkan deskripsi tugas"></textarea>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <input type="date" id="taskDeadline" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select id="taskStatus">
                    <option value="belum">Belum Selesai</option>
                    <option value="proses">Dalam Proses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeModal()">Batal</button>
                <button type="submit" class="save-btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('svg').forEach(svg => svg.pauseAnimations && svg.pauseAnimations());
    }


    /* ===== Transisi perpindahan halaman ===== */
    (function () {
        const hasViewTransition = 'CSSViewTransitionRule' in window;

        // kembali dari tombol Back: pastikan halaman tidak tertinggal transparan
        window.addEventListener('pageshow', () => document.body.classList.remove('page-leaving'));

        if (hasViewTransition) return; // browser sudah menganimasikan sendiri

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (!link || e.defaultPrevented) return;
            if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;

            const raw = link.getAttribute('href');
            if (!raw || raw.startsWith('#') || raw.startsWith('javascript:')) return;

            const url = new URL(link.href, location.href);
            if (url.origin !== location.origin) return;
            if (url.pathname === location.pathname && url.search === location.search) return;

            e.preventDefault();
            document.body.classList.add('page-leaving');
            setTimeout(() => { location.href = link.href; }, 280);
        });
    })();

    let currentFilter = 'semua';
    let editingRow = null;

    function openModal() {
        editingRow = null;
        document.getElementById('taskForm').reset();
        document.getElementById('modalTitle').textContent = 'Tambah Tugas';
        document.getElementById('taskModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('taskModal').classList.remove('show');
    }

    function statusLabel(status) {
        if (status === 'selesai') {
            return '<span class="status done">✓ Selesai</span>';
        }

        if (status === 'proses') {
            return '<span class="status progress">● Dalam Proses</span>';
        }

        return '<span class="status pending">● Belum Selesai</span>';
    }

    function updateNumbers() {
        const rows = [...document.querySelectorAll('#taskTable tr')];

        rows.forEach((row, index) => {
            row.cells[0].textContent = index + 1;
        });

        const visibleRows = rows.filter(row => row.style.display !== 'none');

        document.getElementById('taskCount').textContent =
            `Menampilkan ${visibleRows.length} dari ${rows.length} tugas`;
    }

    document.getElementById('taskForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const title = document.getElementById('taskTitle').value.trim();
        const description = document.getElementById('taskDescription').value.trim();
        const deadlineValue = document.getElementById('taskDeadline').value;
        const status = document.getElementById('taskStatus').value;

        const date = new Date(deadlineValue + 'T00:00:00');
        const deadline = date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });

        if (editingRow) {
            editingRow.dataset.status = status;
            editingRow.dataset.deadline = deadlineValue;
            editingRow.cells[1].innerHTML = `
                <div class="task-title">${escapeHTML(title)}</div>
                <div class="task-description">${escapeHTML(description)}</div>
            `;
            editingRow.cells[2].textContent = '▦ ' + deadline;
            editingRow.cells[3].innerHTML = statusLabel(status);
        } else {
            const row = document.createElement('tr');
            row.dataset.status = status;
            row.dataset.deadline = deadlineValue;
            row.innerHTML = `
                <td></td>
                <td>
                    <div class="task-title">${escapeHTML(title)}</div>
                    <div class="task-description">${escapeHTML(description)}</div>
                </td>
                <td class="deadline">▦ ${deadline}</td>
                <td>${statusLabel(status)}</td>
                <td>
                    <div class="actions">
                        <button class="action-btn" onclick="editTask(this)">✎</button>
                        <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                    </div>
                </td>
            `;
            document.getElementById('taskTable').appendChild(row);
        }

        closeModal();
        filterTasks();
    });

    function escapeHTML(value) {
        return value.replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function editTask(button) {
        editingRow = button.closest('tr');

        document.getElementById('modalTitle').textContent = 'Edit Tugas';
        document.getElementById('taskTitle').value =
            editingRow.querySelector('.task-title').textContent;
        document.getElementById('taskDescription').value =
            editingRow.querySelector('.task-description').textContent;

        // Tanggal diambil dari data-deadline (format YYYY-MM-DD),
        // karena teks "10 Des 2026" tidak bisa dibaca oleh new Date()
        document.getElementById('taskDeadline').value = editingRow.dataset.deadline || '';

        document.getElementById('taskStatus').value = editingRow.dataset.status;
        document.getElementById('taskModal').classList.add('show');
    }

    function deleteTask(button) {
        if (confirm('Yakin ingin menghapus tugas ini?')) {
            const row = button.closest('tr');
            row.classList.add('row-removing');
            setTimeout(() => {
                row.remove();
                filterTasks();
            }, 300);
        }
    }

    function setFilter(filter, button) {
        currentFilter = filter;

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        button.classList.add('active');
        filterTasks();
    }

    function filterTasks() {
        const keyword = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#taskTable tr');

        rows.forEach(row => {
            const title = row.querySelector('.task-title').textContent.toLowerCase();
            const description = row.querySelector('.task-description').textContent.toLowerCase();

            const matchesSearch =
                title.includes(keyword) || description.includes(keyword);

            const matchesFilter =
                currentFilter === 'semua' ||
                (currentFilter === 'belum' && row.dataset.status !== 'selesai') ||
                (currentFilter === 'selesai' && row.dataset.status === 'selesai');

            row.style.display = matchesSearch && matchesFilter ? '' : 'none';
        });

        updateNumbers();
    }
</script>

@include('tasks.form_tugas')

</body>
</html>
