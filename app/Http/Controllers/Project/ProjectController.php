<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index(Request $request)
    {
        $projects = $this->projectService->getAll($request->all());
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planned,in_progress,completed,on_hold,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'created_by' => 'required|exists:users,id',
        ]);

        $project = $this->projectService->create($validated);
        $this->logActivity('created', 'projects', $project->id, null, $validated);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(int $id)
    {
        $project = $this->projectService->findById($id);
        return view('projects.show', compact('project'));
    }

    public function edit(int $id)
    {
        $project = $this->projectService->findById($id);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planned,in_progress,completed,on_hold,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $old = $this->projectService->findById($id)->toArray();
        $project = $this->projectService->update($id, $validated);
        $this->logActivity('updated', 'projects', $project->id, $old, $project->toArray());

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }
}
