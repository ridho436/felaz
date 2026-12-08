<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-mpk.png') }}">

    <title>Chat Pelapor - Felaz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script>
        try {
            const savedTheme = localStorage.getItem('tensafe-theme') || 'light';
            document.documentElement.dataset.theme = savedTheme;
        } catch (e) {
            document.documentElement.dataset.theme = 'light';
        }

        try {
            if (sessionStorage.getItem('felaz-skip-entry-animation') === '1') {
                document.documentElement.dataset.skipEntryAnimation = 'true';
                sessionStorage.removeItem('felaz-skip-entry-animation');
            }
        } catch (e) {}
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #f5f6fa;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text: #172033;
            --muted: #7b8496;
            --border: #e6e9ef;
            --bubble-other: #f0f2f6;
            --accent: #b91c1c;
            --accent-hover: #991b1b;
            --shadow: 0 8px 30px rgba(15, 23, 42, .05);
            --date-bg: #eef0f5;
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #111318;
            --surface: #191c24;
            --surface-soft: #20232d;
            --text: #f1f5f9;
            --muted: #9ca3b4;
            --border: #2d313d;
            --bubble-other: #292d38;
            --accent: #dc2626;
            --accent-hover: #b91c1c;
            --shadow: 0 8px 30px rgba(0, 0, 0, .15);
            --date-bg: #292d38;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            transition: background .2s, color .2s;
        }

        a {
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideFromLeft {
            from {
                opacity: 0;
                transform: translateX(-22px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideFromRight {
            from {
                opacity: 0;
                transform: translateX(22px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideFromBottom {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(.85);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes softPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, .18);
            }

            50% {
                box-shadow: 0 0 0 5px rgba(34, 197, 94, 0);
            }
        }

        .page {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 22px;
            animation: pageEnter .65s cubic-bezier(.22, 1, .36, 1) both;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            animation: slideFromBottom .65s .08s cubic-bezier(.22, 1, .36, 1) both;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            color: white;
            background: var(--accent);
            border-radius: 14px;
            font-size: 23px;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .brand:hover .brand-icon {
            transform: translateY(-3px) rotate(-4deg);
            box-shadow: 0 7px 16px rgba(185, 28, 28, .2);
        }

        .brand h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 750;
            letter-spacing: -.5px;
        }

        .brand p {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: var(--text);
            background: var(--surface);
            font-size: 13px;
            font-weight: 600;
            transition: .25s ease;
        }

        .back-button:hover {
            border-color: var(--accent);
            color: var(--accent);
            transform: translateX(-3px);
        }

        .chat-layout {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            gap: 18px;
            align-items: stretch;
        }

        .info-panel,
        .chat-panel {
            min-width: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: border-color .25s ease, box-shadow .25s ease;
        }

        .info-panel {
            padding: 22px;
            animation: slideFromLeft .7s .16s cubic-bezier(.22, 1, .36, 1) both;
        }

        .chat-panel {
            display: flex;
            flex-direction: column;
            min-height: 640px;
            animation: slideFromRight .7s .22s cubic-bezier(.22, 1, .36, 1) both;
        }

        .info-panel:hover,
        .chat-panel:hover {
            border-color: color-mix(in srgb, var(--accent) 25%, var(--border));
            box-shadow: 0 12px 35px rgba(15, 23, 42, .07);
        }

        .report-icon {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            margin-bottom: 17px;
            border-radius: 15px;
            background: rgba(185, 28, 28, .10);
            color: var(--accent);
            font-size: 25px;
            transition: transform .3s ease;
        }

        .info-panel:hover .report-icon {
            transform: scale(1.08) rotate(-5deg);
        }

        .info-panel h2 {
            font-size: 17px;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .info-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .info-label {
            display: block;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .info-value {
            padding: 11px;
            margin-bottom: 15px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface-soft);
            font-size: 12px;
            font-weight: 600;
            overflow-wrap: anywhere;
            transition: border-color .2s, transform .2s;
        }

        .info-value:hover {
            border-color: var(--accent);
            transform: translateX(3px);
        }

        .privacy-note {
            display: flex;
            gap: 10px;
            margin-top: 23px;
            padding: 13px;
            border-radius: 11px;
            background: var(--surface-soft);
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            animation: slideFromBottom .7s .5s both;
        }

        .privacy-note i {
            color: #16a34a;
            font-size: 17px;
            flex-shrink: 0;
        }

        .chat-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 17px 20px;
            border-bottom: 1px solid var(--border);
            animation: slideFromBottom .6s .35s both;
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            font-size: 20px;
            animation: scaleIn .5s .5s both;
        }

        .chat-header h2 {
            margin: 0 0 5px;
            font-size: 14px;
            font-weight: 750;
        }

        .chat-header p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .live-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 5px;
            border-radius: 50%;
            background: #22c55e;
            animation: softPulse 2s infinite;
        }

        .chat-header-status {
            margin-left: auto;
            color: var(--muted);
            font-size: 10px;
            white-space: nowrap;
        }

        .chat-box {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: stretch;
            gap: 13px;
            min-height: 400px;
            max-height: 60vh;
            overflow-y: auto;
            padding: 22px 20px;
            scroll-behavior: smooth;
        }

        .chat-box::-webkit-scrollbar {
            width: 5px;
        }

        .chat-box::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 10px;
        }

        .date-separator {
            display: flex;
            justify-content: center;
            width: 100%;
            margin: 5px 0;
        }

        .date-separator span {
            padding: 5px 12px;
            border-radius: 20px;
            background: var(--date-bg);
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
        }

        .empty-state {
            margin: auto;
            padding: 35px 10px;
            text-align: center;
            color: var(--muted);
            animation: pageEnter .6s .45s both;
        }

        .empty-state i {
            display: block;
            margin-bottom: 13px;
            font-size: 38px;
            opacity: .65;
        }

        .message-row {
            display: flex;
            flex-direction: column;
            width: fit-content;
            max-width: 75%;
            min-width: 0;
            gap: 5px;
        }

        .message-row.mine {
            align-self: flex-end;
            align-items: flex-end;
        }

        .message-row.theirs {
            align-self: flex-start;
            align-items: flex-start;
        }

        .message-label {
            padding: 0 3px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
        }

        .bubble {
            display: block;
            width: fit-content;
            max-width: 100%;
            min-width: 0;
            padding: 9px 12px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.55;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
            transition: box-shadow .2s ease;
        }

        .message-row:hover .bubble {
            box-shadow: 0 3px 12px rgba(15, 23, 42, .07);
        }

        .mine .bubble {
            border-bottom-right-radius: 5px;
            background: var(--accent);
            color: #ffffff;
        }

        .theirs .bubble {
            border: 1px solid var(--border);
            border-bottom-left-radius: 5px;
            background: var(--bubble-other);
            color: var(--text);
        }

        .message-time {
            display: inline-block;
            margin-left: 8px;
            font-size: 9px;
            line-height: 1;
            white-space: nowrap;
            vertical-align: -4px;
            opacity: 0.7;
        }

        .mine .message-time {
            color: rgba(255, 255, 255, .85);
        }

        .theirs .message-time {
            color: var(--muted);
        }

        .chat-footer {
            padding: 15px 18px 18px;
            border-top: 1px solid var(--border);
            background: var(--surface);
            animation: slideFromBottom .6s .4s both;
        }

        .chat-form {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface-soft);
            transition: border-color .25s, box-shadow .25s, transform .25s;
        }

        .chat-form:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(185, 28, 28, .08);
            transform: translateY(-2px);
        }

        .chat-form input {
            min-width: 0;
            flex: 1;
            padding: 10px;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--text);
            font-size: 13px;
        }

        .chat-form input::placeholder {
            color: var(--muted);
        }

        .send-button {
            display: grid;
            place-items: center;
            width: 41px;
            height: 41px;
            flex-shrink: 0;
            border: 0;
            border-radius: 11px;
            background: var(--accent);
            color: #fff;
            font-size: 16px;
            transition: background .2s, transform .2s, box-shadow .2s;
        }

        .send-button:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(185, 28, 28, .22);
        }

        .send-button:active {
            transform: scale(.93);
        }

        .send-button:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        .footer-note {
            margin: 9px 2px 0;
            color: var(--muted);
            font-size: 10px;
        }

        .error-message {
            margin-top: 10px;
            color: #ef4444;
            font-size: 12px;
        }

        .ajax-error {
            display: none;
            margin-top: 10px;
            color: #ef4444;
            font-size: 12px;
        }

        :root[data-skip-entry-animation="true"] .page,
        :root[data-skip-entry-animation="true"] .topbar,
        :root[data-skip-entry-animation="true"] .info-panel,
        :root[data-skip-entry-animation="true"] .chat-panel,
        :root[data-skip-entry-animation="true"] .privacy-note,
        :root[data-skip-entry-animation="true"] .chat-header,
        :root[data-skip-entry-animation="true"] .avatar,
        :root[data-skip-entry-animation="true"] .chat-footer,
        :root[data-skip-entry-animation="true"] .empty-state {
            animation: none !important;
        }

        @media (max-width: 760px) {
            .page {
                padding: 17px 12px;
            }

            .topbar {
                margin-bottom: 15px;
            }

            .brand-icon {
                width: 41px;
                height: 41px;
                font-size: 21px;
            }

            .brand h1 {
                font-size: 18px;
            }

            .brand p {
                font-size: 10px;
            }

            .back-button {
                padding: 9px 11px;
                font-size: 11px;
            }

            .chat-layout {
                grid-template-columns: minmax(0, 1fr);
                gap: 13px;
            }

            .info-panel {
                padding: 16px;
                animation: slideFromBottom .65s .15s both;
            }

            .chat-panel {
                min-height: 500px;
                animation: slideFromBottom .65s .25s both;
            }

            .report-icon {
                float: left;
                width: 42px;
                height: 42px;
                margin: 0 12px 10px 0;
                font-size: 21px;
            }

            .info-panel h2 {
                padding-top: 2px;
                font-size: 15px;
            }

            .info-description {
                margin-bottom: 16px;
            }

            .info-value {
                margin-bottom: 10px;
            }

            .privacy-note {
                margin-top: 13px;
            }

            .chat-header {
                padding: 14px;
            }

            .chat-box {
                min-height: 320px;
                max-height: 55vh;
                padding: 17px 12px;
                gap: 12px;
            }

            .message-row {
                max-width: 88%;
            }

            .bubble {
                padding: 9px 11px 7px;
                font-size: 12px;
            }

            .chat-footer {
                padding: 11px;
            }

            .chat-header-status {
                font-size: 9px;
            }
        }

        @media (max-width: 400px) {
            .chat-header-status {
                display: none;
            }

            .message-row {
                max-width: 90%;
            }

            .chat-box {
                padding-right: 10px;
                padding-left: 10px;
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
    <div class="page">
        <header class="topbar">
            <div class="brand">
                <div class="brand-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h1>Felaz</h1>
                    <p>Ruang komunikasi aman</p>
                </div>
            </div>

            <a href="{{ route('staff.chat') }}" class="back-button">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </header>

        <main class="chat-layout">
            <aside class="info-panel">
                <div class="report-icon">
                    <i class="bi bi-chat-square-heart"></i>
                </div>

                <h2>Detail Percakapan</h2>
                <p class="info-description">
                    Gunakan ruang ini untuk berkomunikasi dengan pelapor secara sopan dan aman.
                </p>

                <span class="info-label">Kode laporan</span>
                <div class="info-value">{{ $report->report_code }}</div>

                <span class="info-label">Kategori laporan</span>
                <div class="info-value">{{ $report->category }}</div>

                <div class="privacy-note">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Jaga kerahasiaan laporan dan hindari membagikan informasi pribadi pelapor.</span>
                </div>
            </aside>

            <section class="chat-panel">
                <header class="chat-header">
                    <div class="avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <h2>Pelapor Anonim</h2>
                        <p><span class="live-dot"></span>Ruang komunikasi laporan</p>
                    </div>

                    <div class="chat-header-status">
                        <i class="bi bi-arrow-repeat"></i> Pesan diperbarui otomatis
                    </div>
                </header>

                <div class="chat-box" id="chatBox" aria-live="polite">
                    @php
                        $previousDate = null;
                        $previousSender = null;
                        $monthNames = [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ];
                    @endphp

                    @forelse ($messages as $item)
                        @php
                            $messageDate = \Carbon\Carbon::parse($item->created_at, 'UTC')->setTimezone('Asia/Jakarta');
                            $dateKey = $messageDate->format('Y-m-d');
                            $dateLabel =
                                $messageDate->format('d') .
                                ' ' .
                                $monthNames[(int) $messageDate->format('n')] .
                                ' ' .
                                $messageDate->format('Y');

                            $isNewDate = $dateKey !== $previousDate;
                            $showLabel = $isNewDate || $item->sender !== $previousSender;
                        @endphp

                        @if ($isNewDate)
                            <div class="date-separator" data-date="{{ $dateKey }}">
                                <span>{{ $dateLabel }}</span>
                            </div>
                        @endif

                        <div class="message-row {{ $item->sender === 'petugas' ? 'mine' : 'theirs' }}"
                            data-message-id="{{ $item->id }}" data-sender="{{ $item->sender }}"
                            data-date="{{ $dateKey }}">

                            @if ($showLabel)
                                <div class="message-label">
                                    {{ $item->sender === 'petugas' ? 'Anda · Petugas MPK' : 'Pelapor · Anonim' }}
                                </div>
                            @endif

                            <div class="bubble">{{ $item->message }}<span
                                    class="message-time">{{ $messageDate->format('H.i') }}</span></div>
                        </div>

                        @php
                            $previousDate = $dateKey;
                            $previousSender = $item->sender;
                        @endphp
                    @empty
                        <div id="emptyState" class="empty-state">
                            <i class="bi bi-chat-square-text"></i>
                            <strong>Mulai percakapan</strong>
                            <div class="small mt-2">Belum ada pesan. Kirim balasan pertama kepada pelapor.</div>
                        </div>
                    @endforelse
                </div>

                <footer class="chat-footer">
                    <form action="{{ route('staff.chat.send', $report->id) }}" method="POST" class="chat-form"
                        id="chatForm">
                        @csrf

                        <input type="text" name="message" id="messageInput"
                            placeholder="Tulis pesan untuk pelapor..." maxlength="2000" autocomplete="off" required>

                        <button type="submit" class="send-button" id="sendButton" aria-label="Kirim pesan">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>

                    @error('message')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <div class="ajax-error" id="ajaxError"></div>

                    <p class="footer-note">
                        <i class="bi bi-lock-fill"></i>
                        Gunakan bahasa yang sopan dan tetap jaga privasi.
                    </p>
                </footer>
            </section>
        </main>
    </div>

    <script>
        const chatBox = document.getElementById('chatBox');
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const ajaxError = document.getElementById('ajaxError');
        const reportId = @json($report->id);

        let lastMessageId = 0;
        let lastDisplayedDate = null;
        let lastDisplayedSender = null;
        let firstLoad = true;
        let isSending = false;

        const existingMessages = chatBox.querySelectorAll('[data-message-id]');

        existingMessages.forEach(item => {
            lastMessageId = Math.max(lastMessageId, Number(item.dataset.messageId));
        });

        if (existingMessages.length > 0) {
            const lastMessage = existingMessages[existingMessages.length - 1];
            lastDisplayedDate = lastMessage.dataset.date;
            lastDisplayedSender = lastMessage.dataset.sender;
        }

        function parseMessageDate(value) {
            let dateString = String(value);

            if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}/.test(dateString)) {
                dateString = dateString.replace(' ', 'T');
            }

            if (!/(Z|[+-]\d{2}:\d{2})$/i.test(dateString)) {
                dateString += '+07:00';
            }

            return new Date(dateString);
        }

        function getDateKey(date) {
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Jakarta',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).formatToParts(date);

            const values = {};

            parts.forEach(part => {
                values[part.type] = part.value;
            });

            return `${values.year}-${values.month}-${values.day}`;
        }

        function getDateLabel(date) {
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }).format(date);
        }

        function getTimeLabel(date) {
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23'
            }).format(date) + ' WIB';
        }

        function addDateSeparator(date, dateKey) {
            if (lastDisplayedDate === dateKey) return;

            const separator = document.createElement('div');
            separator.className = 'date-separator';
            separator.dataset.date = dateKey;

            const label = document.createElement('span');
            label.textContent = getDateLabel(date);

            separator.appendChild(label);
            chatBox.appendChild(separator);

            lastDisplayedDate = dateKey;
        }

        function scrollToBottom(force = false) {
            chatBox.scrollTo({
                top: chatBox.scrollHeight,
                behavior: firstLoad || force ? 'instant' : 'smooth'
            });
        }

        chatBox.scrollTop = chatBox.scrollHeight;

        async function loadMessages(forceScroll = false) {
            try {
                const wasAtBottom =
                    chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 80;

                const response = await fetch(
                    @json(route('staff.chat.messages', $report->id)), {
                        headers: {
                            'Accept': 'application/json'
                        },
                        cache: 'no-store'
                    }
                );

                if (!response.ok) return;

                const messages = await response.json();
                let added = false;

                messages.forEach(item => {
                    if (Number(item.id) <= lastMessageId) return;

                    const date = parseMessageDate(item.created_at);

                    if (Number.isNaN(date.getTime())) return;

                    document.getElementById('emptyState')?.remove();

                    const mine = item.sender === 'petugas';
                    const dateKey = getDateKey(date);
                    const isNewDate = dateKey !== lastDisplayedDate;
                    const showLabel = isNewDate || item.sender !== lastDisplayedSender;

                    addDateSeparator(date, dateKey);

                    const row = document.createElement('div');
                    row.className = 'message-row ' + (mine ? 'mine' : 'theirs');
                    row.dataset.messageId = item.id;
                    row.dataset.sender = item.sender;
                    row.dataset.date = dateKey;

                    if (showLabel) {
                        const label = document.createElement('div');
                        label.className = 'message-label';
                        label.textContent = mine ? 'Anda · Petugas MPK' : 'Pelapor · Anonim';
                        row.appendChild(label);
                    }

                    const bubble = document.createElement('div');
                    bubble.className = 'bubble';

                    bubble.appendChild(document.createTextNode(item.message));

                    const time = document.createElement('span');
                    time.className = 'message-time';
                    time.textContent = getTimeLabel(date);

                    bubble.appendChild(time);
                    row.appendChild(bubble);
                    chatBox.appendChild(row);

                    lastMessageId = Number(item.id);
                    lastDisplayedDate = dateKey;
                    lastDisplayedSender = item.sender;
                    added = true;
                });

                if (added || firstLoad) {
                    if (forceScroll || wasAtBottom || firstLoad) {
                        scrollToBottom(forceScroll);
                    }

                    firstLoad = false;
                }
            } catch (error) {
                console.error('Gagal memuat pesan:', error);
            }
        }

        chatForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            if (isSending) return;

            const message = messageInput.value.trim();

            if (!message) return;

            isSending = true;
            sendButton.disabled = true;
            ajaxError.style.display = 'none';
            ajaxError.textContent = '';

            try {
                const formData = new FormData(chatForm);

                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    let errorMessage = 'Pesan gagal dikirim. Silakan coba lagi.';

                    try {
                        const data = await response.json();

                        if (data.message) {
                            errorMessage = data.message;
                        }

                        if (data.errors?.message?.[0]) {
                            errorMessage = data.errors.message[0];
                        }
                    } catch (e) {}

                    ajaxError.textContent = errorMessage;
                    ajaxError.style.display = 'block';
                    return;
                }

                messageInput.value = '';

                await loadMessages(true);

                messageInput.focus();

            } catch (error) {
                console.error('Gagal mengirim pesan:', error);

                ajaxError.textContent = 'Terjadi kesalahan koneksi. Silakan coba lagi.';
                ajaxError.style.display = 'block';

            } finally {
                isSending = false;
                sendButton.disabled = false;
            }
        });

        window.addEventListener('storage', event => {
            if (event.key === 'tensafe-theme') {
                document.documentElement.dataset.theme = event.newValue || 'light';
            }
        });

        window.addEventListener('pageshow', () => {
            try {
                document.documentElement.dataset.theme =
                    localStorage.getItem('tensafe-theme') || 'light';
            } catch (e) {}
        });

        if (window.Echo) {
            window.Echo.private(`chat.${reportId}`)
                .listen('.message.sent', () => {
                    loadMessages();
                });
        }

        loadMessages(true);

        setInterval(() => {
            if (!isSending) {
                loadMessages();
            }
        }, 3000);
    </script>
</body>

</html>
