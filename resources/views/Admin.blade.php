@extends('layouts.app')

@section('title', 'Admin - Manajemen Tugas')
@section('heading', 'Panel Admin')

@push('styles')
<style>
.admin-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-bottom: 22px; }
.admin-stats strong { display: block; font-size: 30px; color: #c10f29; }
.admin-table { overflow-x: auto; }
.admin-table h2 { font-size: 20px; margin-bottom: 12px; }
.admin-table table { width: 100%; min-width: 650px; border-collapse: collapse; }
.admin-table th, .admin-table td { padding: 14px 10px; text-align: left; border-bottom: 1px solid var(--line); }
.admin-table small { display: block; color: var(--muted); }
.hapus { border: 0; border-radius: 8px; padding: 8px 14px; background: #c10f29; color: #fff; font: inherit; cursor: pointer; }
.badge { padding: 4px 12px; border-radius: 20px; background: var(--soft); font-size: 12px; }
.sukses { margin-bottom: 20px; padding: 14px 20px; border-radius: 12px; background: var(--soft); }

@@media (max-width: 900px) {
    .admin-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
@endpush

@section('content')
    @if (session('success'))
        <div class="sukses">{{ session('success') }}</div>
    @endif

    <section class="admin-stats">
        <div class="box">Total Pengguna <strong>{{ $users->count() }}</strong></div>
        <div class="box">Total Tugas <strong>{{ $users->sum('tasks_count') }}</strong></div>
        <div class="box">Tugas Selesai <strong>{{ $users->sum('selesai_count') }}</strong></div>
        <div class="box">Terlambat <strong>{{ $users->sum('terlambat_count') }}</strong></div>
    </section>

    <section class="box admin-table">
        <h2>Data Pengguna</h2>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pengguna</th>
                    <th>Total Tugas</th>
                    <th>Selesai</th>
                    <th>Terlambat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $u->name }}<small>{{ $u->email }}</small></td>
                        <td>{{ $u->tasks_count }}</td>
                        <td>{{ $u->selesai_count }}</td>
                        <td>{{ $u->terlambat_count }}</td>
                        <td>
                            @if ($u->is_admin)
                                <span class="badge">Admin</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                      onsubmit="return confirm('Hapus pengguna ini beserta semua tugasnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="hapus">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
