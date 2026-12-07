<x-app-shell title="Buat Laporan — Felaz" description="Sampaikan laporan secara anonim melalui ruang aman Felaz.">

    @php
        $categories = [
            ['value' => 'Bullying', 'label' => 'Bullying', 'icon' => 'message-warning'],
            ['value' => 'Kekerasan', 'label' => 'Kekerasan', 'icon' => 'shield-alert'],
            ['value' => 'Diskriminasi', 'label' => 'Diskriminasi', 'icon' => 'user-x'],
            ['value' => 'Lainnya', 'label' => 'Lainnya', 'icon' => 'ellipsis'],
        ];
    @endphp

    <style>
        .ts-report-page,
        .ts-report-page * {
            box-sizing: border-box;
        }

        .ts-report-page {
            width: 100%;
            max-width: 700px;
            min-height: 100svh;
            margin: 0 auto;
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #252932;
            font-family: Arial, sans-serif;
        }

        .ts-report-card {
            overflow: hidden;
            border: 1px solid #e9eaee;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 12px 40px rgba(25, 30, 40, .045);
        }

        .ts-report-top-line {
            height: 3px;
            background: #a92335;
        }

        .ts-report-content {
            padding: 24px 30px 22px;
        }

        .ts-report-header {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 19px;
            border-bottom: 1px solid #f0f0f2;
        }

        .ts-report-logo {
            display: grid;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            place-items: center;
            padding: 6px;
            border: 1px solid #ededf0;
            border-radius: 13px;
            background: #fafafa;
        }

        .ts-report-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ts-report-header h1 {
            margin: 0;
            color: #20242b;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .ts-report-header p {
            margin: 4px 0 0;
            color: #858b96;
            font-size: 12px;
            line-height: 18px;
        }

        .ts-report-section {
            margin-top: 20px;
        }

        .ts-report-label {
            display: block;
            margin-bottom: 10px;
            color: #30343b;
            font-size: 12px;
            font-weight: 700;
        }

        .ts-report-required {
            color: #a92335;
        }

        .ts-report-category-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .ts-report-category {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 57px;
            padding: 9px 11px;
            border: 1px solid #e9eaee;
            border-radius: 11px;
            background: #ffffff;
            cursor: pointer;
            transition: border-color .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .ts-report-category:hover {
            border-color: #d9b0b6;
            background: #fdfafb;
        }

        .ts-report-category:has(.ts-report-radio:checked) {
            border-color: #a92335;
            background: #fffafb;
            box-shadow: 0 0 0 2px rgba(169, 35, 53, .055);
        }

        .ts-report-category:focus-within {
            outline: 2px solid rgba(169, 35, 53, .13);
            outline-offset: 2px;
        }

        .ts-report-radio {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .ts-report-category-icon {
            display: grid;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            place-items: center;
            border: 1px solid #eeeeef;
            border-radius: 10px;
            color: #737b87;
            background: #f8f8f9;
            transition: color .18s ease, background .18s ease;
        }

        .ts-report-category-icon svg {
            width: 17px;
            height: 17px;
        }

        .ts-report-category:has(.ts-report-radio:checked) .ts-report-category-icon {
            border-color: #f2dadd;
            color: #a92335;
            background: #fbedef;
        }

        .ts-report-category-content {
            flex: 1;
            min-width: 0;
        }

        .ts-report-category-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 5px;
            color: #30343b;
            font-size: 12px;
            font-weight: 600;
        }

        .ts-report-check {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            color: #a92335;
            opacity: 0;
            transition: opacity .18s ease;
        }

        .ts-report-category:has(.ts-report-radio:checked) .ts-report-check {
            opacity: 1;
        }

        .ts-report-description {
            display: block;
            width: 100%;
            min-height: 230px;
            padding: 12px 13px;
            border: 1px solid #e7e8ec;
            border-radius: 11px;
            outline: none;
            color: #30343b;
            background: #ffffff;
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 20px;
            resize: vertical;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .ts-report-description::placeholder {
            color: #a0a5ae;
        }

        .ts-report-description:hover {
            border-color: #d5d7dc;
        }

        .ts-report-description:focus {
            border-color: #a92335;
            box-shadow: 0 0 0 3px rgba(169, 35, 53, .07);
        }

        .ts-report-description.is-invalid {
            border-color: #dc2626;
        }

        .ts-report-field-info {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-top: 6px;
            color: #969ba5;
            font-size: 10px;
        }

        .ts-report-error {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 7px;
            color: #b42332;
            font-size: 11px;
            line-height: 17px;
        }

        .ts-report-error svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .ts-report-privacy {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border: 1px solid #eeeeef;
            border-radius: 11px;
            background: #fafafa;
        }

        .ts-report-privacy svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            color: #777f8a;
        }

        .ts-report-privacy p {
            margin: 0;
            color: #737b87;
            font-size: 11px;
            line-height: 17px;
        }

        .ts-report-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 19px;
            padding-top: 17px;
            border-top: 1px solid #f0f0f2;
        }

        .ts-report-back,
        .ts-report-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background .18s ease, border-color .18s ease;
        }

        .ts-report-back {
            border: 1px solid #e8e9ed;
            color: #626a76;
            background: #ffffff;
        }

        .ts-report-back:hover {
            border-color: #d5d7dc;
            color: #30343b;
            background: #f8f8f9;
        }

        .ts-report-submit {
            border: 1px solid #a92335;
            color: #ffffff;
            background: #a92335;
            cursor: pointer;
        }

        .ts-report-submit:hover {
            border-color: #841b2b;
            background: #841b2b;
        }

        .ts-report-back svg,
        .ts-report-submit svg {
            width: 15px;
            height: 15px;
        }

        @media (max-width: 575px) {
            .ts-report-page {
                padding: 12px 12px;
            }

            .ts-report-card {
                border-radius: 17px;
            }

            .ts-report-content {
                padding: 22px 18px 20px;
            }

            .ts-report-header {
                gap: 11px;
                padding-bottom: 17px;
            }

            .ts-report-logo {
                width: 43px;
                height: 43px;
            }

            .ts-report-header h1 {
                font-size: 19px;
            }

            .ts-report-header p {
                font-size: 11px;
                line-height: 17px;
            }

            .ts-report-section {
                margin-top: 17px;
            }

            .ts-report-label {
                margin-bottom: 9px;
                font-size: 12px;
            }

            .ts-report-category-grid {
                gap: 8px;
            }

            .ts-report-category {
                min-height: 54px;
                gap: 8px;
                padding: 8px;
            }

            .ts-report-category-icon {
                width: 31px;
                height: 31px;
            }

            .ts-report-category-icon svg {
                width: 16px;
                height: 16px;
            }

            .ts-report-category-title {
                font-size: 11px;
            }

            .ts-report-description {
                min-height: 190px;
                padding: 11px 12px;
                font-size: 12px;
                line-height: 19px;
            }

            .ts-report-privacy {
                padding: 10px 11px;
            }

            .ts-report-privacy p {
                font-size: 10px;
                line-height: 16px;
            }

            .ts-report-actions {
                margin-top: 16px;
                padding-top: 14px;
                gap: 9px;
            }

            .ts-report-back,
            .ts-report-submit {
                flex: 1;
                min-height: 40px;
                padding: 10px 8px;
                font-size: 11px;
            }
        }

        @media (max-width: 360px) {
            .ts-report-content {
                padding: 19px 13px 17px;
            }

            .ts-report-category {
                gap: 6px;
                padding: 7px;
            }

            .ts-report-category-title {
                font-size: 10px;
            }

            .ts-report-category-icon {
                width: 29px;
                height: 29px;
            }
        }

        @media (max-height: 700px) and (max-width: 575px) {
            .ts-report-page {
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .ts-report-content {
                padding-top: 15px;
                padding-bottom: 14px;
            }

            .ts-report-header {
                padding-bottom: 12px;
            }

            .ts-report-section {
                margin-top: 12px;
            }

            .ts-report-description {
                min-height: 155px;
            }

            .ts-report-actions {
                margin-top: 12px;
                padding-top: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ts-report-category,
            .ts-report-category-icon,
            .ts-report-check,
            .ts-report-description,
            .ts-report-back,
            .ts-report-submit {
                transition: none;
            }
        }
    </style>

    <div class="ts-report-page">
        <section class="ts-report-card">
            <div class="ts-report-top-line"></div>

            <div class="ts-report-content">
                <header class="ts-report-header">
                    <span class="ts-report-logo">
                        <img src="{{ asset('assets/logo-mpk.png') }}" alt="Logo MPK">
                    </span>

                    <div>
                        <h1>Buat laporan</h1>
                        <p>Sampaikan kejadian yang ingin kamu laporkan.</p>
                    </div>
                </header>

                <form method="POST" action="{{ route('reports.store') }}">
                    @csrf

                    <div class="ts-report-section">
                        <label class="ts-report-label">
                            Kategori laporan <span class="ts-report-required">*</span>
                        </label>

                        <div class="ts-report-category-grid">
                            @foreach ($categories as $category)
                                <label class="ts-report-category">
                                    <input type="radio" name="category" value="{{ $category['value'] }}"
                                        class="ts-report-radio" @checked(old('category') === $category['value']) required>

                                    <span class="ts-report-category-icon">
                                        @if ($category['value'] === 'Lainnya')
                                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <circle cx="5" cy="12" r="1.8"></circle>
                                                <circle cx="12" cy="12" r="1.8"></circle>
                                                <circle cx="19" cy="12" r="1.8"></circle>
                                            </svg>
                                        @else
                                            <x-icon :name="$category['icon']" />
                                        @endif
                                    </span>

                                    <span class="ts-report-category-content">
                                        <span class="ts-report-category-title">
                                            <span>{{ $category['label'] }}</span>
                                            <x-icon name="check-circle" class="ts-report-check" />
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @error('category')
                            <p class="ts-report-error">
                                <x-icon name="alert" />
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="ts-report-section">
                        <label for="description" class="ts-report-label">
                            Ceritakan kejadian <span class="ts-report-required">*</span>
                        </label>

                        <textarea name="description" id="description" rows="5" required minlength="10" maxlength="2000"
                            placeholder="Tuliskan kejadian secara singkat dan jelas..."
                            class="ts-report-description @error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                        <div class="ts-report-field-info">
                            <div>
                                @error('description')
                                    <p class="ts-report-error">
                                        <x-icon name="alert" />
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <span>Maks. 2.000 karakter</span>
                        </div>
                    </div>

                    <div class="ts-report-section">
                        <div class="ts-report-privacy">
                            <x-icon name="lock" />
                            <p>
                                Jangan sertakan informasi pribadi. Access Key akan diberikan setelah laporan dibuat.
                            </p>
                        </div>
                    </div>

                    <div class="ts-report-actions">
                        <a href="{{ route('access-key.index') }}" class="ts-report-back">
                            <x-icon name="arrow-left" />
                            Kembali
                        </a>

                        <button type="submit" class="ts-report-submit">
                            Kirim laporan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

</x-app-shell>

