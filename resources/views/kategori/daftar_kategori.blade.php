<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori - Manajemen Tugas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f7fa;
            color: #24212a;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(160deg, #242124, #171416);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }

        .logo {
            height: 165px;
            padding: 35px 28px;
            background: linear-gradient(135deg, #bd0028, #8f001e);
            border-radius: 0 0 70px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            font-size: 42px;
        }

        .logo h2 {
            font-size: 21px;
            line-height: 1.4;
        }

        .menu {
            padding: 28px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 16px 22px;
            margin-bottom: 8px;
            color: #eee;
            text-decoration: none;
            border-radius: 15px;
            font-size: 16px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #bd0028;
            color: white;
        }

        .menu-icon {
            font-size: 22px;
            width: 24px;
            text-align: center;
        }

        .logout {
            margin-top: auto;
            padding: 25px 30px;
        }

        .logout a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        /* KONTEN */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
        }

        .topbar {
            height: 90px;
            background: linear-gradient(100deg, #9e001f, #bd0028);
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 45px;
            color: white;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .profile-icon {
            background: white;
            color: #bd0028;
            width: 43px;
            height: 43px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .content {
            padding: 50px 40px;
        }

        /* HEADER HALAMAN */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 50px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .title-icon {
            width: 92px;
            height: 92px;
            border-radius: 20px;
            background: linear-gradient(135deg, #bd0028, #97001e);
            display: grid;
            place-items: center;
            color: white;
            font-size: 40px;
        }

        .page-title h1 {
            font-size: 40px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #66616d;
            font-size: 17px;
        }

        .add-btn {
            border: none;
            background: #bd0028;
            color: white;
            padding: 18px 25px;
            border-radius: 15px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .add-btn:hover {
            background: #92001f;
            transform: translateY(-2px);
        }

        /* TABEL */
        .table-card {
            background: white;
            border: 1px solid #e5e3e9;
            border-radius: 20px;
            padding: 15px 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: #f3f2f6;
        }

        th {
            text-align: left;
            padding: 20px 15px;
            font-size: 16px;
        }

        td {
            padding: 18px 15px;
            border-top: 1px solid #e7e4eb;
            font-size: 15px;
        }

        th:first-child,
        td:first-child {
            width: 8%;
        }

        th:last-child,
        td:last-child {
            text-align: center;
            width: 210px;
        }

        .action {
            display: inline-flex;
            gap: 8px;
        }

        .edit-btn,
        .delete-btn {
            border: none;
            border-radius: 30px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .edit-btn {
            background: #f9e9ed;
            color: #bd0028;
        }

        .delete-btn {
            background: #f9e9ed;
            color: #bd0028;
        }

        .edit-btn:hover,
        .delete-btn:hover {
            background: #bd0028;
            color: white;
        }

        .table-footer {
            border-top: 1px solid #e7e4eb;
            padding: 20px 0 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #55515c;
            font-size: 14px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pagination button {
            width: 38px;
            height: 38px;
            border: 1px solid #ddd9e2;
            background: white;
            border-radius: 10px;
            color: #777;
        }

        .pagination .current {
            background: #bd0028;
            color: white;
            border-color: #bd0028;
        }

        /* MODAL FORM */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 100;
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
            max-width: 450px;
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .modal-header h2 {
            font-size: 22px;
        }

        .close-btn {
            border: none;
            background: none;
            font-size: 25px;
            cursor: pointer;
            color: #777;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5dfe3;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            outline-color: #bd0028;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .cancel-btn,
        .save-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .cancel-btn {
            background: #f1eff1;
            color: #444;
        }

        .save-btn {
            background: #bd0028;
            color: white;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
            }

            .logo {
                padding: 15px;
                justify-content: center;
            }

            .logo h2,
            .menu a span:not(.menu-icon),
            .logout span {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 15px 5px;
            }

            .main {
                margin-left: 75px;
                width: calc(100% - 75px);
            }

            .content {
                padding: 30px 18px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title h1 {
                font-size: 30px;
            }

            .title-icon {
                width: 65px;
                height: 65px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">☑</div>
            <h2>Manajemen<br>Tugas</h2>
        </div>

        <nav class="menu">
            <a href="#">
                <span class="menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="#">
                <span class="menu-icon">☑</span>
                <span>Daftar Tugas</span>
            </a>

            <a href="#" class="active">
                <span class="menu-icon">▦</span>
                <span>Kategori</span>
            </a>

            <a href="#">
                <span class="menu-icon">▥</span>
                <span>Laporan</span>
            </a>
        </nav>

        <div class="logout">
            <a href="#">⇥ &nbsp; <span>Logout</span></a>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="topbar">
            <div class="profile">
                <div class="profile-icon">●</div>
                <span>Nama Pengguna</span>
                <span>⌄</span>
            </div>
        </header>

        <section class="content">

            <!-- JUDUL DAN TOMBOL -->
            <div class="page-header">

                <div class="page-title">
                    <div class="title-icon">▦</div>

                    <div>
                        <h1>Kategori</h1>
                        <p>Kelola kategori tugas sesuai kebutuhan Anda.</p>
                    </div>
                </div>

                <button class="add-btn" onclick="openCategoryForm()">
                    ＋ Tambah Kategori
                </button>

            </div>

            <!-- TABEL KATEGORI -->
            <div class="table-card">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="categoryTable">

                        <tr>
                            <td>1</td>
                            <td>Tugas Kuliah</td>
                            <td>Tugas yang berkaitan dengan perkuliahan.</td>
                            <td>
                                <div class="action">
                                    <button class="edit-btn"
                                        onclick="editCategory(1)">
                                        ✎ Ubah
                                    </button>

                                    <button class="delete-btn"
                                        onclick="deleteCategory(1)">
                                        ▤ Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Proyek</td>
                            <td>Tugas untuk proyek kelompok atau individu.</td>
                            <td>
                                <div class="action">
                                    <button class="edit-btn"
                                        onclick="editCategory(2)">
                                        ✎ Ubah
                                    </button>

                                    <button class="delete-btn"
                                        onclick="deleteCategory(2)">
                                        ▤ Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Organisasi</td>
                            <td>Kegiatan organisasi kampus.</td>
                            <td>
                                <div class="action">
                                    <button class="edit-btn"
                                        onclick="editCategory(3)">
                                        ✎ Ubah
                                    </button>

                                    <button class="delete-btn"
                                        onclick="deleteCategory(3)">
                                        ▤ Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>Pribadi</td>
                            <td>Tugas pribadi dan kebutuhan harian.</td>
                            <td>
                                <div class="action">
                                    <button class="edit-btn"
                                        onclick="editCategory(4)">
                                        ✎ Ubah
                                    </button>

                                    <button class="delete-btn"
                                        onclick="deleteCategory(4)">
                                        ▤ Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>

                <div class="table-footer">
                    <span id="dataCount">Menampilkan 1–4 dari 4 data</span>

                    <div class="pagination">
                        <button disabled>‹</button>
                        <button class="current">1</button>
                        <button disabled>›</button>
                    </div>
                </div>

            </div>

        </section>
    </main>

</div>

<!-- MODAL TAMBAH DAN UBAH KATEGORI -->
<div class="modal" id="categoryModal">

    <div class="modal-card">

        <div class="modal-header">
            <h2 id="modalTitle">Tambah Kategori</h2>
            <button class="close-btn" onclick="closeCategoryForm()">×</button>
        </div>

        <form id="categoryForm">

            <input type="hidden" id="categoryId">

            <div class="form-group">
                <label for="categoryName">Nama Kategori</label>
                <input
                    type="text"
                    id="categoryName"
                    placeholder="Masukkan nama kategori"
                    required
                >
            </div>

            <div class="form-group">
                <label for="categoryDescription">Deskripsi</label>
                <textarea
                    id="categoryDescription"
                    placeholder="Masukkan deskripsi kategori"
                    required
                ></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-btn"
                    onclick="closeCategoryForm()">
                    Batal
                </button>

                <button type="submit" class="save-btn">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    // DATA CONTOH KATEGORI
    let categories = [
        {
            id: 1,
            name: 'Tugas Kuliah',
            description: 'Tugas yang berkaitan dengan perkuliahan.'
        },
        {
            id: 2,
            name: 'Proyek',
            description: 'Tugas untuk proyek kelompok atau individu.'
        },
        {
            id: 3,
            name: 'Organisasi',
            description: 'Kegiatan organisasi kampus.'
        },
        {
            id: 4,
            name: 'Pribadi',
            description: 'Tugas pribadi dan kebutuhan harian.'
        }
    ];

    let nextId = 5;

    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');

    // TAMPILKAN FORM TAMBAH
    function openCategoryForm() {
        form.reset();
        document.getElementById('categoryId').value = '';
        document.getElementById('modalTitle').textContent = 'Tambah Kategori';
        modal.classList.add('show');
    }

    // TUTUP FORM
    function closeCategoryForm() {
        modal.classList.remove('show');
    }

    // TAMPILKAN FORM UBAH
    function editCategory(id) {
        const category = categories.find(item => item.id === id);

        if (!category) return;

        document.getElementById('categoryId').value = category.id;
        document.getElementById('categoryName').value = category.name;
        document.getElementById('categoryDescription').value =
            category.description;

        document.getElementById('modalTitle').textContent = 'Ubah Kategori';

        modal.classList.add('show');
    }

    // SIMPAN DATA KATEGORI
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const id = document.getElementById('categoryId').value;
        const name = document.getElementById('categoryName').value.trim();
        const description =
            document.getElementById('categoryDescription').value.trim();

        if (!name || !description) return;

        if (id) {
            const category = categories.find(item => item.id == id);

            if (category) {
                category.name = name;
                category.description = description;
            }
        } else {
            categories.push({
                id: nextId++,
                name: name,
                description: description
            });
        }

        renderCategories();
        closeCategoryForm();
    });

    // HAPUS KATEGORI
    function deleteCategory(id) {
        const confirmDelete = confirm(
            'Apakah kamu yakin ingin menghapus kategori ini?'
        );

        if (!confirmDelete) return;

        categories = categories.filter(item => item.id !== id);
        renderCategories();
    }

    // TAMPILKAN ULANG TABEL
    function renderCategories() {
        const table = document.getElementById('categoryTable');

        table.innerHTML = '';

        categories.forEach((category, index) => {
            table.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHTML(category.name)}</td>
                    <td>${escapeHTML(category.description)}</td>
                    <td>
                        <div class="action">
                            <button class="edit-btn"
                                onclick="editCategory(${category.id})">
                                ✎ Ubah
                            </button>

                            <button class="delete-btn"
                                onclick="deleteCategory(${category.id})">
                                ▤ Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        document.getElementById('dataCount').textContent =
            `Menampilkan ${categories.length ? 1 : 0}–${categories.length} dari ${categories.length} data`;
    }

    // AMANKAN TEKS YANG DITAMPILKAN
    function escapeHTML(value) {
        return value.replace(/[&<>"']/g, function(character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    // TUTUP MODAL KETIKA KLIK AREA LUAR
    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeCategoryForm();
        }
    });
</script>

</body>
</html>
