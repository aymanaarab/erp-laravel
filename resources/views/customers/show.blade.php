@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Customer Details</h4>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-person me-2"></i>Customer Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Name</th>
                        <td>{{ $customer->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Code</th>
                        <td>{{ $customer->customer_code }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email</th>
                        <td>{{ $customer->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Phone</th>
                        <td>{{ $customer->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Address</th>
                        <td>{{ $customer->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">City</th>
                        <td>{{ $customer->city ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">State</th>
                        <td>{{ $customer->state ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">ZIP</th>
                        <td>{{ $customer->zip ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Country</th>
                        <td>{{ $customer->country ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            @if($customer->status == 'active')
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
                        <td class="fw-bold fs-5">{{ number_format($customer->balance, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Credit Limit</th>
                        <td>{{ number_format($customer->credit_limit, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Available Credit</th>
                        <td class="{{ $customer->credit_limit - $customer->balance >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($customer->credit_limit - $customer->balance, 2) }}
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
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('quotations.create', ['customer_id' => $customer->id]) }}" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-text"></i> New Quotation
                    </a>
                    <a href="{{ route('sales-orders.create', ['customer_id' => $customer->id]) }}" class="btn btn-outline-primary">
                        <i class="bi bi-cart"></i> New Order
                    </a>
                    <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}" class="btn btn-outline-primary">
                        <i class="bi bi-receipt"></i> New Invoice
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
