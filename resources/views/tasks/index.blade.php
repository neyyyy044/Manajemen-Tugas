@extends('layouts.app')

@section('title', 'Daftar Tugas | Manajemen Tugas')

@section('header')
    <div></div>
@endsection

@php
    $daftarMatkul = [
        'Pemrograman Web Framework',
        'Sistem Basis Data',
        'Sistem Operasi',
        'Interaksi Manusia & Komputer',
        'Struktur Data',
        'Pemrograman berorientasi Web',
        'Sistem Digital',
        'Matematika Diskrit',
    ];
    $bulanSingkat = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $pref = auth()->user();
@endphp

@push('styles')
<style>
main { overflow: hidden; padding-bottom: 130px; }
main > header, .page-heading, .alert, .toolbar, .table-wrap { position: relative; z-index: 1; }
.wave.gelombang-bawah { position: absolute; inset: auto 0 0 0; width: 100%; height: 110px; pointer-events: none; }

.page-heading { overflow: hidden; display: flex; align-items: center; gap: 20px; min-height: 150px; padding: 26px 32px; margin-bottom: 26px; border-radius: 22px; background: #fcd3d9; animation: geser .6s ease-out both; }
.page-heading > div { position: relative; }
.page-heading > .wave { position: absolute; inset: 0; width: 100%; height: 100%; }
.heading-icon { width: 76px; height: 76px; border-radius: 24px; background: #fff0f2; display: grid; place-items: center; color: #b90025; font-size: 36px; box-shadow: 0 8px 20px rgba(175,0,35,.15); animation: melayang 4s ease-in-out infinite; }
.page-heading h2 { font-size: clamp(26px, 3vw, 38px); font-weight: 800; }
.page-heading h2 span { color: #bd0028; }
.page-heading p { color: #161012; font-size: 14px; margin-top: 4px; }

.alert { margin-bottom: 18px; padding: 12px 18px; border-radius: 12px; background: #dff2e6; color: #168044; font-size: 13px; }
.alert.gagal { background: #ffe2e7; color: #c00027; }

.toolbar { display: flex; align-items: center; gap: 13px; flex-wrap: wrap; margin-bottom: 24px; }
.add-btn { border: 0; border-radius: 15px; padding: 15px 22px; background: linear-gradient(90deg, #850818, #e0002d, #850818); background-size: 200% 100%; animation: kilau 4s linear infinite; color: #fff; font: 600 14px 'Poppins', sans-serif; cursor: pointer; box-shadow: 0 7px 15px rgba(190,0,35,.20); transition: translate .2s; }
.add-btn:hover { translate: 0 -2px; }
.search-box { flex: 1; min-width: 180px; display: flex; align-items: center; gap: 10px; padding: 13px 16px; border: 1px solid var(--line); border-radius: 15px; background: var(--box); }
.search-box.matkul { flex: 0 1 230px; min-width: 150px; }
.search-box input, .search-box select { width: 100%; border: 0; outline: 0; background: transparent; color: var(--text); font: 13px 'Poppins', sans-serif; cursor: pointer; }
.search-box input { cursor: text; }
.search-box select option { color: #161012; }
.filters { display: flex; gap: 8px; }
.filter-btn { border: 1px solid #e9e6e9; border-radius: 30px; padding: 12px 16px; background: #f5f4f6; color: #161012; font: 600 12px 'Poppins', sans-serif; cursor: pointer; white-space: nowrap; }
.filter-btn.active { color: #fff; background: linear-gradient(90deg, #850818, #e0002d, #850818); background-size: 200% 100%; animation: kilau 4s linear infinite; border-color: #bd0028; }

.table-wrap { width: 100%; overflow-x: auto; border: 1px solid var(--line); border-radius: 20px; background: var(--box); animation: muncul .6s .1s ease-out backwards; }
table { width: 100%; border-collapse: collapse; min-width: 700px; }
thead tr { background: linear-gradient(90deg, #f6eef0, #fbe6ea); }
th { padding: 18px 13px; font-size: 13px; font-weight: 700; text-align: left; }
td { padding: 17px 13px; border-top: 1px solid var(--line); font-size: 13px; vertical-align: middle; }
th:first-child, td:first-child { text-align: center; width: 55px; }
tbody tr { transition: background-color .2s; }
tbody tr:hover { background: #fff7f8; }
.task-title { font-weight: 600; }
.task-description { color: #82767b; font-size: 11px; margin-top: 4px; }
.deadline { white-space: nowrap; }
.status { display: inline-block; border-radius: 30px; padding: 8px 12px; font-size: 11px; font-weight: 600; white-space: nowrap; }
.pending { color: #c00027; background: #ffe2e7; }
.progress { color: #d87900; background: #fff0d9; }
.done { color: #168044; background: #dff2e6; }
.actions { display: flex; gap: 7px; }
.action-btn { border: 0; border-radius: 10px; width: 38px; height: 38px; cursor: pointer; font-size: 16px; background: #f0eff3; color: #161012; transition: translate .2s; }
.action-btn:hover { translate: 0 -2px; }
.delete-btn { color: #c00027; background: #ffe3e7; }
.kosong td { text-align: center; color: var(--muted); padding: 30px; }
.table-footer { display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; color: var(--muted); font-size: 12px; border-top: 1px solid var(--line); }
.pagination { display: flex; align-items: center; gap: 8px; }
.page-btn { width: 38px; height: 38px; border: 0; border-radius: 11px; background: #f0eff3; color: #161012; font: 600 14px 'Poppins', sans-serif; cursor: pointer; }
.page-btn:disabled { opacity: .4; cursor: default; }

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

@@media (max-width: 1000px) { .filters { width: 100%; } .filter-btn { flex: 1; } }
@@media (max-width: 700px) {
    .page-heading > .wave { display: none; }
    .page-heading { padding: 20px; }
    .toolbar { align-items: stretch; }
    .add-btn, .search-box, .search-box.matkul { width: 100%; flex: none; }
    .filters { overflow-x: auto; }
}

/* ===== TEMA GELAP ===== */
[data-theme="dark"] .page-heading { background: #3a1119; }
[data-theme="dark"] #bg1 stop:first-child { stop-color: #3a1119; }
[data-theme="dark"] .heading-icon { background: #22131a; }
[data-theme="dark"] .page-heading p { color: #f3e9eb; }
[data-theme="dark"] .filter-btn { background: #2a1a1f; border-color: #3b2a2e; }
[data-theme="dark"] .filter-btn.active { border-color: #bd0028; }
[data-theme="dark"] thead tr { background: linear-gradient(90deg, #2d1a21, #3a1119); }
[data-theme="dark"] tbody tr:hover { background: #2d1a21; }
[data-theme="dark"] .action-btn, [data-theme="dark"] .page-btn { background: #2a1a1f; color: #f3e9eb; }
[data-theme="dark"] .delete-btn { background: #3a1119; color: #ff8fa0; }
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
        <label class="search-box matkul">
            <select id="filterMatkul">
                <option value="">Semua Matkul</option>
                @foreach ($daftarMatkul as $m)
                    <option value="{{ $m }}">{{ $m }}</option>
                @endforeach
            </select>
        </label>

        <button type="button" class="add-btn" onclick="openModal()">＋ Tambah Tugas</button>

        <label class="search-box">
            <span>⌕</span>
            <input type="text" id="cari" placeholder="Cari tugas...">
        </label>

        <div class="filters">
            <button type="button" class="filter-btn" data-filter="semua">Semua</button>
            <button type="button" class="filter-btn" data-filter="belum">◯ Belum Selesai</button>
            <button type="button" class="filter-btn" data-filter="selesai">✓ Selesai</button>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Tugas</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="taskTable">
                @foreach ($tasks as $task)
                    @php
                        $tgl = $task->due_date ? \Carbon\Carbon::parse($task->due_date) : null;
                        $tglIso = $tgl ? $tgl->format('Y-m-d') : '';
                        $tglTeks = $tgl ? $tgl->day . ' ' . $bulanSingkat[$tgl->month - 1] . ' ' . $tgl->year : '-';
                        $kelas = $task->status === 'selesai' ? 'done' : ($task->status === 'proses' ? 'progress' : 'pending');
                        $label = $task->status === 'selesai' ? '✓ Selesai' : ($task->status === 'proses' ? '● Dalam Proses' : '● Belum Selesai');
                    @endphp
                    <tr data-status="{{ $task->status }}" data-matkul="{{ $task->matkul }}">
                        <td></td>
                        <td>
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-description">{{ $task->matkul }}</div>
                        </td>
                        <td class="deadline">▦ {{ $tglTeks }}</td>
                        <td><span class="status {{ $kelas }}">{{ $label }}</span></td>
                        <td>
                            <div class="actions">
                                <button type="button" class="action-btn" aria-label="Edit"
                                    data-url="{{ route('tasks.update', $task->id) }}"
                                    data-title="{{ $task->title }}"
                                    data-matkul="{{ $task->matkul }}"
                                    data-description="{{ $task->description }}"
                                    data-deadline="{{ $tglIso }}"
                                    data-status="{{ $task->status }}"
                                    onclick="editTask(this)">✎</button>
                                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete-btn" aria-label="Hapus">▤</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                <tr class="kosong" id="barisKosong" hidden><td colspan="5">Tidak ada tugas yang cocok.</td></tr>
            </tbody>
        </table>

        <div class="table-footer">
            <span id="taskCount"></span>
            <div class="pagination">
                <button type="button" class="page-btn" id="prevBtn" aria-label="Sebelumnya">‹</button>
                <span id="pageInfo"></span>
                <button type="button" class="page-btn" id="nextBtn" aria-label="Berikutnya">›</button>
            </div>
        </div>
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
                        @foreach ($daftarMatkul as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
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

    // ===== pencarian, filter, dan halaman (jumlah per halaman dari Pengaturan) =====
    const perHalaman = {{ (int) ($pref->per_page ?? 10) }};
    let filter = @json(($pref->default_filter ?? 'semua') === 'belum' ? 'belum' : 'semua');
    let halaman = 1;

    const baris = [...document.querySelectorAll('#taskTable tr[data-status]')];
    const kosong = document.getElementById('barisKosong');

    function terapkan() {
        const kata = document.getElementById('cari').value.toLowerCase();
        const matkul = document.getElementById('filterMatkul').value;

        const cocok = baris.filter(r => {
            const teks = r.querySelector('.task-title').textContent.toLowerCase() + ' ' + r.dataset.matkul.toLowerCase();
            const status = r.dataset.status;
            return teks.includes(kata)
                && (!matkul || r.dataset.matkul === matkul)
                && (filter === 'semua' || (filter === 'belum' && status !== 'selesai') || (filter === 'selesai' && status === 'selesai'));
        });

        const maks = Math.max(1, Math.ceil(cocok.length / perHalaman));
        halaman = Math.min(halaman, maks);
        const mulai = (halaman - 1) * perHalaman;

        baris.forEach(r => r.hidden = true);
        cocok.slice(mulai, mulai + perHalaman).forEach((r, i) => {
            r.hidden = false;
            r.cells[0].textContent = mulai + i + 1;
        });

        kosong.hidden = cocok.length > 0;
        document.getElementById('taskCount').textContent = cocok.length
            ? `Menampilkan ${mulai + 1}–${Math.min(mulai + perHalaman, cocok.length)} dari ${cocok.length} tugas`
            : 'Menampilkan 0 tugas';
        document.getElementById('pageInfo').textContent = `${halaman} / ${maks}`;
        document.getElementById('prevBtn').disabled = halaman <= 1;
        document.getElementById('nextBtn').disabled = halaman >= maks;

        document.querySelectorAll('.filter-btn').forEach(b => b.classList.toggle('active', b.dataset.filter === filter));
    }

    document.querySelectorAll('.filter-btn').forEach(b => b.addEventListener('click', () => { filter = b.dataset.filter; halaman = 1; terapkan(); }));
    document.getElementById('cari').addEventListener('input', () => { halaman = 1; terapkan(); });
    document.getElementById('filterMatkul').addEventListener('change', () => { halaman = 1; terapkan(); });
    document.getElementById('prevBtn').addEventListener('click', () => { halaman--; terapkan(); });
    document.getElementById('nextBtn').addEventListener('click', () => { halaman++; terapkan(); });
    terapkan();

    // buka popup tambah tugas kalau datang dari menu "Tambah Tugas" di halaman lain
    if (new URLSearchParams(location.search).has('tambah')) openModal();

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
