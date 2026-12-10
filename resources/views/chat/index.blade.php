<x-app-shell title="Chat Privat — Felaz" description="Ruang komunikasi privat antara pelapor dan petugas MPK."
    :show-header="false">
    @php
        $previousDate = null;
        $previousSender = null;
    @endphp

    <style>
        .ts-chat-page {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            padding: 16px;
            box-sizing: border-box;
            overflow: hidden;
            background: #f8fafc;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .ts-chat-container {
            width: 100%;
            max-width: 900px;
            height: 100%;
            max-height: 820px;
            min-height: 0;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.07);
        }

        .ts-chat-container::before {
            content: "";
            display: block;
            width: 100%;
            height: 4px;
            flex-shrink: 0;
            background: linear-gradient(90deg, #9f1239, #e11d48, #fb7185);
        }

        .ts-chat-header {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 13px;
            flex-shrink: 0;
            padding: 15px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .ts-back-button {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-right: -7px;
            color: #475569;
            text-decoration: none;
            border-radius: 12px;
            transition: background 0.2s;
        }

        .ts-back-button:hover {
            background: #f1f5f9;
        }

        .ts-logo {
            width: 43px;
            height: 43px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .ts-header-info {
            min-width: 0;
            flex: 1;
        }

        .ts-header-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        .ts-header-subtitle {
            margin-top: 3px;
            font-size: 11px;
            color: #64748b;
        }

        .ts-online {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            color: #15803d;
            background: #f0fdf4;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .ts-online-dot {
            width: 6px;
            height: 6px;
            background: #22c55e;
            border-radius: 50%;
        }

        .ts-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .ts-notification-button {
            position: relative;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #ffe4e6;
            border-radius: 11px;
            background: #fff1f2;
            color: #be123c;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .ts-notification-button:hover {
            background: #ffe4e6;
        }

        .ts-notification-button.is-active {
            border-color: #dcfce7;
            background: #f0fdf4;
            color: #15803d;
        }

        .ts-notification-button.is-active::after {
            content: "";
            position: absolute;
            top: 6px;
            right: 6px;
            width: 7px;
            height: 7px;
            border: 1.5px solid #ffffff;
            border-radius: 50%;
            background: #22c55e;
        }

        .ts-notification-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .ts-privacy {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            flex-shrink: 0;
            margin: 13px 16px 4px;
            padding: 11px 12px;
            background: #fff1f2;
            border: 1px solid #ffe4e6;
            border-radius: 15px;
        }

        .ts-privacy-icon {
            flex-shrink: 0;
            color: #be123c;
        }

        .ts-privacy-content {
            flex: 1;
            min-width: 0;
        }

        .ts-privacy-title {
            margin: 0 0 3px;
            color: #9f1239;
            font-size: 12px;
            font-weight: 700;
        }

        .ts-privacy-text {
            margin: 0;
            color: #881337;
            font-size: 11px;
            line-height: 1.5;
        }

        .ts-privacy-close {
            padding: 2px;
            border: none;
            background: transparent;
            color: #9f1239;
            cursor: pointer;
            border-radius: 8px;
        }

        .ts-chat-body {
            flex: 1 1 0;
            min-height: 0;
            padding: 16px 20px;
            overflow-x: hidden;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-y: contain;
            scroll-behavior: smooth;
        }

        .ts-chat-body::-webkit-scrollbar {
            width: 5px;
        }

        .ts-chat-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .ts-date-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 16px 0;
        }

        .ts-date-divider span {
            padding: 6px 12px;
            color: #64748b;
            background: #f1f5f9;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .ts-message {
            display: flex;
            flex-direction: column;
            width: 100%;
            margin-bottom: 14px;
        }

        .ts-message.admin {
            align-items: flex-start;
        }

        .ts-message.mine {
            align-items: flex-end;
        }

        .ts-message-label {
            margin-bottom: 5px;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
        }

        .ts-message-content {
            display: flex;
            width: 100%;
            min-width: 0;
        }

        .ts-message.admin .ts-message-content {
            justify-content: flex-start;
        }

        .ts-message.mine .ts-message-content {
            justify-content: flex-end;
        }

        .ts-bubble {
            display: inline-block;
            width: fit-content;
            max-width: 420px;
            min-width: 0;
            box-sizing: border-box;
            padding: 9px 13px;
            border-radius: 18px;
            font-size: 13px;
            line-height: 1.5;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .ts-bubble span {
            display: inline;
            margin: 0;
            padding: 0;
        }

        .ts-message.admin .ts-bubble {
            color: #334155;
            background: #f1f5f9;
            border-bottom-left-radius: 6px;
        }

        .ts-message.mine .ts-bubble {
            color: #ffffff;
            background: #be123c;
            border-bottom-right-radius: 6px;
        }

        .ts-message-time {
            display: inline-block;
            margin-left: 7px;
            position: relative;
            top: 2px;
            font-size: 9px;
            line-height: 1;
            white-space: nowrap;
            opacity: 0.7;
            vertical-align: baseline;
        }

        .ts-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 180px;
            height: 100%;
            text-align: center;
            color: #64748b;
        }

        .ts-empty-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 13px;
            color: #be123c;
            background: #fff1f2;
            border-radius: 50%;
        }

        .ts-empty-title {
            margin: 0 0 5px;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
        }

        .ts-empty-text {
            max-width: 260px;
            margin: 0;
            font-size: 12px;
            line-height: 1.6;
        }

        .ts-chat-footer {
            position: relative;
            flex-shrink: 0;
            padding: 12px 16px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }

        .ts-chat-form {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            max-width: 100%;
        }

        .ts-message-input {
            flex: 1;
            min-width: 0;
            min-height: 43px;
            max-height: 120px;
            padding: 12px 14px;
            resize: vertical;
            outline: none;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            background: #f8fafc;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
            line-height: 1.5;
            transition: border-color 0.2s;
        }

        .ts-message-input:focus {
            border-color: #f43f5e;
        }

        .ts-message-input::placeholder {
            color: #94a3b8;
        }

        .ts-send-button {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: none;
            border-radius: 14px;
            background: #be123c;
            color: #ffffff;
            cursor: pointer;
            transition: background 0.2s;
        }

        .ts-send-button:hover {
            background: #9f1239;
        }

        .ts-send-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .ts-footer-note {
            margin: 8px 0 0;
            color: #94a3b8;
            font-size: 10px;
            text-align: center;
        }

        .ts-completed {
            padding: 14px;
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-radius: 15px;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
        }

        .ts-exit-popup {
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

        .ts-exit-popup.aktif {
            display: flex;
        }

        .ts-exit-popup-box {
            width: 100%;
            max-width: 370px;
            padding: 28px 24px;
            text-align: center;
            color: #1e293b;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
            animation: tsPopupMasuk .2s ease;
        }

        .ts-exit-popup-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            color: #be123c;
            background: #fff1f2;
            border-radius: 50%;
        }

        .ts-exit-popup-box h3 {
            margin: 0 0 10px;
            font-size: 20px;
            font-weight: 700;
        }

        .ts-exit-popup-box p {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .ts-exit-popup-actions {
            display: flex;
            gap: 10px;
        }

        .ts-exit-popup-actions button {
            flex: 1;
            padding: 12px 10px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .ts-exit-cancel {
            color: #1e293b;
            background: #f1f5f9;
            border-color: #e2e8f0 !important;
        }

        .ts-exit-confirm {
            color: #ffffff;
            background: #bd3948;
        }

        .ts-exit-cancel:hover,
        .ts-exit-confirm:hover {
            transform: translateY(-1px);
            opacity: .9;
        }

        @keyframes tsPopupMasuk {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        body.ts-popup-open {
            overflow: hidden;
        }

        @media (max-width: 640px) {
            .ts-chat-page {
                padding: 12px 10px;
            }

            .ts-chat-container {
                width: 100%;
                height: 100%;
                max-height: none;
                border: 1px solid #e2e8f0;
                border-radius: 24px;
                box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08);
            }
        }

        @media (max-width: 600px) {
            .ts-chat-header {
                gap: 11px;
                padding: 11px 12px;
            }

            .ts-logo {
                width: 40px;
                height: 40px;
            }

            .ts-chat-body {
                padding: 13px 12px;
            }

            .ts-privacy {
                margin: 10px 10px 3px;
                padding: 10px 11px;
            }

            .ts-bubble {
                max-width: 82%;
                font-size: 12px;
            }

            .ts-chat-footer {
                padding: 10px 11px;
            }

            .ts-header-title {
                font-size: 14px;
            }

            .ts-online {
                padding: 5px 8px;
                font-size: 9px;
            }

            .ts-date-divider {
                margin: 13px 0;
            }
        }

        @media (max-height: 600px) {
            .ts-chat-page {
                padding-top: 8px;
                padding-bottom: 8px;
            }

            .ts-chat-header {
                padding-top: 8px;
                padding-bottom: 8px;
            }

            .ts-privacy {
                margin-top: 7px;
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .ts-chat-footer {
                padding-top: 8px;
                padding-bottom: 8px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ts-back-button,
            .ts-message-input,
            .ts-send-button {
                transition: none;
            }
        }
    </style>

    <main class="ts-chat-page">
        <section class="ts-chat-container">

            <header class="ts-chat-header">
                <button type="button" class="ts-back-button" id="openExitPopup" aria-label="Kembali">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>

                <img src="{{ asset('assets/logo-mpk.png') }}" alt="Logo MPK" class="ts-logo">

                <div class="ts-header-info">
                    <h1 class="ts-header-title">Admin MPK</h1>
                    <p class="ts-header-subtitle">
                        Kode laporan: {{ $report->report_code }}
                    </p>
                </div>
                <div class="ts-header-actions">
                    <button type="button" class="ts-notification-button" data-push-toggle="/push/subscribe/reporter"
                        aria-label="Memeriksa status notifikasi" aria-pressed="false" title="Notifikasi">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                            <path d="M10 21h4" />
                        </svg>
                    </button>

                    <div class="ts-online">
                        <span class="ts-online-dot"></span>
                        Online
                    </div>

                </div>
            </header>

            <div class="ts-privacy" id="privacyNotice">
                <div class="ts-privacy-icon">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </div>

                <div class="ts-privacy-content">
                    <p class="ts-privacy-title">Percakapan Privat</p>
                    <p class="ts-privacy-text">
                        Pesan hanya dapat dilihat oleh Anda dan petugas MPK
                        yang menangani laporan ini.
                    </p>
                </div>

                <button type="button" class="ts-privacy-close" id="closePrivacyNotice"
                    aria-label="Tutup pemberitahuan">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round">
                        <path d="m18 6-12 12M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="ts-chat-body" id="chatBody">

                @forelse ($messages as $item)
                    @php
                        $messageDate = \Carbon\Carbon::parse($item->created_at, 'Asia/Jakarta')->setTimezone(
                            'Asia/Jakarta',
                        );
                        $dateKey = $messageDate->format('Y-m-d');
                        $isNewDate = $dateKey !== $previousDate;
                        $showLabel = $isNewDate || $item->sender !== $previousSender;
                    @endphp

                    @if ($isNewDate)
                        <div class="ts-date-divider" data-date-key="{{ $dateKey }}">
                            <span>{{ $messageDate->translatedFormat('d F Y') }}</span>
                        </div>
                    @endif

                    <div class="ts-message {{ $item->sender === 'pelapor' ? 'mine' : 'admin' }}"
                        data-message-id="{{ $item->id }}" data-date-key="{{ $dateKey }}"
                        data-sender="{{ $item->sender }}">

                        @if ($showLabel)
                            <div class="ts-message-label">
                                {{ $item->sender === 'pelapor' ? 'Anda · Anonim' : 'Admin MPK' }}
                            </div>
                        @endif

                        <div class="ts-message-content">
                            <div class="ts-bubble"><span>{{ $item->message }}</span><time
                                    class="ts-message-time">{{ $messageDate->format('H:i') }}</time></div>
                        </div>
                    </div>

                    @php
                        $previousDate = $dateKey;
                        $previousSender = $item->sender;
                    @endphp

                @empty
                    <div class="ts-empty-state" id="emptyState">
                        <div class="ts-empty-icon">
                            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8
                                8.5 8.5 0 0 1-7.6 4.7
                                8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7
                                a8.4 8.4 0 0 1-.9-3.8
                                8.5 8.5 0 0 1 4.7-7.6
                                8.4 8.4 0 0 1 3.8-.9h.5
                                a8.5 8.5 0 0 1 8 8z" />
                            </svg>
                        </div>

                        <h2 class="ts-empty-title">Belum Ada Pesan</h2>
                        <p class="ts-empty-text">
                            Mulai percakapan dengan petugas MPK melalui
                            ruang chat privat ini.
                        </p>
                    </div>
                @endforelse

            </div>

            <footer class="ts-chat-footer">
                @if ($report->status === 'selesai')
                    <div class="ts-completed">
                        <strong>Laporan Telah Selesai</strong>
                        <br>
                        Laporan ini sudah ditandai selesai oleh petugas MPK.
                        Anda tidak dapat mengirim pesan lagi.
                    </div>
                @else
                    <form action="{{ route('chat.send') }}" method="POST" class="ts-chat-form" id="chatForm">
                        @csrf

                        <textarea name="message" id="messageInput" class="ts-message-input" placeholder="Tulis pesan..." rows="1"
                            maxlength="2000" required>{{ old('message') }}</textarea>

                        <button type="submit" class="ts-send-button" id="sendButton" aria-label="Kirim pesan">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m22 2-7 20-4-9-9-4Z" />
                                <path d="M22 2 11 13" />
                            </svg>
                        </button>
                    </form>

                    @error('message')
                        <p style="margin: 8px 0 0; color: #be123c; font-size: 11px;">
                            {{ $message }}
                        </p>
                    @enderror
                @endif
            </footer>

        </section>
    </main>

    <div class="ts-exit-popup" id="exitChatPopup" aria-hidden="true">
        <div class="ts-exit-popup-box" role="dialog" aria-modal="true" aria-labelledby="exitPopupTitle"
            aria-describedby="exitPopupDescription">

            <div class="ts-exit-popup-icon">
                <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 17l5-5-5-5" />
                    <path d="M15 12H3" />
                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                </svg>
            </div>

            <h3 id="exitPopupTitle">Keluar dari ruang chat?</h3>

            <p id="exitPopupDescription">
                Apakah Anda yakin ingin meninggalkan ruang chat ini?
            </p>

            <div class="ts-exit-popup-actions">
                <button type="button" class="ts-exit-cancel" id="cancelExitChat">
                    Batal
                </button>

                <button type="button" class="ts-exit-confirm" id="confirmExitChat">
                    Ya, Keluar
                </button>
            </div>

        </div>
    </div>

    <script>
        const chatBody = document.getElementById('chatBody');
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const messagesEndpoint = @json(route('chat.messages'));
        const accessKeyUrl = @json(route('access-key.index'));
        const reportId = @json($report->id);

        const exitPopup = document.getElementById('exitChatPopup');
        const openExitPopupButton = document.getElementById('openExitPopup');
        const cancelExitChatButton = document.getElementById('cancelExitChat');
        const confirmExitChatButton = document.getElementById('confirmExitChat');

        function openChatExitPopup() {
            exitPopup.classList.add('aktif');
            exitPopup.setAttribute('aria-hidden', 'false');
            document.body.classList.add('ts-popup-open');
            openExitPopupButton.focus();
        }

        function closeChatExitPopup() {
            exitPopup.classList.remove('aktif');
            exitPopup.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('ts-popup-open');
            openExitPopupButton.focus();
        }

        openExitPopupButton.addEventListener('click', openChatExitPopup);

        cancelExitChatButton.addEventListener('click', closeChatExitPopup);

        exitPopup.addEventListener('click', event => {
            if (event.target === exitPopup) {
                closeChatExitPopup();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && exitPopup.classList.contains('aktif')) {
                closeChatExitPopup();
            }
        });

        let lastMessageId = 0;
        let isLeavingChat = false;

        confirmExitChatButton.addEventListener('click', () => {
            isLeavingChat = true;
            window.location.href = accessKeyUrl;
        });

        history.pushState({
            tensafeChat: true
        }, '', window.location.href);

        window.addEventListener('popstate', () => {
            if (isLeavingChat) return;

            history.pushState({
                tensafeChat: true
            }, '', window.location.href);
            openChatExitPopup();
        });

        document.querySelectorAll('[data-message-id]').forEach(item => {
            const id = Number(item.dataset.messageId);

            if (id > lastMessageId) {
                lastMessageId = id;
            }
        });

        function scrollChatToBottom() {
            requestAnimationFrame(() => {
                chatBody.scrollTop = chatBody.scrollHeight;
            });
        }

        scrollChatToBottom();

        const closePrivacyNotice = document.getElementById('closePrivacyNotice');
        const privacyNotice = document.getElementById('privacyNotice');

        const privacyStorageKey = 'felaz_privacy_notice_closed';

        if (sessionStorage.getItem(privacyStorageKey) === 'true') {
            privacyNotice.hidden = true;
        }

        closePrivacyNotice?.addEventListener('click', () => {
            privacyNotice.hidden = true;
            sessionStorage.setItem(privacyStorageKey, 'true');
        });

        function parseDate(value) {
            if (!value) return new Date(NaN);

            let normalized = String(value).trim().replace(' ', 'T');

            if (!/(Z|[+-]\d{2}:\d{2})$/i.test(normalized)) {
                normalized += '+07:00';
            }

            return new Date(normalized);
        }

        function formatDate(date) {
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }).format(date);
        }

        function formatTime(date) {
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(date);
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

        function appendDateDivider(date) {
            const divider = document.createElement('div');
            divider.className = 'ts-date-divider';
            divider.dataset.dateKey = getDateKey(date);

            const label = document.createElement('span');
            label.textContent = formatDate(date);

            divider.appendChild(label);
            chatBody.appendChild(divider);
        }

        function appendMessage(item) {
            const date = parseDate(item.created_at);

            if (isNaN(date.getTime())) {
                return false;
            }

            const dateKey = getDateKey(date);

            const existingMessages = chatBody.querySelectorAll('[data-message-id]');
            const lastMessage = existingMessages[existingMessages.length - 1];

            const lastDateKey = lastMessage?.dataset.dateKey;
            const lastSender = lastMessage?.dataset.sender;

            if (lastDateKey !== dateKey) {
                appendDateDivider(date);
            }

            const mine = item.sender === 'pelapor';

            const row = document.createElement('div');
            row.className = 'ts-message ' + (mine ? 'mine' : 'admin');
            row.dataset.messageId = item.id;
            row.dataset.dateKey = dateKey;
            row.dataset.sender = item.sender;

            const showLabel = !lastMessage ||
                lastSender !== item.sender ||
                lastDateKey !== dateKey;

            if (showLabel) {
                const label = document.createElement('div');
                label.className = 'ts-message-label';
                label.textContent = mine ? 'Anda · Anonim' : 'Admin MPK';
                row.appendChild(label);
            }

            const content = document.createElement('div');
            content.className = 'ts-message-content';

            const bubble = document.createElement('div');
            bubble.className = 'ts-bubble';

            const messageText = document.createElement('span');
            messageText.textContent = item.message;

            const time = document.createElement('time');
            time.className = 'ts-message-time';
            time.textContent = formatTime(date);
            time.dateTime = date.toISOString();

            bubble.append(messageText, time);
            content.appendChild(bubble);
            row.appendChild(content);

            chatBody.appendChild(row);

            return true;
        }

        async function loadMessages() {
            try {
                const response = await fetch(messagesEndpoint, {
                    headers: {
                        Accept: 'application/json'
                    },
                    cache: 'no-store'
                });

                if (!response.ok) return;

                const messages = await response.json();
                let hasNewMessages = false;

                messages.forEach(item => {
                    if (Number(item.id) <= lastMessageId) return;

                    document.getElementById('emptyState')?.remove();

                    if (appendMessage(item)) {
                        lastMessageId = Number(item.id);
                        hasNewMessages = true;
                    }
                });

                if (hasNewMessages) {
                    scrollChatToBottom();
                }
            } catch (error) {
                console.error('Gagal memuat pesan:', error);
            }
        }

        if (chatForm) {
            chatForm.addEventListener('submit', event => {
                if (messageInput.value.trim() === '') {
                    event.preventDefault();
                    messageInput.focus();
                    return;
                }

                sendButton.disabled = true;
                sendButton.setAttribute('aria-label', 'Mengirim pesan');
            });
        }

        if (window.Echo) {
            window.Echo.private(`chat.${reportId}`)
                .listen('.message.sent', () => {
                    loadMessages();
                });
        }

        setInterval(loadMessages, 3000);
    </script>

    @push('scripts')
        <script src="{{ asset('js/push-notifications.js') }}"></script>
    @endpush
</x-app-shell>

