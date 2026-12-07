<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas | Manajemen Tugas</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f3f6;
            color: #171313;
            min-height: 100vh;
            padding: 25px;
        }

        .app {
            width: 100%;
            max-width: 1500px;
            min-height: 850px;
            margin: auto;
            display: flex;
            overflow: hidden;
            border-radius: 28px;
            background: white;
            box-shadow: 0 15px 45px rgba(0,0,0,.10);
        }

        /* PANEL KIRI */
        .sidebar {
            width: 34%;
            min-width: 300px;
            position: relative;
            overflow: hidden;
            padding: 45px 42px;
            color: white;
            background: linear-gradient(145deg, #a90020, #19090b 48%, #26090e);
            display: flex;
            flex-direction: column;
        }

        .circle-top {
            position: absolute;
            width: 290px;
            height: 290px;
            border-radius: 50%;
            background: #c5092b;
            opacity: .65;
            top: -120px;
            left: -100px;
        }

        .circle-bottom {
            position: absolute;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: linear-gradient(140deg, #e0002d, #9d001d);
            bottom: -280px;
            left: 30px;
        }

        .brand, .hero-content, .illustration, .tagline {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand-icon {
            font-size: 43px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 700;
            line-height: 1.3;
        }

        .brand-name span {
            color: #ff3151;
        }

        .hero-content {
            margin-top: 90px;
        }

        .hero-content h1 {
            font-size: clamp(42px, 4.2vw, 66px);
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .hero-content h1 span {
            color: #ff2448;
        }

        .hero-content p {
            max-width: 330px;
            color: #e7dfe1;
            font-size: 16px;
            line-height: 1.8;
        }

        .red-line {
            width: 80px;
            height: 5px;
            border-radius: 10px;
            background: #ff2448;
            margin: 25px 0;
        }

        .illustration {
            margin: auto auto 25px;
            text-align: center;
            font-size: 145px;
            filter: drop-shadow(0 15px 15px rgba(0,0,0,.25));
        }

        .tagline {
            font-size: 15px;
            color: #f4dfe3;
            font-style: italic;
            margin-top: 10px;
        }

        /* AREA KANAN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 40px 38px;
            position: relative;
            background:
                radial-gradient(circle at 100% 0%, #f9dfe5 0, #f9dfe5 150px, transparent 151px),
                #fff;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 45px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #260b10;
            color: white;
            font-size: 19px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 38px;
        }

        .heading-icon {
            width: 82px;
            height: 82px;
            border-radius: 25px;
            background: #fff0f2;
            display: grid;
            place-items: center;
            color: #b90025;
            font-size: 39px;
            box-shadow: 0 5px 18px rgba(175,0,35,.08);
        }

        .page-heading h2 {
            font-size: clamp(26px, 3vw, 38px);
            font-weight: 800;
        }

        .page-heading h2 span {
            color: #bd0028;
        }

        .page-heading p {
            color: #77717a;
            font-size: 14px;
            margin-top: 5px;
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .add-btn {
            border: none;
            border-radius: 15px;
            padding: 15px 22px;
            background: linear-gradient(120deg, #e0002d, #a90024);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 7px 15px rgba(190,0,35,.20);
            transition: .2s;
        }

        .add-btn:hover {
            transform: translateY(-2px);
        }

        .search-box {
            flex: 1;
            min-width: 180px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            border: 1px solid #e5e1e5;
            border-radius: 15px;
            background: white;
        }

        .search-box span {
            font-size: 20px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 13px;
        }

        .filters {
            display: flex;
            gap: 8px;
        }

        .filter-btn {
            border: 1px solid #e9e6e9;
            border-radius: 30px;
            padding: 12px 16px;
            background: #f5f4f6;
            color: #272127;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .filter-btn.active {
            color: white;
            background: #bd0028;
            border-color: #bd0028;
        }

        /* TABEL */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e9e4e8;
            border-radius: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: #f4f2f5;
        }

        th {
            padding: 18px 13px;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
        }

        td {
            padding: 17px 13px;
            border-top: 1px solid #eee9ed;
            font-size: 13px;
            vertical-align: middle;
        }

        th:first-child, td:first-child {
            text-align: center;
            width: 55px;
        }

        .task-title {
            font-weight: 600;
            color: #211a1d;
        }

        .task-description {
            color: #82767b;
            font-size: 11px;
            margin-top: 4px;
        }

        .deadline {
            white-space: nowrap;
            color: #4d4146;
        }

        .status {
            display: inline-block;
            border-radius: 30px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pending {
            color: #c00027;
            background: #ffe2e7;
        }

        .progress {
            color: #d87900;
            background: #fff0d9;
        }

        .done {
            color: #168044;
            background: #dff2e6;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            border: none;
            border-radius: 10px;
            width: 38px;
            height: 38px;
            cursor: pointer;
            font-size: 16px;
            background: #f0eff3;
            transition: .2s;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        .delete-btn {
            color: #c00027;
            background: #ffe3e7;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            color: #716b75;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-btn {
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 11px;
            background: #f0eff3;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .page-btn.current {
            background: #bd0028;
            color: white;
        }

        /* MODAL TAMBAH TUGAS */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 10;
            background: rgba(20, 5, 9, .55);
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-card {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .modal-card h3 {
            margin-bottom: 20px;
            font-size: 21px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5dfe3;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            outline-color: #bd0028;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .cancel-btn, .save-btn {
            padding: 11px 18px;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .cancel-btn {
            background: #f1eff1;
        }

        .save-btn {
            color: white;
            background: #bd0028;
        }

        @media (max-width: 1000px) {
            body {
                padding: 12px;
            }

            .sidebar {
                width: 30%;
                min-width: 230px;
                padding: 30px 25px;
            }

            .main {
                padding: 30px 22px;
            }

            .filters {
                width: 100%;
            }

            .filter-btn {
                flex: 1;
            }
        }

        @media (max-width: 700px) {
            .app {
                flex-direction: column;
                border-radius: 18px;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                min-height: 300px;
                padding: 28px;
            }

            .hero-content {
                margin-top: 45px;
            }

            .hero-content h1 {
                font-size: 42px;
            }

            .illustration {
                position: absolute;
                right: 20px;
                bottom: 15px;
                font-size: 85px;
            }

            .tagline {
                max-width: 180px;
            }

            .main {
                padding: 25px 16px;
            }

            .topbar {
                margin-bottom: 28px;
            }

            .page-heading {
                gap: 12px;
            }

            .heading-icon {
                width: 60px;
                height: 60px;
                font-size: 29px;
            }

            .toolbar {
                align-items: stretch;
            }

            .add-btn, .search-box {
                width: 100%;
            }

            .filters {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <!-- PANEL KIRI -->
    <aside class="sidebar">
        <div class="circle-top"></div>
        <div class="circle-bottom"></div>

        <div class="brand">
            <div class="brand-icon">☑</div>
            <div class="brand-name">
                Manajemen<br>
                <span>Tugas</span>
            </div>
        </div>

        <div class="hero-content">
            <h1>Daftar<br><span>Tugas</span></h1>
            <p>Kelola semua tugasmu dengan mudah dan teratur.</p>
            <div class="red-line"></div>
        </div>

        <div class="illustration">📋</div>
        <div class="tagline">Atur Tugas, Capai Tujuan!</div>
    </aside>

    <!-- AREA KANAN -->
    <main class="main">

        <div class="topbar">
            <div class="profile">
                <div class="avatar">Z</div>
                <span>Zahra</span>
                <span>⌄</span>
            </div>
        </div>

        <div class="page-heading">
            <div class="heading-icon">✓</div>
            <div>
                <h2>Daftar <span>Tugas</span></h2>
                <p>Kelola dan pantau tugas-tugasmu di sini.</p>
            </div>
        </div>

        <!-- TOMBOL, PENCARIAN, FILTER -->
        <div class="toolbar">
            <button class="add-btn" onclick="openModal()">＋ Tambah Tugas</button>

            <div class="search-box">
                <span>⌕</span>
                <input type="text" id="searchInput" placeholder="Cari tugas..." oninput="filterTasks()">
            </div>

            <div class="filters">
                <button class="filter-btn active" onclick="setFilter('semua', this)">Semua</button>
                <button class="filter-btn" onclick="setFilter('belum', this)">◯ Belum Selesai</button>
                <button class="filter-btn" onclick="setFilter('selesai', this)">✓ Selesai</button>
            </div>
        </div>

        <!-- TABEL DAFTAR TUGAS -->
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
                    <tr data-status="belum">
                        <td>1</td>
                        <td>
                            <div class="task-title">Membuat laporan praktikum Database</div>
                            <div class="task-description">Laporan harus berisi hasil pengujian CRUD.</div>
                        </td>
                        <td class="deadline">▦ 10 Des 2026</td>
                        <td><span class="status pending">● Belum Selesai</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="proses">
                        <td>2</td>
                        <td>
                            <div class="task-title">Belajar materi Pemrograman Web</div>
                            <div class="task-description">Review materi Laravel dan Blade.</div>
                        </td>
                        <td class="deadline">▦ 12 Des 2026</td>
                        <td><span class="status progress">● Dalam Proses</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="selesai">
                        <td>3</td>
                        <td>
                            <div class="task-title">Mengerjakan tugas Algoritma</div>
                            <div class="task-description">Latihan soal struktur data.</div>
                        </td>
                        <td class="deadline">▦ 14 Des 2026</td>
                        <td><span class="status done">✓ Selesai</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-status="belum">
                        <td>4</td>
                        <td>
                            <div class="task-title">Persiapan presentasi</div>
                            <div class="task-description">Buat slide sesuai topik yang diberikan.</div>
                        </td>
                        <td class="deadline">▦ 16 Des 2026</td>
                        <td><span class="status pending">● Belum Selesai</span></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn" onclick="editTask(this)">✎</button>
                                <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="table-footer">
                <span id="taskCount">Menampilkan 1–4 dari 4 tugas</span>
                <div class="pagination">
                    <button class="page-btn">‹</button>
                    <button class="page-btn current">1</button>
                    <button class="page-btn">›</button>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL TAMBAH / EDIT -->
<div class="modal" id="taskModal">
    <div class="modal-card">
        <h3 id="modalTitle">Tambah Tugas</h3>

        <form id="taskForm">
            <div class="form-group">
                <label>Judul Tugas</label>
                <input type="text" id="taskTitle" placeholder="Masukkan judul tugas" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="taskDescription" rows="3" placeholder="Masukkan deskripsi tugas"></textarea>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <input type="date" id="taskDeadline" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select id="taskStatus">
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
    let editingRow = null;

    function openModal() {
        editingRow = null;
        document.getElementById('taskForm').reset();
        document.getElementById('modalTitle').textContent = 'Tambah Tugas';
        document.getElementById('taskModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('taskModal').classList.remove('show');
    }

    function statusLabel(status) {
        if (status === 'selesai') {
            return '<span class="status done">✓ Selesai</span>';
        }

        if (status === 'proses') {
            return '<span class="status progress">● Dalam Proses</span>';
        }

        return '<span class="status pending">● Belum Selesai</span>';
    }

    function updateNumbers() {
        const rows = [...document.querySelectorAll('#taskTable tr')];

        rows.forEach((row, index) => {
            row.cells[0].textContent = index + 1;
        });

        const visibleRows = rows.filter(row => row.style.display !== 'none');
        const total = rows.length;

        document.getElementById('taskCount').textContent =
            `Menampilkan ${visibleRows.length} dari ${total} tugas`;
    }

    document.getElementById('taskForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const title = document.getElementById('taskTitle').value.trim();
        const description = document.getElementById('taskDescription').value.trim();
        const deadlineValue = document.getElementById('taskDeadline').value;
        const status = document.getElementById('taskStatus').value;

        const date = new Date(deadlineValue + 'T00:00:00');
        const deadline = date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });

        if (editingRow) {
            editingRow.dataset.status = status;
            editingRow.cells[1].innerHTML = `
                <div class="task-title">${escapeHTML(title)}</div>
                <div class="task-description">${escapeHTML(description)}</div>
            `;
            editingRow.cells[2].textContent = '▦ ' + deadline;
            editingRow.cells[3].innerHTML = statusLabel(status);
        } else {
            const row = document.createElement('tr');
            row.dataset.status = status;
            row.innerHTML = `
                <td></td>
                <td>
                    <div class="task-title">${escapeHTML(title)}</div>
                    <div class="task-description">${escapeHTML(description)}</div>
                </td>
                <td class="deadline">▦ ${deadline}</td>
                <td>${statusLabel(status)}</td>
                <td>
                    <div class="actions">
                        <button class="action-btn" onclick="editTask(this)">✎</button>
                        <button class="action-btn delete-btn" onclick="deleteTask(this)">▤</button>
                    </div>
                </td>
            `;
            document.getElementById('taskTable').appendChild(row);
        }

        closeModal();
        filterTasks();
    });

    function escapeHTML(value) {
        return value.replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function editTask(button) {
        editingRow = button.closest('tr');

        document.getElementById('modalTitle').textContent = 'Edit Tugas';
        document.getElementById('taskTitle').value =
            editingRow.querySelector('.task-title').textContent;
        document.getElementById('taskDescription').value =
            editingRow.querySelector('.task-description').textContent;

        const rawDate = editingRow.cells[2].textContent.replace('▦', '').trim();
        const parsedDate = new Date(rawDate);
        if (!isNaN(parsedDate)) {
            document.getElementById('taskDeadline').value =
                parsedDate.toISOString().slice(0, 10);
        }

        document.getElementById('taskStatus').value = editingRow.dataset.status;
        document.getElementById('taskModal').classList.add('show');
    }

    function deleteTask(button) {
        if (confirm('Yakin ingin menghapus tugas ini?')) {
            button.closest('tr').remove();
            filterTasks();
        }
    }

    function setFilter(filter, button) {
        currentFilter = filter;

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        button.classList.add('active');
        filterTasks();
    }

    function filterTasks() {
        const keyword = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#taskTable tr');

        rows.forEach(row => {
            const title = row.querySelector('.task-title').textContent.toLowerCase();
            const description = row.querySelector('.task-description').textContent.toLowerCase();

            const matchesSearch =
                title.includes(keyword) || description.includes(keyword);

            const matchesFilter =
                currentFilter === 'semua' ||
                (currentFilter === 'belum' && row.dataset.status !== 'selesai') ||
                (currentFilter === 'selesai' && row.dataset.status === 'selesai');

            row.style.display = matchesSearch && matchesFilter ? '' : 'none';
        });

        updateNumbers();
    }
</script>
</body>
</html>
