@extends('layouts.app')

@section('title', 'Kalender | Manajemen Tugas')

@section('header')
    <div></div>
@endsection

@push('styles')
<style>
main { overflow: hidden; padding-bottom: 130px; }
main > header, .page-heading, .alert, .kal-grid { position: relative; z-index: 1; }
.wave.gelombang-bawah { position: absolute; inset: auto 0 0 0; width: 100%; height: 110px; pointer-events: none; }

.page-heading { overflow: hidden; display: flex; align-items: center; gap: 20px; min-height: 170px; padding: 28px 36px; margin-bottom: 24px; border-radius: 20px; background: #fcd3d9; animation: geser .6s ease-out both; }
.page-heading > div { position: relative; }
.page-heading > .wave { position: absolute; inset: 0; width: 100%; height: 100%; }
.heading-icon { width: 82px; height: 82px; border-radius: 25px; background: #fff0f2; display: grid; place-items: center; color: #b90025; font-size: 39px; box-shadow: 0 5px 18px rgba(175,0,35,.08); animation: melayang 4s ease-in-out infinite; }
.page-heading h2 { font-size: clamp(26px, 3vw, 38px); font-weight: 800; }
.page-heading h2 span { color: #bd0028; }
.page-heading p { color: #161012; font-size: 14px; margin-top: 5px; }

.alert { margin-bottom: 18px; padding: 12px 18px; border-radius: 12px; background: #dff2e6; color: #168044; font-size: 13px; }
.alert.gagal { background: #ffe2e7; color: #c00027; }

.add-btn { border: 0; border-radius: 15px; padding: 15px 22px; background: linear-gradient(90deg, #850818, #e0002d, #850818); background-size: 200% 100%; animation: kilau 4s linear infinite; color: #fff; font: 600 14px 'Poppins', sans-serif; cursor: pointer; box-shadow: 0 7px 15px rgba(190,0,35,.20); }
.filter-btn { border: 1px solid #e9e6e9; border-radius: 30px; padding: 12px 16px; background: #f5f4f6; color: #161012; font: 600 12px 'Poppins', sans-serif; cursor: pointer; white-space: nowrap; }

.task-title { font-weight: 600; }
.task-description { color: #82767b; font-size: 11px; margin-top: 4px; }
.status { display: inline-block; border-radius: 30px; padding: 8px 12px; font-size: 11px; font-weight: 600; white-space: nowrap; }
.pending { color: #c00027; background: #ffe2e7; }
.progress { color: #d87900; background: #fff0d9; }
.done { color: #168044; background: #dff2e6; }
.actions { display: flex; gap: 7px; }
.action-btn { border: 0; border-radius: 10px; width: 38px; height: 38px; cursor: pointer; font-size: 16px; background: #f0eff3; color: #161012; }
.delete-btn { color: #c00027; background: #ffe3e7; }

.kal-grid { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 22px; align-items: start; }
.kartu { padding: 20px; border: 1px solid var(--line); border-radius: 18px; background: var(--box); box-shadow: 0 8px 20px rgba(120,10,30,.06); animation: muncul .6s ease-out backwards; }
.kal-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.kal-head h3 { min-width: 170px; text-align: center; }
.kal-head .filter-btn { margin-left: auto; }
.nav-btn { width: 38px; height: 38px; border: 0; border-radius: 10px; background: #fbd3da; color: #870a1d; font-size: 24px; cursor: pointer; }
.kal { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; }
.nama { padding: 8px 0; background: #fbd3da; border-radius: 8px; text-align: center; font-size: 12px; font-weight: 600; }
.sel { min-height: 82px; padding: 6px; border: 1px solid #f4e4e7; border-radius: 10px; background: var(--box); color: var(--text); font: 12px 'Poppins', sans-serif; text-align: left; cursor: pointer; display: flex; flex-direction: column; gap: 3px; overflow: hidden; transition: translate .2s, background-color .2s; }
.sel:hover { translate: 0 -3px; background: #fdeef1; }
.sel.luar { color: #b0a5a8; }
.sel.kini b { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: #b30d26; color: #fff; }
.sel.pilih { border: 2px solid #b30d26; background: #fdeef1; }
.label { padding: 1px 6px; border-radius: 6px; font-size: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; background: #ffe2e7; color: #c00027; }
.label.proses { background: #fff0d9; color: #b86700; }
.label.selesai { background: #dff2e6; color: #168044; }
.penuh { width: 100%; margin: 14px 0; }
.item { display: flex; justify-content: space-between; gap: 10px; padding: 12px 0; border-top: 1px solid var(--line); }
.item[hidden] { display: none; }
.info { min-width: 0; }
.info .status { margin-top: 8px; }
#kosong { color: var(--muted); font-size: 13px; text-align: center; }

.modal { display: none; position: fixed; inset: 0; z-index: 20; place-items: center; padding: 20px; background: rgba(25,9,11,.6); }
.modal.show { display: grid; }
.modal-card { width: 100%; max-width: 440px; max-height: 90vh; overflow-y: auto; padding: 28px; border-radius: 20px; background: var(--box); color: var(--text); animation: muncul .3s ease-out; }
.modal-card h3 { margin-bottom: 18px; color: #bd0028; }
.form-group { margin-bottom: 14px; }
.form-group label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; }
.form-group input, .form-group textarea, .form-group select { width: 100%; padding: 11px 14px; border: 1px solid var(--line); border-radius: 12px; background: var(--input); color: var(--text); font: inherit; font-size: 13px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; }
.cancel-btn, .save-btn { padding: 11px 22px; border: 0; border-radius: 12px; font: inherit; font-weight: 600; cursor: pointer; }
.cancel-btn { background: var(--soft); color: var(--text); }
.save-btn { background: #bd0028; color: #fff; }

#bg1 stop:last-child { animation: merahTengah 5s ease-in-out infinite alternate; }
.page-heading .gelap { animation: gelap 6s ease-in-out infinite alternate; }
@keyframes kilau       { from { background-position: 200% 0; } to { background-position: 0 0; } }
@keyframes merahTengah { from { stop-color: #e5304a; } to { stop-color: #8a0718; } }
@keyframes gelap       { from { fill: #4a0710; } to { fill: #1d0509; } }

@@media (max-width: 1100px) { .kal-grid { grid-template-columns: minmax(0, 1fr); } }
@@media (max-width: 700px) {
    .page-heading > .wave { display: none; }
    .sel { min-height: 54px; }
    .label { height: 6px; font-size: 0; }
}

/* ===== TEMA GELAP ===== */
[data-theme="dark"] .page-heading { background: #3a1119; }
[data-theme="dark"] #bg1 stop:first-child { stop-color: #3a1119; }
[data-theme="dark"] .heading-icon { background: #22131a; }
[data-theme="dark"] .page-heading p { color: #f3e9eb; }
[data-theme="dark"] .filter-btn { background: #2a1a1f; border-color: #3b2a2e; }
[data-theme="dark"] .action-btn { background: #2a1a1f; }
[data-theme="dark"] .delete-btn { background: #3a1119; color: #ff8fa0; }
[data-theme="dark"] .nav-btn, [data-theme="dark"] .nama { background: #4a1a24; color: #f3e9eb; }
[data-theme="dark"] .sel { border-color: #3b2a2e; }
[data-theme="dark"] .sel:hover, [data-theme="dark"] .sel.pilih { background: #3a1119; }
[data-theme="dark"] .sel.luar { color: #6b5a5e; }
[data-theme="dark"] .label { background: #4a1a24; color: #ffb3bf; }
[data-theme="dark"] .label.proses { background: #4a3210; color: #ffcf8a; }
[data-theme="dark"] .label.selesai { background: #14341f; color: #86efac; }
[data-theme="dark"] .pending { background: #4a1a24; color: #ffb3bf; }
[data-theme="dark"] .progress { background: #4a3210; color: #ffcf8a; }
[data-theme="dark"] .done { background: #14341f; color: #86efac; }
[data-theme="dark"] .gelombang-bawah path:nth-child(1) { fill: #2a0c12; }
[data-theme="dark"] .gelombang-bawah path:nth-child(2) { fill: #3a1119; }
</style>
@endpush

@section('content')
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
            <h2>Kalender <span>Tugas</span></h2>
            <p>Lihat deadline tugasmu per tanggal.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert gagal">{{ $errors->first() }}</div>
    @endif

    <div class="kal-grid">
        <section class="kartu">
            <div class="kal-head">
                <button type="button" class="nav-btn" onclick="geserBulan(-1)" aria-label="Bulan sebelumnya">‹</button>
                <h3 id="judulBulan"></h3>
                <button type="button" class="nav-btn" onclick="geserBulan(1)" aria-label="Bulan berikutnya">›</button>
                <button type="button" class="filter-btn" onclick="keHariIni()">Hari Ini</button>
            </div>
            <div class="kal" id="kal"></div>
        </section>
        <section class="kartu">
            <h3 id="judulTanggal"></h3>
            <button type="button" class="add-btn penuh" onclick="openModal()">＋ Tambah Tugas</button>
            <div id="daftarHari">
                @foreach ($tasks as $task)
                    @php $tgl = $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : ''; @endphp
                    <div class="item" data-tgl="{{ $tgl }}" data-judul="{{ $task->title }}" data-warna="{{ $task->status }}">
                        <div class="info">
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-description">{{ $task->matkul }}</div>
                            <span class="status {{ $task->status === 'selesai' ? 'done' : ($task->status === 'proses' ? 'progress' : 'pending') }}">{{ $task->status === 'selesai' ? 'Selesai' : ($task->status === 'proses' ? 'Dalam Proses' : 'Belum Selesai') }}</span>
                        </div>
                        <div class="actions">
                            <button type="button" class="action-btn" aria-label="Edit"
                                data-url="{{ route('tasks.update', $task->id) }}"
                                data-title="{{ $task->title }}"
                                data-matkul="{{ $task->matkul }}"
                                data-description="{{ $task->description }}"
                                data-deadline="{{ $tgl }}"
                                data-status="{{ $task->status }}"
                                onclick="editTask(this)">✎</button>
                            <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn" aria-label="Hapus">▤</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <p id="kosong">Tidak ada tugas di tanggal ini.</p>
        </section>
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

    {{-- gelombang di bagian bawah halaman (ikut dianimasikan oleh layout) --}}
    <svg class="wave gelombang-bawah" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 60C200 10 400 110 600 60C800 10 1000 110 1200 50V120H0Z" fill="#fce4e8"/>
        <path d="M0 85C250 45 400 115 650 80C900 45 1000 110 1200 80V120H0Z" fill="#f7c2ca"/>
        <path d="M0 105C200 85 450 115 700 100C950 85 1050 110 1200 100V120H0Z" fill="#c8102e"/>
    </svg>
@endsection

@push('scripts')
<script>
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
        document.getElementById('taskDeadline').value = dipilih;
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

    const iso = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    const hariIni = new Date();
    let dipilih = iso(hariIni);
    let bulan = new Date(hariIni.getFullYear(), hariIni.getMonth(), 1);
    const items = [...document.querySelectorAll('.item')];

    function gambar() {
        const th = bulan.getFullYear(), bl = bulan.getMonth();
        document.getElementById('judulBulan').textContent = bulan.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        const kal = document.getElementById('kal');
        kal.innerHTML = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'].map(h => `<div class="nama">${h}</div>`).join('');
        const awal = (bulan.getDay() + 6) % 7;
        const jumlah = Math.ceil((awal + new Date(th, bl + 1, 0).getDate()) / 7) * 7;

        for (let i = 0; i < jumlah; i++) {
            const d = new Date(th, bl, i - awal + 1);
            const kunci = iso(d);
            const sel = document.createElement('button');
            sel.type = 'button';
            sel.className = 'sel' + (d.getMonth() !== bl ? ' luar' : '') + (kunci === iso(hariIni) ? ' kini' : '') + (kunci === dipilih ? ' pilih' : '');
            sel.innerHTML = `<b>${d.getDate()}</b>`;
            items.filter(x => x.dataset.tgl === kunci).forEach(x => {
                const label = document.createElement('span');
                label.className = 'label ' + x.dataset.warna;
                label.textContent = x.dataset.judul;
                sel.appendChild(label);
            });
            sel.onclick = () => { dipilih = kunci; bulan = new Date(d.getFullYear(), d.getMonth(), 1); gambar(); };
            kal.appendChild(sel);
        }

        document.getElementById('judulTanggal').textContent = new Date(dipilih + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        let ada = false;
        items.forEach(x => { x.hidden = x.dataset.tgl !== dipilih; if (!x.hidden) ada = true; });
        document.getElementById('kosong').hidden = ada;
    }

    function geserBulan(n) { bulan.setMonth(bulan.getMonth() + n); gambar(); }
    function keHariIni() { dipilih = iso(hariIni); bulan = new Date(hariIni.getFullYear(), hariIni.getMonth(), 1); gambar(); }
    gambar();

    // buka popup tambah tugas kalau datang dari menu "Tambah Tugas" di halaman lain
    if (new URLSearchParams(location.search).has('tambah')) openModal();

    // tutup popup dengan Esc
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
