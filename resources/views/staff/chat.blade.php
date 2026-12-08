<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-mpk.png') }}">

    <title>Chat Pelapor | Felaz</title>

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
            --success: #247c4c;
            --success-bg: #e6f7ec;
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
            --heading-muted: #b8a9ac;
            --red: #f07883;
            --red-hover: #ff929b;
            --red-light: #382528;
            --shadow: 0 5px 22px rgba(0, 0, 0, .12);
            --table-head: #252326;
            --success: #7ed6a0;
            --success-bg: #23382c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            transition: background .2s ease, color .2s ease;
        }

        a,
        button {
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
            transition: background .2s ease, border-color .2s ease, transform .25s ease;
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
            padding: 0;
            color: var(--muted);
            background: transparent;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout-btn:hover {
            background: var(--surface-hover);
            color: var(--red);
            transform: translateY(-2px);
        }

        .main {
            min-height: 100vh;
            margin-left: 250px;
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

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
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
            box-shadow: 0 0 0 4px var(--success-bg);
            animation: pulse 2s infinite;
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
            transform: translateY(-2px);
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
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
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

        .eyebrow i {
            font-size: 15px;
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
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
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

        .report-filter {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding: 14px 18px;
            background: transparent;
            border-bottom: 1px solid var(--border);
        }

        .filter-search {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .filter-search i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 14px;
        }

        .filter-search input,
        .report-filter select {
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--text);
            font-size: 12px;
            font-weight: 500;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .filter-search input {
            width: 100%;
            padding: 0 14px 0 40px;
        }

        .filter-search input::placeholder {
            color: var(--muted);
        }

        .filter-search input:focus,
        .report-filter select:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(190, 45, 45, .08);
        }

        .report-filter select {
            min-width: 125px;
            padding: 0 30px 0 12px;
            cursor: pointer;
        }

        .report-filter select option {
            background: var(--surface);
            color: var(--text);
        }

        .filter-reset {
            width: 42px;
            height: 42px;
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--muted);
            text-decoration: none;
            transition: all .2s ease;
        }

        .filter-reset:hover {
            color: var(--red);
            border-color: var(--red);
            transform: rotate(-25deg);
        }

        .report-pagination {
            display: flex;
            justify-content: flex-end;
            padding: 16px 22px;
            border-top: 1px solid var(--border);
        }

        .report-pagination .pagination {
            display: flex;
            gap: 5px;
            margin: 0;
            padding-left: 0;
            list-style: none;
        }

        .report-pagination .page-link {
            position: relative;
            display: block;
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 8px !important;
            background: var(--surface);
            color: var(--text);
            font-size: 12px;
            box-shadow: none;
            transition: .2s ease;
        }

        .report-pagination .page-item.active .page-link {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .report-pagination .page-link:hover {
            background: var(--surface-soft);
            color: var(--red);
        }

        .report-pagination .page-item.disabled .page-link {
            color: var(--muted);
            background: var(--surface-soft);
            pointer-events: none;
        }

        .report-list {
            display: grid;
        }

        .report-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px 23px;
            border-bottom: 1px solid var(--border);
            transition: background .2s ease;
        }

        .report-item:last-child {
            border-bottom: 0;
        }

        .report-item:hover {
            background: var(--surface-soft);
        }

        .report-icon {
            display: grid;
            flex-shrink: 0;
            place-items: center;
            width: 45px;
            height: 45px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 20px;
            transition: transform .25s ease;
        }

        .report-item:hover .report-icon {
            transform: scale(1.08);
        }

        .report-info {
            min-width: 0;
            flex: 1;
        }

        .report-code {
            overflow-wrap: anywhere;
            color: var(--text);
            font-size: 13px;
            font-weight: 750;
        }

        .report-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 13px;
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .report-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 750;
        }

        .status.baru {
            color: #a96716;
            background: #fff3dd;
        }

        .status.ditinjau {
            color: #326db4;
            background: #eaf3ff;
        }

        .status.ditindaklanjuti {
            color: #7851ad;
            background: #f1eaff;
        }

        .status.selesai {
            color: #247c4c;
            background: #e6f7ec;
        }

        :root.dark-mode .status.baru {
            color: #efbd72;
            background: #382f22;
        }

        :root.dark-mode .status.ditinjau {
            color: #8cbaff;
            background: #252f40;
        }

        :root.dark-mode .status.ditindaklanjuti {
            color: #c3a0ff;
            background: #322840;
        }

        :root.dark-mode .status.selesai {
            color: #7ed6a0;
            background: #23382c;
        }

        .chat-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .chat-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .chat-button:hover {
            color: white;
            background: var(--red);
            border-color: var(--red);
            transform: translateY(-2px);
        }

        .chat-delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            padding: 0;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            cursor: pointer;
            transition: .2s ease;
        }

        .chat-delete-btn:hover {
            color: white;
            background: var(--red);
            border-color: var(--red);
            transform: translateY(-2px);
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

        .empty-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 18px;
            padding: 10px 17px;
            border: 1px solid var(--red);
            border-radius: 9px;
            background: var(--red);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s ease;
        }

        .empty-reset:hover {
            background: #a92121;
            border-color: #a92121;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(190, 45, 45, .18);
        }

        .panel-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 22px;
            color: var(--muted);
            background: var(--surface-soft);
            border-top: 1px solid var(--border);
            font-size: 11px;
        }

        .footer-secure {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .footer-secure i {
            color: var(--success);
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
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(20, 15, 16, .55);
            backdrop-filter: blur(5px);
            visibility: hidden;
            opacity: 0;
            pointer-events: none;
            transition: opacity .22s ease, visibility .22s ease;
        }

        .popup-overlay.aktif {
            visibility: visible;
            opacity: 1;
            pointer-events: auto;
        }

        .popup-box {
            width: 100%;
            max-width: 380px;
            padding: 28px;
            text-align: center;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
            transform: translateY(12px) scale(.96);
            opacity: 0;
            transition: transform .25s ease, opacity .25s ease;
        }

        .popup-overlay.aktif .popup-box {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .popup-icon {
            display: grid;
            place-items: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 17px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 16px;
            font-size: 24px;
        }

        .popup-box h3 {
            margin-bottom: 9px;
            color: var(--text);
            font-size: 17px;
        }

        .popup-box p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .popup-box p strong {
            color: var(--text);
        }

        .popup-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-batal,
        .btn-konfirmasi {
            flex: 1;
            padding: 11px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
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

        .btn-batal:hover,
        .btn-konfirmasi:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .unread-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 24px;
            padding: 0 7px;
            color: #fff;
            background: #16a34a;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 0 0 4px var(--success-bg);
            }

            50% {
                box-shadow: 0 0 0 7px transparent;
            }
        }

        .topbar {
            animation: fadeInDown .45s ease both;
        }

        .page-heading {
            animation: fadeInUp .5s ease both;
        }

        .panel {
            animation: fadeInUp .6s ease both;
        }

        .report-filter {
            animation: fadeIn .65s ease both;
        }

        .panel-heading {
            animation: fadeInDown .5s ease both;
        }

        .report-item {
            animation: fadeInUp .4s ease both;
        }

        .report-item:nth-child(1) {
            animation-delay: .05s;
        }

        .report-item:nth-child(2) {
            animation-delay: .1s;
        }

        .report-item:nth-child(3) {
            animation-delay: .15s;
        }

        .report-item:nth-child(4) {
            animation-delay: .2s;
        }

        .report-item:nth-child(5) {
            animation-delay: .25s;
        }

        .report-item:nth-child(n+6) {
            animation-delay: .3s;
        }

        .empty {
            animation: fadeInUp .5s ease both;
        }

        .panel-footer {
            animation: fadeIn .7s ease both;
        }

        .page-footer {
            animation: fadeIn .8s ease both;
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
                animation: fadeIn .2s ease both;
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

            .content {
                padding: 26px 22px;
            }
        }

        @media (max-width: 768px) {
            .report-filter {
                flex-wrap: wrap;
                padding: 14px;
            }

            .filter-search {
                flex-basis: 100%;
            }

            .report-filter select {
                flex: 1;
                min-width: 0;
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

            .page-heading {
                flex-direction: column;
                gap: 12px;
                margin-bottom: 22px;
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

            .report-item {
                align-items: flex-start;
                flex-wrap: wrap;
                padding: 17px 15px;
            }

            .report-info {
                flex-basis: calc(100% - 65px);
            }

            .chat-actions {
                width: 100%;
                margin-top: 2px;
            }

            .chat-button {
                flex: 1;
            }

            .panel-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 16px;
            }
        }

        @media (max-width: 576px) {
            .report-pagination {
                justify-content: center;
                padding: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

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

            <a href="{{ route('staff.chat') }}" class="nav-link active">
                <i class="bi bi-chat-left-text"></i>
                <span>Chat Pelapor</span>
            </a>

            <a href="{{ route('staff.trash') }}" class="nav-link">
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

    <main class="main">

        <header class="topbar">

            <div class="topbar-left">

                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <div class="breadcrumb">
                    Panel Petugas <span>/</span>
                    <strong>Chat Pelapor</strong>
                </div>

            </div>

            <div class="topbar-right">

                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti tema" title="Ganti tema">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                    <span id="themeLabel">Mode Gelap</span>
                </button>

                <span class="online-dot"></span>
                <span>Sistem aktif</span>

            </div>

        </header>

        <div class="content">

            @if (session('success'))
                <div class="alert d-flex align-items-center gap-2 rounded-3 border-0 mb-4" role="alert"
                    style="background:var(--red-light); color:var(--text);">
                    <i class="bi bi-check-circle-fill" style="color:var(--red);"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert d-flex align-items-center gap-2 rounded-3 border-0 mb-4" role="alert"
                    style="background:var(--red-light); color:var(--text);">
                    <i class="bi bi-exclamation-circle-fill" style="color:var(--red);"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <section class="page-heading">

                <div>
                    <div class="eyebrow">
                        <i class="bi bi-chat-dots"></i>
                        Komunikasi Aman
                    </div>

                    <h1>Chat Pelapor</h1>

                    <p>
                        Pilih laporan untuk membuka percakapan pribadi
                        dengan pelapor secara aman.
                    </p>
                </div>

            </section>

            <section class="panel">

                <div class="panel-heading">

                    <div>
                        <h2 class="panel-title">Daftar Percakapan</h2>

                        <p class="panel-subtitle">
                            Pilih percakapan untuk melihat dan membalas pesan.
                        </p>
                    </div>

                    <div class="count-chip">
                        <i class="bi bi-chat-square-text"></i>
                        {{ $totalChat }} percakapan
                    </div>

                </div>

                <form method="GET" action="{{ route('staff.chat') }}" class="report-filter">

                    <div class="filter-search">
                        <i class="bi bi-search"></i>

                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari laporan..."
                            oninput="clearTimeout(window.filterTimer); window.filterTimer = setTimeout(() => this.form.submit(), 500)">
                    </div>

                    <select name="sort" onchange="this.form.submit()">
                        <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>
                            Terbaru
                        </option>

                        <option value="terlama" {{ $sort === 'terlama' ? 'selected' : '' }}>
                            Terlama
                        </option>

                        <option value="kode_az" {{ $sort === 'kode_az' ? 'selected' : '' }}>
                            Kode A–Z
                        </option>

                        <option value="kode_za" {{ $sort === 'kode_za' ? 'selected' : '' }}>
                            Kode Z–A
                        </option>
                    </select>

                    <select name="per_page" onchange="this.form.submit()">
                        <option value="10" {{ $perPage === 10 ? 'selected' : '' }}>
                            10 Data
                        </option>

                        <option value="25" {{ $perPage === 25 ? 'selected' : '' }}>
                            25 Data
                        </option>

                        <option value="50" {{ $perPage === 50 ? 'selected' : '' }}>
                            50 Data
                        </option>
                    </select>

                    <a href="{{ route('staff.chat') }}" class="filter-reset" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>

                </form>

                @if ($reports->isEmpty())

                    <div class="empty">

                        <div class="empty-icon">
                            <i class="bi {{ $totalChat === 0 ? 'bi-chat-square-dots' : 'bi-search' }}"></i>
                        </div>

                        @if ($totalChat === 0)
                            <h3>Belum ada percakapan</h3>

                            <p>
                                Percakapan akan muncul setelah pelapor mengirim
                                pesan untuk laporannya.
                            </p>
                        @else
                            <h3>Percakapan tidak ditemukan</h3>

                            <p>
                                Tidak ada percakapan yang sesuai dengan pencarian kamu.
                            </p>

                            <a href="{{ route('staff.chat') }}" class="empty-reset">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset Pencarian
                            </a>
                        @endif

                    </div>
                @else
                    <div class="report-list">

                        @foreach ($reports as $report)
                            <article class="report-item">

                                <div class="report-icon">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>

                                <div class="report-info">

                                    <div class="report-code">
                                        {{ $report->report_code }}
                                    </div>

                                    <div class="report-meta">

                                        <span>
                                            <i class="bi bi-folder2"></i>
                                            {{ $report->category }}
                                        </span>

                                        <span>
                                            <i class="bi bi-calendar3"></i>
                                            {{ $report->created_at }}
                                        </span>

                                        @if ($report->unread_count > 0)
                                            <span class="unread-badge"
                                                title="{{ $report->unread_count }} pesan belum dibaca">
                                                {{ $report->unread_count }}
                                            </span>
                                        @endif

                                    </div>

                                </div>

                                <div class="chat-actions">

                                    <a href="{{ route('staff.chat.conversation', $report->id) }}"
                                        class="chat-button">
                                        <i class="bi bi-chat-dots"></i>
                                        Buka Chat
                                    </a>

                                    <form action="{{ route('staff.chat.destroy', $report->id) }}" method="POST"
                                        class="form-hapus" data-code="{{ $report->report_code }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="chat-delete-btn" title="Hapus riwayat chat"
                                            onclick="bukaPopupHapus(this)">
                                            <i class="bi bi-trash3"></i>
                                        </button>

                                    </form>

                                </div>

                            </article>
                        @endforeach

                    </div>

                @endif

                <div class="panel-footer">

                    <span>
                        Menampilkan
                        {{ $reports->firstItem() ?? 0 }}–{{ $reports->lastItem() ?? 0 }}
                        dari {{ $reports->total() }} percakapan
                    </span>

                    <span class="footer-secure">
                        <i class="bi bi-shield-lock-fill"></i>
                        Informasi laporan bersifat rahasia
                    </span>

                </div>

                @if ($reports->hasPages())
                    <div class="report-pagination">
                        {{ $reports->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </section>

            <footer class="page-footer">
                Felaz &copy; {{ date('Y') }} · Ruang Aman Siswa
            </footer>

        </div>

    </main>

    <div id="popupLogout" class="popup-overlay" aria-hidden="true">

        <div class="popup-box" role="dialog" aria-modal="true" aria-labelledby="popupLogoutTitle">

            <div class="popup-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>

            <h3 id="popupLogoutTitle">Keluar dari Felaz?</h3>

            <p>
                Apakah Anda yakin ingin keluar dari dashboard petugas?
            </p>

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

    <div id="popupHapus" class="popup-overlay" aria-hidden="true">

        <div class="popup-box" role="dialog" aria-modal="true" aria-labelledby="popupTitle">

            <div class="popup-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <h3 id="popupTitle">Hapus Riwayat Chat?</h3>

            <p>
                Apakah kamu yakin ingin menghapus riwayat chat laporan
                <strong id="hapusKode"></strong>?

                Laporan tetap tersimpan di Daftar Laporan.
            </p>

            <div class="popup-actions">

                <button type="button" class="btn-batal" onclick="tutupPopupHapus()">
                    Batal
                </button>

                <button type="button" class="btn-konfirmasi" onclick="konfirmasiHapus()">
                    Ya, Hapus
                </button>

            </div>

        </div>

    </div>

    <script>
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
        const menuToggle = document.getElementById('menuToggle');

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            menuToggle.setAttribute('aria-expanded', 'false');
        }

        menuToggle.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('open');

            overlay.classList.toggle('show', isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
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

        window.addEventListener('storage', event => {
            if (event.key === 'tensafe-theme') {
                isDark = event.newValue === 'dark';
                applyTheme(isDark);
            }
        });

        const popupLogout = document.getElementById('popupLogout');

        function bukaPopupLogout() {
            popupLogout.classList.add('aktif');
            popupLogout.setAttribute('aria-hidden', 'false');
        }

        function tutupPopupLogout() {
            popupLogout.classList.remove('aktif');
            popupLogout.setAttribute('aria-hidden', 'true');
        }

        function konfirmasiLogout() {
            document.getElementById('formLogout').submit();
        }

        popupLogout.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupPopupLogout();
            }
        });

        let formHapusAktif = null;

        const popupHapus = document.getElementById('popupHapus');

        function bukaPopupHapus(button) {
            formHapusAktif = button.closest('.form-hapus');

            if (!formHapusAktif) return;

            document.getElementById('hapusKode').textContent =
                formHapusAktif.dataset.code;

            popupHapus.classList.add('aktif');
            popupHapus.setAttribute('aria-hidden', 'false');
        }

        function tutupPopupHapus() {
            popupHapus.classList.remove('aktif');
            popupHapus.setAttribute('aria-hidden', 'true');
            formHapusAktif = null;
        }

        function konfirmasiHapus() {
            if (formHapusAktif) {
                formHapusAktif.submit();
            }
        }

        popupHapus.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupPopupHapus();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                if (popupLogout.classList.contains('aktif')) {
                    tutupPopupLogout();
                }

                if (popupHapus.classList.contains('aktif')) {
                    tutupPopupHapus();
                }
            }
        });
    </script>

</body>

</html>

