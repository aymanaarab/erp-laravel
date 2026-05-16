@extends('layouts.app')

@section('title', 'Financial Report')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Financial Report</h4>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label text-muted">Total Income</div>
                        <div class="stat-value text-success">{{ number_format($totalIncome ?? 0, 2) }}</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label text-muted">Total Expenses</div>
                        <div class="stat-value text-danger">{{ number_format($totalExpenses ?? 0, 2) }}</div>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-{{ ($totalIncome ?? 0) - ($totalExpenses ?? 0) >= 0 ? 'success' : 'danger' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label text-muted">Profit / Loss</div>
                        <div class="stat-value {{ ($totalIncome ?? 0) - ($totalExpenses ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format(($totalIncome ?? 0) - ($totalExpenses ?? 0), 2) }}
                        </div>
                    </div>
                    <div class="stat-icon bg-{{ ($totalIncome ?? 0) - ($totalExpenses ?? 0) >= 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ ($totalIncome ?? 0) - ($totalExpenses ?? 0) >= 0 ? 'success' : 'danger' }}">
                        <i class="bi bi-{{ ($totalIncome ?? 0) - ($totalExpenses ?? 0) >= 0 ? 'graph-up' : 'graph-down' }}"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-currency-dollar me-2 text-success"></i>Income Summary</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Source</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomes as $income)
                        <tr>
                            <td>{{ $income->description ?? 'Invoice Payments' }}</td>
                            <td class="text-end text-success">{{ number_format($income->total ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-3 text-muted">No income data.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <th>Total Income</th>
                        <th class="text-end">{{ number_format($totalIncome ?? 0, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-cash-stack me-2 text-danger"></i>Expense Summary</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Category</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->category ?? 'General' }}</td>
                            <td class="text-end text-danger">{{ number_format($expense->total ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-3 text-muted">No expense data.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-danger">
                        <th>Total Expenses</th>
                        <th class="text-end">{{ number_format($totalExpenses ?? 0, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
