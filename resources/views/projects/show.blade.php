@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $project->name }}</h4>
    <div>
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header"><strong>Project Details</strong></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-3 text-muted">Status</div>
                    <div class="col-sm-9">
                        @php
                            $statusColors = ['pending' => 'secondary', 'in_progress' => 'info', 'completed' => 'success', 'on_hold' => 'warning'];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }}">
                            {{ ucwords(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-3 text-muted">Priority</div>
                    <div class="col-sm-9">
                        @php $priorityColors = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger', 'urgent' => 'dark']; @endphp
                        <span class="badge bg-{{ $priorityColors[$project->priority] ?? 'secondary' }}">
                            {{ ucfirst($project->priority) }}
                        </span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-3 text-muted">Start Date</div>
                    <div class="col-sm-9">{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '—' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-3 text-muted">End Date</div>
                    <div class="col-sm-9">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '—' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-3 text-muted">Total Tasks</div>
                    <div class="col-sm-9">{{ $project->tasks_count }}</div>
                </div>
                @if($project->description)
                    <div class="row mt-3">
                        <div class="col-sm-12">
                            <strong>Description</strong>
                            <p class="mb-0 mt-1">{{ $project->description }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><strong>Quick Stats</strong></div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Progress</small>
                    <div class="progress" style="height: 8px;">
                        @php
                            $total = $project->tasks_count ?: 1;
                            $completed = $project->tasks->where('status', 'completed')->count();
                            $pct = round(($completed / $total) * 100);
                        @endphp
                        <div class="progress-bar" style="width: {{ $pct }}%">{{ $pct }}%</div>
                    </div>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Completed</span>
                    <span class="badge bg-success">{{ $completed }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>In Progress</span>
                    <span class="badge bg-info">{{ $project->tasks->where('status', 'in_progress')->count() }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Pending</span>
                    <span class="badge bg-secondary">{{ $project->tasks->where('status', 'pending')->count() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Tasks</strong>
        <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Create Task
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Assigned To</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->assignedUser->name ?? '—' }}</td>
                            <td>
                                @php $pColors = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger', 'urgent' => 'dark']; @endphp
                                <span class="badge bg-{{ $pColors[$task->priority] ?? 'secondary' }}">{{ ucfirst($task->priority) }}</span>
                            </td>
                            <td>
                                @php $sColors = ['pending' => 'secondary', 'in_progress' => 'info', 'completed' => 'success', 'on_hold' => 'warning']; @endphp
                                <span class="badge bg-{{ $sColors[$task->status] ?? 'secondary' }}">{{ ucwords(str_replace('_', ' ', $task->status)) }}</span>
                            </td>
                            <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '—' }}</td>
                            <td class="text-center">
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this task?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No tasks for this project.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
