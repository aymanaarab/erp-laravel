@extends('layouts.app')

@section('title', 'Stock Transfers')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Stock Transfers</h4>
    <a href="{{ route('stock-transfers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Create Transfer
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>From Warehouse</th>
                        <th>To Warehouse</th>
                        <th>Quantity</th>
                        <th>Transfer Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockTransfers as $transfer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transfer->product->name ?? '—' }}</td>
                            <td>{{ $transfer->fromWarehouse->name ?? '—' }}</td>
                            <td>{{ $transfer->toWarehouse->name ?? '—' }}</td>
                            <td>{{ $transfer->quantity }}</td>
                            <td>{{ $transfer->transfer_date ? $transfer->transfer_date->format('d-m-Y') : '—' }}</td>
                            <td>
                                @if($transfer->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form action="{{ route('stock-transfers.destroy', $transfer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this transfer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No stock transfers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stockTransfers->hasPages())
        <div class="card-footer">
            {{ $stockTransfers->links() }}
        </div>
    @endif
</div>
@endsection
