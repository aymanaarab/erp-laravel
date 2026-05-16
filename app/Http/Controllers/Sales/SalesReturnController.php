<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\SalesService;
use Illuminate\Http\Request;

class SalesReturnController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $returns = $this->salesService->getAllSalesReturns();
        return view('sales.returns.index', compact('returns'));
    }

    public function create()
    {
        $invoices = $this->salesService->getInvoiceDropdown();
        return view('sales.returns.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'return_date' => 'required|date',
            'reason' => 'nullable|string',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $return = $this->salesService->createSalesReturn($validated);
        $this->logActivity('created', 'sales_returns', $return->id, null, $validated);

        return redirect()->route('sales-returns.index')->with('success', 'Sales return created successfully.');
    }
}
