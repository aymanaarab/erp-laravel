<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\SalesService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $quotations = $this->salesService->getAllQuotations();
        return view('sales.quotations.index', compact('quotations'));
    }

    public function create()
    {
        $customers = $this->salesService->getCustomerDropdown();
        return view('sales.quotations.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quote_number' => 'required|string|unique:quotations,quote_number|max:50',
            'amount' => 'required|numeric|min:0',
            'valid_until' => 'required|date',
            'status' => 'required|in:draft,sent,accepted,rejected',
        ]);

        $quotation = $this->salesService->create($validated);
        $this->logActivity('created', 'quotations', $quotation->id, null, $validated);

        return redirect()->route('quotations.index')->with('success', 'Quotation created successfully.');
    }

    public function show(int $id)
    {
        $quotation = $this->salesService->findById($id);
        return view('sales.quotations.show', compact('quotation'));
    }

    public function edit(int $id)
    {
        $quotation = $this->salesService->findById($id);
        $customers = $this->salesService->getCustomerDropdown();
        return view('sales.quotations.edit', compact('quotation', 'customers'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quote_number' => 'required|string|max:50|unique:quotations,quote_number,' . $id,
            'amount' => 'required|numeric|min:0',
            'valid_until' => 'required|date',
            'status' => 'required|in:draft,sent,accepted,rejected',
        ]);

        $old = $this->salesService->findById($id)->toArray();
        $quotation = $this->salesService->update($id, $validated);
        $this->logActivity('updated', 'quotations', $quotation->id, $old, $quotation->toArray());

        return redirect()->route('quotations.index')->with('success', 'Quotation updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->salesService->findById($id)->toArray();
        $this->salesService->delete($id);
        $this->logActivity('deleted', 'quotations', $id, $old);

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }
}
