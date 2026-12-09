<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Lobster Sense</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            font-family: "DM Sans", sans-serif;
            color: #0b1b3a;
            background: #f4f6fb;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(ellipse at 12% 12%, rgba(47, 107, 255, .08), transparent 35%),
                #f4f6fb;
        }

        .card {
            width: min(100%, 440px);
            padding: 36px;
            border: 1px solid #e3e8f2;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 20px 60px rgba(11, 27, 58, .08);
        }

        .brand {
            display: block;
            width: 220px;
            max-width: 80%;
            height: auto;
            margin: 0 auto 32px;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 26px;
            line-height: 1.3;
            font-weight: 700;
        }

        .intro {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .field { margin-bottom: 16px; }

        label {
            display: block;
            margin: 0 0 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            width: 19px;
            height: 19px;
            color: #64748b;
            transform: translateY(-50%);
            pointer-events: none;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 46px;
            border: 1px solid #e3e8f2;
            border-radius: 14px;
            background: #fff;
            color: #0b1b3a;
            font: inherit;
            font-size: 15px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus {
            border-color: #001f5b;
            box-shadow: 0 0 0 3px rgba(0, 31, 91, .1);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 4px 0 20px;
            color: #64748b;
            font-size: 14px;
        }

        .remember input { accent-color: #001f5b; }

        .primary-button {
            width: 100%;
            min-height: 52px;
            border: 0;
            border-radius: 14px;
            background: #001f5b;
            color: #fff;
            font: inherit;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .primary-button:hover { background: #12377f; }
        .primary-button:active { transform: scale(.99); }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: #64748b;
            font-size: 13px;
        }

        .divider::before, .divider::after {
            height: 1px;
            flex: 1;
            background: #e3e8f2;
            content: "";
        }

        #google-button { display: flex; justify-content: center; min-height: 48px; }

        .google-fallback {
            width: 100%;
            min-height: 48px;
            border: 1px solid #e3e8f2;
            border-radius: 14px;
            background: #fff;
            color: #0b1b3a;
            font: inherit;
            font-size: 15px;
            font-weight: 600;
        }

        .google-fallback:disabled { color: #64748b; cursor: not-allowed; }

        .alert {
            margin: 0 0 16px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 14px;
            line-height: 1.5;
        }

        .success {
            margin: 0 0 20px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #f0fdf4;
            color: #166534;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            body { padding: 16px; }
            .card { padding: 28px 22px; border-radius: 20px; }
            .brand { margin-bottom: 28px; }
        }
    </style>
</head>
<body>
<main class="card">
    <img class="brand" src="{{ asset('images/lobster-sense.png') }}" alt="Lobster Sense">

        <h1>Masuk</h1>
        <p class="intro">Pantau dan kontrol kolam lobster kamu.</p>

        @if ($errors->has('google'))
            <div class="alert" role="alert">{{ $errors->first('google') }}</div>
        @endif
        @if ($errors->has('email'))
            <div class="alert" role="alert">{{ $errors->first('email') }}</div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="m3 7 9 6 9-6"></path>
                    </svg>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                    </svg>
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
                </div>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button class="primary-button" type="submit">Masuk</button>
        </form>

        <div class="divider">atau</div>

        @if (config('google.client_id'))
            <form id="google-login-form" method="POST" action="{{ route('auth.google') }}">
                @csrf
                <input id="google-credential" type="hidden" name="credential">
                <div id="google-button"></div>
                <div id="google-error" class="alert" role="alert" hidden></div>
            </form>
            <script>
                window.showGoogleLoginError = (message) => {
                    const error = document.getElementById('google-error');
                    error.textContent = message;
                    error.hidden = false;
                };

                window.initializeGoogleLogin = () => {
                    if (!window.google?.accounts?.id) {
                        window.showGoogleLoginError('Layanan login Google tidak dapat dimuat. Coba muat ulang halaman.');
                        return;
                    }
                    google.accounts.id.initialize({
                        client_id: @json(config('google.client_id')),
                        callback: ({ credential }) => {
                            document.getElementById('google-credential').value = credential;
                            document.getElementById('google-login-form').requestSubmit();
                        },
                    });
                    google.accounts.id.renderButton(document.getElementById('google-button'), {
                        type: 'standard',
                        theme: 'outline',
                        size: 'large',
                        text: 'continue_with',
                        shape: 'rectangular',
                        width: Math.min(368, document.querySelector('.card').clientWidth - 44),
                        locale: 'id',
                    });
                };
            </script>
            <script src="https://accounts.google.com/gsi/client" async onload="initializeGoogleLogin()" onerror="showGoogleLoginError('Layanan login Google tidak dapat dimuat. Coba muat ulang halaman.')"></script>
        @else
            <button class="google-fallback" type="button" disabled>Login Google belum dikonfigurasi</button>
        @endif
</main>
</body>
</html>
