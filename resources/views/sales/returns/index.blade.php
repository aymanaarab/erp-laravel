@extends('layouts.app')

@section('title', 'Sales Returns')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Sales Returns</h4>
    <a href="{{ route('sales-returns.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Create Return
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Invoice</th>
                        <th>Return Date</th>
                        <th>Reason</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $return)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $return->invoice->invoice_number ?? '-' }}</td>
                            <td>{{ $return->return_date ? \Carbon\Carbon::parse($return->return_date)->format('d-m-Y') : '-' }}</td>
                            <td>{{ Str::limit($return->reason, 40) }}</td>
                            <td>{{ number_format($return->total_amount, 2) }}</td>
                            <td>
                                @if($return->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($return->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($return->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($return->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('sales-returns.edit', $return->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('sales-returns.destroy', $return->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this return?')">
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
                            <td colspan="7" class="text-center py-4 text-muted">No sales returns found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($returns->hasPages())
        <div class="card-footer">
            {{ $returns->links() }}
        </div>
    @endif
</div>
@endsection
