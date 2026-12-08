<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#8f1d2c">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-mpk.png') }}">

    <title>Login Admin — Felaz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #a92335;
            --brand-dark: #841b2b;
            --brand-soft: #fff1f2;
            --text: #20242b;
            --muted: #737b87;
            --border: #e5e7eb;
            --surface: #ffffff;
            --page: #f4f5f7;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
            color: var(--text);
            background: var(--page);
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-container {
            display: grid;
            grid-template-columns: 0.92fr 1.08fr;
            width: 100%;
            max-width: 960px;
            min-height: 570px;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid #e9eaed;
            border-radius: 18px;
            box-shadow: 0 24px 65px rgba(25, 30, 40, .09);
        }

        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 46px 44px 36px;
            overflow: hidden;
            color: #fff;
            background: linear-gradient(150deg, #791927 0%, #962235 55%, #ad2b3c 100%);
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-panel::before {
            width: 330px;
            height: 330px;
            top: -175px;
            right: -155px;
        }

        .brand-panel::after {
            width: 430px;
            height: 430px;
            right: -245px;
            bottom: -245px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            margin-bottom: 42px;
            padding: 8px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(40, 0, 8, .12);
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-title {
            margin-bottom: 7px;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -1.3px;
        }

        .brand-tagline {
            margin-bottom: 22px;
            color: #f8dfe3;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .8px;
        }

        .brand-divider {
            width: 42px;
            height: 3px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #f1b8c0;
        }

        .brand-description {
            max-width: 300px;
            color: rgba(255, 255, 255, .83);
            font-size: 14px;
            line-height: 1.85;
        }

        .brand-footer {
            color: rgba(255, 255, 255, .68);
            font-size: 11px;
            letter-spacing: .2px;
        }

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 64px 66px;
        }

        .form-heading {
            margin-bottom: 34px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 17px;
            color: var(--brand);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.35px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 17px;
            height: 2px;
            border-radius: 5px;
            background: var(--brand);
        }

        .form-heading h2 {
            margin-bottom: 10px;
            color: var(--text);
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -.8px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.75;
        }

        .error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 22px;
            padding: 13px 15px;
            border: 1px solid #f3c9ce;
            border-radius: 9px;
            color: #9d2332;
            background: #fff5f6;
            font-size: 12px;
            line-height: 1.65;
        }

        .error i {
            margin-top: 1px;
            font-size: 15px;
        }

        .field {
            margin-bottom: 21px;
        }

        .field label {
            display: block;
            margin-bottom: 9px;
            color: #343943;
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 51px;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #fff;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .input-wrap:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(169, 35, 53, .09);
        }

        .input-wrap>i {
            color: #9299a3;
            font-size: 16px;
        }

        .input-wrap input {
            width: 100%;
            min-width: 0;
            padding: 15px 0;
            border: none;
            outline: none;
            color: var(--text);
            background: transparent;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
        }

        .input-wrap input::placeholder {
            color: #a3a8b0;
        }

        .password-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            min-width: 30px;
            height: 34px;
            padding: 0;
            border: none;
            border-radius: 6px;
            color: #858c97;
            background: transparent;
            font-size: 17px;
            cursor: pointer;
            transition: color .18s ease, background .18s ease;
        }

        .password-toggle:hover {
            color: var(--brand);
            background: var(--brand-soft);
        }

        .password-toggle:focus-visible,
        .submit-button:focus-visible {
            outline: 3px solid rgba(169, 35, 53, .22);
            outline-offset: 3px;
        }

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 50px;
            margin-top: 7px;
            border: 1px solid var(--brand);
            border-radius: 9px;
            color: #fff;
            background: var(--brand);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .submit-button:hover {
            border-color: var(--brand-dark);
            background: var(--brand-dark);
            box-shadow: 0 7px 18px rgba(132, 27, 43, .16);
            transform: translateY(-1px);
        }

        .submit-button:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .form-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 25px;
            color: #9299a3;
            font-size: 11px;
        }

        .form-note i {
            color: #858d98;
            font-size: 12px;
        }

        @media (max-width: 760px) {
            body {
                padding: 22px;
            }

            .login-container {
                grid-template-columns: 1fr;
                max-width: 470px;
                min-height: auto;
                border-radius: 15px;
            }

            .brand-panel {
                min-height: 250px;
                padding: 27px 30px 25px;
            }

            .logo {
                width: 55px;
                height: 55px;
                margin-bottom: 20px;
                padding: 6px;
                border-radius: 12px;
            }

            .brand-title {
                font-size: 31px;
            }

            .brand-tagline {
                margin-bottom: 13px;
                font-size: 12px;
            }

            .brand-divider {
                margin-bottom: 12px;
            }

            .brand-description {
                max-width: 330px;
                font-size: 12px;
                line-height: 1.65;
            }

            .brand-footer {
                display: none;
            }

            .form-panel {
                padding: 38px 30px 34px;
            }

            .form-heading {
                margin-bottom: 27px;
            }

            .form-heading h2 {
                font-size: 26px;
            }

            .form-note {
                margin-top: 21px;
            }
        }

        @media (max-width: 380px) {
            body {
                padding: 13px;
            }

            .brand-panel {
                padding: 23px 23px 21px;
            }

            .form-panel {
                padding: 32px 23px 28px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">
        <section class="brand-panel">
            <div class="brand-content">
                <div class="logo">
                    <img src="{{ asset('assets/logo-mpk.png') }}" alt="Logo MPK">
                </div>

                <h1 class="brand-title">Felaz</h1>
                <p class="brand-tagline">Safe Place Tenizen</p>
                <div class="brand-divider"></div>

                <p class="brand-description">
                    Ruang aman untuk mendengar, mendampingi, dan menindaklanjuti laporan siswa.
                </p>
            </div>

            <div class="brand-footer">
                © {{ date('Y') }} Felaz · MPK SMKN 10 Jakarta
            </div>
        </section>

        <section class="form-panel">
            <div class="form-heading">
                <span class="eyebrow">Admin Panel</span>
                <h2>Selamat Datang</h2>
                <p>
                    Masuk menggunakan akun petugas MPK untuk mengelola laporan.
                </p>
            </div>

            @if ($errors->any())
                <div class="error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('staff.login.submit') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="username">Username</label>

                    <div class="input-wrap">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username"
                            value="{{ old('username') }}" maxlength="50" autocomplete="username" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>

                    <div class="input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            autocomplete="current-password" required>

                        <button type="button" class="password-toggle" id="togglePassword"
                            aria-label="Tampilkan password" aria-pressed="false">
                            <i class="bi bi-eye-slash" id="eyeIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="form-note">
                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                Akses khusus petugas MPK
            </div>
        </section>
    </main>

    <script>
        const password = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {
            const isPasswordHidden = password.type === 'password';

            password.type = isPasswordHidden ? 'text' : 'password';

            eyeIcon.className = isPasswordHidden ?
                'bi bi-eye' :
                'bi bi-eye-slash';

            togglePassword.setAttribute(
                'aria-label',
                isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                String(isPasswordHidden)
            );
        });
    </script>
</body>

</html>
