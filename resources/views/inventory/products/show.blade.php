@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">{{ $product->name }}</h4>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Product Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th style="width:140px">SKU</th>
                        <td>{{ $product->sku }}</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th>Category</th>
                        <td>{{ $product->category->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Brand</th>
                        <td>{{ $product->brand->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Unit</th>
                        <td>{{ $product->unit->short_name ?? $product->unit->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Buy Price</th>
                        <td>{{ number_format($product->buy_price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Sell Price</th>
                        <td>{{ number_format($product->sell_price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Tax (%)</th>
                        <td>{{ number_format($product->tax_percent, 2) }}%</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{{ $product->description ?? '—' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Stock Levels</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Warehouse</th>
                                <th class="text-end">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stocks as $stock)
                                <tr>
                                    <td>{{ $stock->warehouse->name ?? '—' }}</td>
                                    <td class="text-end">{{ $stock->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-3 text-muted">No stock records.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($product->variants && $product->variants->count() > 0)
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Variants</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Buy Price</th>
                                <th>Sell Price</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->variants as $variant)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $variant->name }}</td>
                                    <td>{{ $variant->sku }}</td>
                                    <td>{{ number_format($variant->buy_price, 2) }}</td>
                                    <td>{{ number_format($variant->sell_price, 2) }}</td>
                                    <td>{{ $variant->stock ?? 0 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
