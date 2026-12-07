<x-app-shell title="Laporan Berhasil — Felaz"
    description="Laporan Anda berhasil dikirim. Simpan Access Key untuk membuka ruang chat privat.">

    <style>
        .ts-success-page {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            padding: 32px 16px;
            color: #20242b;
            font-family: Arial, sans-serif;
        }

        .ts-success-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #e8e9ed;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 6px 24px rgba(15, 23, 42, .035);
        }

        .ts-success-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #a92335;
        }

        .ts-success-content {
            padding: 28px;
        }

        .ts-success-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f1f3;
        }

        .ts-success-brand img {
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .ts-success-brand-name {
            margin: 0;
            color: #20242b;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -.3px;
        }

        .ts-success-brand-caption {
            margin: 3px 0 0;
            color: #9299a5;
            font-size: 11px;
        }

        .ts-success-heading {
            padding: 28px 0 24px;
            text-align: center;
        }

        .ts-success-status {
            display: grid;
            width: 48px;
            height: 48px;
            margin: 0 auto;
            place-items: center;
            border-radius: 50%;
            color: #168047;
            background: #edf8f1;
        }

        .ts-success-status svg {
            width: 23px;
            height: 23px;
            stroke-width: 2.5;
        }

        .ts-success-title {
            margin: 15px 0 0;
            color: #20242b;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -.55px;
            line-height: 1.4;
        }

        .ts-success-description {
            max-width: 350px;
            margin: 7px auto 0;
            color: #7b8491;
            font-size: 12px;
            line-height: 20px;
        }

        .ts-success-key-box {
            padding: 20px;
            border: 1px solid #f0dadd;
            border-radius: 12px;
            background: #fffafb;
            text-align: center;
        }

        .ts-success-key-label {
            margin: 0;
            color: #a92335;
            font-size: 11px;
            font-weight: 700;
        }

        .ts-success-key {
            margin: 12px 0 0;
            color: #8f1d2d;
            font-family: monospace;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 2px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .ts-success-key-caption {
            margin: 5px 0 0;
            color: #9299a5;
            font-size: 11px;
            line-height: 18px;
        }

        .ts-success-copy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 112px;
            height: 36px;
            margin-top: 13px;
            padding: 0;
            border: 1px solid #e7c6cb;
            border-radius: 7px;
            color: #a92335;
            background: #fff;
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease;
        }

        .ts-success-copy:hover {
            border-color: #a92335;
            background: #fff3f4;
        }

        .ts-success-copy:focus-visible {
            outline: 3px solid rgba(169, 35, 53, .2);
            outline-offset: 3px;
        }

        .ts-success-copy span {
            display: block;
            width: 100%;
            text-align: center;
            line-height: 1;
        }

        .ts-success-copy:disabled {
            cursor: default;
            opacity: .8;
        }

        .ts-success-notice {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 14px;
            padding: 13px;
            border: 1px solid #eaedf1;
            border-radius: 10px;
            background: #f8f9fb;
        }

        .ts-success-notice-icon {
            display: grid;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 8px;
            color: #687386;
            background: #edf0f4;
        }

        .ts-success-notice-icon svg {
            width: 16px;
            height: 16px;
        }

        .ts-success-notice-content {
            min-width: 0;
        }

        .ts-success-notice-title {
            margin: 1px 0 4px;
            color: #303846;
            font-size: 12px;
            font-weight: 700;
        }

        .ts-success-notice-text {
            margin: 0;
            color: #747d8b;
            font-size: 11px;
            line-height: 18px;
        }

        .ts-success-actions {
            margin-top: 19px;
        }

        .ts-success-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 44px;
            padding: 11px 16px;
            border: 1px solid #a92335;
            border-radius: 8px;
            color: #fff;
            background: #a92335;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .ts-success-button:hover {
            border-color: #841b2b;
            color: #fff;
            background: #841b2b;
        }

        .ts-success-button svg {
            width: 15px;
            height: 15px;
        }

        .ts-success-footer {
            margin: 19px 0 0;
            color: #a0a5ae;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 575.98px) {
            .ts-success-page {
                padding: 20px 13px;
            }

            .ts-success-content {
                padding: 22px 18px;
            }

            .ts-success-heading {
                padding: 24px 0 21px;
            }

            .ts-success-title {
                font-size: 20px;
            }

            .ts-success-key-box {
                padding: 18px 12px;
            }

            .ts-success-key {
                font-size: 21px;
                letter-spacing: 1.5px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ts-success-copy,
            .ts-success-button {
                transition: none;
            }
        }
    </style>

    <div class="ts-success-page">
        <section class="ts-success-card">
            <div class="ts-success-content">

                <header class="ts-success-brand">
                    <img src="{{ asset('assets/logo-mpk.png') }}" alt="Logo MPK">

                    <div>
                        <p class="ts-success-brand-name">Felaz</p>
                        <p class="ts-success-brand-caption">Safe Place Tenizen</p>
                    </div>
                </header>

                <div class="ts-success-heading">
                    <div class="ts-success-status">
                        <x-icon name="check" />
                    </div>

                    <h1 class="ts-success-title">
                        Laporan berhasil dikirim
                    </h1>

                    <p class="ts-success-description">
                        Terima kasih telah berani bercerita.
                        Laporan Anda telah berhasil diterima.
                    </p>
                </div>

                <div class="ts-success-key-box">
                    <p class="ts-success-key-label">
                        Access Key Anda
                    </p>

                    <p id="reportCode" class="ts-success-key">{{ $reportCode }}</p>

                    <p class="ts-success-key-caption">
                        Gunakan kode ini untuk membuka chat privat.
                    </p>

                    <button type="button" id="copyReportCode" class="ts-success-copy">
                        <span>Salin kode</span>
                    </button>
                </div>

                <div class="ts-success-notice">
                    <span class="ts-success-notice-icon">
                        <x-icon name="shield-check" />
                    </span>

                    <div class="ts-success-notice-content">
                        <p class="ts-success-notice-title">
                            Simpan Access Key Anda
                        </p>

                        <p class="ts-success-notice-text">
                            Kode ini diperlukan untuk membuka kembali percakapan.
                            Jaga kerahasiaannya dan simpan di tempat pribadi.
                        </p>
                    </div>
                </div>

                <div class="ts-success-actions">
                    <a href="{{ route('access-key.index') }}" class="ts-success-button">
                        Lanjut ke chat
                        <x-icon name="arrow-right" />
                    </a>
                </div>

                <p class="ts-success-footer">
                    Felaz · MPK SMKN 10 Jakarta
                </p>

            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            const reportCodeElement = document.getElementById('reportCode');
            const copyReportCodeButton = document.getElementById('copyReportCode');

            if (reportCodeElement && copyReportCodeButton) {
                const reportCode = reportCodeElement.textContent.trim();

                copyReportCodeButton.addEventListener('click', async () => {
                    const label = copyReportCodeButton.querySelector('span');
                    const originalLabel = label.textContent;

                    try {
                        await navigator.clipboard.writeText(reportCode);
                    } catch (error) {
                        const temporaryInput = document.createElement('textarea');

                        temporaryInput.value = reportCode;
                        temporaryInput.style.position = 'fixed';
                        temporaryInput.style.opacity = '0';

                        document.body.appendChild(temporaryInput);
                        temporaryInput.select();

                        const copied = document.execCommand('copy');
                        temporaryInput.remove();

                        if (!copied) {
                            label.textContent = 'Gagal menyalin';
                            return;
                        }
                    }

                    label.textContent = 'Berhasil disalin';
                    copyReportCodeButton.disabled = true;

                    setTimeout(() => {
                        label.textContent = originalLabel;
                        copyReportCodeButton.disabled = false;
                    }, 2000);
                });
            }
        </script>
    @endpush

</x-app-shell>

