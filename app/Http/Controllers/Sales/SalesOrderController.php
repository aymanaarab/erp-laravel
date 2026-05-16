<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\SalesService;
use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $orders = $this->salesService->getAllSalesOrders();
        return view('sales.orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = $this->salesService->getCustomerDropdown();
        return view('sales.orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_number' => 'required|string|unique:sales_orders,order_number|max:50',
            'order_date' => 'required|date',
            'total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'net_total' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order = $this->salesService->createSalesOrder($validated);
        $this->logActivity('created', 'sales_orders', $order->id, null, $validated);

        return redirect()->route('sales-orders.index')->with('success', 'Sales order created successfully.');
    }

    public function show(int $id)
    {
        $order = $this->salesService->findById($id);
        return view('sales.orders.show', compact('order'));
    }

    public function updateStatus(int $id, string $status)
    {
        $validStatuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return redirect()->route('sales-orders.index')->with('error', 'Invalid status.');
        }

        $old = $this->salesService->findById($id)->toArray();
        $order = $this->salesService->update($id, ['status' => $status]);
        $this->logActivity('updated_status', 'sales_orders', $order->id, $old, $order->toArray());

        return redirect()->route('sales-orders.index')->with('success', 'Sales order status updated.');
    }
}
