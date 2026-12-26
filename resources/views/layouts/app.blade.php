<!DOCTYPE html>
<html lang="id" data-theme="{{ auth()->user()->theme ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Tugas')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
/* ===== VARIABEL TEMA (terang / gelap) ===== */
:root { --bg: #fdf6f7; --box: #fffafb; --text: #161012; --muted: #75686b; --line: #f4dfe3; --input: #fff; --soft: #fbd3da; --deco1: #f9d5db; --deco2: #fce6ea; }
[data-theme="dark"] { --bg: #140a0c; --box: #22131a; --text: #f3e9eb; --muted: #b9a8ac; --line: #3b2a2e; --input: #1a0d10; --soft: #4a1a24; --deco1: #3a1119; --deco2: #2a0c12; }

* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif; background: var(--bg); color: var(--text); font-size: 14px; }
a { text-decoration: none; color: inherit; }
.i { width: 22px; height: 22px; flex: none; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.app { display: grid; grid-template-columns: 250px minmax(0, 1fr); min-height: 100vh; }

/* ===== SIDEBAR ===== */
.side { position: relative; overflow: hidden; display: flex; flex-direction: column; background: #1a0d10; color: #fff; padding: 36px 20px 20px; animation: latar 6s ease-in-out infinite alternate; }
.wave { position: absolute; inset: 0; width: 100%; height: 100%; }
.side > :not(.wave) { position: relative; }
.logo { display: flex; align-items: center; gap: 14px; font-size: 17px; line-height: 1.4; padding-bottom: 26px; border-bottom: 1px solid #3b2a2e; animation: geser .6s ease-out both; }
nav { display: flex; flex-direction: column; gap: 6px; margin-top: 24px; }
.menu { display: flex; align-items: center; gap: 16px; width: 100%; padding: 13px 20px; border: 0; border-radius: 10px; background: none; color: #fff; font: inherit; cursor: pointer; transition: translate .2s, background-color .2s; }
.menu:hover { background-color: rgba(200,16,46,.3); translate: 5px 0; }
.menu.active { background: linear-gradient(90deg, #980b20, #cd112d); font-weight: 600; }
.side-foot { margin-top: auto; padding-top: 24px; text-align: center; }
.side-foot .art { width: 160px; }
.side-foot p { font-style: italic; font-size: 16px; line-height: 1.7; transform: rotate(-5deg); }

/* ===== AREA UTAMA ===== */
main { position: relative; padding: 24px; background: radial-gradient(520px 190px at 100% 0, var(--deco1) 45%, var(--deco2) 46% 70%, transparent 71%) no-repeat; }
header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
.head-left { display: flex; flex: 1; min-width: 0; }
.head-left h1 { font-size: 28px; }
.head-left p { color: var(--muted); }
.user { display: flex; align-items: center; gap: 14px; }

/* ===== NOTIFIKASI (LONCENG) ===== */
header { position: relative !important; z-index: 9000 !important; }

/* notifikasi yang muncul sendiri di pojok kanan atas */
.toast { position: fixed; top: 20px; right: 20px; z-index: 9500; display: flex; align-items: flex-start; gap: 12px; width: 320px; max-width: calc(100vw - 40px); padding: 16px; border-radius: 14px; background: var(--box); border: 1px solid var(--line); border-left: 5px solid #c10f29; box-shadow: 0 14px 35px rgba(0,0,0,.35); animation: toastMasuk .4s ease-out both; }
.toast[hidden] { display: none; }
.toast a { flex: 1; min-width: 0; }
.toast a span { display: block; color: var(--muted); font-size: 13px; }
.toast button { border: 0; background: none; color: var(--muted); font-size: 22px; line-height: 1; cursor: pointer; }
@keyframes toastMasuk { from { opacity: 0; translate: 110% 0; } to { opacity: 1; translate: 0 0; } }
.bell { position: relative; margin-right: 12px; }
.bell[open]::after { content: ''; position: absolute; right: 8px; top: 38px; z-index: 101; width: 12px; height: 12px; background: var(--box); border-top: 1px solid var(--line); border-left: 1px solid var(--line); rotate: 45deg; }
.bell summary { display: block; list-style: none; cursor: pointer; }
.bell summary::-webkit-details-marker { display: none; }
.bell .i { display: block; width: 30px; height: 30px; }
.bell em { position: absolute; top: -7px; right: -7px; min-width: 20px; border-radius: 20px; background: #c10f29; color: #fff; font: 600 11px/20px 'Poppins'; text-align: center; }
.notif { position: absolute; right: 0; top: 44px; z-index: 100; width: 280px; max-height: 320px; overflow-y: auto; padding: 14px; border-radius: 14px; background: var(--box); border: 1px solid var(--line); box-shadow: 0 12px 30px rgba(0,0,0,.2); }
.notif a { display: block; padding: 10px 0; border-bottom: 1px solid var(--line); }
.notif a:last-child { border-bottom: 0; }
.notif small, .notif p { display: block; color: var(--muted); }

/* ===== MENU AKUN ===== */
.akun { position: relative; }
.akun summary { display: flex; align-items: center; gap: 14px; list-style: none; cursor: pointer; }
.akun summary::-webkit-details-marker { display: none; }
.akun-menu { position: absolute; right: 0; top: 60px; z-index: 100; width: 240px; padding: 14px; border-radius: 14px; background: var(--box); border: 1px solid var(--line); box-shadow: 0 12px 30px rgba(0,0,0,.2); }
.akun-menu small { display: block; margin-bottom: 8px; padding-bottom: 10px; border-bottom: 1px solid var(--line); color: var(--muted); overflow-wrap: anywhere; }
.akun-menu a, .akun-menu button { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px; border: 0; border-radius: 8px; background: none; color: inherit; font: inherit; cursor: pointer; }
.akun-menu a:hover, .akun-menu button:hover { background: var(--soft); }
.akun-menu .keluar { color: #e0002d; }

/* buka dan tutup menu dengan halus */
.akun[open] .akun-menu, .bell[open] .notif, .bell[open]::after { animation: menuMasuk .25s cubic-bezier(.2,.8,.2,1) both; }
.akun.menutup .akun-menu, .bell.menutup .notif, .bell.menutup::after { animation: menuKeluar .18s ease-in both; }
.akun-menu a, .akun-menu button { transition: background-color .2s, translate .2s; }
.akun-menu a:hover, .akun-menu button:hover { translate: 3px 0; }
@keyframes menuMasuk  { from { opacity: 0; translate: 0 -10px; } to { opacity: 1; translate: 0 0; } }
@keyframes menuKeluar { from { opacity: 1; translate: 0 0; } to { opacity: 0; translate: 0 -10px; } }

.avatar { width: 48px; height: 48px; border-radius: 50%; background: #980b20; display: grid; place-items: center; overflow: hidden; }
.avatar svg { width: 28px; fill: #fff; }
.avatar img { width: 100%; height: 100%; object-fit: cover; }
.box { background: var(--box); border: 1px solid var(--line); border-radius: 18px; padding: 20px; box-shadow: 0 8px 20px rgba(120,10,30,.06); animation: muncul .7s var(--d, 0s) ease-out backwards; transition: translate .2s, box-shadow .2s; }
[data-theme="dark"] .box { box-shadow: none; }

/* ===== ANIMASI UMUM ===== */
.float { animation: melayang 4s ease-in-out infinite; }
#sg stop:first-child { animation: marunAtas 6s ease-in-out infinite alternate; }
#sg stop:last-child  { animation: marunBawah 6s ease-in-out infinite alternate; }
@keyframes muncul     { from { opacity: 0; translate: 0 30px; } to { opacity: 1; translate: 0 0; } }
@keyframes geser      { from { opacity: 0; translate: -30px 0; } to { opacity: 1; translate: 0 0; } }
@keyframes melayang   { 0%, 100% { translate: 0 0; } 50% { translate: 0 -10px; } }
@keyframes latar      { from { background-color: #1a0d10; } to { background-color: #2b070e; } }
@keyframes marunAtas  { from { stop-color: #a00c22; } to { stop-color: #3a070e; } }
@keyframes marunBawah { from { stop-color: #2a070d; } to { stop-color: #900b1f; } }

@@media (max-width: 760px) {
    .app { grid-template-columns: minmax(0, 1fr); }
    .side { padding: 20px 16px; }
    .side-foot { display: none; }
    nav { flex-direction: row; flex-wrap: wrap; margin-top: 14px; }
    .menu { width: auto; padding: 9px 12px; gap: 8px; font-size: 13px; }
    main { padding: 16px; }
    .user b { display: none; }
}
@@media (prefers-reduced-motion: reduce) {
    * { animation: none !important; transition: none !important; }
}
    </style>
    @stack('styles')
</head>
<body>
<div class="app">
    <aside class="side">
        <svg class="wave" viewBox="0 0 288 900" preserveAspectRatio="none" aria-hidden="true">
            <defs><linearGradient id="sg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#930b20"/><stop offset="1" stop-color="#4a0710"/></linearGradient></defs>
            <path d="M0 0H95C70 60 30 95 0 135Z" fill="url(#sg)"/>
            <path d="M0 0H55C40 35 20 60 0 80Z" fill="#c11731"/>
            <path d="M250 0H288V70C270 50 258 25 250 0Z" fill="#a50c23"/>
            <path d="M0 640C90 560 220 575 288 480V900H0Z" fill="url(#sg)"/>
            <path d="M150 610C220 590 260 610 288 520V700C260 640 210 600 150 610Z" fill="#8d0b1f"/>
            <path d="M0 780C90 800 150 840 190 900H0Z" fill="#9d0c21"/>
            <path d="M0 835C50 848 95 870 120 900H0Z" fill="#c8132d"/>
        </svg>
        <div class="logo"><svg viewBox="0 0 60 60" width="56" height="56"><rect x="2" y="9" width="48" height="49" rx="10" fill="#b30d26"/><path d="M14 31l11 12L55 8" stroke="#fff" stroke-width="7" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg><b>Manajemen<br>Tugas</b></div>
        <nav>
            <a class="menu {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"><svg class="i" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5.5 9.5V20h4.5v-6h4v6h4.5V9.5"/></svg> Dashboard</a>
            <a class="menu {{ request()->routeIs('tasks.index', 'tasks.show', 'tasks.edit') ? 'active' : '' }}" href="{{ Route::has('tasks.index') ? route('tasks.index') : '#' }}"><svg class="i" viewBox="0 0 24 24"><path d="M9 4H6v17h12V4h-3M9 3h6v3H9zM9 13l2 2 4-4"/></svg> Tugas Saya</a>
            <a class="menu {{ request()->routeIs('calendar') ? 'active' : '' }}" href="{{ Route::has('calendar') ? route('calendar') : '#' }}"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16v15H4zM4 10h16M8 3v5M16 3v5M8 14h1M12 14h1M16 14h1M8 17h1M12 17h1"/></svg> Kalender</a>
            @if (auth()->user()?->is_admin && Route::has('admin.index'))
                <a class="menu {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}"><svg class="i" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg> Admin</a>
            @endif
        </nav>
        <div class="side-foot"><svg class="art float" viewBox="0 0 200 180" aria-hidden="true">
<g transform="rotate(8 80 90)"><rect x="28" y="24" width="106" height="140" rx="12" fill="#b30d26"/><rect x="38" y="36" width="86" height="116" rx="6" fill="#fdf0f2"/><rect x="58" y="14" width="46" height="24" rx="6" fill="#c8102e"/>
<g fill="#b30d26"><rect x="47" y="55" width="20" height="20" rx="4"/><rect x="47" y="87" width="20" height="20" rx="4"/><rect x="47" y="119" width="20" height="20" rx="4"/></g>
<path d="M51 65l5 5 7-9M51 97l5 5 7-9M51 129l5 5 7-9" stroke="#fff" stroke-width="3" fill="none"/>
<path d="M74 62h42M74 94h42M74 126h32" stroke="#8d3a48" stroke-width="5" stroke-linecap="round"/><path d="M74 73h32M74 105h30M74 137h40" stroke="#e79aa6" stroke-width="4" stroke-linecap="round"/></g>
<circle cx="150" cy="125" r="38" fill="#fdf0f2" stroke="#b30d26" stroke-width="9"/><path d="M150 104v22h18" stroke="#6d0a18" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Kelola tugasmu<br>dengan mudah!</p></div>
    </aside>

    <main>
        <header>
            <div class="head-left">
                @hasSection('header')
                    @yield('header')
                @else
                    <div><h1>@yield('heading', 'Manajemen Tugas')</h1></div>
                @endif
            </div>
            <div class="user">
                @php $notif = auth()->user()?->dueSoonTasks() ?? collect(); @endphp
                <details class="bell">
                    <summary aria-label="Notifikasi"><svg class="i" viewBox="0 0 24 24"><path d="M6 17v-7a6 6 0 0 1 12 0v7l2 1H4zM10 21h4"/></svg>@if ($notif->isNotEmpty())<em>{{ $notif->count() }}</em>@endif</summary>
                    <div class="notif">
                        <strong>Pengingat Deadline</strong>
                        @forelse ($notif as $n)
                            @php $tgl = \Carbon\Carbon::parse($n->due_date); @endphp
                            <a href="{{ route('tasks.index') }}">
                                {{ $n->title }}
                                <small>{{ $tgl->lt(today()) ? 'Terlambat' : ($tgl->isToday() ? 'Hari ini' : 'Deadline') }} · {{ $tgl->format('d/m/Y') }}</small>
                            </a>
                        @empty
                            <p>{{ auth()->user()?->reminder_enabled ? 'Tidak ada tugas mendekati deadline.' : 'Pengingat sedang dimatikan.' }}</p>
                        @endforelse
                    </div>
                </details>
                <details class="akun">
                <summary aria-label="Menu akun">
                <span class="avatar">
                    @if (auth()->user()?->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil">
                    @else
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4.5"/><path d="M4 21c0-5 4-7 8-7s8 2 8 7z"/></svg>
                    @endif
                </span>
                <b>{{ auth()->user()->name ?? 'Pengguna' }}</b>
                </summary>
                <div class="akun-menu">
                    <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                    <a href="{{ Route::has('settings.index') ? route('settings.index') : '#' }}"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3.5"/><circle cx="12" cy="12" r="7"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg> Pengaturan</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="keluar"><svg class="i" viewBox="0 0 24 24"><path d="M10 4H4v16h6M9 12h12M17 8l4 4-4 4"/></svg> Logout</button>
                    </form>
                </div>
                </details>
            </div>
        </header>

        @yield('content')
    </main>
</div>

@if ($notif->isNotEmpty())
    <div class="toast" id="toast" role="status" data-kunci="toast-{{ auth()->id() }}-{{ $notif->pluck('id')->implode('-') }}" hidden>
        <a href="{{ route('tasks.index') }}">
            <strong>⏰ Pengingat Deadline</strong>
            <span>{{ $notif->first()->title }} · {{ \Carbon\Carbon::parse($notif->first()->due_date)->format('d/m/Y') }}</span>
            @if ($notif->count() > 1)
                <span>dan {{ $notif->count() - 1 }} tugas lainnya</span>
            @endif
        </a>
        <button type="button" aria-label="Tutup notifikasi" onclick="this.parentElement.hidden = true">&times;</button>
    </div>
@endif

<script>
// gelombang mengalir (sidebar + banner)
(() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const KUAT = 10, CEPAT = 0.0011;
    const paths = [...document.querySelectorAll('.wave > path')].map((el, i) => ({
        el, i, d: el.getAttribute('d'), box: el.ownerSVGElement.viewBox.baseVal
    }));
    function gerak(waktu) {
        const t = waktu * CEPAT;
        paths.forEach(({ el, i, d, box }) => {
            el.setAttribute('d', d.replace(/(-?[\d.]+) (-?[\d.]+)/g, (_, x, y) => {
                x = +x; y = +y;
                const dx = x > 0 && x < box.width ? KUAT * Math.sin(t + y * 0.011 + i * 1.7) : 0;
                const dy = y > 0 && y < box.height ? KUAT * 0.7 * Math.cos(t * 0.8 + x * 0.006 + i) : 0;
                return (x + dx).toFixed(1) + ' ' + (y + dy).toFixed(1);
            }));
        });
        requestAnimationFrame(gerak);
    }
    requestAnimationFrame(gerak);
})();

// munculkan notifikasi sekali per sesi, hilang sendiri setelah 8 detik
(() => {
    const toast = document.getElementById('toast');
    if (!toast) return;
    try {
        if (sessionStorage.getItem(toast.dataset.kunci)) return;
        sessionStorage.setItem(toast.dataset.kunci, '1');
    } catch (e) {}
    toast.hidden = false;
    setTimeout(() => { toast.hidden = true; }, 8000);
})();

// tutup lonceng dan menu akun (dengan animasi), termasuk saat klik di luarnya
function tutupMenu(d) {
    if (!d.open || d.classList.contains('menutup')) return;
    d.classList.add('menutup');
    setTimeout(() => { d.open = false; d.classList.remove('menutup'); }, 180);
}
document.addEventListener('click', e => {
    document.querySelectorAll('.bell, .akun').forEach(d => {
        if (!d.contains(e.target)) {
            tutupMenu(d);
        } else if (d.open && e.target.closest('summary')) {
            e.preventDefault();
            tutupMenu(d);
        }
    });
});
</script>
@stack('scripts')
</body>
</html>
