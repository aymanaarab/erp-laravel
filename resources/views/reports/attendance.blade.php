@extends('layouts.app')

@section('title', 'Attendance Report')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0"><i class="bi bi-calendar me-2"></i>Attendance Report</h4>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.attendance') }}" class="row g-3">
            <div class="col-md-4">
                <label for="month" class="form-label">Month</label>
                <select name="month" id="month" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label for="year" class="form-label">Year</label>
                <select name="year" id="year" class="form-select">
                    @for($y = now()->year - 2; $y <= now()->year; $y++)
                        <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter"></i> Generate
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-table me-2"></i>Attendance Summary
            <small class="text-muted ms-2">{{ \Carbon\Carbon::create()->month(request('month', now()->month))->format('F') }} {{ request('year', now()->year) }}</small>
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th class="text-end">Present</th>
                        <th class="text-end">Absent</th>
                        <th class="text-end">Leave</th>
                        <th class="text-end">Total Days</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $attendance->employee->user->name ?? $attendance->employee->name ?? '-' }}</td>
                            <td>{{ $attendance->employee->department->name ?? '-' }}</td>
                            <td class="text-end text-success">{{ $attendance->present_count ?? 0 }}</td>
                            <td class="text-end text-danger">{{ $attendance->absent_count ?? 0 }}</td>
                            <td class="text-end text-warning">{{ $attendance->leave_count ?? 0 }}</td>
                            <td class="text-end">{{ ($attendance->present_count ?? 0) + ($attendance->absent_count ?? 0) + ($attendance->leave_count ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No attendance data for selected month.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(isset($attendances) && $attendances->hasPages())
        <div class="card-footer">
            {{ $attendances->links() }}
        </div>
    @endif
</div>
@endsection
