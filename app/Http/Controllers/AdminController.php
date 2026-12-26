<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::withCount([
            'tasks',
            'tasks as selesai_count' => fn ($q) => $q->where('status', 'Selesai'),
            'tasks as terlambat_count' => fn ($q) => $q
                ->where('status', '!=', 'Selesai')
                ->whereDate('due_date', '<', today()->toDateString()),
        ])->latest()->get();

        return view('Admin', compact('users'));
    }

    public function destroy(User $user)
    {
        abort_if($user->is_admin, 403, 'Akun admin tidak bisa dihapus.');

        $user->tasks()->delete();
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
