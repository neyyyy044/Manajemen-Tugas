
<style>
    .task-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 15, 18, .58);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 9999;
    }

    .task-modal-overlay.active {
        display: flex;
    }

    .task-modal {
        width: 100%;
        max-width: 510px;
        background: #fff;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
        animation: modalShow .2s ease;
    }

    @keyframes modalShow {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .task-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .task-modal-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .task-modal-icon {
        width: 58px;
        height: 58px;
        background: #f9e6e8;
        color: #b5121b;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .task-modal-header h2 {
        font-size: 23px;
        color: #171717;
        margin: 0 0 5px;
    }

    .task-modal-header p {
        color: #777;
        font-size: 14px;
        margin: 0;
    }

    .task-modal-close {
        border: none;
        background: transparent;
        font-size: 27px;
        cursor: pointer;
        color: #555;
    }

    .task-form-group {
        margin-bottom: 20px;
    }

    .task-form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #222;
        margin-bottom: 9px;
    }

    .task-form-group label span {
        color: #c00016;
    }

    .task-form-group input:not([type="radio"]),
    .task-form-group textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #d5d5dc;
        border-radius: 11px;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: .2s;
        box-sizing: border-box;
    }

    .task-form-group input:focus,
    .task-form-group textarea:focus {
        border-color: #b5121b;
        box-shadow: 0 0 0 3px rgba(181,18,27,.08);
    }

    .task-form-group textarea {
        height: 105px;
        resize: vertical;
    }

    .task-status-options {
        display: flex;
        align-items: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .task-status-options label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 400;
        cursor: pointer;
        margin: 0;
    }

    .task-status-options input {
        width: 18px;
        height: 18px;
        accent-color: #b5121b;
    }

    .task-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .task-btn {
        padding: 12px 25px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .task-btn-cancel {
        background: #fff;
        color: #b5121b;
        border: 1px solid #b5121b;
    }

    .task-btn-cancel:hover {
        background: #fff0f1;
    }

    .task-btn-save {
        background: #b5121b;
        color: #fff;
        border: 1px solid #b5121b;
    }

    .task-btn-save:hover {
        background: #920d15;
    }

    .task-btn-save:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .task-error {
        color: #c00016;
        font-size: 13px;
        margin-top: 5px;
    }

    @media (max-width: 480px) {
        .task-modal {
            padding: 22px 18px;
        }

        .task-modal-header h2 {
            font-size: 19px;
        }
    }
</style>

<!-- FORM TAMBAH DAN UBAH TUGAS -->
<div class="task-modal-overlay" id="taskModal">
    <div class="task-modal">

        <div class="task-modal-header">
            <div class="task-modal-heading">
                <div class="task-modal-icon">▤</div>
                <div>
                    <h2 id="taskModalTitle">Tambah Tugas</h2>
                    <p>Isi detail tugas di bawah ini.</p>
                </div>
            </div>

            <button type="button"
                    class="task-modal-close"
                    onclick="closeTaskForm()">
                &times;
            </button>
        </div>

        <form id="taskForm">

            @csrf

            <input type="hidden" id="taskId">

            <div id="taskError" class="task-error" role="alert"></div>

            <div class="task-form-group">
                <label for="taskTitle">
                    Judul Tugas <span>*</span>
                </label>

                <input
                    type="text"
                    id="taskTitle"
                    placeholder="Masukkan judul tugas..."
                    maxlength="150"
                    required
                >
            </div>

            <div class="task-form-group">
                <label for="taskDescription">
                    Deskripsi
                </label>

                <textarea
                    id="taskDescription"
                    placeholder="Masukkan deskripsi tugas..."
                ></textarea>
            </div>

            <div class="task-form-group">
                <label>Status <span>*</span></label>

                <div class="task-status-options">
                    <label>
                        <input
                            type="radio"
                            name="taskStatus"
                            value="Belum Selesai"
                            checked
                        >
                        Belum Selesai
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="taskStatus"
                            value="Selesai"
                        >
                        Selesai
                    </label>
                </div>
            </div>

            <div class="task-modal-footer">
                <button
                    type="button"
                    class="task-btn task-btn-cancel"
                    onclick="closeTaskForm()">
                    Batal
                </button>

                <button
                    type="submit"
                    class="task-btn task-btn-save"
                    id="taskSaveButton">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    // URL untuk proses tambah dan ubah tugas
    const taskStoreUrl = @json(route('tasks.store'));
    const taskUpdateUrl = @json(url('/tasks'));

    const taskCsrfToken = @json(csrf_token());

    // Membuka form tambah tugas
    function openTaskForm() {
        document.getElementById('taskForm').reset();

        document.getElementById('taskId').value = '';

        document.getElementById('taskModalTitle').textContent =
            'Tambah Tugas';

        document.getElementById('taskSaveButton').textContent =
            'Simpan';

        document.getElementById('taskError').textContent = '';

        document.querySelector(
            'input[name="taskStatus"][value="Belum Selesai"]'
        ).checked = true;

        document.getElementById('taskModal').classList.add('active');
    }

    // Membuka form ubah tugas
    function editTaskForm(task) {
        document.getElementById('taskId').value = task.id;

        document.getElementById('taskTitle').value =
            task.title || '';

        document.getElementById('taskDescription').value =
            task.description || '';

        document.getElementById('taskModalTitle').textContent =
            'Ubah Tugas';

        document.getElementById('taskSaveButton').textContent =
            'Perbarui';

        document.getElementById('taskError').textContent = '';

        const status = task.status || 'Belum Selesai';

        const selectedStatus = document.querySelector(
            `input[name="taskStatus"][value="${status}"]`
        );

        if (selectedStatus) {
            selectedStatus.checked = true;
        }

        document.getElementById('taskModal').classList.add('active');
    }

    // Menutup modal
    function closeTaskForm() {
        document.getElementById('taskModal').classList.remove('active');
    }

    // Mengirim data ke Laravel
    document.getElementById('taskForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const taskId = document.getElementById('taskId').value;

        const task = {
            title: document.getElementById('taskTitle').value.trim(),
            description: document.getElementById('taskDescription').value.trim(),
            status: document.querySelector(
                'input[name="taskStatus"]:checked'
            ).value
        };

        const errorElement = document.getElementById('taskError');
        const saveButton = document.getElementById('taskSaveButton');

        errorElement.textContent = '';

        // Validasi judul
        if (!task.title) {
            errorElement.textContent = 'Judul tugas wajib diisi.';
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            // Tentukan URL tambah atau ubah
            const url = taskId
                ? `${taskUpdateUrl}/${encodeURIComponent(taskId)}`
                : taskStoreUrl;

            // Tentukan metode HTTP
            const method = taskId ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': taskCsrfToken
                },
                body: JSON.stringify({
                    ...task,
                    _method: method
                })
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 422 && result.errors) {
                    const messages = Object.values(result.errors).flat();
                    throw new Error(messages.join('\n'));
                }

                throw new Error(
                    result.message || 'Gagal menyimpan tugas.'
                );
            }

            // Beri tahu halaman daftar tugas
            document.dispatchEvent(
                new CustomEvent('task-form-saved', {
                    detail: result.task || task
                })
            );

            alert(
                taskId
                    ? 'Tugas berhasil diperbarui!'
                    : 'Tugas berhasil ditambahkan!'
            );

            closeTaskForm();

            // Muat ulang agar data terbaru tampil
            window.location.reload();

        } catch (error) {
            errorElement.textContent = error.message;

            console.error('Kesalahan penyimpanan:', error);

        } finally {
            saveButton.disabled = false;
            saveButton.textContent = taskId ? 'Perbarui' : 'Simpan';
        }
    });

    // Menutup modal jika area luar diklik
    document.getElementById('taskModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeTaskForm();
        }
    });
</script>
