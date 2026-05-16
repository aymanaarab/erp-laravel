@extends('layouts.app')

@section('title', 'Leaves')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Leaves</h4>
    <a href="{{ route('leaves.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Create Leave
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leaves as $leave)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $leave->employee->user->name ?? $leave->employee->employee_code ?? '-' }}</td>
                        <td>{{ $leave->leaveType->name ?? $leave->leave_type_id }}</td>
                        <td>{{ $leave->start_date ? \Carbon\Carbon::parse($leave->start_date)->format('Y-m-d') : '-' }}</td>
                        <td>{{ $leave->end_date ? \Carbon\Carbon::parse($leave->end_date)->format('Y-m-d') : '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($leave->reason, 50) ?? '-' }}</td>
                        <td>
                            @if ($leave->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($leave->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif ($leave->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-secondary">{{ $leave->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($leave->status == 'pending')
                                <a href="{{ route('leaves.approve', $leave->id) }}" class="btn btn-sm btn-success" onclick="return confirm('Approve this leave?')">
                                    <i class="bi bi-check-lg"></i>
                                </a>
                                <a href="{{ route('leaves.reject', $leave->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Reject this leave?')">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @else
                                <span class="text-muted">--</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No leaves found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $leaves->links() }}
</div>
@endsection
