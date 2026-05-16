<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockTransferController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $transfers = $this->inventoryService->getAllStockTransfers();
        return view('inventory.stock-transfers.index', compact('transfers'));
    }

    public function create()
    {
        $products = $this->inventoryService->getProductDropdown();
        $warehouses = $this->inventoryService->getWarehouseDropdown();
        return view('inventory.stock-transfers.create', compact('products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_warehouse_id' => 'required|exists:warehouses,id|different:to_warehouse_id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'transfer_date' => 'required|date',
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $transfer = $this->inventoryService->createStockTransfer($validated);
        $this->logActivity('created', 'stock_transfers', $transfer->id, null, $validated);

        return redirect()->route('stock-transfers.index')->with('success', 'Stock transfer created successfully.');
    }
}
