<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Services\PurchaseService;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    protected PurchaseService $purchaseService;

    public function __construct(PurchaseService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    public function index(Request $request)
    {
        $orders = $this->purchaseService->getAllPurchaseOrders();
        return view('purchase.orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = $this->purchaseService->getSupplierDropdown();
        $purchaseRequests = $this->purchaseService->getPurchaseRequestDropdown();
        return view('purchase.orders.create', compact('suppliers', 'purchaseRequests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_request_id' => 'nullable|exists:purchase_requests,id',
            'order_number' => 'required|string|unique:purchase_orders,order_number|max:50',
            'order_date' => 'required|date',
            'expected_delivery' => 'nullable|date|after_or_equal:order_date',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,shipped,received,cancelled',
        ]);

        $order = $this->purchaseService->createPurchaseOrder($validated);
        $this->logActivity('created', 'purchase_orders', $order->id, null, $validated);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order created successfully.');
    }

    public function show(int $id)
    {
        $order = $this->purchaseService->findById($id);
        return view('purchase.orders.show', compact('order'));
    }
}
