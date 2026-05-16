<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    protected AccountingService $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    public function index(Request $request)
    {
        $accounts = $this->accountingService->getAllAccounts();
        return view('accounting.accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('accounting.accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:chart_of_accounts,code|max:50',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,income,expense',
            'sub_type' => 'nullable|string|max:255',
            'balance' => 'nullable|numeric',
            'status' => 'required|in:active,inactive',
        ]);

        $account = $this->accountingService->create($validated);
        $this->logActivity('created', 'chart_of_accounts', $account->id, null, $validated);

        return redirect()->route('chart-of-accounts.index')->with('success', 'Account created successfully.');
    }

    public function edit(int $id)
    {
        $account = $this->accountingService->findById($id);
        return view('accounting.accounts.edit', compact('account'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:chart_of_accounts,code,' . $id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,income,expense',
            'sub_type' => 'nullable|string|max:255',
            'balance' => 'nullable|numeric',
            'status' => 'required|in:active,inactive',
        ]);

        $old = $this->accountingService->findById($id)->toArray();
        $account = $this->accountingService->update($id, $validated);
        $this->logActivity('updated', 'chart_of_accounts', $account->id, $old, $account->toArray());

        return redirect()->route('chart-of-accounts.index')->with('success', 'Account updated successfully.');
    }
}
