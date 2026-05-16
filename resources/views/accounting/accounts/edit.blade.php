@extends('layouts.app')

@section('title', 'Edit Account')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Account</h4>
    <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('chart-of-accounts.update', $account) }}" method="POST">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $account->code) }}" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $account->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                        <option value="">Select Type</option>
                        <option value="asset" @selected(old('type', $account->type) === 'asset')>Asset</option>
                        <option value="liability" @selected(old('type', $account->type) === 'liability')>Liability</option>
                        <option value="equity" @selected(old('type', $account->type) === 'equity')>Equity</option>
                        <option value="income" @selected(old('type', $account->type) === 'income')>Income</option>
                        <option value="expense" @selected(old('type', $account->type) === 'expense')>Expense</option>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label for="sub_type" class="form-label">Sub Type</label>
                    <input type="text" class="form-control @error('sub_type') is-invalid @enderror" id="sub_type" name="sub_type" value="{{ old('sub_type', $account->sub_type) }}">
                    @error('sub_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="active" @selected(old('status', $account->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $account->status) === 'inactive')>Inactive</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update Account</button>
                <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
