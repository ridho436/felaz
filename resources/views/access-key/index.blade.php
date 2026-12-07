<x-app-shell title="Masuk ke Chat — Felaz" description="Masukkan Access Key untuk membuka ruang chat privat Felaz.">

    <style>
        :root {
            --felaz-red: #a92335;
            --felaz-red-dark: #841b2b;
            --felaz-red-soft: #fff1f2;
            --felaz-text: #20242b;
            --felaz-muted: #737b87;
            --felaz-border: #e5e7eb;
        }

        .ts-access-page,
        .ts-access-page * {
            box-sizing: border-box;
        }

        .ts-access-page {
            width: 100%;
            max-width: 500px;
            min-height: 100svh;
            margin: 0 auto;
            padding: 20px 16px 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--felaz-text);
            font-family: Arial, sans-serif;
        }

        .ts-access-card {
            overflow: hidden;
            flex-shrink: 0;
            background: #fff;
            border: 1px solid var(--felaz-border);
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
        }

        .ts-access-topline {
            height: 4px;
            background: linear-gradient(90deg, var(--felaz-red-dark), var(--felaz-red), #e98b96);
        }

        .ts-access-content {
            padding: 28px 34px 24px;
        }

        .ts-access-header {
            text-align: center;
        }

        .ts-access-logo {
            display: block;
            width: 58px;
            height: 58px;
            margin: 0 auto;
            padding: 4px;
            object-fit: contain;
            border: 1px solid var(--felaz-border);
            border-radius: 15px;
            background: #fff;
        }

        .ts-access-title {
            margin: 11px 0 0;
            font-size: 29px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .ts-access-title span:first-child {
            color: var(--felaz-red);
        }

        .ts-access-title span:last-child {
            color: var(--felaz-text);
        }

        .ts-access-description {
            max-width: 320px;
            margin: 6px auto 0;
            color: var(--felaz-muted);
            font-size: 13px;
            line-height: 20px;
        }

        .ts-access-description strong {
            color: var(--felaz-red);
            font-weight: 700;
        }

        .ts-access-divider {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid var(--felaz-border);
        }

        .ts-access-intro {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ts-access-key-icon {
            display: grid;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            place-items: center;
            color: var(--felaz-red);
            background: var(--felaz-red-soft);
            border-radius: 12px;
        }

        .ts-access-key-icon svg {
            width: 19px;
            height: 19px;
        }

        .ts-access-intro h2 {
            margin: 0;
            color: var(--felaz-text);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .ts-access-intro p {
            margin: 4px 0 0;
            color: var(--felaz-muted);
            font-size: 13px;
            line-height: 19px;
        }

        .ts-access-alert,
        .ts-access-status {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 14px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12px;
            line-height: 19px;
        }

        .ts-access-alert {
            color: #a92335;
            background: #fff1f2;
            border: 1px solid #fecdd3;
        }

        .ts-access-status {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .ts-access-alert svg,
        .ts-access-status svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .ts-access-alert p {
            margin: 0;
        }

        .ts-access-alert ul {
            margin: 5px 0 0;
            padding-left: 17px;
        }

        .ts-access-form {
            margin-top: 19px;
        }

        .ts-access-label {
            display: block;
            margin-bottom: 7px;
            color: var(--felaz-text);
            font-size: 13px;
            font-weight: 700;
        }

        .ts-access-input-wrap {
            display: flex;
            align-items: center;
            min-height: 48px;
            border: 1px solid var(--felaz-border);
            border-radius: 10px;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .ts-access-input-wrap:focus-within {
            border-color: var(--felaz-red);
            box-shadow: 0 0 0 3px rgba(169, 35, 53, 0.09);
        }

        .ts-access-lock {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-left: 13px;
            color: #9ca3af;
        }

        .ts-access-input {
            width: 100%;
            min-width: 0;
            padding: 12px 10px;
            border: 0;
            outline: none;
            color: var(--felaz-text);
            background: transparent;
            font-family: monospace;
            font-size: 14px;
            letter-spacing: 1.3px;
        }

        .ts-access-input::placeholder {
            color: #a0a6b0;
            font-family: Arial, sans-serif;
            letter-spacing: normal;
        }

        .ts-access-input:focus::placeholder {
            color: transparent;
        }

        .ts-access-toggle {
            display: grid;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            place-items: center;
            margin-right: 6px;
            border: 0;
            border-radius: 8px;
            color: #7b8491;
            background: transparent;
            cursor: pointer;
        }

        .ts-access-toggle:hover {
            color: var(--felaz-red);
            background: var(--felaz-red-soft);
        }

        .ts-access-toggle:focus-visible {
            outline: 2px solid var(--felaz-red);
            outline-offset: 2px;
        }

        .ts-access-toggle svg {
            width: 17px;
            height: 17px;
        }

        .ts-access-saved {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 9px;
            padding: 8px 10px;
            border: 1px solid #f3d5d9;
            border-radius: 9px;
            background: #fff8f8;
            font-size: 11px;
        }

        .ts-access-saved-label {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--felaz-red);
            font-weight: 600;
        }

        .ts-access-saved-label svg {
            width: 14px;
            height: 14px;
        }

        .ts-access-forget {
            padding: 0;
            border: 0;
            color: var(--felaz-muted);
            background: transparent;
            font-size: 11px;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
        }

        .ts-access-forget:hover {
            color: var(--felaz-red);
        }

        .ts-access-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 46px;
            margin-top: 17px;
            padding: 11px 16px;
            border: 1px solid var(--felaz-red);
            border-radius: 10px;
            color: #fff;
            background: var(--felaz-red);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }

        .ts-access-submit:hover {
            transform: translateY(-1px);
            background: var(--felaz-red-dark);
            box-shadow: 0 5px 12px rgba(169, 35, 53, 0.16);
        }

        .ts-access-submit:active {
            transform: translateY(0);
        }

        .ts-access-security {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
            padding: 11px 12px;
            border: 1px solid var(--felaz-border);
            border-radius: 10px;
            background: #f9fafb;
        }

        .ts-access-security svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin: 0;
            color: var(--felaz-red);
        }

        .ts-access-security p {
            margin: 0;
            color: var(--felaz-muted);
            font-size: 11px;
            line-height: 18px;
        }

        .ts-access-security strong {
            color: var(--felaz-text);
            font-weight: 700;
        }

        .ts-access-bottom {
            margin-top: 19px;
            padding-top: 16px;
            border-top: 1px solid var(--felaz-border);
            text-align: center;
        }

        .ts-access-bottom p {
            margin: 0;
            color: var(--felaz-muted);
            font-size: 12px;
        }

        .ts-access-create {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 43px;
            margin-top: 9px;
            padding: 10px 14px;
            border: 1px solid #e7b8bf;
            border-radius: 10px;
            color: var(--felaz-red);
            background: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
        }

        .ts-access-create:hover {
            border-color: var(--felaz-red);
            background: var(--felaz-red-soft);
        }

        .ts-access-footer {
            margin: 12px 0 0;
            color: #9ca3af;
            font-size: 10px;
            line-height: 16px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .ts-access-page {
                min-height: 100svh;
                padding: 10px 12px;
            }

            .ts-access-card {
                border-radius: 17px;
            }

            .ts-access-content {
                padding: 25px 20px 23px;
            }

            .ts-access-logo {
                width: 49px;
                height: 49px;
                border-radius: 12px;
            }

            .ts-access-title {
                margin-top: 9px;
                font-size: 25px;
            }

            .ts-access-description {
                margin-top: 4px;
                font-size: 11px;
                line-height: 17px;
            }

            .ts-access-divider {
                margin-top: 18px;
                padding-top: 17px;
            }

            .ts-access-intro {
                gap: 10px;
            }

            .ts-access-key-icon {
                width: 37px;
                height: 37px;
                border-radius: 10px;
            }

            .ts-access-key-icon svg {
                width: 17px;
                height: 17px;
            }

            .ts-access-intro h2 {
                font-size: 14px;
            }

            .ts-access-intro p {
                margin-top: 3px;
                font-size: 11px;
                line-height: 16px;
            }

            .ts-access-form {
                margin-top: 18px;
            }

            .ts-access-label {
                margin-bottom: 6px;
                font-size: 12px;
            }

            .ts-access-input-wrap {
                min-height: 43px;
            }

            .ts-access-input {
                padding: 10px 8px;
                font-size: 13px;
            }

            .ts-access-lock {
                width: 15px;
                height: 15px;
                margin-left: 11px;
            }

            .ts-access-toggle {
                width: 32px;
                height: 32px;
            }

            .ts-access-toggle svg {
                width: 16px;
                height: 16px;
            }

            .ts-access-submit {
                min-height: 42px;
                margin-top: 15px;
                padding: 10px 14px;
                font-size: 12px;
            }

            .ts-access-saved {
                gap: 6px;
                padding: 7px 9px;
                font-size: 10px;
            }

            .ts-access-security {
                gap: 9px;
                margin-top: 15px;
                padding: 11px 12px;
            }

            .ts-access-security svg {
                width: 15px;
                height: 15px;
            }

            .ts-access-security p {
                font-size: 10px;
                line-height: 16px;
            }

            .ts-access-bottom {
                margin-top: 18px;
                padding-top: 15px;
            }

            .ts-access-bottom p {
                font-size: 11px;
            }

            .ts-access-create {
                min-height: 38px;
                margin-top: 7px;
                padding: 8px 10px;
                font-size: 11px;
            }

            .ts-access-footer {
                margin-top: 8px;
                font-size: 9px;
            }
        }

        @media (max-height: 700px) and (max-width: 480px) {
            .ts-access-page {
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .ts-access-content {
                padding-top: 13px;
                padding-bottom: 12px;
            }

            .ts-access-divider {
                margin-top: 11px;
                padding-top: 10px;
            }

            .ts-access-form {
                margin-top: 11px;
            }

            .ts-access-security {
                margin-top: 9px;
            }

            .ts-access-bottom {
                margin-top: 11px;
                padding-top: 10px;
            }

            .ts-access-footer {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ts-access-input-wrap,
            .ts-access-toggle,
            .ts-access-submit,
            .ts-access-create {
                transition: none;
            }
        }
    </style>

    <div class="ts-access-page">
        <section class="ts-access-card">
            <div class="ts-access-topline"></div>

            <div class="ts-access-content">
                <header class="ts-access-header">
                    <img src="{{ asset('assets/logo-mpk.png') }}" alt="Logo MPK" class="ts-access-logo">

                    <h1 class="ts-access-title">
                        <span>Fe</span><span>laz</span>
                    </h1>

                    <p class="ts-access-description">
                        <strong>Safe Place Tenizen</strong>
                        <br>
                        Ruang aman untuk menyampaikan laporan secara
                        <strong>anonim</strong> melalui MPK.
                    </p>
                </header>

                <div class="ts-access-divider">
                    <div class="ts-access-intro">
                        <span class="ts-access-key-icon">
                            <x-icon name="key" />
                        </span>

                        <div>
                            <h2>Masuk ke chat privat</h2>
                            <p>
                                Masukkan Access Key yang kamu terima setelah membuat laporan.
                            </p>
                        </div>
                    </div>
                </div>

                @if (session('status'))
                    <div class="ts-access-status" role="status">
                        <x-icon name="check-circle" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="ts-access-alert" role="alert">
                        <x-icon name="alert" />

                        <div>
                            <p><strong>Access Key tidak valid.</strong></p>

                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if ($savedAccessKey)
                    <form id="forgetAccessKey" method="POST" action="{{ route('access-key.forget') }}" class="hidden">
                        @csrf
                    </form>
                @endif

                <form method="POST" action="{{ route('access-key.verify') }}" class="ts-access-form">
                    @csrf

                    <label for="access_key" class="ts-access-label">Access Key</label>

                    <div class="ts-access-input-wrap">
                        <x-icon name="lock" class="ts-access-lock" />

                        <input id="access_key" name="access_key" type="password"
                            value="{{ old('access_key', $savedAccessKey) }}" placeholder="TS-XXXXXXXXXX" maxlength="13"
                            autocomplete="off" autocapitalize="characters" spellcheck="false" class="ts-access-input"
                            required>

                        <button type="button" id="toggleAccessKey" class="ts-access-toggle"
                            aria-label="Tampilkan Access Key" aria-pressed="false">
                            <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16 16 0 0 1-3.1 3.9M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.3 0 2.5-.3 3.5-.8" />
                            </svg>
                        </button>
                    </div>

                    @if ($savedAccessKey)
                        <div class="ts-access-saved">
                            <span class="ts-access-saved-label">
                                <x-icon name="check" />
                                Kode terakhir terisi otomatis
                            </span>

                            <button type="submit" form="forgetAccessKey" class="ts-access-forget">
                                Hapus kode tersimpan
                            </button>
                        </div>
                    @endif

                    <button type="submit" class="ts-access-submit">
                        Masuk ke Chat
                    </button>
                </form>

                <div class="ts-access-security">
                    <x-icon name="shield-lock" />

                    <p>
                        <strong>Jaga kerahasiaan Access Key.</strong>
                        Siapa pun yang memilikinya dapat membuka percakapan laporanmu.
                    </p>
                </div>

                <div class="ts-access-bottom">
                    <p>Belum pernah membuat laporan?</p>

                    <a href="{{ route('reports.create') }}" class="ts-access-create">
                        Buat laporan terlebih dahulu
                    </a>
                </div>
            </div>
        </section>

        <p class="ts-access-footer">
            Felaz · Safe Place Tenizen
        </p>
    </div>

    @push('scripts')
        <script>
            const accessKeyInput = document.getElementById('access_key');
            const toggleAccessKeyButton = document.getElementById('toggleAccessKey');
            const eyeIcon = document.getElementById('eyeIcon');

            toggleAccessKeyButton.addEventListener('click', () => {
                const isHidden = accessKeyInput.type === 'password';

                accessKeyInput.type = isHidden ? 'text' : 'password';

                toggleAccessKeyButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan Access Key' : 'Tampilkan Access Key'
                );

                toggleAccessKeyButton.setAttribute(
                    'aria-pressed',
                    String(isHidden)
                );

                eyeIcon.innerHTML = isHidden ?
                    '<path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"></path><circle cx="12" cy="12" r="3"></circle>' :
                    '<path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16 16 0 0 1-3.1 3.9M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.3 0 2.5-.3 3.5-.8"></path>';
            });
        </script>
    @endpush

</x-app-shell>

