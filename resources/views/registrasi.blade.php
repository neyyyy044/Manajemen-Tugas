<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Manajemen Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --red: #c8102e;
            --red-dark: #8f0a20;
            --dark: #14080a;
            --text: #1f1f1f;
            --muted: #6b6b6b;
            --border: #e3e3e3;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f3f5;
            padding: 24px;
            color: var(--text);
        }

        .wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .18);
            background: #fff;
        }

        /* ---------- PANEL KIRI ---------- */
        .left {
            position: relative;
            background: var(--dark);
            color: #fff;
            padding: 36px 40px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .left::before,
        .left::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            z-index: 0;
        }

        .left::before {
            width: 520px; height: 520px;
            right: -200px; bottom: -220px;
            background: radial-gradient(circle at 30% 30%, #e0142f, var(--red-dark) 70%);
            opacity: .9;
        }

        .left::after {
            width: 360px; height: 360px;
            left: -170px; top: -140px;
            background: radial-gradient(circle at 60% 60%, #d10f2c, #5c0614 75%);
            opacity: .85;
        }

        .left > * { position: relative; z-index: 1; }

        .brand { display: flex; align-items: center; gap: 14px; }
        .brand svg { width: 48px; height: 48px; flex-shrink: 0; }
        .brand .divider { width: 1px; height: 40px; background: rgba(255, 255, 255, .45); }
        .brand .name { font-size: 17px; font-weight: 600; line-height: 1.2; }
        .brand .name span { color: #ff3b57; }

        .hero { margin-top: 56px; }
        .hero h1 { font-size: 32px; font-weight: 700; line-height: 1.25; }
        .hero h1 span { color: #ff2d4a; font-weight: 800; }

        .hero .line {
            width: 44px; height: 3px;
            background: #ff2d4a;
            border-radius: 2px;
            margin: 18px 0 14px;
        }

        .hero p { font-size: 13px; color: #ddd; max-width: 260px; line-height: 1.6; }

        .illustration { margin-top: auto; align-self: flex-end; width: 270px; max-width: 80%; }

        /* ---------- PANEL KANAN ---------- */
        .right {
            position: relative;
            background: #f7f7f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
            overflow: hidden;
        }

        .right::before {
            content: "";
            position: absolute;
            width: 260px; height: 260px;
            right: -110px; top: -110px;
            border-radius: 50%;
            background: #f6d3d8;
        }

        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 360px;
            background: #fff;
            border-radius: 18px;
            padding: 32px 30px 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            text-align: center;
        }

        .card h2 { font-size: 26px; font-weight: 700; }
        .card .sub { font-size: 12px; color: var(--muted); margin: 8px 0 22px; line-height: 1.5; }

        .alert {
            background: #fdecee;
            color: var(--red);
            border: 1px solid #f5c2c9;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            text-align: left;
            margin-bottom: 14px;
        }

        .alert ul { padding-left: 16px; }

        .field { position: relative; margin-bottom: 14px; }

        .field .icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            width: 17px; height: 17px;
            fill: #222;
            pointer-events: none;
        }

        .field input {
            width: 100%;
            height: 46px;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0 42px;
            font-family: inherit;
            font-size: 13px;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .field input::placeholder { color: #8a8a8a; }

        .field input:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(200, 16, 46, .12);
        }

        .toggle {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            padding: 4px;
        }

        .toggle svg { width: 18px; height: 18px; fill: #555; }

        .btn {
            width: 100%;
            height: 46px;
            margin-top: 6px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(180deg, #d8122f, var(--red-dark));
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 6px 14px rgba(200, 16, 46, .35);
            transition: transform .15s, box-shadow .15s;
        }

        .btn:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(200, 16, 46, .45); }
        .btn:active { transform: translateY(0); }

        .divider-h { height: 1px; background: var(--border); margin: 20px 0 14px; }

        .login-link { font-size: 12px; color: #333; }
        .login-link a { color: var(--red); font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        @media (max-width: 820px) {
            .wrapper { grid-template-columns: 1fr; }
            .left { padding: 28px; min-height: 340px; }
            .hero { margin-top: 32px; }
            .hero h1 { font-size: 26px; }
            .right { padding: 24px 16px; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    {{-- ===== PANEL KIRI ===== --}}
    <div class="left">
        <div class="brand">
            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="10" y="10" width="38" height="46" rx="6" stroke="#fff" stroke-width="3.5"/>
                <rect x="21" y="5" width="16" height="10" rx="3" fill="#14080a" stroke="#fff" stroke-width="3.5"/>
                <path d="M17 28l4 4 7-8" stroke="#ff3b57" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M17 42l4 4 7-8" stroke="#ff3b57" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M34 30h8M34 44h8" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
                <circle cx="48" cy="46" r="12" fill="#c8102e" stroke="#fff" stroke-width="3"/>
                <path d="M48 40v6l4 3" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="divider"></div>
            <div class="name">Manajemen<br><span>Tugas</span></div>
        </div>

        <div class="hero">
            <h1>Mulai Atur<br>Tugasmu <span>Sekarang!</span></h1>
            <div class="line"></div>
            <p>Buat akun gratis dan kelola semua tugasmu dalam satu tempat.</p>
        </div>

        <svg class="illustration" viewBox="0 0 300 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 170l30-18h170l20 18z" fill="#2a2a2e"/>
            <path d="M50 152L70 60h150l10 92z" fill="#3a3a40"/>
            <path d="M58 148L76 68h140l8 80z" fill="#1d1d21"/>
            <g transform="rotate(-6 150 100)">
                <rect x="95" y="38" width="118" height="116" rx="10" fill="#fff"/>
                <rect x="132" y="30" width="44" height="16" rx="6" fill="#c8102e"/>
                <rect x="108" y="62" width="14" height="14" rx="3" fill="#c8102e"/>
                <path d="M111 69l3 3 5-6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="130" y="66" width="62" height="6" rx="3" fill="#d9d9d9"/>
                <rect x="108" y="88" width="14" height="14" rx="3" fill="#c8102e"/>
                <path d="M111 95l3 3 5-6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="130" y="92" width="62" height="6" rx="3" fill="#d9d9d9"/>
                <rect x="108" y="114" width="14" height="14" rx="3" fill="#c8102e"/>
                <path d="M111 121l3 3 5-6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="130" y="118" width="62" height="6" rx="3" fill="#d9d9d9"/>
            </g>
            <circle cx="232" cy="140" r="40" fill="#c8102e" stroke="#fff" stroke-width="6"/>
            <circle cx="232" cy="140" r="30" fill="#fff"/>
            <path d="M232 120v22l14 8" stroke="#14080a" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="232" cy="140" r="3" fill="#c8102e"/>
            <path d="M262 62l10-8M268 80l12-2M256 48l4-12" stroke="#ff2d4a" stroke-width="4" stroke-linecap="round"/>
        </svg>
    </div>

    {{-- ===== PANEL KANAN ===== --}}
    <div class="right">
        <div class="card">
            <h2>Buat Akun</h2>
            <p class="sub">Isi data di bawah untuk mendaftar<br>ke Manajemen Tugas</p>

            @if ($errors->any())
                <div class="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama --}}
                <div class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z"/></svg>
                    <input type="text" name="name" placeholder="Nama lengkap" value="{{ old('name') }}" required autofocus>
                </div>

                {{-- Email --}}
                <div class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4.2-8 5-8-5V6l8 5 8-5z"/></svg>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                {{-- Password --}}
                <div class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm3.1-9H8.9V6a3.1 3.1 0 0 1 6.2 0z"/></svg>
                    <input type="password" name="password" id="password" placeholder="Password (min. 6 karakter)" required>
                    <button type="button" class="toggle" data-target="password" aria-label="Tampilkan password">
                        <svg viewBox="0 0 24 24"><path d="M12 5C7 5 2.7 8.1 1 12c1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11.5A4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 0 1 0 9zm0-7A2.5 2.5 0 1 0 12 14.5 2.5 2.5 0 0 0 12 9.5z"/></svg>
                    </button>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm3.1-9H8.9V6a3.1 3.1 0 0 1 6.2 0z"/></svg>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi password" required>
                    <button type="button" class="toggle" data-target="password_confirmation" aria-label="Tampilkan password">
                        <svg viewBox="0 0 24 24"><path d="M12 5C7 5 2.7 8.1 1 12c1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11.5A4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 0 1 0 9zm0-7A2.5 2.5 0 1 0 12 14.5 2.5 2.5 0 0 0 12 9.5z"/></svg>
                    </button>
                </div>

                <button type="submit" class="btn">
                    Daftar
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <div class="divider-h"></div>

            <p class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </p>
        </div>
    </div>

</div>

<script>
    document.querySelectorAll('.toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.target);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>

</body>
</html>
