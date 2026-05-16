@extends('layouts.app')

@section('title', 'Adjust Stock')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Adjust Stock</h4>
    <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('stock.adjust.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                    <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                        <option value="">Select Product</option>
                        @foreach($products as $id => $name)
                            <option value="{{ $id }}" {{ old('product_id', request('product_id')) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="warehouse_id" class="form-label">Warehouse <span class="text-danger">*</span></label>
                    <select name="warehouse_id" id="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                        <option value="">Select Warehouse</option>
                        @foreach($warehouses as $id => $name)
                            <option value="{{ $id }}" {{ old('warehouse_id', request('warehouse_id')) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity') }}" required>
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Type <span class="text-danger">*</span></label>
                    <div class="d-flex gap-4 pt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="type_add" value="add" {{ old('type') !== 'subtract' ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_add">
                                <i class="bi bi-plus-circle text-success"></i> Add
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="type_subtract" value="subtract" {{ old('type') == 'subtract' ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_subtract">
                                <i class="bi bi-dash-circle text-danger"></i> Subtract
                            </label>
                        </div>
                    </div>
                    @error('type') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Save Adjustment
            </button>
        </form>
    </div>
</div>
@endsection
