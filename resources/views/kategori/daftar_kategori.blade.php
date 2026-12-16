@extends('layouts.app')

@section('title', 'Kategori - Manajemen Tugas')

@section('header')
    <div></div>
@endsection

@push('styles')
<style>
.page-header { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 32px; }
.page-title { display: flex; align-items: center; gap: 25px; }
.title-icon { width: 92px; height: 92px; border-radius: 20px; background: linear-gradient(135deg, #bd0028, #97001e); display: grid; place-items: center; color: #fff; font-size: 40px; }
.page-title h1 { font-size: 40px; margin-bottom: 8px; }
.page-title p { color: var(--muted); font-size: 17px; }

.add-btn { border: 0; background: #bd0028; color: #fff; padding: 18px 25px; border-radius: 15px; font: bold 16px 'Poppins', sans-serif; cursor: pointer; transition: .2s; }
.add-btn:hover { background: #92001f; translate: 0 -2px; }

.table-card { background: var(--box); border: 1px solid var(--line); border-radius: 20px; padding: 15px 25px; box-shadow: 0 5px 20px rgba(0,0,0,.04); overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 650px; }
thead { background: #f3f2f6; }
th { text-align: left; padding: 20px 15px; font-size: 16px; }
td { padding: 18px 15px; border-top: 1px solid var(--line); font-size: 15px; }
th:first-child, td:first-child { width: 8%; }
th:last-child, td:last-child { text-align: center; width: 210px; }
.action { display: inline-flex; gap: 8px; }
.edit-btn, .delete-btn { border: 0; border-radius: 30px; padding: 10px 16px; cursor: pointer; font: 600 13px 'Poppins', sans-serif; background: #f9e9ed; color: #bd0028; }
.edit-btn:hover, .delete-btn:hover { background: #bd0028; color: #fff; }
.table-footer { border-top: 1px solid var(--line); padding: 20px 0 5px; display: flex; justify-content: space-between; align-items: center; color: var(--muted); font-size: 14px; }
.pagination { display: flex; align-items: center; gap: 10px; }
.pagination button { width: 38px; height: 38px; border: 1px solid var(--line); background: var(--box); border-radius: 10px; color: var(--muted); }
.pagination .current { background: #bd0028; color: #fff; border-color: #bd0028; }

.modal { display: none; position: fixed; inset: 0; z-index: 100; background: rgba(20,5,9,.55); justify-content: center; align-items: center; padding: 20px; }
.modal.show { display: flex; }
.modal-card { width: 100%; max-width: 450px; background: var(--box); color: var(--text); border-radius: 20px; padding: 28px; box-shadow: 0 15px 40px rgba(0,0,0,.2); }
.modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
.modal-header h2 { font-size: 22px; }
.close-btn { border: 0; background: none; font-size: 25px; cursor: pointer; color: var(--muted); }
.form-group { margin-bottom: 18px; }
.form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; }
.form-group input, .form-group textarea { width: 100%; padding: 13px; border: 1px solid var(--line); border-radius: 10px; background: var(--input); color: var(--text); font: inherit; font-size: 14px; outline-color: #bd0028; }
.form-group textarea { resize: vertical; min-height: 100px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; }
.cancel-btn, .save-btn { padding: 12px 20px; border: 0; border-radius: 10px; font-weight: 600; cursor: pointer; }
.cancel-btn { background: var(--soft); color: var(--text); }
.save-btn { background: #bd0028; color: #fff; }

@@media (max-width: 800px) {
    .page-header { align-items: flex-start; flex-direction: column; }
    .page-title h1 { font-size: 30px; }
    .title-icon { width: 65px; height: 65px; }
}

/* ===== TEMA GELAP ===== */
[data-theme="dark"] thead { background: #2d1a21; }
[data-theme="dark"] .edit-btn, [data-theme="dark"] .delete-btn { background: #3a1119; color: #ff8fa0; }
[data-theme="dark"] .edit-btn:hover, [data-theme="dark"] .delete-btn:hover { background: #bd0028; color: #fff; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <div class="page-title">
            <div class="title-icon">▦</div>
            <div>
                <h1>Kategori</h1>
                <p>Kelola kategori tugas sesuai kebutuhan Anda.</p>
            </div>
        </div>
        <button class="add-btn" onclick="openCategoryForm()">＋ Tambah Kategori</button>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th><th>Aksi</th></tr>
            </thead>
            <tbody id="categoryTable"></tbody>
        </table>

        <div class="table-footer">
            <span id="dataCount"></span>
            <div class="pagination">
                <button disabled>‹</button>
                <button class="current">1</button>
                <button disabled>›</button>
            </div>
        </div>
    </div>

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
                    <input type="text" id="categoryName" placeholder="Masukkan nama kategori" required>
                </div>
                <div class="form-group">
                    <label for="categoryDescription">Deskripsi</label>
                    <textarea id="categoryDescription" placeholder="Masukkan deskripsi kategori" required></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="cancel-btn" onclick="closeCategoryForm()">Batal</button>
                    <button type="submit" class="save-btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // DATA CONTOH KATEGORI (belum tersambung ke database)
    let categories = [
        { id: 1, name: 'Tugas Kuliah', description: 'Tugas yang berkaitan dengan perkuliahan.' },
        { id: 2, name: 'Proyek', description: 'Tugas untuk proyek kelompok atau individu.' },
        { id: 3, name: 'Organisasi', description: 'Kegiatan organisasi kampus.' },
        { id: 4, name: 'Pribadi', description: 'Tugas pribadi dan kebutuhan harian.' }
    ];
    let nextId = 5;

    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');

    function openCategoryForm() {
        form.reset();
        document.getElementById('categoryId').value = '';
        document.getElementById('modalTitle').textContent = 'Tambah Kategori';
        modal.classList.add('show');
    }

    function closeCategoryForm() {
        modal.classList.remove('show');
    }

    function editCategory(id) {
        const category = categories.find(item => item.id === id);
        if (!category) return;

        document.getElementById('categoryId').value = category.id;
        document.getElementById('categoryName').value = category.name;
        document.getElementById('categoryDescription').value = category.description;
        document.getElementById('modalTitle').textContent = 'Ubah Kategori';
        modal.classList.add('show');
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const id = document.getElementById('categoryId').value;
        const name = document.getElementById('categoryName').value.trim();
        const description = document.getElementById('categoryDescription').value.trim();
        if (!name || !description) return;

        if (id) {
            const category = categories.find(item => item.id == id);
            if (category) {
                category.name = name;
                category.description = description;
            }
        } else {
            categories.push({ id: nextId++, name, description });
        }

        renderCategories();
        closeCategoryForm();
    });

    function deleteCategory(id) {
        if (!confirm('Apakah kamu yakin ingin menghapus kategori ini?')) return;
        categories = categories.filter(item => item.id !== id);
        renderCategories();
    }

    function renderCategories() {
        const table = document.getElementById('categoryTable');
        table.innerHTML = categories.map((category, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeHTML(category.name)}</td>
                <td>${escapeHTML(category.description)}</td>
                <td>
                    <div class="action">
                        <button class="edit-btn" onclick="editCategory(${category.id})">✎ Ubah</button>
                        <button class="delete-btn" onclick="deleteCategory(${category.id})">▤ Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('');

        document.getElementById('dataCount').textContent =
            `Menampilkan ${categories.length ? 1 : 0}–${categories.length} dari ${categories.length} data`;
    }

    function escapeHTML(value) {
        return value.replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[character]));
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeCategoryForm();
    });

    renderCategories();
</script>
@endpush
