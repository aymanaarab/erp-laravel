@extends('layouts.app')

@section('title', 'Journal Entries')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Journal Entries</h4>
    <a href="{{ route('journal-entries.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Entry
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Entry #</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Created By</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($journalEntries as $entry)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $entry->entry_number }}</td>
                            <td>{{ \Carbon\Carbon::parse($entry->entry_date)->format('d M Y') }}</td>
                            <td>{{ $entry->description }}</td>
                            <td>{{ $entry->creator->name ?? '—' }}</td>
                            <td class="text-center">
                                <a href="{{ route('journal-entries.show', $entry) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('journal-entries.destroy', $entry) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this journal entry?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No journal entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $journalEntries->links() }}
</div>
@endsection
