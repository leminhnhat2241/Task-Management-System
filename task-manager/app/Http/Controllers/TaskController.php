<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::query()
            ->with(['project'])
            ->whereHas('project', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::query()
            ->where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')->where(function ($query) {
                    $query->where('user_id', Auth::id());
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['todo', 'doing', 'done'])],
        ]);

        $task = new Task();
        $task->project_id = $validated['project_id'];
        $task->title = $validated['title'];
        $task->description = $validated['description'] ?? null;
        $task->status = $validated['status'];
        $task->save();

        return redirect()->route('tasks.index')
            ->with('success', 'Tạo task thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $task->load('project');

        if (!$task->project || $task->project->user_id !== Auth::id()) {
            abort(403);
        }

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $task->load('project');

        if (!$task->project || $task->project->user_id !== Auth::id()) {
            abort(403);
        }

        $projects = Project::query()
            ->where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $task->load('project');

        if (!$task->project || $task->project->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')->where(function ($query) {
                    $query->where('user_id', Auth::id());
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['todo', 'doing', 'done'])],
        ]);

        $task->project_id = $validated['project_id'];
        $task->title = $validated['title'];
        $task->description = $validated['description'] ?? null;
        $task->status = $validated['status'];
        $task->save();

        return redirect()->route('tasks.index')
            ->with('success', 'Cập nhật task thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->load('project');

        if (!$task->project || $task->project->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Xóa task thành công');
    }
}
