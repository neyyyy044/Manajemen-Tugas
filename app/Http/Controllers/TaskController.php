<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return redirect()->route('tasks.index');
    }

    public function store(Request $request)
    {
        $task = new Task();
        $task->user_id = Auth::id();
        $this->simpan($request, $task);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id != Auth::id(), 403);
        $this->simpan($request, $task);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id != Auth::id(), 403);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    private function simpan(Request $request, Task $task)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'matkul'      => 'required|string|max:100',
            'description' => 'nullable|string',
            'deadline'    => 'required|date',
            'status'      => 'required|in:belum,proses,selesai',
        ]);

        $task->title       = $data['title'];
        $task->matkul      = $data['matkul'];
        $task->description = $data['description'] ?? null;
        $task->due_date    = $data['deadline'];
        $task->status      = $data['status'];
        $task->is_done     = $data['status'] === 'selesai';
        $task->save();
    }

    public function calendar()
{
    $tasks = Task::where('user_id', Auth::id())->get();

    return view('tasks.calender', compact('tasks'));
}
}
