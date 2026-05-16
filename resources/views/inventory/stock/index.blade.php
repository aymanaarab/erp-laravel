@extends('layouts.app')

@section('title', 'Stock')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Stock</h4>
    <a href="{{ route('stock.adjust') }}" class="btn btn-warning">
        <i class="bi bi-sliders"></i> Adjust Stock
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
                        <th>Warehouse</th>
                        <th>Quantity</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $stock->product->name ?? '—' }}
                                <small class="text-muted d-block">{{ $stock->product->sku ?? '' }}</small>
                            </td>
                            <td>{{ $stock->warehouse->name ?? '—' }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td class="text-end">
                                <a href="{{ route('stock.adjust') }}?product_id={{ $stock->product_id }}&warehouse_id={{ $stock->warehouse_id }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-sliders"></i> Adjust
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No stock records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stocks->hasPages())
        <div class="card-footer">
            {{ $stocks->links() }}
        </div>
    @endif
</div>
@endsection
