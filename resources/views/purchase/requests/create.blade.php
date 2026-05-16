@extends('layouts.app')

@section('title', 'Create Purchase Request')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Create Purchase Request</h4>
    <a href="{{ route('purchase-requests.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('purchase-requests.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="request_number" class="form-label">Request Number</label>
                    <input type="text" name="request_number" id="request_number" class="form-control @error('request_number') is-invalid @enderror" value="{{ old('request_number', $requestNumber ?? '') }}" readonly>
                    @error('request_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="requestor_id" class="form-label">Requestor</label>
                    <select name="requestor_id" id="requestor_id" class="form-select @error('requestor_id') is-invalid @enderror">
                        <option value="{{ auth()->id() }}">{{ auth()->user()->name }} (You)</option>
                    </select>
                    @error('requestor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="requested_date" class="form-label">Requested Date</label>
                    <input type="date" name="requested_date" id="requested_date" class="form-control @error('requested_date') is-invalid @enderror" value="{{ old('requested_date', date('Y-m-d')) }}">
                    @error('requested_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
