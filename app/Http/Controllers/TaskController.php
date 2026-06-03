<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected $users = null;
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($request->ajax()) {
            $tasks = Task::all();
            return response()->json($tasks);
        }
        return view('tasks.list');
    }

    public function create()
    {
        $users = User::whereHas('role', function ($query) {
            $query->where('roles.name', '<>', 'leader');
        })->pluck('name', 'id');
        $status = [
            0 => 'Pending',
            1 => 'In Progress',
            2 => 'Completed',
        ];
        return view('tasks.add', compact('users', 'status'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string'],
            'description' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:0,1,2'],
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
        ]);

        Task::create($validated);
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function edit(Request $request, $id)
    {
        $users = User::whereHas('role', function ($query) {
            $query->where('roles.name', '<>', 'leader');
        })->pluck('name', 'id');
        $status = [
            0 => 'Pending',
            1 => 'In Progress',
            2 => 'Completed',
        ];

        $task = Task::find($id);
        return view('tasks.add', compact('users', 'status', 'task'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string'],
            'description' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:0,1,2'],
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
        ]);

        $task = Task::find($id);
        if (empty($task)) {
            return back()->withErrors(['error' => 'Task not found']);
        }

        $task->update($validated);
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    public function delete($id)
    {
        $task = Task::find($id);
        if (empty($task)) {
            return back()->withErrors(['error' => 'Task not found']);
        }
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}
