@extends('layouts.app')

@section('title', 'Supplier Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Supplier Details</h4>
    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-building me-2"></i>Supplier Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Name</th>
                        <td>{{ $supplier->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Code</th>
                        <td>{{ $supplier->supplier_code }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email</th>
                        <td>{{ $supplier->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Phone</th>
                        <td>{{ $supplier->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Address</th>
                        <td>{{ $supplier->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">City</th>
                        <td>{{ $supplier->city ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">State</th>
                        <td>{{ $supplier->state ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">ZIP</th>
                        <td>{{ $supplier->zip ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Country</th>
                        <td>{{ $supplier->country ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            @if($supplier->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-credit-card me-2"></i>Balance Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Current Balance</th>
                        <td class="fw-bold fs-5">{{ number_format($supplier->balance, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Credit Limit</th>
                        <td>{{ number_format($supplier->credit_limit, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Available Credit</th>
                        <td class="{{ $supplier->credit_limit - $supplier->balance >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($supplier->credit_limit - $supplier->balance, 2) }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('purchase-orders.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-outline-primary">
                        <i class="bi bi-truck"></i> New Purchase Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
