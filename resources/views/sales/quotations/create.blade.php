@extends('layouts.app')

@section('title', 'Create Quotation')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Create Quotation</h4>
    <a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('quotations.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', request('customer_id')) == $customer->id ? 'selected' : '' }}>{{ $customer->name }} ({{ $customer->customer_code }})</option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="quote_number" class="form-label">Quote Number</label>
                    <input type="text" name="quote_number" id="quote_number" class="form-control @error('quote_number') is-invalid @enderror" value="{{ old('quote_number', $quoteNumber ?? '') }}" readonly>
                    @error('quote_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="valid_until" class="form-label">Valid Until</label>
                    <input type="date" name="valid_until" id="valid_until" class="form-control @error('valid_until') is-invalid @enderror" value="{{ old('valid_until') }}">
                    @error('valid_until') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h5 class="mb-3">Items</h5>
            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th style="width:120px;">Quantity</th>
                            <th style="width:150px;">Unit Price</th>
                            <th style="width:150px;">Total</th>
                            <th style="width:50px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][product_id]" class="form-select product-select" required>
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->unit_price ?? 0 }}">{{ $product->name }} ({{ $product->sku }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="items[0][quantity]" class="form-control item-qty" min="1" value="1" required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[0][unit_price]" class="form-control item-price" min="0" value="0" required>
                            </td>
                            <td>
                                <input type="text" class="form-control item-total" value="0.00" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-x"></i></button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Amount</td>
                            <td>
                                <input type="text" name="amount" id="amount" class="form-control" value="0.00" readonly>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="addRow">
                <i class="bi bi-plus-lg"></i> Add Item
            </button>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Save
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = 1;

    document.getElementById('addRow').addEventListener('click', function () {
        const tbody = document.querySelector('#itemsTable tbody');
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select product-select" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->unit_price ?? 0 }}">{{ $product->name }} ({{ $product->sku }})</option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control item-qty" min="1" value="1" required></td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][unit_price]" class="form-control item-price" min="0" value="0" required></td>
            <td><input type="text" class="form-control item-total" value="0.00" readonly></td>
            <td><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-x"></i></button></td>
        `;
        tbody.appendChild(row);
        rowIndex++;
        attachEvents(row);
    });

    function attachEvents(row) {
        row.querySelector('.remove-row')?.addEventListener('click', function () {
            if (document.querySelector('#itemsTable tbody tr').length > 1) {
                row.remove();
                updateTotal();
            }
        });
        row.querySelector('.product-select')?.addEventListener('change', function () {
            const price = this.options[this.selectedIndex]?.dataset.price || 0;
            row.querySelector('.item-price').value = price;
            calculateRow(row);
        });
        row.querySelector('.item-qty')?.addEventListener('input', function () { calculateRow(row); });
        row.querySelector('.item-price')?.addEventListener('input', function () { calculateRow(row); });
    }

    function calculateRow(row) {
        const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        row.querySelector('.item-total').value = (qty * price).toFixed(2);
        updateTotal();
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.item-total').forEach(function (input) {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById('amount').value = total.toFixed(2);
    }

    document.querySelectorAll('#itemsTable tbody tr').forEach(function (row) {
        attachEvents(row);
    });
});
</script>
@endsection
