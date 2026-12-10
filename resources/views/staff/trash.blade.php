<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-mpk.png') }}">
    <title>Sampah | Felaz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script>
        (() => {
            try {
                if (localStorage.getItem('tensafe-theme') === 'dark') {
                    document.documentElement.classList.add('dark-mode');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #F5F6F8;
            --surface: #FFFFFF;
            --surface-soft: #F7F8FA;
            --surface-hover: #F0F2F5;
            --border: #E5E7EB;
            --text: #252A34;
            --muted: #687282;
            --red: #A92335;
            --red-hover: #891C2B;
            --red-light: #FBEFF1;
            --shadow: 0 4px 18px rgba(25, 35, 50, .035);
            --table-head: #F8F9FB;
            --table-hover: #FAFBFC;
            --footer-bg: #FAFBFC;
            --heading-muted: #596273;
        }

        :root.dark-mode {
            color-scheme: dark;
            --bg: #171719;
            --surface: #202023;
            --surface-soft: #292326;
            --surface-hover: #302528;
            --border: #363034;
            --text: #f2e9ea;
            --muted: #a99a9d;
            --red: #f07883;
            --red-hover: #ff929b;
            --red-light: #382528;
            --shadow: 0 5px 22px rgba(0, 0, 0, .12);
            --table-head: #252326;
            --table-hover: #292629;
            --footer-bg: #252326;
            --heading-muted: #b8a9ac;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            transition: background .25s ease, color .25s ease;
        }

        button,
        a {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            cursor: pointer;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--red);
            outline-offset: 3px;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            width: 250px;
            padding: 25px 17px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            transition: background .25s ease, border-color .25s ease, transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 27px;
            border-bottom: 1px solid var(--border);
        }

        .brand img {
            width: 43px;
            height: 43px;
            padding: 4px;
            object-fit: contain;
            background: #fff;
            border: 1px solid #f1e5e3;
            border-radius: 12px;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: var(--red);
        }

        .brand-subtitle {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .nav-label {
            margin: 27px 10px 12px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .nav-menu {
            display: grid;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            color: var(--heading-muted);
            border: 1px solid transparent;
            border-radius: 10px;
            transition: .2s ease;
        }

        .nav-link i {
            font-size: 18px;
        }

        .nav-link:hover {
            color: var(--red);
            background: var(--surface-soft);
            transform: translateX(3px);
        }

        .nav-link.active {
            color: var(--red);
            background: var(--red-light);
            border-color: var(--border);
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .safety-note {
            padding: 15px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .safety-note>i {
            color: var(--red);
            font-size: 20px;
        }

        .safety-note h4 {
            margin: 10px 0 6px;
            font-size: 13px;
        }

        .safety-note p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-top: 19px;
            padding: 17px 7px 0;
            border-top: 1px solid var(--border);
        }

        .avatar {
            display: grid;
            flex-shrink: 0;
            place-items: center;
            width: 39px;
            height: 39px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 17px;
        }

        .profile-info {
            min-width: 0;
            flex: 1;
        }

        .profile-info strong {
            display: block;
            overflow: hidden;
            font-size: 12px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-info span {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            color: var(--muted);
            background: transparent;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            transition: .2s ease;
        }

        .logout-btn:hover {
            background: var(--surface-hover);
            color: var(--red);
        }

        .main {
            min-height: 100vh;
            margin-left: 250px;
            animation: pageEnter .5s ease both;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 76px;
            padding: 15px 34px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb span {
            margin: 0 8px;
            color: var(--border);
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-size: 12px;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            flex-shrink: 0;
            background: #3dbb7d;
            border-radius: 50%;
            box-shadow: 0 0 0 4px #e8f8ef;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 13px;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 650;
            transition: .2s ease;
        }

        .theme-toggle:hover {
            color: var(--red);
            background: var(--surface-soft);
            border-color: var(--red);
        }

        .theme-toggle i {
            color: var(--red);
            font-size: 16px;
        }

        .content {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 34px;
        }

        .page-heading {
            margin-bottom: 28px;
            animation: pageEnter .6s .08s ease both;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 11px;
            color: var(--red);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .page-heading h1 {
            font-size: clamp(24px, 2.5vw, 31px);
            font-weight: 750;
            letter-spacing: -.8px;
        }

        .page-heading p {
            margin-top: 10px;
            color: var(--muted);
            line-height: 1.7;
        }

        .panel {
            overflow: hidden;
            margin-bottom: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            animation: pageEnter .6s .15s ease both;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 22px 23px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 750;
        }

        .panel-subtitle {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .count-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .trash-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 22px;
            background: var(--surface-soft);
            border-bottom: 1px solid var(--border);
        }

        .trash-selection {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
        }

        .trash-selection input,
        .row-checkbox {
            width: 16px;
            height: 16px;
            accent-color: var(--red);
            cursor: pointer;
        }

        .trash-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .bulk-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
            transition: .2s ease;
        }

        .bulk-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
            transform: none;
        }

        .bulk-restore {
            color: #247c4c;
            background: #e6f7ec;
        }

        .bulk-delete {
            color: #b52f40;
            background: #fbeaec;
        }

        :root.dark-mode .bulk-restore {
            color: #7ed6a0;
            background: #23382c;
        }

        :root.dark-mode .bulk-delete {
            color: #ff929b;
            background: #382528;
        }

        .bulk-btn:not(:disabled):hover {
            transform: translateY(-2px);
            filter: brightness(.96);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        thead {
            background: var(--table-head);
        }

        th {
            padding: 15px 22px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        td {
            padding: 18px 22px;
            color: var(--heading-muted);
            border-top: 1px solid var(--border);
            font-size: 12px;
        }

        tbody tr {
            transition: background .2s ease;
        }

        tbody tr:hover {
            background: var(--table-hover);
        }

        .row-checkbox-cell {
            width: 48px;
        }

        .report-code {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--red);
            font-weight: 750;
        }

        .report-icon {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 15px;
        }

        .category {
            color: var(--text);
        }

        .date-cell {
            color: var(--muted);
        }

        .empty {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 62px;
            height: 62px;
            margin: 0 auto 17px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 18px;
            font-size: 27px;
        }

        .empty h3 {
            font-size: 15px;
        }

        .empty p {
            margin-top: 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .panel-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 22px;
            color: var(--muted);
            background: var(--footer-bg);
            border-top: 1px solid var(--border);
            font-size: 11px;
        }

        .footer-secure {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .footer-secure i {
            color: #29945c;
        }

        .page-footer {
            padding: 25px 0 8px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
        }

        .menu-toggle {
            display: none;
            place-items: center;
            width: 39px;
            height: 39px;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 20px;
        }

        .sidebar-overlay {
            display: none;
        }

        .popup-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(20, 15, 16, .55);
            backdrop-filter: blur(5px);
        }

        .popup-overlay.aktif {
            display: flex;
        }

        .popup-box {
            width: 100%;
            max-width: 370px;
            padding: 28px 24px;
            text-align: center;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }

        .popup-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            color: var(--red);
            background: var(--red-light);
            border-radius: 50%;
            font-size: 25px;
        }

        .popup-box h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .popup-box p {
            margin-bottom: 24px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .popup-actions {
            display: flex;
            gap: 10px;
        }

        .popup-actions button {
            flex: 1;
            padding: 12px 10px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-batal {
            color: var(--text);
            background: var(--surface-soft);
            border-color: var(--border) !important;
        }

        .btn-konfirmasi {
            color: #fff;
            background: #bd3948;
        }

        .alert {
            color: var(--text);
            background: var(--red-light);
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1200px) {
            .sidebar {
                width: 225px;
            }

            .main {
                margin-left: 225px;
            }

            .content {
                padding: 28px 23px;
            }

            th,
            td {
                padding-right: 16px;
                padding-left: 16px;
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 250px;
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                position: fixed;
                inset: 0;
                z-index: 15;
                display: block;
                background: rgba(40, 25, 28, .35);
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: grid;
            }

            .topbar {
                padding: 14px 22px;
            }

            .topbar-left {
                display: flex;
                align-items: center;
                gap: 13px;
            }

            .content {
                padding: 26px 22px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                min-height: 65px;
                padding: 12px 15px;
            }

            .topbar-right {
                gap: 9px;
                font-size: 11px;
            }

            .theme-toggle {
                gap: 6px;
                padding: 9px;
            }

            .theme-toggle span {
                display: none;
            }

            .content {
                padding: 24px 15px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .panel-heading {
                padding: 18px 16px;
            }

            .panel-title {
                font-size: 14px;
            }

            th,
            td {
                padding: 14px 15px;
            }

            .trash-toolbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 16px;
            }

            .trash-actions {
                width: 100%;
            }

            .bulk-btn {
                flex: 1;
            }

            .panel-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <div class="layout">

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="sidebar">
            <a href="{{ route('staff.dashboard') }}" class="brand">
                <img src="{{ asset('assets/logo-mpk.png') }}" alt="Logo MPK">

                <div>
                    <div class="brand-name">Fe<span>laz</span></div>
                    <div class="brand-subtitle">Panel Petugas MPK</div>
                </div>
            </a>

            <div class="nav-label">Menu Utama</div>

            <nav class="nav-menu">
                <a href="{{ route('staff.dashboard') }}" class="nav-link">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('staff.dashboard') }}#daftar-laporan" class="nav-link">
                    <i class="bi bi-inbox"></i>
                    <span>Daftar Laporan</span>
                </a>

                <a href="{{ route('staff.chat') }}" class="nav-link">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Chat Pelapor</span>
                </a>

                <a href="{{ route('staff.trash') }}" class="nav-link active">
                    <i class="bi bi-trash"></i>
                    <span>Sampah</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="safety-note">
                    <i class="bi bi-shield-check"></i>
                    <h4>Jaga Kerahasiaan</h4>
                    <p>
                        Gunakan informasi laporan hanya untuk pendampingan
                        dan tindak lanjut yang diperlukan.
                    </p>
                </div>

                <div class="profile">
                    <div class="avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="profile-info">
                        <strong>{{ session('staff_username') }}</strong>
                        <span>Petugas MPK</span>
                    </div>

                    <button type="button" class="logout-btn" onclick="bukaPopupLogout()" aria-label="Logout"
                        title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>

                    <form id="formLogout" action="{{ route('staff.logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </div>
        </aside>

        <div id="popupLogout" class="popup-overlay">
            <div class="popup-box">
                <div class="popup-icon">
                    <i class="bi bi-box-arrow-right"></i>
                </div>

                <h3>Keluar dari Felaz?</h3>
                <p>Apakah Anda yakin ingin keluar dari dashboard petugas?</p>

                <div class="popup-actions">
                    <button type="button" class="btn-batal" onclick="tutupPopupLogout()">
                        Batal
                    </button>

                    <button type="button" class="btn-konfirmasi" onclick="konfirmasiLogout()">
                        Ya, Logout
                    </button>
                </div>
            </div>
        </div>

        <main class="main">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu"
                        aria-expanded="false">
                        <i class="bi bi-list"></i>
                    </button>

                    <div class="breadcrumb">
                        Panel Petugas <span>/</span>
                        <strong>Sampah</strong>
                    </div>
                </div>

                <div class="topbar-right">
                    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti tema"
                        title="Ganti tema">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                        <span id="themeLabel">Mode Gelap</span>
                    </button>

                    <span class="online-dot"></span>
                    <span>Sistem aktif</span>
                </div>
            </header>

            <div class="content">

                @if (session('success'))
                    <div class="alert d-flex align-items-center gap-2 rounded-3 border-0 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill" style="color:var(--red);"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert d-flex align-items-center gap-2 rounded-3 border-0 mb-4" role="alert">
                        <i class="bi bi-exclamation-circle-fill" style="color:var(--red);"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <section class="page-heading">
                    <div>
                        <div class="eyebrow">
                            <i class="bi bi-trash"></i>
                            Pusat Pemulihan Data
                        </div>

                        <h1>Sampah</h1>

                        <p>
                            Kelola dan pulihkan laporan serta riwayat chat yang telah dihapus.
                        </p>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div>
                            <h2 class="panel-title">Laporan Terhapus</h2>
                            <p class="panel-subtitle">
                                Laporan yang telah dihapus sementara dan dapat dipulihkan.
                            </p>
                        </div>

                        <div class="count-chip">
                            <i class="bi bi-file-earmark-x"></i>
                            {{ $deletedReports->count() }} laporan
                        </div>
                    </div>

                    <form id="formBulkReports" method="POST" action="{{ route('staff.reports.bulk-restore') }}"
                        onsubmit="return validasiBulk(this, 'Pulihkan laporan dan seluruh riwayat chat yang dipilih?')">
                        @csrf

                        <div class="trash-toolbar">
                            <label class="trash-selection">
                                <input type="checkbox" id="selectAllReports"
                                    onchange="pilihSemua('selectAllReports', 'report-checkbox', 'restoreReportsBtn', 'deleteReportsBtn')"
                                    {{ $deletedReports->isEmpty() ? 'disabled' : '' }}>
                                Pilih semua
                            </label>

                            <div class="trash-actions">
                                <button type="button" class="bulk-btn bulk-restore" id="restoreReportsBtn" disabled
                                    onclick="kirimBulk('formBulkReports', '{{ route('staff.reports.bulk-restore') }}', false)">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Pulihkan
                                </button>

                                <button type="button" class="bulk-btn bulk-delete" id="deleteReportsBtn" disabled
                                    onclick="kirimBulk('formBulkReports', '{{ route('staff.reports.bulk-force-delete') }}', true)">
                                    <i class="bi bi-trash3"></i>
                                    Hapus Permanen
                                </button>
                            </div>
                        </div>

                        @if ($deletedReports->isEmpty())
                            <div class="empty">
                                <div class="empty-icon">
                                    <i class="bi bi-trash"></i>
                                </div>

                                <h3>Tidak ada laporan terhapus</h3>
                                <p>Laporan yang dihapus sementara akan muncul di bagian ini.</p>
                            </div>
                        @else
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="row-checkbox-cell">Pilih</th>
                                            <th>Kode Laporan</th>
                                            <th>Kategori</th>
                                            <th>Deskripsi</th>
                                            <th>Riwayat Chat</th>
                                            <th>Waktu Dihapus</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($deletedReports as $report)
                                            <tr>
                                                <td>
                                                    <input class="row-checkbox report-checkbox" type="checkbox"
                                                        name="selected_ids[]" value="{{ $report->id }}"
                                                        onchange="perbaruiPilihan('report-checkbox', 'selectAllReports', 'restoreReportsBtn', 'deleteReportsBtn')"
                                                        aria-label="Pilih laporan {{ $report->report_code }}">
                                                </td>

                                                <td>
                                                    <div class="report-code">
                                                        <span class="report-icon">
                                                            <i class="bi bi-file-earmark-text"></i>
                                                        </span>
                                                        {{ $report->report_code }}
                                                    </div>
                                                </td>

                                                <td class="category">{{ $report->category }}</td>

                                                <td>{{ \Illuminate\Support\Str::limit($report->description, 45) }}</td>

                                                <td>{{ $report->deleted_messages_count }} pesan</td>

                                                <td class="date-cell">
                                                    {{ $report->deleted_at ? $report->deleted_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </form>

                    <div class="panel-footer">
                        <span>{{ $deletedReports->count() }} laporan dalam sampah</span>

                        <span class="footer-secure">
                            <i class="bi bi-shield-lock-fill"></i>
                            Data dapat dipulihkan
                        </span>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div>
                            <h2 class="panel-title">Riwayat Chat Terhapus</h2>
                            <p class="panel-subtitle">
                                Riwayat percakapan yang dihapus tanpa menghapus laporan utamanya.
                            </p>
                        </div>

                        <div class="count-chip">
                            <i class="bi bi-chat-left-x"></i>
                            {{ $deletedChats->count() }} laporan
                        </div>
                    </div>

                    <form id="formBulkChats" method="POST" action="{{ route('staff.chat.bulk-restore') }}"
                        onsubmit="return validasiBulk(this, 'Pulihkan seluruh riwayat chat yang dipilih?')">
                        @csrf

                        <div class="trash-toolbar">
                            <label class="trash-selection">
                                <input type="checkbox" id="selectAllChats"
                                    onchange="pilihSemua('selectAllChats', 'chat-checkbox', 'restoreChatsBtn', 'deleteChatsBtn')"
                                    {{ $deletedChats->isEmpty() ? 'disabled' : '' }}>
                                Pilih semua
                            </label>

                            <div class="trash-actions">
                                <button type="button" class="bulk-btn bulk-restore" id="restoreChatsBtn" disabled
                                    onclick="kirimBulk('formBulkChats', '{{ route('staff.chat.bulk-restore') }}', false)">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Pulihkan
                                </button>

                                <button type="button" class="bulk-btn bulk-delete" id="deleteChatsBtn" disabled
                                    onclick="kirimBulk('formBulkChats', '{{ route('staff.chat.bulk-force-delete') }}', true)">
                                    <i class="bi bi-trash3"></i>
                                    Hapus Permanen
                                </button>
                            </div>
                        </div>

                        @if ($deletedChats->isEmpty())
                            <div class="empty">
                                <div class="empty-icon">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>

                                <h3>Tidak ada riwayat chat terhapus</h3>
                                <p>Riwayat chat yang dihapus sementara akan muncul di bagian ini.</p>
                            </div>
                        @else
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="row-checkbox-cell">Pilih</th>
                                            <th>Kode Laporan</th>
                                            <th>Kategori</th>
                                            <th>Jumlah Pesan Terhapus</th>
                                            <th>Waktu Laporan</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($deletedChats as $report)
                                            <tr>
                                                <td>
                                                    <input class="row-checkbox chat-checkbox" type="checkbox"
                                                        name="selected_ids[]" value="{{ $report->id }}"
                                                        onchange="perbaruiPilihan('chat-checkbox', 'selectAllChats', 'restoreChatsBtn', 'deleteChatsBtn')"
                                                        aria-label="Pilih chat {{ $report->report_code }}">
                                                </td>

                                                <td>
                                                    <div class="report-code">
                                                        <span class="report-icon">
                                                            <i class="bi bi-chat-left-text"></i>
                                                        </span>
                                                        {{ $report->report_code }}
                                                    </div>
                                                </td>

                                                <td class="category">{{ $report->category }}</td>

                                                <td>{{ $report->deleted_messages_count }} pesan</td>

                                                <td class="date-cell">
                                                    {{ $report->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </form>

                    <div class="panel-footer">
                        <span>{{ $deletedChats->count() }} laporan memiliki chat terhapus</span>

                        <span class="footer-secure">
                            <i class="bi bi-shield-lock-fill"></i>
                            Laporan utama tetap tersimpan
                        </span>
                    </div>
                </section>

                <footer class="page-footer">
                    Felaz &copy; {{ date('Y') }} · Ruang Aman Siswa
                </footer>
            </div>
        </main>
    </div>

    <script>
        function perbaruiPilihan(className, selectAllId, restoreId, deleteId) {
            const checks = [...document.querySelectorAll('.' + className)];
            const selected = checks.filter(check => check.checked).length;

            const selectAll = document.getElementById(selectAllId);
            const restoreButton = document.getElementById(restoreId);
            const deleteButton = document.getElementById(deleteId);

            restoreButton.disabled = selected === 0;
            deleteButton.disabled = selected === 0;

            selectAll.checked = checks.length > 0 && selected === checks.length;
            selectAll.indeterminate = selected > 0 && selected < checks.length;
        }

        function pilihSemua(selectAllId, className, restoreId, deleteId) {
            const selectAll = document.getElementById(selectAllId);

            document.querySelectorAll('.' + className).forEach(check => {
                check.checked = selectAll.checked;
            });

            perbaruiPilihan(className, selectAllId, restoreId, deleteId);
        }

        function kirimBulk(formId, action, permanent) {
            const form = document.getElementById(formId);
            const methodInput = form.querySelector('input[name="_method"]');

            if (permanent) {
                if (methodInput) {
                    methodInput.remove();
                }

                const spoof = document.createElement('input');
                spoof.type = 'hidden';
                spoof.name = '_method';
                spoof.value = 'DELETE';

                form.appendChild(spoof);
            } else if (methodInput) {
                methodInput.remove();
            }

            form.action = action;

            form.dataset.confirmMessage = permanent ?
                'Data yang dipilih akan dihapus permanen dan tidak dapat dipulihkan. Lanjutkan?' :
                'Pulihkan seluruh data yang dipilih?';

            form.requestSubmit();
        }

        function validasiBulk(form, defaultMessage) {
            const selected = form.querySelectorAll('input[name="selected_ids[]"]:checked');

            if (selected.length === 0) {
                alert('Pilih minimal satu data terlebih dahulu.');
                return false;
            }

            return confirm(form.dataset.confirmMessage || defaultMessage);
        }

        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const themeLabel = document.getElementById('themeLabel');

        function applyTheme(isDark) {
            document.documentElement.classList.toggle('dark-mode', isDark);

            themeIcon.className = isDark ?
                'bi bi-sun-fill' :
                'bi bi-moon-stars-fill';

            themeLabel.textContent = isDark ?
                'Mode Terang' :
                'Mode Gelap';

            themeToggle.setAttribute(
                'aria-label',
                isDark ? 'Ganti ke tema terang' : 'Ganti ke tema gelap'
            );

            themeToggle.title = isDark ?
                'Ganti ke tema terang' :
                'Ganti ke tema gelap';
        }

        let isDark = document.documentElement.classList.contains('dark-mode');

        applyTheme(isDark);

        themeToggle.addEventListener('click', () => {
            isDark = !document.documentElement.classList.contains('dark-mode');

            applyTheme(isDark);

            try {
                localStorage.setItem('tensafe-theme', isDark ? 'dark' : 'light');
            } catch (e) {}
        });

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('menuToggle');

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('open');

            overlay.classList.toggle('show', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 850) {
                    closeSidebar();
                }
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 850) {
                closeSidebar();
            }
        });

        function bukaPopupLogout() {
            document.getElementById('popupLogout').classList.add('aktif');
        }

        function tutupPopupLogout() {
            document.getElementById('popupLogout').classList.remove('aktif');
        }

        function konfirmasiLogout() {
            document.getElementById('formLogout').submit();
        }

        document.getElementById('popupLogout').addEventListener('click', function(event) {
            if (event.target === this) {
                tutupPopupLogout();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupPopupLogout();
            }
        });

        document.querySelectorAll('.alert[role="alert"]').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity .3s ease';
                alert.style.opacity = '0';

                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
    </script>
</body>

</html>
