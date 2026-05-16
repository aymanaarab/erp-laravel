@extends('layouts.app')

@section('title', 'Sales Order Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Sales Order Details</h4>
    <a href="{{ route('sales-orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-cart me-2"></i>Order Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Order #</th>
                        <td>{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Customer</th>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Order Date</th>
                        <td>{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') : $order->created_at->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            @php
                                $statusColors = ['pending' => 'warning', 'confirmed' => 'info', 'processing' => 'primary', 'shipped' => 'success', 'delivered' => 'success', 'cancelled' => 'danger'];
                                $color = $statusColors[$order->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst($order->status) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-currency-dollar me-2"></i>Totals</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted">Subtotal</th>
                        <td class="text-end">{{ number_format($order->subtotal ?? $order->total, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Discount</th>
                        <td class="text-end">{{ number_format($order->discount ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tax</th>
                        <td class="text-end">{{ number_format($order->tax ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="fw-bold">Total</th>
                        <td class="text-end fw-bold fs-5">{{ number_format($order->total, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-list me-2"></i>Items</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name ?? '-' }} ({{ $item->product->sku ?? '' }})</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->discount ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format(($item->quantity * $item->unit_price) - ($item->discount ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No items.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total</th>
                        <th class="text-end">{{ number_format($order->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
