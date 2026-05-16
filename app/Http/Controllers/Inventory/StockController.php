<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $stocks = $this->inventoryService->getAllStocks();
        return view('inventory.stock.index', compact('stocks'));
    }

    public function adjust()
    {
        $products = $this->inventoryService->getProductDropdown();
        $warehouses = $this->inventoryService->getWarehouseDropdown();
        return view('inventory.stock.adjust', compact('products', 'warehouses'));
    }

    public function adjustStore(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|integer',
            'type' => 'required|in:add,subtract,set',
        ]);

        $stock = $this->inventoryService->adjustStock($validated);
        $this->logActivity('adjusted', 'stock', $stock->id, null, $validated);

        return redirect()->route('stock.index')->with('success', 'Stock adjusted successfully.');
    }
}
