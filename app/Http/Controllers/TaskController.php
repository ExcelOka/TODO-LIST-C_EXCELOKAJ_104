<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $today = now()->startOfDay();
        $limit = now()->addDays(3)->endOfDay();

        $upcomingTasks = Task::where('is_completed', false)
            ->whereBetween('deadline', [$today, $limit])
            ->orderBy('deadline')
            ->get();

        $groupedTasks = Task::with('delegatedTo') // eager load
            ->orderBy('is_completed')
            ->orderBy('deadline')
            ->get()
            ->groupBy('status');

        return view('tasks.index', compact('upcomingTasks', 'groupedTasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required|date',
            'status' => 'required|in:Penting sekali,Menengah,Tidak harus',
            'delegated_to' => 'nullable|exists:users,id',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'is_completed' => $request->has('is_completed'),
            'delegated_to' => $request->delegated_to,
            'user_id' => auth()->id(), // creator
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan...');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required|date',
            'status' => 'required|in:Penting sekali,Menengah,Tidak harus',
            'delegated_to' => 'nullable|exists:users,id',
        ]);

        $task = Task::findOrFail($id);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'is_completed' => $request->has('is_completed'),
            'delegated_to' => $request->delegated_to,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui...');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas Berhasil dihapus...');
    }
}
