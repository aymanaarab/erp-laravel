@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tasks</h4>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Create Task
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Project</th>
                        <th>Assigned To</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->project->name ?? '—' }}</td>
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
                            <td colspan="8" class="text-center text-muted py-4">No tasks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $tasks->links() }}
</div>
@endsection
