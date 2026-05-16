<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\SalesService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $payments = $this->salesService->getAllPayments();
        return view('sales.payments.index', compact('payments'));
    }

    public function create()
    {
        $invoices = $this->salesService->getInvoiceDropdown();
        return view('sales.payments.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,check,bank_transfer,credit_card,other',
            'reference' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed',
        ]);

        $payment = $this->salesService->createPayment($validated);
        $this->logActivity('created', 'payments', $payment->id, null, $validated);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
