@extends('layouts.app')

@section('title', 'Purchase Order Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Purchase Order Details</h4>
    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-truck me-2"></i>Order Information</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th class="text-muted" style="width: 150px;">Order #</th>
                <td>{{ $order->order_number }}</td>
            </tr>
            <tr>
                <th class="text-muted">Supplier</th>
                <td>{{ $order->supplier->name ?? '-' }}</td>
            </tr>
            <tr>
                <th class="text-muted">Purchase Request</th>
                <td>{{ $order->purchaseRequest->request_number ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th class="text-muted">Order Date</th>
                <td>{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') : '-' }}</td>
            </tr>
            <tr>
                <th class="text-muted">Expected Delivery</th>
                <td>{{ $order->expected_delivery ? \Carbon\Carbon::parse($order->expected_delivery)->format('d-m-Y') : '-' }}</td>
            </tr>
            <tr>
                <th class="text-muted">Status</th>
                <td>
                    @php
                        $statusColors = ['draft' => 'secondary', 'pending' => 'warning', 'approved' => 'info', 'ordered' => 'primary', 'received' => 'success', 'cancelled' => 'danger'];
                        $color = $statusColors[$order->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $color }}">{{ ucfirst($order->status) }}</span>
                </td>
            </tr>
            <tr>
                <th class="text-muted">Total</th>
                <td class="fw-bold fs-5">{{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
