<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-mpk.png') }}">

    <title>Dashboard Petugas | Felaz</title>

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
            transition: transform .3s ease;
        }

        .brand:hover img {
            transform: rotate(-5deg) scale(1.06);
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
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .nav-link i {
            font-size: 18px;
            transition: transform .2s ease;
        }

        .nav-link:hover {
            color: var(--red);
            background: var(--surface-soft);
            transform: translateX(3px);
        }

        .nav-link:hover i {
            transform: scale(1.1);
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
            transition: border-color .2s ease, transform .2s ease;
        }

        .safety-note:hover {
            border-color: var(--red);
            transform: translateY(-2px);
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
            transition: transform .2s ease;
        }

        .profile:hover .avatar {
            transform: scale(1.06);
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
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--muted);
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
            animation: pageEnter .65s cubic-bezier(.2, .7, .2, 1) both;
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
            animation: topbarEnter .55s ease both;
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
            animation: onlinePulse 2s ease-in-out infinite;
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
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .theme-toggle:hover {
            color: var(--red);
            background: var(--surface-soft);
            border-color: var(--red);
            transform: translateY(-2px);
        }

        .theme-toggle:active {
            transform: scale(.96);
        }

        .notification-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 13px;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: all .2s ease;
        }

        .notification-toggle:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            transform: translateY(-2px);
        }

        .notification-toggle:active {
            transform: scale(.96);
        }

        .notification-toggle i {
            font-size: 16px;
        }

        .notification-toggle.is-active {
            color: #15803d;
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .notification-toggle.is-active:hover {
            background: #dcfce7;
            border-color: #86efac;
        }

        .notification-toggle:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .notification-toggle {
                gap: 6px;
                padding: 9px;
            }

            .notification-toggle span {
                display: none;
            }
        }

        .theme-toggle i {
            color: var(--red);
            font-size: 16px;
            transition: transform .3s ease;
        }

        .theme-toggle:hover i {
            transform: rotate(18deg);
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
            animation: contentEnter .65s .08s ease both;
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

        .date-chip {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 14px;
            color: var(--heading-muted);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: var(--shadow);
            font-size: 12px;
            white-space: nowrap;
            transition: border-color .2s ease, transform .2s ease;
        }

        .date-chip:hover {
            border-color: var(--red);
            transform: translateY(-2px);
        }

        .date-chip i {
            color: var(--red);
            font-size: 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card {
            min-width: 0;
            padding: 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            opacity: 0;
            animation: cardEnter .65s cubic-bezier(.2, .7, .2, 1) forwards;
            transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
        }

        .stat-card:nth-child(1) {
            animation-delay: .12s;
        }

        .stat-card:nth-child(2) {
            animation-delay: .2s;
        }

        .stat-card:nth-child(3) {
            animation-delay: .28s;
        }

        .stat-card:nth-child(4) {
            animation-delay: .36s;
        }

        .stat-card:nth-child(5) {
            animation-delay: .44s;
        }

        .stat-card:hover {
            border-color: var(--red);
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(25, 35, 50, .08);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .stat-label {
            color: var(--heading-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .stat-icon {
            display: grid;
            flex-shrink: 0;
            place-items: center;
            width: 40px;
            height: 40px;
            color: var(--red);
            background: var(--red-light);
            border-radius: 11px;
            font-size: 19px;
            transition: transform .3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: rotate(-7deg) scale(1.08);
        }

        .stat-number {
            margin-top: 21px;
            color: var(--text);
            font-size: 32px;
            font-weight: 750;
            letter-spacing: -1px;
            font-variant-numeric: tabular-nums;
        }

        .stat-foot {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .stat-card:nth-child(2) .stat-icon {
            color: #8956d8;
            background: #f2eaff;
        }

        .stat-card:nth-child(3) .stat-icon {
            color: #ad6d21;
            background: #fff5e5;
        }

        .stat-card:nth-child(4) .stat-icon {
            color: #457bc1;
            background: #edf4ff;
        }

        .stat-card:nth-child(5) .stat-icon {
            color: #258454;
            background: #eaf8ef;
        }

        :root.dark-mode .stat-card:nth-child(2) .stat-icon {
            color: #b995f5;
            background: #352943;
        }

        :root.dark-mode .stat-card:nth-child(3) .stat-icon {
            color: #efbd72;
            background: #382f22;
        }

        :root.dark-mode .stat-card:nth-child(4) .stat-icon {
            color: #8cbaff;
            background: #252f40;
        }

        :root.dark-mode .stat-card:nth-child(5) .stat-icon {
            color: #7ed6a0;
            background: #23382c;
        }

        .panel {
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            animation: panelEnter .7s .35s ease both;
            transition: border-color .25s ease, box-shadow .25s ease;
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
            transition: color .2s ease;
        }

        .filter-search:focus-within i {
            color: var(--red);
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
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--muted);
            transition: all .2s ease;
        }

        .filter-reset:hover {
            color: var(--red);
            border-color: var(--red);
            transform: rotate(-15deg);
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
            opacity: 0;
            animation: rowEnter .45s ease forwards;
            transition: background .2s ease;
        }

        tbody tr:nth-child(1) {
            animation-delay: .05s;
        }

        tbody tr:nth-child(2) {
            animation-delay: .1s;
        }

        tbody tr:nth-child(3) {
            animation-delay: .15s;
        }

        tbody tr:nth-child(4) {
            animation-delay: .2s;
        }

        tbody tr:nth-child(5) {
            animation-delay: .25s;
        }

        tbody tr:nth-child(6) {
            animation-delay: .3s;
        }

        tbody tr:nth-child(7) {
            animation-delay: .35s;
        }

        tbody tr:nth-child(8) {
            animation-delay: .4s;
        }

        tbody tr:nth-child(9) {
            animation-delay: .45s;
        }

        tbody tr:nth-child(10) {
            animation-delay: .5s;
        }

        tbody tr:hover {
            background: var(--table-hover);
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
            transition: transform .2s ease;
        }

        tbody tr:hover .report-icon {
            transform: scale(1.08);
        }

        .category {
            color: var(--text);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 750;
        }

        .status::before {
            width: 6px;
            height: 6px;
            background: currentColor;
            border-radius: 50%;
            content: "";
        }

        .status.baru {
            color: #a96716;
            background: #fff3dd;
        }

        .status.ditinjau {
            color: #326db4;
            background: #eaf3ff;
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

        :root.dark-mode .status.selesai {
            color: #7ed6a0;
            background: #23382c;
        }

        .date-cell {
            color: var(--muted);
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 11px;
            color: var(--red);
            background: var(--red-light);
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .action-btn:hover {
            color: white;
            background: var(--red);
            border-color: var(--red);
            transform: translateY(-2px);
        }

        .action-btn:active {
            transform: scale(.96);
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-buttons form {
            margin: 0;
        }

        .delete-btn {
            justify-content: center;
            width: 34px;
            height: 34px;
            padding: 0;
        }

        .empty {
            padding: 65px 20px;
            text-align: center;
            animation: contentEnter .5s ease both;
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
            animation: emptyFloat 3s ease-in-out infinite;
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

        .report-pagination {
            display: flex;
            justify-content: flex-end;
            padding: 16px 22px;
            border-top: 1px solid var(--border);
        }

        .report-pagination .pagination {
            margin: 0;
            gap: 5px;
        }

        .report-pagination .page-link {
            border: 1px solid var(--border);
            border-radius: 8px !important;
            background: var(--surface);
            color: var(--text);
            font-size: 12px;
            box-shadow: none;
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .report-pagination .page-item.active .page-link {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .report-pagination .page-link:hover {
            background: var(--surface);
            color: var(--red);
            transform: translateY(-2px);
        }

        .page-footer {
            padding: 25px 0 8px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
            animation: contentEnter .7s .5s ease both;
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
            transition: all .2s ease;
        }

        .menu-toggle:hover {
            color: var(--red);
            border-color: var(--red);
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
            animation: overlayEnter .2s ease both;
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
            animation: popupMasuk .25s cubic-bezier(.2, .7, .2, 1);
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

        .btn-batal:hover,
        .btn-konfirmasi:hover {
            transform: translateY(-2px);
            opacity: .9;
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

        @keyframes topbarEnter {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes contentEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes panelEnter {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rowEnter {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes onlinePulse {

            0%,
            100% {
                box-shadow: 0 0 0 4px rgba(61, 187, 125, .13);
            }

            50% {
                box-shadow: 0 0 0 7px rgba(61, 187, 125, .04);
            }
        }

        @keyframes emptyFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes overlayEnter {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes popupMasuk {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        #popupDetail .modal-dialog {
            max-width: 720px;
        }

        #popupDetail .modal-content {
            border: 1px solid var(--border) !important;
            border-radius: 20px !important;
            overflow: hidden;
        }

        #popupDetail .modal-header {
            padding: 24px 28px;
            border-color: var(--border) !important;
        }

        #popupDetail .modal-title {
            font-size: 20px;
            letter-spacing: -.4px;
        }

        #popupDetail .modal-header small {
            display: block;
            margin-top: 5px;
            font-size: 12px;
        }

        #popupDetail .modal-body {
            padding: 26px 28px !important;
        }

        #popupDetail .form-label {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 8px;
        }

        #popupDetail .modal-body .p-3 {
            min-height: 48px;
            border: 1px solid var(--border);
            border-radius: 12px !important;
            font-size: 13px;
            font-weight: 500;
        }

        #popupDetail #detailCode {
            color: var(--red);
            font-weight: 700;
            letter-spacing: .3px;
        }

        #popupDetail #detailDescription {
            min-height: 120px;
            padding: 18px !important;
            line-height: 1.9 !important;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        #popupDetail .form-select {
            min-height: 50px;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background-color: var(--surface);
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            box-shadow: none;
            cursor: pointer;
            transition: all .2s ease;
        }

        #popupDetail .form-select:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(190, 45, 45, .10);
        }

        #popupDetail .form-select option {
            background: var(--surface);
            color: var(--text);
        }

        #popupDetail .modal-body form {
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        #popupDetail form button {
            min-height: 50px;
            border: none;
            border-radius: 12px !important;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .2px;
            transition: all .2s ease;
        }

        #popupDetail form button:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        #popupDetail form button:disabled {
            cursor: not-allowed;
            opacity: .5;
        }

        #popupDetail .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 28px;
        }

        #popupDetail .detail-header-icon {
            display: grid;
            flex-shrink: 0;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: var(--red-light);
            color: var(--red);
            font-size: 21px;
        }

        #popupDetail .detail-close {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface-soft);
            color: var(--text);
            transition: .2s ease;
        }

        #popupDetail .detail-close:hover {
            background: var(--red-light);
            color: var(--red);
            transform: rotate(90deg);
        }

        #popupDetail .modal-body .form-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        #popupDetail .modal-body .row.g-3.mb-3>div>.p-3 {
            background: var(--surface-soft) !important;
            border: 1px solid var(--border);
            border-radius: 13px !important;
            transition: border-color .2s ease;
        }

        #popupDetail .modal-body .row.g-3.mb-3>div>.p-3:hover {
            border-color: var(--red);
        }

        #popupDetail .access-section {
            margin-bottom: 22px;
            padding: 18px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        #popupDetail .access-section .access-value {
            min-height: 45px;
            padding: 12px 14px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
        }

        #popupDetail .access-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
        }

        #popupDetail .access-status::before {
            width: 7px;
            height: 7px;
            background: currentColor;
            border-radius: 50%;
            content: "";
        }

        #popupDetail .access-status.aktif {
            color: #247c4c;
            background: #e6f7ec;
        }

        #popupDetail .access-status.kedaluwarsa {
            color: #a96716;
            background: #fff3dd;
        }

        #popupDetail .access-status.ditutup {
            color: #bd3948;
            background: #fff0ef;
        }

        :root.dark-mode #popupDetail .access-status.aktif {
            color: #7ed6a0;
            background: #23382c;
        }

        :root.dark-mode #popupDetail .access-status.kedaluwarsa {
            color: #efbd72;
            background: #382f22;
        }

        :root.dark-mode #popupDetail .access-status.ditutup {
            color: #f07883;
            background: #382528;
        }

        #popupDetail .access-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 15px;
        }

        #popupDetail .access-actions form {
            flex: 1;
            min-width: 150px;
            padding: 0;
            border: 0;
        }

        #popupDetail .access-actions button {
            width: 100%;
            min-height: 43px;
            padding: 10px 13px;
            border: 0;
            border-radius: 10px !important;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            box-shadow: none;
        }

        #popupDetail .access-actions .btn-extend {
            background: #258454;
        }

        #popupDetail .access-actions .btn-revoke {
            background: var(--red);
        }

        #popupDetail .access-actions button:hover:not(:disabled) {
            filter: brightness(.93);
        }

        #popupDetail .access-note {
            margin-top: 12px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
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

            .stats {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-number {
                font-size: 28px;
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
                animation: overlayEnter .2s ease both;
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
                gap: 16px;
                margin-bottom: 22px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .date-chip {
                padding: 9px 11px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
                margin-bottom: 23px;
            }

            .stat-card {
                padding: 15px;
                border-radius: 12px;
            }

            .stat-label {
                font-size: 11px;
            }

            .stat-icon {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            .stat-number {
                margin-top: 16px;
                font-size: 27px;
            }

            .stat-foot {
                font-size: 10px;
            }

            .panel-heading {
                padding: 18px 16px;
            }

            .panel-title {
                font-size: 14px;
            }

            .count-chip {
                padding: 7px 8px;
                font-size: 10px;
            }

            th,
            td {
                padding: 14px 15px;
            }

            .panel-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 16px;
            }

            .report-pagination {
                justify-content: center;
                padding: 14px;
            }
        }

        @media (max-width: 576px) {
            #popupDetail .modal-dialog {
                margin: 12px;
            }

            #popupDetail .modal-header,
            #popupDetail .modal-body {
                padding: 20px !important;
            }

            #popupDetail .access-section {
                padding: 14px;
            }

            #popupDetail .access-actions {
                flex-direction: column;
            }

            #popupDetail .access-actions form {
                width: 100%;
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
                <a href="{{ route('staff.dashboard') }}" class="nav-link active">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="#daftar-laporan" class="nav-link">
                    <i class="bi bi-inbox"></i>
                    <span>Daftar Laporan</span>
                </a>

                <a href="{{ route('staff.chat') }}" class="nav-link">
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

        <div class="modal fade" id="popupDetail" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow"
                    style="background:var(--surface); color:var(--text);">

                    <div class="modal-header detail-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="detail-header-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div>
                                <h5 class="modal-title fw-bold">Detail Laporan</h5>
                                <small>Informasi dan penanganan laporan</small>
                            </div>
                        </div>

                        <button type="button" class="detail-close" data-bs-dismiss="modal" aria-label="Tutup">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kode Laporan</label>
                                <div class="p-3 rounded-3" style="background:var(--surface-soft)" id="detailCode"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kategori</label>
                                <div class="p-3 rounded-3" style="background:var(--surface-soft)" id="detailCategory">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Waktu Laporan</label>
                                <div class="p-3 rounded-3" style="background:var(--surface-soft)" id="detailDate"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Deskripsi</label>
                                <div class="p-3 rounded-3"
                                    style="background:var(--surface-soft); white-space:pre-wrap; line-height:1.7"
                                    id="detailDescription"></div>
                            </div>
                        </div>

                        <section class="access-section">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-shield-lock-fill" style="color:var(--red); font-size:18px;"></i>
                                <strong style="font-size:13px;">Pengaturan Akses Chat</strong>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Status Akses</label>
                                    <div class="access-value d-flex align-items-center" id="detailAccessStatus">
                                        -
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Masa Berlaku</label>
                                    <div class="access-value d-flex align-items-center" id="detailAccessExpiry">
                                        -
                                    </div>
                                </div>
                            </div>

                            <div class="access-actions">
                                <form id="formExtendAccess" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <button type="button" class="btn-extend" id="btnExtendAccess"
                                        onclick="bukaPopupPerpanjangAkses()">
                                        <i class="bi bi-arrow-clockwise me-1"></i>
                                        Perpanjang 7 Hari
                                    </button>
                                </form>

                                <form id="formRevokeAccess" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <button type="button" class="btn-revoke" id="btnRevokeAccess"
                                        onclick="bukaPopupTutupAkses()">
                                        <i class="bi bi-lock me-1"></i>
                                        Tutup Akses
                                    </button>
                                </form>
                            </div>

                            <p class="access-note" id="detailAccessNote">
                                Masa berlaku Access Key adalah 7 hari. Riwayat percakapan tetap tersimpan.
                            </p>
                        </section>

                        <form id="formUpdateStatus" method="POST">
                            @csrf
                            @method('PUT')

                            <label class="form-label fw-semibold">Status Laporan</label>

                            <select name="status" id="detailStatus" class="form-select mb-3" required>
                                <option value="" disabled selected>Pilih status</option>
                                <option value="baru">Baru</option>
                                <option value="ditinjau">Ditinjau</option>
                                <option value="selesai">Selesai</option>
                            </select>

                            <button type="submit" class="btn w-100 text-white fw-semibold py-2"
                                style="background:var(--red); border-radius:10px;">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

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

        <div id="popupHapus" class="popup-overlay">
            <div class="popup-box">
                <div class="popup-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h3>Hapus Laporan?</h3>
                <p>
                    Apakah Anda yakin ingin menghapus laporan
                    <strong id="hapusKode"></strong>?
                    Tindakan ini tidak dapat dibatalkan.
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

        <div class="modal fade" id="popupPerpanjangAkses" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow"
                    style="background:var(--surface); color:var(--text);">

                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-calendar-plus text-success" style="font-size:48px;"></i>
                        </div>

                        <h5 class="fw-bold mb-2">Perpanjang Masa Akses?</h5>

                        <p class="mb-4" style="color:var(--muted);">
                            Apakah Anda yakin ingin memperpanjang masa akses chat laporan ini selama 7 hari?
                        </p>

                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="button" class="btn btn-success rounded-3 px-4"
                                onclick="konfirmasiPerpanjangAkses()">
                                Ya, Perpanjang
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div id="popupTutupAkses" class="popup-overlay">
            <div class="popup-box">
                <div class="popup-icon">
                    <i class="bi bi-lock-fill"></i>
                </div>

                <h3>Tutup Akses Chat?</h3>
                <p>
                    Pelapor tidak akan dapat membuka ruang chat menggunakan Access Key ini.
                    Riwayat percakapan tetap tersimpan.
                </p>

                <div class="popup-actions">
                    <button type="button" class="btn-batal" onclick="tutupPopupTutupAkses()">
                        Batal
                    </button>

                    <button type="button" class="btn-konfirmasi" onclick="konfirmasiTutupAkses()">
                        Ya, Tutup Akses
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
                        <strong>Dashboard</strong>
                    </div>
                </div>

                <div class="topbar-right">
                    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti tema"
                        title="Ganti tema">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                        <span id="themeLabel">Mode Gelap</span>
                    </button>

                    <button type="button" class="notification-toggle" data-push-toggle="/push/subscribe/admin"
                        aria-label="Memeriksa status notifikasi" aria-pressed="false" title="Notifikasi">
                        <i class="bi bi-bell"></i>
                        <span>Memeriksa Notifikasi</span>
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
                            <i class="bi bi-stars"></i>
                            Pusat Pengelolaan Laporan
                        </div>

                        <h1>Dashboard Petugas</h1>

                        <p>
                            Pantau laporan yang masuk dan dukung tindak lanjut
                            yang tepat.
                        </p>
                    </div>

                    <div class="date-chip">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ now()->translatedFormat('d M Y') }}</span>
                    </div>
                </section>

                <section class="stats">
                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Total Laporan</span>
                            <span class="stat-icon">
                                <i class="bi bi-inboxes"></i>
                            </span>
                        </div>
                        <div class="stat-number" data-count="{{ $total }}">{{ $total }}</div>
                        <div class="stat-foot">Seluruh laporan tersimpan</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Chat Pelapor</span>
                            <span class="stat-icon">
                                <i class="bi bi-chat-dots"></i>
                            </span>
                        </div>
                        <div class="stat-number" data-count="{{ $totalChat }}">{{ $totalChat }}</div>
                        <div class="stat-foot">Laporan dengan percakapan aktif</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Laporan Baru</span>
                            <span class="stat-icon">
                                <i class="bi bi-bell"></i>
                            </span>
                        </div>
                        <div class="stat-number" data-count="{{ $baru }}">{{ $baru }}</div>
                        <div class="stat-foot">Menunggu peninjauan</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Sedang Ditinjau</span>
                            <span class="stat-icon">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                        <div class="stat-number" data-count="{{ $ditinjau }}">{{ $ditinjau }}</div>
                        <div class="stat-foot">Dalam proses peninjauan</div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Laporan Selesai</span>
                            <span class="stat-icon">
                                <i class="bi bi-check2-circle"></i>
                            </span>
                        </div>
                        <div class="stat-number" data-count="{{ $selesai }}">{{ $selesai }}</div>
                        <div class="stat-foot">Sudah selesai ditangani</div>
                    </article>
                </section>

                <section class="panel" id="daftar-laporan">
                    <div class="panel-heading">
                        <div>
                            <h2 class="panel-title">Laporan Terbaru</h2>
                            <p class="panel-subtitle">
                                Daftar laporan yang tersimpan dalam sistem Felaz.
                            </p>
                        </div>

                        <div class="count-chip">
                            <i class="bi bi-file-earmark-text"></i>
                            {{ $total }} laporan
                        </div>
                    </div>

                    <form method="GET" action="{{ route('staff.dashboard') }}" class="report-filter">
                        <div class="filter-search">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" value="{{ $search }}"
                                placeholder="Cari laporan..."
                                oninput="clearTimeout(window.filterTimer); window.filterTimer = setTimeout(() => this.form.submit(), 500)">
                        </div>

                        <select name="status" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="baru" {{ $status === 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="ditinjau" {{ $status === 'ditinjau' ? 'selected' : '' }}>Ditinjau</option>
                            <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>

                        <select name="sort" onchange="this.form.submit()">
                            <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ $sort === 'terlama' ? 'selected' : '' }}>Terlama</option>
                            <option value="kode_az" {{ $sort === 'kode_az' ? 'selected' : '' }}>Kode A–Z</option>
                            <option value="kode_za" {{ $sort === 'kode_za' ? 'selected' : '' }}>Kode Z–A</option>
                        </select>

                        <select name="per_page" onchange="this.form.submit()">
                            <option value="10" {{ $perPage === 10 ? 'selected' : '' }}>10 Data</option>
                            <option value="25" {{ $perPage === 25 ? 'selected' : '' }}>25 Data</option>
                            <option value="50" {{ $perPage === 50 ? 'selected' : '' }}>50 Data</option>
                        </select>

                        <a href="{{ route('staff.dashboard') }}" class="filter-reset" title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </form>

                    @if ($reports->isEmpty())
                        <div class="empty">
                            <div class="empty-icon">
                                <i class="bi {{ $total === 0 ? 'bi-inbox' : 'bi-search' }}"></i>
                            </div>

                            @if ($total === 0)
                                <h3>Belum ada laporan</h3>
                                <p>Laporan yang masuk akan ditampilkan di bagian ini.</p>
                            @else
                                <h3>Laporan tidak ditemukan</h3>
                                <p>Tidak ada laporan yang sesuai dengan pencarian atau filter Anda.</p>

                                <a href="{{ route('staff.dashboard') }}" class="empty-reset">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset Pencarian
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Kode Laporan</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Waktu Laporan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($reports as $report)
                                        <tr>
                                            <td>
                                                <div class="report-code">
                                                    <span class="report-icon">
                                                        <i class="bi bi-file-earmark-text"></i>
                                                    </span>

                                                    {{ $report->report_code }}
                                                </div>
                                            </td>

                                            <td class="category">
                                                {{ $report->category }}
                                            </td>

                                            <td>
                                                <span class="status {{ $report->status }}">
                                                    {{ ucfirst($report->status) }}
                                                </span>
                                            </td>

                                            <td class="date-cell">
                                                {{ $report->created_at }}
                                            </td>

                                            <td>
                                                <div class="action-buttons">
                                                    <button type="button" class="action-btn"
                                                        onclick="bukaDetail(this)" data-id="{{ $report->id }}"
                                                        data-code="{{ $report->report_code }}"
                                                        data-category="{{ $report->category }}"
                                                        data-description="{{ $report->description }}"
                                                        data-date="{{ $report->created_at }}"
                                                        data-status="{{ $report->status }}"
                                                        data-expires="{{ $report->access_expires_at ? \Illuminate\Support\Carbon::parse($report->access_expires_at)->format('d M Y, H:i') : '-' }}"
                                                        data-revoked="{{ $report->access_revoked_at ? '1' : '0' }}"
                                                        data-expired="{{ !$report->access_expires_at || now()->greaterThanOrEqualTo($report->access_expires_at) ? '1' : '0' }}">
                                                        <i class="bi bi-eye"></i>
                                                        Detail
                                                    </button>

                                                    <form action="{{ route('staff.reports.destroy', $report->id) }}"
                                                        method="POST" class="form-hapus"
                                                        data-code="{{ $report->report_code }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="button" class="action-btn delete-btn"
                                                            title="Hapus laporan" onclick="bukaPopupHapus(this)">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="panel-footer">
                        <span>
                            Menampilkan
                            {{ $reports->firstItem() ?? 0 }}–{{ $reports->lastItem() ?? 0 }}
                            dari {{ $reports->total() }} laporan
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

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

        function animateCounter(element) {
            const target = Number(element.dataset.count);

            if (!Number.isFinite(target)) {
                return;
            }

            const duration = 1100;
            const startTime = performance.now();

            function updateCounter(currentTime) {
                const progress = Math.min((currentTime - startTime) / duration, 1);
                const easedProgress = 1 - Math.pow(1 - progress, 4);
                const currentValue = Math.round(target * easedProgress);

                element.textContent = currentValue.toLocaleString('id-ID');

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target.toLocaleString('id-ID');
                }
            }

            element.textContent = '0';
            requestAnimationFrame(updateCounter);
        }

        document.querySelectorAll('.stat-number[data-count]').forEach((element, index) => {
            setTimeout(() => {
                animateCounter(element);
            }, 350 + index * 100);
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

        let formHapusAktif = null;

        function bukaPopupHapus(button) {
            formHapusAktif = button.closest('.form-hapus');

            document.getElementById('hapusKode').textContent =
                formHapusAktif.dataset.code;

            document.getElementById('popupHapus').classList.add('aktif');
        }

        function tutupPopupHapus() {
            document.getElementById('popupHapus').classList.remove('aktif');
            formHapusAktif = null;
        }

        function konfirmasiHapus() {
            if (formHapusAktif) {
                formHapusAktif.submit();
            }
        }

        document.getElementById('popupHapus').addEventListener('click', function(event) {
            if (event.target === this) {
                tutupPopupHapus();
            }
        });

        document.getElementById('popupLogout').addEventListener('click', function(event) {
            if (event.target === this) {
                tutupPopupLogout();
            }
        });

        const popupTutupAkses = document.getElementById('popupTutupAkses');

        function bukaPopupTutupAkses() {
            popupTutupAkses.classList.add('aktif');
        }

        function tutupPopupTutupAkses() {
            popupTutupAkses.classList.remove('aktif');
        }

        function konfirmasiTutupAkses() {
            document.getElementById('formRevokeAccess').submit();
        }

        function bukaPopupPerpanjangAkses() {
            const modal = new bootstrap.Modal(
                document.getElementById('popupPerpanjangAkses')
            );

            modal.show();
        }

        function konfirmasiPerpanjangAkses() {
            document.getElementById('formExtendAccess').submit();
        }

        popupTutupAkses.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupPopupTutupAkses();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupPopupLogout();
                tutupPopupHapus();
                tutupPopupTutupAkses();
            }
        });

        const updateUrl = @json(route('staff.reports.update', ['report' => '__REPORT__']));
        const extendUrl = @json(route('staff.reports.access.extend', ['report' => '__REPORT__']));
        const revokeUrl = @json(route('staff.reports.access.revoke', ['report' => '__REPORT__']));

        const modalDetail = new bootstrap.Modal(
            document.getElementById('popupDetail')
        );

        function bukaDetail(button) {
            const data = button.dataset;

            document.getElementById('detailCode').textContent = data.code;
            document.getElementById('detailCategory').textContent = data.category;
            document.getElementById('detailDate').textContent = data.date;
            document.getElementById('detailDescription').textContent = data.description;

            const statusSelect = document.getElementById('detailStatus');

            statusSelect.value = data.status;

            document.getElementById('formUpdateStatus').action =
                updateUrl.replace('__REPORT__', encodeURIComponent(data.id));

            document.getElementById('formExtendAccess').action =
                extendUrl.replace('__REPORT__', encodeURIComponent(data.id));

            document.getElementById('formRevokeAccess').action =
                revokeUrl.replace('__REPORT__', encodeURIComponent(data.id));

            const accessStatus = document.getElementById('detailAccessStatus');
            const accessExpiry = document.getElementById('detailAccessExpiry');
            const accessNote = document.getElementById('detailAccessNote');
            const extendButton = document.getElementById('btnExtendAccess');
            const revokeButton = document.getElementById('btnRevokeAccess');

            const isRevoked = data.revoked === '1';
            const isExpired = data.expired === '1';
            const isFinished = data.status === 'selesai';

            accessStatus.className = 'access-value d-flex align-items-center';

            if (isRevoked) {
                accessStatus.innerHTML = '<span class="access-status ditutup">Akses Ditutup</span>';
                accessNote.textContent = 'Akses chat telah ditutup oleh petugas. Riwayat percakapan tetap tersimpan.';
            } else if (isExpired) {
                accessStatus.innerHTML = '<span class="access-status kedaluwarsa">Kedaluwarsa</span>';
                accessNote.textContent =
                    'Masa berlaku Access Key telah berakhir. Petugas dapat memperpanjang akses selama 7 hari jika laporan belum selesai.';
            } else {
                accessStatus.innerHTML = '<span class="access-status aktif">Aktif</span>';
                accessNote.textContent = 'Access Key masih dapat digunakan oleh pelapor sampai tanggal kedaluwarsa.';
            }

            accessExpiry.textContent = data.expires || '-';

            extendButton.disabled = isFinished;
            extendButton.title = isFinished ?
                'Laporan sudah selesai' :
                'Perpanjang akses selama 7 hari';

            extendButton.innerHTML = isFinished ?
                '<i class="bi bi-check-circle me-1"></i> Laporan Selesai' :
                '<i class="bi bi-arrow-clockwise me-1"></i> Perpanjang 7 Hari';

            revokeButton.disabled = isRevoked;
            revokeButton.innerHTML = isRevoked ?
                '<i class="bi bi-lock-fill me-1"></i> Akses Sudah Ditutup' :
                '<i class="bi bi-lock me-1"></i> Tutup Akses';

            modalDetail.show();
        }

        document.querySelectorAll('.alert[role="alert"]').forEach(alert => {
            setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }, 5000);
        });
    </script>

    <script src="{{ asset('js/push-notifications.js') }}"></script>
</body>

</html>
