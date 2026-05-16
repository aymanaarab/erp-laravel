@extends('layouts.app')

@section('title', 'Purchase Request Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Purchase Request Details</h4>
    <a href="{{ route('purchase-requests.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-file-earmark me-2"></i>Request Information</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th class="text-muted" style="width: 150px;">Request #</th>
                <td>{{ $request->request_number }}</td>
            </tr>
            <tr>
                <th class="text-muted">Requestor</th>
                <td>{{ $request->requestor->name ?? '-' }}</td>
            </tr>
            <tr>
                <th class="text-muted">Requested Date</th>
                <td>{{ $request->requested_date ? \Carbon\Carbon::parse($request->requested_date)->format('d-m-Y') : '-' }}</td>
            </tr>
            <tr>
                <th class="text-muted">Status</th>
                <td>
                    @php
                        $statusColors = ['draft' => 'secondary', 'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'ordered' => 'primary'];
                        $color = $statusColors[$request->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $color }}">{{ ucfirst($request->status) }}</span>
                </td>
            </tr>
            <tr>
                <th class="text-muted">Notes</th>
                <td>{{ $request->notes ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
