@extends('layouts.app')

@section('title', 'HR Report')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0"><i class="bi bi-person me-2"></i>HR Report</h4>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label text-muted">Total Employees</div>
                        <div class="stat-value text-primary">{{ $totalEmployees ?? 0 }}</div>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label text-muted">Total Salary</div>
                        <div class="stat-value text-success">{{ number_format($totalSalary ?? 0, 2) }}</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-building me-2"></i>Employees by Department</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Department</th>
                        <th class="text-end">Employee Count</th>
                        <th class="text-end">Total Salary</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td>{{ $dept->name }}</td>
                            <td class="text-end">{{ $dept->employees_count ?? 0 }}</td>
                            <td class="text-end">{{ number_format($dept->employees_sum_salary ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-3 text-muted">No department data.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th>Total</th>
                        <th class="text-end">{{ $totalEmployees ?? 0 }}</th>
                        <th class="text-end">{{ number_format($totalSalary ?? 0, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
