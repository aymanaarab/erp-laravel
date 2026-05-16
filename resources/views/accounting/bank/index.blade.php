@extends('layouts.app')

@section('title', 'Bank Accounts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Bank Accounts</h4>
    <a href="{{ route('bank-accounts.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Bank Account
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Account #</th>
                        <th>Bank Name</th>
                        <th>Account Holder</th>
                        <th class="text-end">Balance</th>
                        <th>Type</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bankAccounts as $account)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $account->account_number }}</td>
                            <td>{{ $account->bank_name }}</td>
                            <td>{{ $account->account_holder }}</td>
                            <td class="text-end">{{ number_format($account->balance, 2) }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $account->account_type)) }}</td>
                            <td class="text-center">
                                <a href="{{ route('bank-accounts.edit', $account) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('bank-accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this bank account?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No bank accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $bankAccounts->links() }}
</div>
@endsection
