<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index(Request $request)
    {
        $tasks = $this->projectService->getAllTasks();
        return view('projects.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $projects = $this->projectService->getProjectDropdown();
        $users = $this->projectService->getUserDropdown();
        return view('projects.tasks.create', compact('projects', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,on_hold,cancelled',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $task = $this->projectService->createTask($validated);
        $this->logActivity('created', 'tasks', $task->id, null, $validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(int $id)
    {
        $task = $this->projectService->findTaskById($id);
        $projects = $this->projectService->getProjectDropdown();
        $users = $this->projectService->getUserDropdown();
        return view('projects.tasks.edit', compact('task', 'projects', 'users'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,on_hold,cancelled',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $old = $this->projectService->findTaskById($id)->toArray();
        $task = $this->projectService->updateTask($id, $validated);
        $this->logActivity('updated', 'tasks', $task->id, $old, $task->toArray());

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }
}
