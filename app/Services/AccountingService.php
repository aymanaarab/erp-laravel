<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\BankAccount;

class AccountingService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new ChartOfAccount());
    }

    // Chart of Account methods
    public function getAllAccounts()
    {
        return ChartOfAccount::paginate(15);
    }

    public function getAccountDropdown(): array
    {
        return ChartOfAccount::pluck('name', 'id')->toArray();
    }

    // Journal Entry methods
    public function getAllJournalEntries()
    {
        return JournalEntry::with('createdBy')->latest()->paginate(15);
    }

    public function createJournalEntry(array $data): JournalEntry
    {
        return JournalEntry::create($data);
    }

    // Bank Account methods
    public function getAllBankAccounts()
    {
        return BankAccount::paginate(15);
    }

    public function createBankAccount(array $data): BankAccount
    {
        return BankAccount::create($data);
    }
}
