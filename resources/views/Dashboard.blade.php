@extends('layouts.app')

@php
    // Memakai data dari controller kalau ada. Kalau $tasks tidak dikirim, tampil data CONTOH.
    $contoh = !isset($tasks);
    $daftar = $contoh ? collect([
        (object) ['title' => 'Mengerjakan laporan akhir', 'priority' => 'tinggi', 'deadline' => date('Y-m-d')],
        (object) ['title' => 'Belajar untuk ujian', 'priority' => 'sedang', 'deadline' => date('Y-m-d', strtotime('+1 day'))],
        (object) ['title' => 'Membuat presentasi', 'priority' => 'rendah', 'deadline' => date('Y-m-d', strtotime('+3 days'))],
        (object) ['title' => 'Membaca materi AI', 'priority' => 'sedang', 'deadline' => date('Y-m-d', strtotime('+4 days'))],
    ]) : collect($tasks instanceof \Illuminate\Contracts\Pagination\Paginator ? $tasks->items() : $tasks);

    $sudah = fn ($t) => in_array(strtolower((string) ($t->status ?? '')), ['selesai', 'done', 'completed']) || !empty($t->is_completed);
    $tanggal = fn ($t) => $t->deadline ?? $t->due_date ?? $t->tenggat ?? null;

    $total   = $totalTugas   ?? ($contoh ? 12 : $daftar->count());
    $selesai = $tugasSelesai ?? ($contoh ? 5  : $daftar->filter($sudah)->count());
    $pending = $tugasPending ?? ($total - $selesai);
    $hariIni = $tugasHariIni ?? ($contoh ? 3  : $daftar->filter(fn ($t) => $tanggal($t) && date('Y-m-d', strtotime((string) $tanggal($t))) === date('Y-m-d'))->count());
    $persen  = $contoh ? 60 : ($total > 0 ? (int) round($selesai / $total * 100) : 0);
    $nama    = auth()->user()->name ?? 'Pengguna';
@endphp

@section('title', 'Dashboard - Manajemen Tugas')

@section('header')
    <label class="search"><svg class="i" viewBox="0 0 24 24"><circle cx="10" cy="10" r="6.5"/><path d="M15 15l6 6"/></svg><input id="cari" type="search" placeholder="Cari tugas..."></label>
@endsection

@push('styles')
<style>
.search { display: flex; align-items: center; gap: 14px; flex: 0 1 500px; min-width: 0; height: 50px; padding: 0 24px; border-radius: 30px; background: #f2e6e9; transition: box-shadow .2s; }
.search:focus-within { box-shadow: 0 0 0 3px rgba(200,16,46,.2); }
.search input { flex: 1; min-width: 0; border: 0; outline: 0; background: none; font: inherit; color: inherit; }

.alert-due { margin-bottom: 20px; padding: 14px 22px; border-radius: 16px; background: #fde2e6; border: 1px solid #f4b6c0; animation: muncul .6s ease-out both; }
.alert-due ul { margin: 8px 0 0 20px; }

.banner { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; min-height: 180px; border-radius: 20px; background: #fcd3d9; animation: muncul .7s ease-out both; }
.hello { position: relative; padding: 28px 40px; animation: geser .6s .2s ease-out both; }
.hello h1 { font-size: 44px; line-height: 1.25; }
.hello h1 span { color: #870a1d; }
.hello p { font-size: 18px; }
.hello i { display: block; width: 96px; height: 5px; border-radius: 5px; background: #c10f29; margin-top: 12px; }
.banner-art { position: relative; width: 190px; margin-right: 170px; }

.stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin: 22px 0; }
.stat { display: flex; align-items: center; gap: 20px; background: radial-gradient(130% 70% at 105% 115%, #f7c2ca 40%, #fce4e8 41% 65%, #fffafb 66%); }
.stat:hover { translate: 0 -4px; box-shadow: 0 14px 28px rgba(180,13,38,.18); }
.stat strong { font-size: 28px; line-height: 1.2; }
.round { width: 62px; height: 62px; flex: none; border-radius: 50%; display: grid; place-items: center; color: #fff; background: linear-gradient(135deg, #c8102e, #7d0818); }
.round .i { width: 32px; height: 32px; stroke-width: 2.4; }

.grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr); gap: 22px; }
.col { display: flex; flex-direction: column; gap: 22px; }
.head { display: flex; align-items: center; gap: 18px; margin-bottom: 10px; }
.head h2 { font-size: 20px; margin-right: auto; }
.chip { width: 38px; height: 38px; border-radius: 9px; background: #b30d26; color: #fff; display: grid; place-items: center; }
.red { color: #b30d26; stroke-width: 4; width: 28px; height: 28px; }
.more { color: #c10f29; font-weight: 600; transition: translate .2s; }
.more:hover { translate: 5px 0; }
.tasks { list-style: none; }
.tasks li { display: grid; grid-template-columns: 30px minmax(0, 1fr) 140px 90px 14px; align-items: center; gap: 14px; padding: 13px 0; border-bottom: 1px solid #f4e4e7; transition: background-color .2s; }
.tasks li:last-child { border: 0; }
.tasks li:hover { background-color: #fdeef1; }
.tasks li.empty { display: block; text-align: center; color: #75686b; }
.tasks li[hidden] { display: none; }
.dot { width: 28px; height: 28px; border-radius: 50%; border: 3px solid #cbc3c5; }
.done .dot { border-color: #b30d26; background: radial-gradient(#b30d26 45%, transparent 50%); }
.done .name { text-decoration: line-through; color: #8a7d80; }
.tag { display: inline-block; padding: 3px 13px; border-radius: 20px; font-size: 12.5px; background: #fbd3da; color: #9c0b21; }
.tag.rendah { background: #e6dee1; color: #2d2427; }
.date { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #4d4043; }
.date .i { width: 18px; height: 18px; }
.dots { font-weight: 700; font-size: 18px; }
.progress { display: flex; align-items: center; gap: 24px; }
.progress b { font-size: 24px; }
.track { flex: 1; height: 22px; border-radius: 20px; background: #fbd3da; overflow: hidden; }
.fill { height: 100%; border-radius: 20px; background: linear-gradient(90deg, #850818, #d3132e, #850818); background-size: 200% 100%; animation: isi 1.4s .6s ease-out backwards, kilau 4s linear infinite; }
.arrow { border: 0; background: none; color: #870a1d; font-size: 32px; line-height: 1; cursor: pointer; padding: 0 8px; }
h3 { text-align: center; font-size: 18px; margin-bottom: 6px; }
.calendar { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; row-gap: 2px; }
.calendar span { width: 32px; height: 32px; line-height: 32px; justify-self: center; border-radius: 50%; }
.calendar .day-name { width: 100%; border-radius: 0; background: #fbd3da; font-size: 13px; margin-bottom: 4px; }
.calendar .day-name:first-child { border-radius: 8px 0 0 8px; }
.calendar .day-name:nth-child(7) { border-radius: 0 8px 8px 0; }
.calendar .off { color: #b0a5a8; }
.calendar .today { background: #b30d26; color: #fff; font-weight: 600; }
.quote { display: flex; align-items: center; justify-content: space-between; gap: 12px; background: #fcd9de; text-align: center; font-style: italic; }
.quote span { color: #a50c23; font-size: 64px; line-height: .6; align-self: center; }
.quote .star { font-size: 30px; line-height: 1; }

#bg1 stop:last-child { animation: merahTengah 5s ease-in-out infinite alternate; }
.banner .gelap       { animation: gelap 6s ease-in-out infinite alternate; }
@keyframes isi         { from { width: 0; } }
@keyframes kilau       { from { background-position: 200% 0; } to { background-position: 0 0; } }
@keyframes merahTengah { from { stop-color: #e5304a; } to { stop-color: #8a0718; } }
@keyframes gelap       { from { fill: #4a0710; } to { fill: #1d0509; } }

@@media (max-width: 1100px) {
    .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .grid { grid-template-columns: minmax(0, 1fr); }
    .banner-art { margin-right: 30px; }
}
@@media (max-width: 760px) {
    .banner-art, .banner .wave { display: none; }
    .hello { padding: 24px; }
    .hello h1 { font-size: 30px; }
    .stats { gap: 12px; }
    .stat { flex-direction: column; align-items: flex-start; gap: 10px; }
    .tasks li { grid-template-columns: 30px minmax(0, 1fr) auto; }
    .tag-wrap, .dots { display: none; }
}

/* ===== TEMA GELAP khusus Dashboard ===== */
[data-theme="dark"] .search { background: #2a1a1f; }
[data-theme="dark"] .stat { background: radial-gradient(130% 70% at 105% 115%, #4a1a24 40%, #2d1219 41% 65%, #22131a 66%); }
[data-theme="dark"] .banner { background: #3a1119; }
[data-theme="dark"] #bg1 stop:first-child { stop-color: #3a1119; }
[data-theme="dark"] .alert-due { background: #3a1119; border-color: #6b2230; }
[data-theme="dark"] .hello h1 span,
[data-theme="dark"] .more,
[data-theme="dark"] .arrow { color: #ff6b81; }
[data-theme="dark"] .tasks li { border-bottom-color: #3b2a2e; }
[data-theme="dark"] .tasks li:hover { background-color: #2d1a21; }
[data-theme="dark"] .tasks li.empty { color: #b9a8ac; }
[data-theme="dark"] .dot { border-color: #6b5a5e; }
[data-theme="dark"] .tag { background: #4a1a24; color: #ffb3bf; }
[data-theme="dark"] .tag.rendah { background: #3b2a2e; color: #e5d6d9; }
[data-theme="dark"] .date { color: #cdbcc0; }
[data-theme="dark"] .track { background: #4a1a24; }
[data-theme="dark"] .calendar .day-name { background: #4a1a24; }
[data-theme="dark"] .calendar .off { color: #6b5a5e; }
[data-theme="dark"] .quote { background: #3a1119; }
</style>
@endpush

@section('content')
    {{-- Pengingat deadline (aktif kalau controller mengirim $dueSoon) --}}
    @if (isset($dueSoon) && $dueSoon->isNotEmpty())
        <div class="alert-due">
            <strong>⏰ {{ $dueSoon->count() }} tugas mendekati deadline</strong>
            <ul>
                @foreach ($dueSoon as $d)
                    <li>{{ $d->title ?? $d->judul ?? $d->nama_tugas ?? 'Tanpa judul' }} — {{ \Carbon\Carbon::parse($tanggal($d))->translatedFormat('d M Y') }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="banner">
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
        <div class="hello"><h1>Halo, <span>{{ $nama }}!</span></h1><p>Semangat mengelola tugas hari ini!</p><i></i></div>
        <svg class="art banner-art float" viewBox="0 0 200 180" aria-hidden="true">
<g transform="rotate(8 80 90)"><rect x="28" y="24" width="106" height="140" rx="12" fill="#b30d26"/><rect x="38" y="36" width="86" height="116" rx="6" fill="#fdf0f2"/><rect x="58" y="14" width="46" height="24" rx="6" fill="#c8102e"/>
<g fill="#b30d26"><rect x="47" y="55" width="20" height="20" rx="4"/><rect x="47" y="87" width="20" height="20" rx="4"/><rect x="47" y="119" width="20" height="20" rx="4"/></g>
<path d="M51 65l5 5 7-9M51 97l5 5 7-9M51 129l5 5 7-9" stroke="#fff" stroke-width="3" fill="none"/>
<path d="M74 62h42M74 94h42M74 126h32" stroke="#8d3a48" stroke-width="5" stroke-linecap="round"/><path d="M74 73h32M74 105h30M74 137h40" stroke="#e79aa6" stroke-width="4" stroke-linecap="round"/></g>
<circle cx="150" cy="125" r="38" fill="#fdf0f2" stroke="#b30d26" stroke-width="9"/><path d="M150 104v22h18" stroke="#6d0a18" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </section>

    <section class="stats">
        <div class="box stat" style="--d:0.1s"><span class="round"><svg class="i" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg></span><div><p>Total Tugas</p><strong>{{ $total }}</strong></div></div>
        <div class="box stat" style="--d:0.2s"><span class="round"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16v15H4zM4 10h16M8 3v5M16 3v5M8 14h1M12 14h1M16 14h1M8 17h1M12 17h1"/></svg></span><div><p>Tugas Pending</p><strong>{{ $pending }}</strong></div></div>
        <div class="box stat" style="--d:0.3s"><span class="round"><svg class="i" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg></span><div><p>Tugas Selesai</p><strong>{{ $selesai }}</strong></div></div>
        <div class="box stat" style="--d:0.4s"><span class="round"><svg class="i" viewBox="0 0 24 24"><path d="M6 3h12M6 21h12M8 3c0 5 8 6 8 9s-8 4-8 9M16 3c0 5-8 6-8 9s8 4 8 9"/></svg></span><div><p>Hari Ini</p><strong>{{ $hariIni }}</strong></div></div>
    </section>

    <div class="grid">
        <div class="col">
            <section class="box" style="--d:.45s">
                <div class="head"><span class="chip"><svg class="i" viewBox="0 0 24 24"><path d="M9 6h11M9 12h11M9 18h11M4 6h1M4 12h1M4 18h1"/></svg></span><h2>Tugas Terbaru</h2><a class="more" href="{{ Route::has('tasks.index') ? route('tasks.index') : '#' }}">Lihat Semua &rarr;</a></div>
                <ul class="tasks">
                    @forelse ($daftar->take(4) as $t)
                        @php
                            $prio = strtolower((string) ($t->priority ?? $t->prioritas ?? ''));
                            $prio = ['high' => 'tinggi', 'medium' => 'sedang', 'low' => 'rendah'][$prio] ?? $prio;
                            $tgl  = $tanggal($t) ? date('Y-m-d', strtotime((string) $tanggal($t))) : null;
                            $label = !$tgl ? '-' : ($tgl === date('Y-m-d') ? 'Hari Ini' : ($tgl === date('Y-m-d', strtotime('+1 day')) ? 'Besok' : date('d/m', strtotime($tgl))));
                        @endphp
                        <li class="{{ $sudah($t) ? 'done' : '' }}">
                            <span class="dot"></span>
                            <span class="name">{{ $t->title ?? $t->judul ?? $t->nama_tugas ?? 'Tanpa judul' }}</span>
                            <span class="tag-wrap">@if ($prio)<span class="tag {{ $prio }}">Prioritas {{ ucfirst($prio) }}</span>@endif</span>
                            <span class="date"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16v15H4zM4 10h16M8 3v5M16 3v5M8 14h1M12 14h1M16 14h1M8 17h1M12 17h1"/></svg> {{ $label }}</span>
                            <span class="dots">&#8942;</span>
                        </li>
                    @empty
                        <li class="empty">Belum ada tugas.</li>
                    @endforelse
                </ul>
            </section>
            <section class="box" style="--d:.55s">
                <div class="head"><svg class="i red" viewBox="0 0 24 24"><path d="M5 20v-5M12 20V10M19 20V4"/></svg><h2>Progress Tugas</h2></div>
                <div class="progress"><div class="track"><div class="fill" style="width: {{ $persen }}%"></div></div><b>{{ $persen }}%</b></div>
            </section>
        </div>
        <div class="col">
            <section class="box" style="--d:.5s">
                <div class="head"><span class="chip"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16v15H4zM4 10h16M8 3v5M16 3v5M8 14h1M12 14h1M16 14h1M8 17h1M12 17h1"/></svg></span><h2>Kalender</h2><button type="button" class="arrow" data-geser="-1" aria-label="Bulan sebelumnya">&#8249;</button><button type="button" class="arrow next" data-geser="1" aria-label="Bulan berikutnya">&#8250;</button></div>
                <h3 id="bulan"></h3>
                <div id="kalender" class="calendar"></div>
            </section>
            <section class="box quote" style="--d:.6s"><span>&ldquo;</span><p>&ldquo;Disiplin hari ini,<br>untuk hasil yang lebih baik nanti.&rdquo;</p><span class="star">&#10022;</span></section>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// pencarian di daftar yang tampil
document.getElementById('cari').addEventListener('input', e => {
    const kata = e.target.value.toLowerCase();
    document.querySelectorAll('.tasks li:not(.empty)').forEach(li => {
        li.hidden = !li.querySelector('.name').textContent.toLowerCase().includes(kata);
    });
});

// kalender
(() => {
    const kini = new Date();
    let tampil = new Date(kini.getFullYear(), kini.getMonth(), 1);
    const kotak = document.getElementById('kalender');

    function gambar() {
        const th = tampil.getFullYear(), bl = tampil.getMonth();
        document.getElementById('bulan').textContent =
            tampil.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        const awal = (tampil.getDay() + 6) % 7;
        const jumlah = Math.ceil((awal + new Date(th, bl + 1, 0).getDate()) / 7) * 7;
        let isi = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'].map(h => `<span class="day-name">${h}</span>`).join('');
        for (let i = 0; i < jumlah; i++) {
            const d = new Date(th, bl, i - awal + 1);
            const kelas = d.getMonth() !== bl ? 'off' : (d.toDateString() === kini.toDateString() ? 'today' : '');
            isi += `<span class="${kelas}">${d.getDate()}</span>`;
        }
        kotak.innerHTML = isi;
    }
    document.querySelectorAll('[data-geser]').forEach(b => b.addEventListener('click', () => {
        tampil.setMonth(tampil.getMonth() + Number(b.dataset.geser));
        gambar();
    }));
    gambar();
})();
</script>
@endpush
