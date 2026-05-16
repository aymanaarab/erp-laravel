<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    protected AccountingService $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    public function index(Request $request)
    {
        $entries = $this->accountingService->getAllJournalEntries();
        return view('accounting.journal.index', compact('entries'));
    }

    public function create()
    {
        $accounts = $this->accountingService->getAccountDropdown();
        return view('accounting.journal.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $entry = $this->accountingService->createJournalEntry($validated);
        $this->logActivity('created', 'journal_entries', $entry->id, null, $validated);

        return redirect()->route('journal-entries.index')->with('success', 'Journal entry created successfully.');
    }

    public function show(int $id)
    {
        $entry = JournalEntry::with('creator')->findOrFail($id);
        return view('accounting.journal.show', compact('entry'));
    }
}
