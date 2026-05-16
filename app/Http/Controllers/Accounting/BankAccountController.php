<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    protected AccountingService $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    public function index(Request $request)
    {
        $bankAccounts = $this->accountingService->getAllBankAccounts();
        return view('accounting.bank.index', compact('bankAccounts'));
    }

    public function create()
    {
        return view('accounting.bank.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_number' => 'required|string|unique:bank_accounts,account_number|max:50',
            'bank_name' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'balance' => 'nullable|numeric',
            'account_type' => 'required|in:checking,savings,money_market,credit_card',
        ]);

        $bankAccount = $this->accountingService->createBankAccount($validated);
        $this->logActivity('created', 'bank_accounts', $bankAccount->id, null, $validated);

        return redirect()->route('bank-accounts.index')->with('success', 'Bank account created successfully.');
    }
}
