@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Edit Invoice</h4>
    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $invoice->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }} ({{ $customer->customer_code }})</option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="invoice_number" class="form-label">Invoice Number</label>
                    <input type="text" name="invoice_number" id="invoice_number" class="form-control @error('invoice_number') is-invalid @enderror" value="{{ old('invoice_number', $invoice->invoice_number) }}" readonly>
                    @error('invoice_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '') }}">
                    @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                        @forelse($invoice->items as $index => $item)
                            <tr>
                                <td>
                                    <select name="items[{{ $index }}][product_id]" class="form-select product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->unit_price ?? 0 }}" {{ $item->product_id == $product->id ? 'selected' : '' }}>{{ $product->name }} ({{ $product->sku }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="items[{{ $index }}][quantity]" class="form-control item-qty" min="1" value="{{ $item->quantity }}" required></td>
                                <td><input type="number" step="0.01" name="items[{{ $index }}][unit_price]" class="form-control item-price" min="0" value="{{ $item->unit_price }}" required></td>
                                <td><input type="number" step="0.01" name="items[{{ $index }}][discount]" class="form-control item-discount" min="0" value="{{ $item->discount ?? 0 }}"></td>
                                <td><input type="text" class="form-control item-total" value="{{ number_format(($item->quantity * $item->unit_price) - ($item->discount ?? 0), 2) }}" readonly></td>
                                <td><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-x"></i></button></td>
                            </tr>
                        @empty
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
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Subtotal</td>
                            <td><input type="text" id="subtotal" class="form-control" value="{{ number_format($invoice->items->sum(fn($i) => ($i->quantity * $i->unit_price) - ($i->discount ?? 0)), 2) }}" readonly></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Discount</td>
                            <td><input type="number" step="0.01" name="discount" id="discount" class="form-control" min="0" value="{{ old('discount', $invoice->discount ?? 0) }}"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Tax</td>
                            <td><input type="number" step="0.01" name="tax" id="tax" class="form-control" min="0" value="{{ old('tax', $invoice->tax ?? 0) }}"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total</td>
                            <td><input type="text" name="total" id="total" class="form-control" value="{{ number_format($invoice->total, 2) }}" readonly></td>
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
                    <option value="draft" {{ old('status', $invoice->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="pending" {{ old('status', $invoice->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="cancelled" {{ old('status', $invoice->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = {{ count($invoice->items) }};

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
