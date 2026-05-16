@extends('layouts.app')

@section('title', 'Purchase Requests')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Purchase Requests</h4>
    <a href="{{ route('purchase-requests.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Create Request
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Request #</th>
                        <th>Requestor</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $request->request_number }}</td>
                            <td>{{ $request->requestor->name ?? '-' }}</td>
                            <td>{{ $request->requested_date ? \Carbon\Carbon::parse($request->requested_date)->format('d-m-Y') : $request->created_at->format('d-m-Y') }}</td>
                            <td>
                                @php
                                    $statusColors = ['draft' => 'secondary', 'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'ordered' => 'primary'];
                                    $color = $statusColors[$request->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ ucfirst($request->status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('purchase-requests.show', $request->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('purchase-requests.edit', $request->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('purchase-requests.destroy', $request->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this request?')">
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
                            <td colspan="6" class="text-center py-4 text-muted">No purchase requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
        <div class="card-footer">
            {{ $requests->links() }}
        </div>
    @endif
</div>
@endsection
