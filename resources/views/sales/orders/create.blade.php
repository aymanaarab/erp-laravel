@extends('layouts.app')

@section('title', 'Create Sales Order')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Create Sales Order</h4>
    <a href="{{ route('sales-orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('sales-orders.store') }}" method="POST">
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
                    <label for="order_number" class="form-label">Order Number</label>
                    <input type="text" name="order_number" id="order_number" class="form-control @error('order_number') is-invalid @enderror" value="{{ old('order_number', $orderNumber ?? '') }}" readonly>
                    @error('order_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="order_date" class="form-label">Order Date</label>
                    <input type="date" name="order_date" id="order_date" class="form-control @error('order_date') is-invalid @enderror" value="{{ old('order_date', date('Y-m-d')) }}">
                    @error('order_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h5 class="mb-3">Items</h5>
            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th style="width:100px;">Quantity</th>
                            <th style="width:130px;">Unit Price</th>
                            <th style="width:100px;">Discount</th>
                            <th style="width:130px;">Total</th>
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
                            <td><input type="number" name="items[0][quantity]" class="form-control item-qty" min="1" value="1" required></td>
                            <td><input type="number" step="0.01" name="items[0][unit_price]" class="form-control item-price" min="0" value="0" required></td>
                            <td><input type="number" step="0.01" name="items[0][discount]" class="form-control item-discount" min="0" value="0"></td>
                            <td><input type="text" class="form-control item-total" value="0.00" readonly></td>
                            <td><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-x"></i></button></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Subtotal</td>
                            <td colspan="2"><input type="text" id="subtotal" class="form-control" value="0.00" readonly></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Discount</td>
                            <td colspan="2"><input type="number" step="0.01" name="discount" id="discount" class="form-control" min="0" value="{{ old('discount', 0) }}"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Tax</td>
                            <td colspan="2"><input type="number" step="0.01" name="tax" id="tax" class="form-control" min="0" value="{{ old('tax', 0) }}"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total</td>
                            <td colspan="2"><input type="text" name="total" id="total" class="form-control" value="0.00" readonly></td>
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
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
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
            <td><input type="number" step="0.01" name="items[${rowIndex}][discount]" class="form-control item-discount" min="0" value="0"></td>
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
                calcTotals();
            }
        });
        row.querySelector('.product-select')?.addEventListener('change', function () {
            const price = this.options[this.selectedIndex]?.dataset.price || 0;
            row.querySelector('.item-price').value = price;
            calcRow(row);
        });
        row.querySelector('.item-qty')?.addEventListener('input', function () { calcRow(row); });
        row.querySelector('.item-price')?.addEventListener('input', function () { calcRow(row); });
        row.querySelector('.item-discount')?.addEventListener('input', function () { calcRow(row); });
    }

    function calcRow(row) {
        const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        const disc = parseFloat(row.querySelector('.item-discount').value) || 0;
        const total = (qty * price) - disc;
        row.querySelector('.item-total').value = Math.max(0, total).toFixed(2);
        calcTotals();
    }

    function calcTotals() {
        let subtotal = 0;
        document.querySelectorAll('.item-total').forEach(function (input) {
            subtotal += parseFloat(input.value) || 0;
        });
        document.getElementById('subtotal').value = subtotal.toFixed(2);
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const tax = parseFloat(document.getElementById('tax').value) || 0;
        const total = subtotal - discount + tax;
        document.getElementById('total').value = Math.max(0, total).toFixed(2);
    }

    document.getElementById('discount').addEventListener('input', calcTotals);
    document.getElementById('tax').addEventListener('input', calcTotals);

    document.querySelectorAll('#itemsTable tbody tr').forEach(function (row) {
        attachEvents(row);
    });
});
</script>
@endsection
