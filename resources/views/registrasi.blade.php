<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Manajemen Tugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
<main class="auth">

    <!-- Latar gelombang -->
    <svg class="bg" viewBox="0 0 960 560" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="maroon" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#650815"/>
                <stop offset="1" stop-color="#850a1b"/>
            </linearGradient>
            <radialGradient id="red" cx="480" cy="480" r="420" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="#e5112d"/>
                <stop offset="1" stop-color="#6d0412"/>
            </radialGradient>
        </defs>
        <rect width="960" height="560" fill="#110b0e"/>
        <path d="M455 0C370 50 360 140 400 235C450 345 450 400 380 480C330 535 260 553 180 560H960V0Z" fill="url(#maroon)"/>
        <path d="M600 0C480 40 415 100 428 180C440 260 505 300 495 390C485 480 410 540 330 560H960V0Z" fill="url(#red)"/>
        <path d="M600 0C520 40 485 100 492 160C500 250 565 300 560 400C557 480 520 530 470 560H960V0Z" fill="#fbfafa"/>
        <path d="M800 0C900 30 960 130 960 200V0Z" fill="#fadde1"/>
        <path d="M730 560C850 540 930 480 960 410V560Z" fill="#fadde1"/>
        <path d="M850 560C910 535 945 500 960 455V560Z" fill="#cd0f29"/>
        <path d="M455 0C390 40 372 90 376 140C378 180 388 210 400 235" fill="none" stroke="#a50a20" stroke-width="4"/>
        <path d="M0 0H120C100 50 60 85 0 95Z" fill="#a50a20"/>
        <path d="M0 440C75 453 130 495 150 560H0Z" fill="#5c0713"/>
    </svg>

    <!-- Sisi kiri -->
    <section class="hero">
        <div class="brand">
            <svg width="58" height="58" viewBox="0 0 58 58" fill="none" aria-hidden="true">
                <path d="M44 25V12a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v36a4 4 0 0 0 4 4h20" stroke="#fff" stroke-width="4.5" stroke-linecap="round"/>
                <rect x="14" y="2" width="20" height="12" rx="3" fill="#fff"/>
                <path d="M13 29l8 8 15-16" stroke="#ff2a44" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="42" cy="43" r="11" fill="#110b0e" stroke="#ff2a44" stroke-width="3.5"/>
                <path d="M42 38v5h5" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            <span class="brand-name">Manajemen<br><b>Tugas</b></span>
        </div>

        <h1>Kelola Tugasmu<br>dengan <b>Mudah!</b></h1>
        <p>Atur, pantau, dan selesaikan tugas<br>kapan saja, di mana saja.</p>
        <div class="line"></div>

        <svg class="illustration" viewBox="0 0 310 160" aria-hidden="true">
            <path d="M126 11q1-8 9-7l124 8q8 1 7 9l-15 110-137-11z" fill="#403b40"/>
            <path d="M135 13l120 8-13 96-119-10z" fill="#f5f3f4"/>
            <g fill="#c20d25">
                <rect x="147" y="26" width="18" height="18" rx="3"/>
                <rect x="144" y="54" width="18" height="18" rx="3"/>
                <rect x="141" y="82" width="18" height="18" rx="3"/>
            </g>
            <path d="M151 35l4 4 7-8M148 63l4 4 7-8M145 91l4 4 7-8" stroke="#fff" stroke-width="3" fill="none"/>
            <path d="M173 32l66 4M170 60l66 4M167 88l66 4" stroke="#bbb7b9" stroke-width="5" stroke-linecap="round"/>
            <path d="M60 135l130 7q10 5 0 7l-50 4-75-8z" fill="#57525a"/>
            <path d="M8 65q-6-8 5-7l95 10q10 1 13 10l19 55q2 8-8 7l-72-3q-7 0-12-7z" fill="#2e2a31"/>
            <circle cx="69" cy="101" r="9" fill="#4b464e"/>
            <circle cx="255" cy="105" r="36" fill="#f5f3f4" stroke="#c20d25" stroke-width="8"/>
            <path d="M255 85v20h16" stroke="#111" stroke-width="4" fill="none" stroke-linecap="round"/>
            <circle cx="255" cy="105" r="4" fill="#c20d25"/>
            <path d="M274 10l7-14M283 15l12-12M289 25l13-6" stroke="#d10f29" stroke-width="6" stroke-linecap="round"/>
        </svg>
    </section>

    <!-- Kartu form -->
    <section class="card">
        <h2>Buat Akun Baru</h2>
        <p class="sub">Daftar untuk mulai mengelola tugasmu</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="compact">
            @csrf
            <div class="group">
                <label class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zm0 2c-4 0-8 2-8 5v2h16v-2c0-3-4-5-8-5z"/></svg>
                    <input type="text" name="name" placeholder="Nama Lengkap" aria-label="Nama Lengkap" value="{{ old('name') }}" required autofocus>

                </label>
                @error('name') <small class="error">{{ $message }}</small> @enderror
            </div>
            <div class="group">
                <label class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm8 8L5 8v2l7 5 7-5V8z"/></svg>
                    <input type="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email') }}" required>

                </label>
                @error('email') <small class="error">{{ $message }}</small> @enderror
            </div>
            <div class="group">
                <label class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M7 9V7a5 5 0 0 1 10 0v2h1a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V10a1 1 0 0 1 1-1zm2 0h6V7a3 3 0 0 0-6 0zm3 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                    <input type="password" name="password" placeholder="Password (min. 8 karakter)" aria-label="Password (min. 8 karakter)" required minlength="8">
                    <button type="button" class="toggle" aria-label="Tampilkan password"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 3l16 18"/></svg></button>
                </label>
                @error('password') <small class="error">{{ $message }}</small> @enderror
            </div>
            <div class="group">
                <label class="field">
                    <svg class="icon" viewBox="0 0 24 24"><path d="M7 9V7a5 5 0 0 1 10 0v2h1a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V10a1 1 0 0 1 1-1zm2 0h6V7a3 3 0 0 0-6 0zm3 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" aria-label="Konfirmasi Password" required>
                    <button type="button" class="toggle" aria-label="Tampilkan password"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 3l16 18"/></svg></button>
                </label>
            </div>

            <button type="submit" class="btn">Daftar <span>&rarr;</span></button>
        </form>

        <div class="foot">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></div>
    </section>
</main>

<script>
    document.querySelectorAll('.toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.classList.toggle('show', hidden);
        });
    });
</script>
<script>
(() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const KUAT = 15;       // besar ayunan
    const CEPAT = 0.0011;  // kecepatan

    const paths = [...document.querySelectorAll('.bg > path')].map((el, i) => ({
        el, i, d: el.getAttribute('d')
    }));

    function gerak(waktu) {
        const t = waktu * CEPAT;
        paths.forEach(({ el, i, d }) => {
            const utama = i < 3 || i === 6;      // gelombang besar + garis tepinya
            const fase = i === 6 ? 0 : i * 1.7;  // tiap lapisan beda irama

            el.setAttribute('d', d.replace(/(-?[\d.]+) (-?[\d.]+)/g, (_, x, y) => {
                x = +x; y = +y;
                if (utama) {
                    x += KUAT * Math.sin(t + y * 0.011 + fase)
                       + KUAT * 0.4 * Math.sin(t * 1.6 - y * 0.005 + fase);
                } else if (x > 0 && x < 960 && y > 0 && y < 560) {
                    x += KUAT * 0.7 * Math.sin(t + i);
                    y += KUAT * 0.7 * Math.cos(t * 0.8 + i);
                }
                return x.toFixed(1) + ' ' + y.toFixed(1);
            }));
        });
        requestAnimationFrame(gerak);
    }
    requestAnimationFrame(gerak);
})();
</script>
</body>
</html>
