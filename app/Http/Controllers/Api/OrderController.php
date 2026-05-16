<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        return SalesOrder::with(['customer', 'items.product'])->paginate(20);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'status' => 'sometimes|string',
        ]);

        $validated['order_number'] = 'SO-' . strtoupper(Str::random(8));
        $validated['net_total'] = ($validated['total'] ?? 0) - ($validated['discount'] ?? 0) + ($validated['tax'] ?? 0);

        $order = SalesOrder::create($validated);

        return response()->json($order->load('customer'), 201);
    }

    public function show(SalesOrder $order)
    {
        return $order->load(['customer', 'items.product']);
    }

    public function update(Request $request, SalesOrder $order)
    {
        $validated = $request->validate([
            'status' => 'sometimes|string|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update($validated);

        return response()->json($order);
    }

    public function destroy(SalesOrder $order)
    {
        $order->delete();

        return response()->json(null, 204);
    }
}
