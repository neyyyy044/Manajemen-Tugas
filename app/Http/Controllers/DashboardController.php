<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $tasks   = $user->tasks()->latest()->get();
        $dueSoon = $user->dueSoonTasks();

        return view('Dashboard', compact('user', 'tasks', 'dueSoon'));
    }
}
