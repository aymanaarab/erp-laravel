<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\SalesService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $invoices = $this->salesService->getAllInvoices();
        return view('sales.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = $this->salesService->getCustomerDropdown();
        return view('sales.invoices.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number|max:50',
            'order_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:order_date',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        $invoice = $this->salesService->createInvoice($validated);
        $this->logActivity('created', 'invoices', $invoice->id, null, $validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(int $id)
    {
        $invoice = $this->salesService->findById($id);
        return view('sales.invoices.show', compact('invoice'));
    }

    public function edit(int $id)
    {
        $invoice = $this->salesService->findById($id);
        $customers = $this->salesService->getCustomerDropdown();
        return view('sales.invoices.edit', compact('invoice', 'customers'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_number' => 'required|string|max:50|unique:invoices,invoice_number,' . $id,
            'order_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:order_date',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        $old = $this->salesService->findById($id)->toArray();
        $invoice = $this->salesService->update($id, $validated);
        $this->logActivity('updated', 'invoices', $invoice->id, $old, $invoice->toArray());

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->salesService->findById($id)->toArray();
        $this->salesService->delete($id);
        $this->logActivity('deleted', 'invoices', $id, $old);

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function downloadPdf(int $id)
    {
        $invoice = $this->salesService->findById($id);
        $pdf = $this->salesService->generateInvoicePdf($invoice);
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
