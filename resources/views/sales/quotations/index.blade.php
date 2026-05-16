@extends('layouts.app')

@section('title', 'Quotations')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Quotations</h4>
    <a href="{{ route('quotations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Create Quotation
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Quote #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotations as $quotation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $quotation->quote_number }}</td>
                            <td>{{ $quotation->customer->name ?? '-' }}</td>
                            <td>{{ number_format($quotation->amount, 2) }}</td>
                            <td>{{ $quotation->valid_until ? \Carbon\Carbon::parse($quotation->valid_until)->format('d-m-Y') : '-' }}</td>
                            <td>
                                @php
                                    $statusColors = ['draft' => 'secondary', 'sent' => 'info', 'approved' => 'success', 'rejected' => 'danger', 'converted' => 'primary'];
                                    $color = $statusColors[$quotation->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ ucfirst($quotation->status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('quotations.show', $quotation->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('quotations.edit', $quotation->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('quotations.destroy', $quotation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this quotation?')">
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
                            <td colspan="7" class="text-center py-4 text-muted">No quotations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($quotations->hasPages())
        <div class="card-footer">
            {{ $quotations->links() }}
        </div>
    @endif
</div>
@endsection
