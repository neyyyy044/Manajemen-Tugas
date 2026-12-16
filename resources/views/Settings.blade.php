@extends('layouts.app')

@section('title', 'Pengaturan - Manajemen Tugas')

@section('header')
    <div><h1>Pengaturan</h1><p>Kelola akun dan preferensi aplikasi kamu.</p></div>
@endsection

@push('styles')
<style>
.layout { display: grid; grid-template-columns: 230px minmax(0, 1fr); gap: 22px; align-items: start; }
.tabs { display: flex; flex-direction: column; gap: 6px; padding: 12px; }
.tabbtn { text-align: left; padding: 11px 16px; border: 0; border-radius: 10px; background: none; color: var(--text); font: inherit; cursor: pointer; transition: background-color .2s, translate .2s; }
.tabbtn:hover { background: var(--soft); translate: 4px 0; }
.tabbtn.active { background: linear-gradient(90deg, #980b20, #cd112d); color: #fff; font-weight: 600; }

.panel { display: none; }
.panel.active { display: block; }
.panel h2 { font-size: 20px; margin-bottom: 4px; }
.panel .sub { color: var(--muted); margin-bottom: 18px; }
.panel hr { border: 0; border-top: 1px solid var(--line); margin: 22px 0; }
.f { margin-bottom: 14px; }
.f label { display: block; font-size: 13px; margin-bottom: 6px; color: var(--muted); }
.f input[type=text], .f input[type=email], .f input[type=password], .f input[type=number], .f input[type=file], .f select {
    width: 100%; padding: 11px 14px; border-radius: 10px; border: 1px solid var(--line); background: var(--input); color: var(--text); font: inherit;
}
.f input:focus, .f select:focus { outline: 0; box-shadow: 0 0 0 3px rgba(200,16,46,.2); border-color: #c10f29; }
.btn { padding: 11px 22px; border: 0; border-radius: 10px; cursor: pointer; font: 600 14px 'Poppins'; background: linear-gradient(90deg, #980b20, #cd112d); color: #fff; transition: translate .2s, box-shadow .2s; }
.btn:hover { translate: 0 -2px; box-shadow: 0 8px 18px rgba(180,13,38,.3); }
.btn.ghost { background: none; border: 1px solid var(--line); color: var(--text); }
.btn.danger { background: #8a0a1c; }
.err { color: #e5304a; font-size: 12px; margin-top: 4px; }
.ok { background: rgba(34,197,94,.15); border: 1px solid rgba(34,197,94,.4); color: #15803d; padding: 11px 16px; border-radius: 12px; margin-bottom: 18px; }
[data-theme="dark"] .ok { color: #86efac; }
.av-row { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
.av-big { width: 88px; height: 88px; border-radius: 50%; background: #980b20; color: #fff; display: grid; place-items: center; font-size: 34px; font-weight: 700; overflow: hidden; }
.av-big img { width: 100%; height: 100%; object-fit: cover; }
.theme-opts { display: flex; gap: 14px; margin-bottom: 16px; }
.theme-opts label { flex: 1; text-align: center; padding: 18px; border: 2px solid var(--line); border-radius: 14px; cursor: pointer; transition: border-color .2s; }
.theme-opts input { display: none; }
.theme-opts label:has(input:checked) { border-color: #c10f29; background: var(--soft); font-weight: 600; }
.switch { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.switch input { width: 20px; height: 20px; accent-color: #c10f29; }
.danger-box { border: 1px solid rgba(185,28,28,.45); border-radius: 14px; padding: 18px; margin-bottom: 16px; }
.danger-box p { color: var(--muted); font-size: 13px; margin: 4px 0 12px; }

@@media (max-width: 1000px) {
    .layout { grid-template-columns: minmax(0, 1fr); }
    .tabs { flex-direction: row; flex-wrap: wrap; }
}
</style>
@endpush

@section('content')
    @if (session('success'))
        <div class="ok">{{ session('success') }}</div>
    @endif

    <div class="layout">
        <div class="box tabs">
            <button type="button" class="tabbtn" data-tab="profil">👤 Profil</button>
            <button type="button" class="tabbtn" data-tab="keamanan">🔒 Keamanan</button>
            <button type="button" class="tabbtn" data-tab="tampilan">🎨 Tampilan</button>
            <button type="button" class="tabbtn" data-tab="preferensi">📋 Preferensi Tugas</button>
            <button type="button" class="tabbtn" data-tab="pengingat">⏰ Pengingat</button>
            <button type="button" class="tabbtn" data-tab="bahaya">⚠️ Zona Berbahaya</button>
        </div>

        <div class="box" style="padding:22px">
            {{-- PROFIL --}}
            <section class="panel" id="tab-profil">
                <h2>Profil</h2>
                <p class="sub">Foto, nama, dan email akun.</p>

                <div class="av-row">
                    <div class="av-big">
                        @if ($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="Foto profil">@else{{ strtoupper(substr($user->name, 0, 1)) }}@endif
                    </div>
                    <div>
                        <form action="{{ route('settings.avatar') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="f"><input type="file" name="avatar" accept="image/*" required></div>
                            @error('avatar', 'avatar') <div class="err">{{ $message }}</div> @enderror
                            <button class="btn" type="submit">Upload Foto</button>
                        </form>
                        @if ($user->avatar)
                            <form action="{{ route('settings.avatar.remove') }}" method="POST" style="margin-top:8px">
                                @csrf @method('DELETE')
                                <button class="btn ghost" type="submit">Hapus Foto</button>
                            </form>
                        @endif
                    </div>
                </div>

                <hr>

                <form action="{{ route('settings.profile') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="f">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name', 'profile') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="f">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email', 'profile') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn" type="submit">Simpan Profil</button>
                </form>
            </section>

            {{-- KEAMANAN --}}
            <section class="panel" id="tab-keamanan">
                <h2>Keamanan</h2>
                <p class="sub">Ganti password akun kamu.</p>
                <form action="{{ route('settings.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="f">
                        <label>Password lama</label>
                        <input type="password" name="current_password" required>
                        @error('current_password', 'password') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="f">
                        <label>Password baru (min. 8 karakter)</label>
                        <input type="password" name="password" required>
                        @error('password', 'password') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="f">
                        <label>Konfirmasi password baru</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                    <button class="btn" type="submit">Ganti Password</button>
                </form>
            </section>

            {{-- TAMPILAN --}}
            <section class="panel" id="tab-tampilan">
                <h2>Tampilan</h2>
                <p class="sub">Pilih tema aplikasi. Berlaku untuk semua halaman.</p>
                <form action="{{ route('settings.appearance') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="theme-opts">
                        <label><input type="radio" name="theme" value="light" @checked($user->theme === 'light')> ☀️ Terang</label>
                        <label><input type="radio" name="theme" value="dark" @checked($user->theme === 'dark')> 🌙 Gelap</label>
                    </div>
                    @error('theme', 'appearance') <div class="err">{{ $message }}</div> @enderror
                    <button class="btn" type="submit">Terapkan Tema</button>
                </form>
            </section>

            {{-- PREFERENSI TUGAS --}}
            <section class="panel" id="tab-preferensi">
                <h2>Preferensi Tugas</h2>
                <p class="sub">Atur bagaimana Daftar Tugas ditampilkan secara default.</p>
                <form action="{{ route('settings.preferences') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="f">
                        <label>Urutan default</label>
                        <select name="default_sort">
                            <option value="deadline"  @selected($user->default_sort === 'deadline')>Deadline terdekat</option>
                            <option value="terbaru"   @selected($user->default_sort === 'terbaru')>Terbaru dibuat</option>
                            <option value="prioritas" @selected($user->default_sort === 'prioritas')>Prioritas tertinggi</option>
                        </select>
                        @error('default_sort', 'preferences') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="f">
                        <label>Filter default</label>
                        <select name="default_filter">
                            <option value="semua" @selected($user->default_filter === 'semua')>Semua tugas</option>
                            <option value="belum" @selected($user->default_filter === 'belum')>Hanya yang belum selesai</option>
                        </select>
                        @error('default_filter', 'preferences') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="f">
                        <label>Jumlah tugas per halaman</label>
                        <select name="per_page">
                            @foreach ([5, 10, 20, 50] as $n)
                                <option value="{{ $n }}" @selected($user->per_page == $n)>{{ $n }}</option>
                            @endforeach
                        </select>
                        @error('per_page', 'preferences') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn" type="submit">Simpan Preferensi</button>
                </form>
            </section>

            {{-- PENGINGAT --}}
            <section class="panel" id="tab-pengingat">
                <h2>Pengingat Deadline</h2>
                <p class="sub">Tugas yang mendekati deadline akan di-highlight di dashboard.</p>
                <form action="{{ route('settings.reminder') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="switch">
                        <input type="checkbox" id="reminder_enabled" name="reminder_enabled" value="1" @checked($user->reminder_enabled)>
                        <label for="reminder_enabled">Aktifkan pengingat deadline</label>
                    </div>
                    <div class="f">
                        <label>Ingatkan berapa hari sebelum deadline (1–14)</label>
                        <input type="number" name="reminder_days" min="1" max="14" value="{{ old('reminder_days', $user->reminder_days) }}">
                        @error('reminder_days', 'reminder') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn" type="submit">Simpan Pengingat</button>
                </form>
            </section>

            {{-- ZONA BERBAHAYA --}}
            <section class="panel" id="tab-bahaya">
                <h2>Zona Berbahaya</h2>
                <p class="sub">Tindakan di sini tidak bisa dibatalkan.</p>

                <div class="danger-box">
                    <strong>Hapus semua tugas yang sudah selesai</strong>
                    <p>Membersihkan daftar dari tugas berstatus selesai.</p>
                    <form action="{{ route('settings.completed.destroy') }}" method="POST"
                          onsubmit="return confirm('Hapus semua tugas yang sudah selesai?')">
                        @csrf @method('DELETE')
                        <button class="btn danger" type="submit">Hapus Tugas Selesai</button>
                    </form>
                </div>

                <div class="danger-box">
                    <strong>Hapus akun</strong>
                    <p>Akun beserta seluruh tugas akan dihapus permanen. Masukkan password untuk konfirmasi.</p>
                    <form action="{{ route('settings.account.destroy') }}" method="POST"
                          onsubmit="return confirm('Yakin hapus akun? Tindakan ini permanen.')">
                        @csrf @method('DELETE')
                        <div class="f">
                            <input type="password" name="password" placeholder="Password kamu" required>
                            @error('password', 'delete') <div class="err">{{ $message }}</div> @enderror
                        </div>
                        <button class="btn danger" type="submit">Hapus Akun Saya</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(() => {
    const tombol = document.querySelectorAll('.tabbtn');
    const panel = document.querySelectorAll('.panel');

    function tampil(nama) {
        tombol.forEach(b => b.classList.toggle('active', b.dataset.tab === nama));
        panel.forEach(p => p.classList.toggle('active', p.id === 'tab-' + nama));
        history.replaceState(null, '', '#' + nama);
    }
    tombol.forEach(b => b.addEventListener('click', () => tampil(b.dataset.tab)));

    let awal = @json(session('tab'));
    @if ($errors->profile->any() || $errors->avatar->any()) awal = 'profil'; @endif
    @if ($errors->password->any()) awal = 'keamanan'; @endif
    @if ($errors->appearance->any()) awal = 'tampilan'; @endif
    @if ($errors->preferences->any()) awal = 'preferensi'; @endif
    @if ($errors->reminder->any()) awal = 'pengingat'; @endif
    @if ($errors->delete->any()) awal = 'bahaya'; @endif

    tampil(awal || location.hash.replace('#', '') || 'profil');
})();
</script>
@endpush
