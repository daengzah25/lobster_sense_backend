<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Lobster Sense</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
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
            background:
                radial-gradient(ellipse at 10% 0, rgba(47, 107, 255, .08), transparent 34%),
                #f4f6fb;
        }

        .shell { width: min(100% - 40px, 1120px); margin: 0 auto; }

        header {
            display: flex;
            min-height: 84px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid #e3e8f2;
        }

        .brand { display: block; width: 188px; height: auto; }
        .account { display: flex; align-items: center; gap: 16px; }
        .account-name { color: #64748b; font-size: 14px; }

        button, .refresh {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 15px;
            border: 1px solid #e3e8f2;
            border-radius: 12px;
            background: #fff;
            color: #0b1b3a;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: border-color .2s, transform .2s;
        }

        button:hover, .refresh:hover { border-color: #9aaccb; }
        button:active, .refresh:active { transform: scale(.98); }

        main { padding: 50px 0 72px; }

        .welcome {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #2f6bff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        h1 { margin: 0; font-size: clamp(26px, 4vw, 36px); line-height: 1.2; }
        .subtitle { margin: 9px 0 0; color: #64748b; font-size: 15px; }

        .device-panel {
            overflow: hidden;
            border: 1px solid #e3e8f2;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 16px 45px rgba(11, 27, 58, .06);
        }

        .device-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 24px 28px;
            border-bottom: 1px solid #eef1f7;
        }

        h2 { margin: 0; font-size: 19px; }
        .location { margin: 5px 0 0; color: #64748b; font-size: 14px; }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status::before {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status.online { background: #ecfdf3; color: #15803d; }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            padding: 24px 28px 28px;
        }

        .metric {
            min-height: 142px;
            padding: 20px;
            border: 1px solid #e8edf5;
            border-radius: 16px;
            background: #fbfcfe;
        }

        .metric-label { margin: 0; color: #64748b; font-size: 14px; font-weight: 500; }
        .metric-value { margin: 14px 0 0; font-size: clamp(27px, 4vw, 36px); font-weight: 700; letter-spacing: -.04em; }
        .metric-unit { margin-left: 4px; color: #64748b; font-size: 15px; font-weight: 500; letter-spacing: 0; }
        .updated { margin: 0 28px 22px; color: #64748b; font-size: 13px; }

        .empty {
            padding: 66px 24px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 64px;
            height: 64px;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: #eef4ff;
            color: #2f6bff;
            font-size: 28px;
        }

        .empty h2 { font-size: 20px; }
        .empty p { max-width: 420px; margin: 9px auto 0; color: #64748b; line-height: 1.6; }
        .footer-note { margin: 20px 4px 0; color: #64748b; font-size: 13px; }

        @media (max-width: 640px) {
            .shell { width: min(100% - 32px, 1120px); }
            header { min-height: 72px; }
            .brand { width: 152px; }
            .account { gap: 10px; }
            .account-name { max-width: 125px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            button { min-height: 40px; padding: 0 11px; }
            main { padding: 34px 0 48px; }
            .welcome { align-items: start; flex-direction: column; margin-bottom: 22px; }
            .device-header { align-items: start; flex-direction: column; padding: 20px; }
            .metrics { grid-template-columns: 1fr; gap: 10px; padding: 16px 20px 20px; }
            .metric { min-height: 0; padding: 16px; }
            .metric-value { margin-top: 8px; }
            .updated { margin: 0 20px 20px; }
            .empty { padding: 50px 20px; }
        }
    </style>
</head>
<body>
<div class="shell">
    <header>
        <a href="{{ route('dashboard') }}" aria-label="Lobster Sense — Dashboard">
            <img class="brand" src="{{ asset('images/lobster-sense.png') }}" alt="Lobster Sense">
        </a>
        <div class="account">
            <span class="account-name">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" aria-label="Keluar dari akun">
                    <span aria-hidden="true">↪</span> Keluar
                </button>
            </form>
        </div>
    </header>

    <main>
        <section class="welcome">
            <div>
                <p class="eyebrow">Lobster Sense</p>
                <h1>Halo, {{ Auth::user()->name }}</h1>
                <p class="subtitle">Pantau kondisi kolam lobster kamu.</p>
            </div>
            <a class="refresh" href="{{ route('dashboard') }}" aria-label="Muat ulang dashboard">
                <span aria-hidden="true">↻</span> Muat ulang
            </a>
        </section>

        <section class="device-panel" aria-label="Monitoring perangkat">
            @if ($device)
                @php
                    $reading = $device->readings->first();
                    $isOnline = $device->last_seen_at
                        && $device->last_seen_at->greaterThan(now()->subMinutes(10));
                    $lightPercent = $reading ? min(100, round($reading->light / 4095 * 100)) : null;
                @endphp
                <div class="device-header">
                    <div>
                        <h2>{{ $device->name }}</h2>
                        <p class="location">{{ $device->location ?: 'Lokasi belum diatur' }}</p>
                    </div>
                    <span class="status {{ $isOnline ? 'online' : '' }}">
                        {{ $isOnline ? 'Online' : 'Offline' }}
                    </span>
                </div>
                <div class="metrics">
                    <article class="metric">
                        <p class="metric-label">pH Air</p>
                        <p class="metric-value">
                            {{ $reading ? number_format($reading->ph, 2, ',', '.') : '—' }}
                        </p>
                    </article>
                    <article class="metric">
                        <p class="metric-label">Suhu Air</p>
                        <p class="metric-value">
                            {{ $reading ? number_format($reading->temperature, 1, ',', '.') : '—' }}
                            <span class="metric-unit">°C</span>
                        </p>
                    </article>
                    <article class="metric">
                        <p class="metric-label">Intensitas Cahaya</p>
                        <p class="metric-value">
                            {{ $lightPercent !== null ? $lightPercent : '—' }}
                            <span class="metric-unit">%</span>
                        </p>
                    </article>
                </div>
                <p class="updated">
                    @if ($reading)
                        Data terakhir diperbarui {{ $reading->recorded_at->timezone(config('app.timezone'))->format('d M Y, H:i') }}
                    @else
                        Belum ada data sensor dari perangkat ini.
                    @endif
                </p>
            @else
                <div class="empty">
                    <div class="empty-icon" aria-hidden="true">〰</div>
                    <h2>Belum ada perangkat</h2>
                    <p>Perangkat kolam belum terdaftar di akun ini. Setelah perangkat terhubung, data monitoring akan tampil di sini.</p>
                </div>
            @endif
        </section>

        <p class="footer-note">Data monitoring ditampilkan berdasarkan pembacaan terakhir dari perangkat.</p>
    </main>
</div>
</body>
</html>
