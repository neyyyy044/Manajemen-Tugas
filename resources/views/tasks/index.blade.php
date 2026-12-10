<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas | Manajemen Tugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f3f3f6; color: #171313; min-height: 100vh; padding: 25px; }
        .app { max-width: 1500px; min-height: 850px; margin: auto; display: flex; overflow: hidden; border-radius: 28px; background: #fff; box-shadow: 0 15px 45px rgba(0,0,0,.10); }
        .main { flex: 1; min-width: 0; padding: 40px 38px; position: relative; background: radial-gradient(circle at 100% 0%, #f9dfe5 0, #f9dfe5 150px, transparent 151px), #fff; }

        .topbar { display: flex; justify-content: flex-end; margin-bottom: 45px; }
        .profile { display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px; }
        .avatar { width: 39px; height: 39px; border-radius: 50%; display: grid; place-items: center; background: #260b10; color: #fff; font-size: 19px; }

        .page-heading { display: flex; align-items: center; gap: 20px; margin-bottom: 38px; }
        .heading-icon { width: 82px; height: 82px; border-radius: 25px; background: #fff0f2; display: grid; place-items: center; color: #b90025; font-size: 39px; box-shadow: 0 5px 18px rgba(175,0,35,.08); }
        .page-heading h2 { font-size: clamp(26px, 3vw, 38px); font-weight: 800; }
        .page-heading h2 span { color: #bd0028; }
        .page-heading p { color: #77717a; font-size: 14px; margin-top: 5px; }

        .alert { margin-bottom: 18px; padding: 12px 18px; border-radius: 12px; background: #dff2e6; color: #168044; font-size: 13px; }
        .alert.gagal { background: #ffe2e7; color: #c00027; }

        .toolbar { display: flex; align-items: center; gap: 13px; flex-wrap: wrap; margin-bottom: 28px; }
        .add-btn { border: 0; border-radius: 15px; padding: 15px 22px; background: linear-gradient(120deg, #e0002d, #a90024); color: #fff; font: 600 14px 'Poppins', sans-serif; cursor: pointer; box-shadow: 0 7px 15px rgba(190,0,35,.20); }
        .search-box { flex: 1; min-width: 180px; display: flex; align-items: center; gap: 10px; padding: 13px 16px; border: 1px solid #e5e1e5; border-radius: 15px; background: #fff; }
        .search-box input { width: 100%; border: 0; outline: 0; font: 13px 'Poppins', sans-serif; }
        .filters { display: flex; gap: 8px; }
        .filter-btn { border: 1px solid #e9e6e9; border-radius: 30px; padding: 12px 16px; background: #f5f4f6; font: 600 12px 'Poppins', sans-serif; cursor: pointer; white-space: nowrap; }
        .filter-btn.active { color: #fff; background: #bd0028; border-color: #bd0028; }

        .table-wrap { width: 100%; overflow-x: auto; border: 1px solid #e9e4e8; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        thead { background: #f4f2f5; }
        th { padding: 18px 13px; font-size: 13px; text-align: left; }
        td { padding: 17px 13px; border-top: 1px solid #eee9ed; font-size: 13px; }
        th:first-child, td:first-child { text-align: center; width: 55px; }
        .task-title { font-weight: 600; }
        .task-description { color: #82767b; font-size: 11px; margin-top: 4px; }
        .deadline { white-space: nowrap; color: #4d4146; }
        .status { display: inline-block; border-radius: 30px; padding: 8px 12px; font-size: 11px; font-weight: 600; white-space: nowrap; }
        .pending { color: #c00027; background: #ffe2e7; }
        .progress { color: #d87900; background: #fff0d9; }
        .done { color: #168044; background: #dff2e6; }
        .actions { display: flex; gap: 7px; }
        .action-btn { border: 0; border-radius: 10px; width: 38px; height: 38px; cursor: pointer; font-size: 16px; background: #f0eff3; }
        .delete-btn { color: #c00027; background: #ffe3e7; }
        .table-footer { padding: 18px 20px; border-top: 1px solid #eee9ed; color: #716b75; font-size: 12px; }

        @media (max-width: 1000px) {
            body { padding: 12px; }
            .main { padding: 30px 22px; }
        }
        @media (max-width: 700px) {
            .app { flex-direction: column; border-radius: 18px; }
            .main { padding: 25px 16px 120px; }
            .add-btn, .search-box { width: 100%; flex: none; }
            .filters { width: 100%; overflow-x: auto; }
        }
    </style>
</head>
<body>
<div class="app">

    <style>
/* ===== SIDEBAR ===== */
.side { position: relative; overflow: hidden; flex: 0 0 250px; display: flex; flex-direction: column; background: #1a0d10; color: #fff; padding: 36px 20px 24px; animation: latar 6s ease-in-out infinite alternate; }
.side .wave { position: absolute; inset: 0; width: 100%; height: 100%; }
.side > :not(.wave) { position: relative; }
.logo { display: flex; align-items: center; gap: 14px; font-size: 17px; line-height: 1.4; padding-bottom: 26px; border-bottom: 1px solid #3b2a2e; animation: geser .6s ease-out both; }
.side nav { display: flex; flex-direction: column; gap: 6px; margin-top: 24px; }
.menu { display: flex; align-items: center; gap: 16px; width: 100%; padding: 13px 20px; border: 0; border-radius: 10px; background: none; color: #fff; font: inherit; text-decoration: none; cursor: pointer; transition: translate .2s, background-color .2s; }
.menu:hover { background-color: rgba(200,16,46,.3); translate: 5px 0; }
.menu.active { background: linear-gradient(90deg, #980b20, #cd112d); font-weight: 600; }
.i { width: 22px; height: 22px; flex: none; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.side-foot { margin-top: auto; text-align: center; font-style: italic; line-height: 1.7; transform: rotate(-5deg); }

/* ===== EFEK DAFTAR TUGAS ===== */
.main { overflow: hidden; padding-bottom: 120px; }
.main > :not(.gelombang-bawah) { position: relative; z-index: 1; }
.gelombang-bawah { position: absolute; left: 0; bottom: 0; width: 100%; height: 110px; pointer-events: none; }
.page-heading { animation: geser .6s ease-out both; }
.heading-icon { animation: melayang 4s ease-in-out infinite; }
.toolbar { animation: muncul .6s .1s ease-out backwards; }
.table-wrap { background: #fff; animation: muncul .6s .2s ease-out backwards; }
.add-btn, .filter-btn.active, .page-btn.current { background: linear-gradient(90deg, #850818, #e0002d, #850818); background-size: 200% 100%; animation: kilau 4s linear infinite; }
thead { background: transparent; }
thead tr { background: linear-gradient(90deg, #f4f2f5, #fbd3da, #f4f2f5); background-size: 200% 100%; animation: kilau 6s linear infinite; }
tbody tr { transition: background-color .2s; }
tbody tr:hover { background-color: #fdeef1; }

/* ===== MODAL TAMBAH / EDIT ===== */
.modal { display: none; position: fixed; inset: 0; z-index: 20; place-items: center; padding: 20px; background: rgba(25,9,11,.6); }
.modal.show { display: grid; }
.modal-card { width: 100%; max-width: 440px; max-height: 90vh; overflow-y: auto; padding: 28px; border-radius: 20px; background: #fff; animation: muncul .3s ease-out; }
.modal-card h3 { margin-bottom: 18px; color: #bd0028; }
.form-group { margin-bottom: 14px; }
.form-group label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; }
.form-group input, .form-group textarea, .form-group select { width: 100%; padding: 11px 14px; border: 1px solid #e5e1e5; border-radius: 12px; font: inherit; font-size: 13px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; }
.cancel-btn, .save-btn { padding: 11px 22px; border: 0; border-radius: 12px; font: inherit; font-weight: 600; cursor: pointer; }
.save-btn { background: #bd0028; color: #fff; }

@keyframes latar    { from { background-color: #1a0d10; } to { background-color: #2b070e; } }
@keyframes geser    { from { opacity: 0; translate: -30px 0; } to { opacity: 1; translate: 0 0; } }
@keyframes muncul   { from { opacity: 0; translate: 0 30px; } to { opacity: 1; translate: 0 0; } }
@keyframes melayang { 0%, 100% { translate: 0 0; } 50% { translate: 0 -8px; } }
@keyframes kilau    { from { background-position: 200% 0; } to { background-position: 0 0; } }

@@media (max-width: 700px) {
    .side { flex: none; padding: 20px 16px; }
    .side-foot { display: none; }
    .side nav { flex-direction: row; flex-wrap: wrap; margin-top: 14px; }
    .menu { width: auto; padding: 9px 12px; gap: 8px; font-size: 13px; }
}
@@media (prefers-reduced-motion: reduce) {
    * { animation: none !important; transition: none !important; }
}
</style>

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
            <a class="menu" href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"><svg class="i" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5.5 9.5V20h4.5v-6h4v6h4.5V9.5"/></svg> Dashboard</a>
            <a class="menu active" href="{{ Route::has('tasks.index') ? route('tasks.index') : '#' }}"><svg class="i" viewBox="0 0 24 24"><path d="M9 4H6v17h12V4h-3M9 3h6v3H9zM9 13l2 2 4-4"/></svg> Tugas Saya</a>
            <a class="menu " href="#" onclick="openModal(); return false;"><svg class="i" viewBox="0 0 24 24"><path d="M12 4v16M4 12h16"/></svg> Tambah Tugas</a>
            <a class="menu " href="{{ Route::has('calendar') ? route('calendar') : '#' }}"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16v15H4zM4 10h16M8 3v5M16 3v5M8 14h1M12 14h1M16 14h1M8 17h1M12 17h1"/></svg> Kalender</a>
            <a class="menu " href="{{ Route::has('settings') ? route('settings') : '#' }}"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3.5"/><circle cx="12" cy="12" r="7"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg> Pengaturan</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu"><svg class="i" viewBox="0 0 24 24"><path d="M10 4H4v16h6M9 12h12M17 8l4 4-4 4"/></svg> Logout</button>
            </form>
        </nav>
        <div class="side-foot"><svg class="art float" viewBox="0 0 200 180" aria-hidden="true">
<g transform="rotate(8 80 90)"><rect x="28" y="24" width="106" height="140" rx="12" fill="#b30d26"/><rect x="38" y="36" width="86" height="116" rx="6" fill="#fdf0f2"/><rect x="58" y="14" width="46" height="24" rx="6" fill="#c8102e"/>
<g fill="#b30d26"><rect x="47" y="55" width="20" height="20" rx="4"/><rect x="47" y="87" width="20" height="20" rx="4"/><rect x="47" y="119" width="20" height="20" rx="4"/></g>
<path d="M51 65l5 5 7-9M51 97l5 5 7-9M51 129l5 5 7-9" stroke="#fff" stroke-width="3" fill="none"/>
<path d="M74 62h42M74 94h42M74 126h32" stroke="#8d3a48" stroke-width="5" stroke-linecap="round"/><path d="M74 73h32M74 105h30M74 137h40" stroke="#e79aa6" stroke-width="4" stroke-linecap="round"/></g>
<circle cx="150" cy="125" r="38" fill="#fdf0f2" stroke="#b30d26" stroke-width="9"/><path d="M150 104v22h18" stroke="#6d0a18" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Kelola tugasmu<br>dengan mudah!</p></div>
    </aside>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // gelombang di bagian bawah daftar tugas
    document.querySelector('.main').insertAdjacentHTML('beforeend',
        `<svg class="wave gelombang-bawah" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 60C200 10 400 110 600 60C800 10 1000 110 1200 50V120H0Z" fill="#fce4e8"/>
            <path d="M0 85C250 45 400 115 650 80C900 45 1000 110 1200 80V120H0Z" fill="#f7c2ca"/>
            <path d="M0 105C200 85 450 115 700 100C950 85 1050 110 1200 100V120H0Z" fill="#c8102e"/>
        </svg>`);

    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const paths = [...document.querySelectorAll('.wave > path')].map((el, i) => ({
        el, i, d: el.getAttribute('d'), box: el.ownerSVGElement.viewBox.baseVal
    }));
    function gerak(waktu) {
        const t = waktu * 0.0012;
        paths.forEach(({ el, i, d, box }) => {
            el.setAttribute('d', d.replace(/(-?[\d.]+) (-?[\d.]+)/g, (_, x, y) => {
                x = +x; y = +y;
                const dx = x > 0 && x < box.width ? 10 * Math.sin(t + y * 0.011 + i * 1.7) : 0;
                const dy = y > 0 && y < box.height ? 7 * Math.cos(t * 0.8 + x * 0.006 + i) : 0;
                return (x + dx).toFixed(1) + ' ' + (y + dy).toFixed(1);
            }));
        });
        requestAnimationFrame(gerak);
    }
    requestAnimationFrame(gerak);
});
</script>
<style>
body { padding: 0; background: #fdf6f7; }
.app { display: grid; grid-template-columns: 250px minmax(0, 1fr); max-width: none; min-height: 100vh; margin: 0; border-radius: 0; box-shadow: none; }
.side-foot { padding-top: 24px; transform: none; font-style: normal; }
.side-foot .art { width: 160px; }
.side-foot p { font-style: italic; font-size: 16px; transform: rotate(-5deg); }
.main { padding: 24px 24px 130px; background: radial-gradient(520px 190px at 100% 0, #f9d5db 45%, #fce6ea 46% 70%, transparent 71%) no-repeat, #fdf6f7; }
.topbar { margin-bottom: 24px; }
.avatar { background: #980b20; }
.page-heading { position: relative; overflow: hidden; min-height: 170px; padding: 28px 36px; margin-bottom: 24px; border-radius: 20px; background: #fcd3d9; }
.page-heading > div { position: relative; }
.page-heading > .wave { position: absolute; inset: 0; width: 100%; height: 100%; }
.page-heading p { color: #161012; }
.float { animation: melayang 4s ease-in-out infinite; }
#sg stop:first-child  { animation: marunAtas 6s ease-in-out infinite alternate; }
#sg stop:last-child   { animation: marunBawah 6s ease-in-out infinite alternate; }
#bg1 stop:last-child  { animation: merahTengah 5s ease-in-out infinite alternate; }
.page-heading .gelap        { animation: gelap 6s ease-in-out infinite alternate; }
@keyframes muncul      { from { opacity: 0; translate: 0 30px; } to { opacity: 1; translate: 0 0; } }
@keyframes geser       { from { opacity: 0; translate: -30px 0; } to { opacity: 1; translate: 0 0; } }
@keyframes melayang    { 0%, 100% { translate: 0 0; } 50% { translate: 0 -10px; } }
@keyframes isi         { from { width: 0; } }
@keyframes kilau       { from { background-position: 200% 0; } to { background-position: 0 0; } }
@keyframes latar       { from { background-color: #1a0d10; } to { background-color: #2b070e; } }
@keyframes marunAtas   { from { stop-color: #a00c22; } to { stop-color: #3a070e; } }
@keyframes marunBawah  { from { stop-color: #2a070d; } to { stop-color: #900b1f; } }
@keyframes merahTengah { from { stop-color: #e5304a; } to { stop-color: #8a0718; } }
@keyframes gelap       { from { fill: #4a0710; } to { fill: #1d0509; } }

@@media (max-width: 700px) {
    .app { grid-template-columns: minmax(0, 1fr); }
    .side-foot, .page-heading > .wave { display: none; }
}
@@media (prefers-reduced-motion: reduce) { * { animation: none !important; } #sg stop, #bg1 stop { animation: none !important; } }
</style>


    <main class="main">
        <div class="topbar">
            <div class="profile">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="page-heading">
            <svg class="wave" viewBox="0 0 1254 180" preserveAspectRatio="none" aria-hidden="true">
                <defs><linearGradient id="bg1" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fcd3d9"/><stop offset="1" stop-color="#d8344c"/></linearGradient></defs>
                <path d="M400 180C520 130 560 30 720 0H1254V180Z" fill="url(#bg1)"/>
                <path class="gelap" d="M700 0C650 40 690 100 650 180H1254V0Z" fill="#4a0710"/>
                <path d="M430 180C560 80 690 90 820 180Z" fill="#a50c23"/>
                <path d="M500 180C590 120 680 125 760 180Z" fill="#240508"/>
                <path d="M900 180C1000 120 1060 10 1180 0H1254V180Z" fill="#d3162f"/>
                <path d="M1000 180C1060 80 1180 110 1254 20V180Z" fill="#b30d26"/>
                <path d="M1070 180C1120 120 1200 140 1254 90V180Z" fill="#5c0813"/>
            </svg>
            <div class="heading-icon">✓</div>
            <div>
                <h2>Daftar <span>Tugas</span></h2>
                <p>Kelola dan pantau tugas-tugasmu di sini.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert gagal">{{ $errors->first() }}</div>
        @endif

        <div class="toolbar">
            <select id="filterMatkul" class="filter-btn" onchange="filterTasks()">
                <option value="">Semua Matkul</option>
                @foreach ($tasks->pluck('matkul')->filter()->unique()->sort() as $m)
                    <option value="{{ $m }}">{{ $m }}</option>
                @endforeach
            </select>
            <button type="button" class="add-btn" onclick="openModal()">＋ Tambah Tugas</button>
            <div class="search-box">
                <span>⌕</span>
                <input type="text" id="searchInput" placeholder="Cari tugas..." oninput="filterTasks()">
            </div>
            <div class="filters">
                <button type="button" class="filter-btn active" onclick="setFilter('semua', this)">Semua</button>
                <button type="button" class="filter-btn" onclick="setFilter('belum', this)">◯ Belum Selesai</button>
                <button type="button" class="filter-btn" onclick="setFilter('selesai', this)">✓ Selesai</button>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>No.</th><th>Judul Tugas</th><th>Deadline</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody id="taskTable">
                    @forelse ($tasks as $task)
                        <tr class="task-row" data-status="{{ $task->status }}" data-matkul="{{ $task->matkul }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="task-title">{{ $task->title }}</div>
                                <div class="task-description">{{ $task->matkul }}</div>
                            </td>
                            <td class="deadline">▦ {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->locale('id')->translatedFormat('j M Y') : '-' }}</td>
                            <td>
                                @if ($task->status === 'selesai')
                                    <span class="status done">✓ Selesai</span>
                                @elseif ($task->status === 'proses')
                                    <span class="status progress">● Dalam Proses</span>
                                @else
                                    <span class="status pending">● Belum Selesai</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <button type="button" class="action-btn" aria-label="Edit"
                                        data-url="{{ route('tasks.update', $task->id) }}"
                                        data-title="{{ $task->title }}"
                                        data-description="{{ $task->description }}"
                                        data-deadline="{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('Y-m-d') : '' }}"
                                        data-status="{{ $task->status }}"
                                        data-matkul="{{ $task->matkul }}"
                                        onclick="editTask(this)">✎</button>
                                    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete-btn" aria-label="Hapus">▤</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada tugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer" id="taskCount">Menampilkan {{ $tasks->count() }} dari {{ $tasks->count() }} tugas</div>
        </div>
    </main>
</div>

<div class="modal" id="taskModal">
    <div class="modal-card">
        <h3 id="modalTitle">Tambah Tugas</h3>
        <form id="taskForm" method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="form-group">
                <label for="taskTitle">Judul Tugas</label>
                <input type="text" name="title" id="taskTitle" maxlength="255" required>
            </div>
            <div class="form-group">
                <label for="taskMatkul">Mata Kuliah</label>
                <select name="matkul" id="taskMatkul" required>
                    <option value="">-- Pilih Matkul --</option>
                    @foreach ([
                        'Pemrograman Web Framework',
                        'Sistem Basis Data',
                        'Sistem Operasi',
                        'Interaksi Manusia & Komputer',
                        'Struktur Data',
                        'Pemrograman berorientasi Web',
                        'Sistem Digital',
                        'Matematika Diskrit',
                    ] as $matkul)
                        <option value="{{ $matkul }}">{{ $matkul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="taskDescription">Deskripsi</label>
                <textarea name="description" id="taskDescription" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="taskDeadline">Deadline</label>
                <input type="date" name="deadline" id="taskDeadline" required>
            </div>
            <div class="form-group">
                <label for="taskStatus">Status</label>
                <select name="status" id="taskStatus">
                    <option value="belum">Belum Selesai</option>
                    <option value="proses">Dalam Proses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeModal()">Batal</button>
                <button type="submit" class="save-btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentFilter = 'semua';
    const form = document.getElementById('taskForm');
    const storeUrl = form.getAttribute('action');

    function tampilkanModal(judul, url, method) {
        document.getElementById('modalTitle').textContent = judul;
        form.setAttribute('action', url);
        document.getElementById('formMethod').value = method;
        document.getElementById('taskModal').classList.add('show');
    }

    function openModal() {
        form.reset();
        tampilkanModal('Tambah Tugas', storeUrl, 'POST');
    }

    function editTask(button) {
        const data = button.dataset;
        document.getElementById('taskTitle').value = data.title;
        document.getElementById('taskDescription').value = data.description;
        document.getElementById('taskDeadline').value = data.deadline;
        document.getElementById('taskStatus').value = data.status;
        document.getElementById('taskMatkul').value = data.matkul;
        tampilkanModal('Edit Tugas', data.url, 'PUT');
    }

    function closeModal() {
        document.getElementById('taskModal').classList.remove('show');
    }

    function setFilter(filter, button) {
        currentFilter = filter;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        button.classList.add('active');
        filterTasks();
    }

    function filterTasks() {
        const keyword = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('.task-row');
        let tampil = 0;

        rows.forEach(row => {
            const teks = row.cells[1].textContent.toLowerCase();
            const cocok = currentFilter === 'semua' ||
                (currentFilter === 'selesai') === (row.dataset.status === 'selesai');
            const matkul = document.getElementById('filterMatkul').value;
            const lihat = teks.includes(keyword) && cocok && (!matkul || row.dataset.matkul === matkul);
            row.style.display = lihat ? '' : 'none';
            if (lihat) tampil++;
        });

        document.getElementById('taskCount').textContent = `Menampilkan ${tampil} dari ${rows.length} tugas`;
    }

    // tutup popup dengan Esc
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>
