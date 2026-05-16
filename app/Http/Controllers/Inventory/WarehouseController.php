<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $warehouses = $this->inventoryService->getAllWarehouses();
        return view('inventory.warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('inventory.warehouses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:500',
            'capacity' => 'nullable|numeric|min:0',
        ]);

        $warehouse = $this->inventoryService->createWarehouse($validated);
        $this->logActivity('created', 'warehouses', $warehouse->id, null, $validated);

        return redirect()->route('warehouses.index')->with('success', 'Warehouse created successfully.');
    }

    public function edit(int $id)
    {
        $warehouse = $this->inventoryService->findWarehouseById($id);
        return view('inventory.warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:500',
            'capacity' => 'nullable|numeric|min:0',
        ]);

        $old = $this->inventoryService->findWarehouseById($id)->toArray();
        $warehouse = $this->inventoryService->updateWarehouse($id, $validated);
        $this->logActivity('updated', 'warehouses', $warehouse->id, $old, $warehouse->toArray());

        return redirect()->route('warehouses.index')->with('success', 'Warehouse updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->inventoryService->findWarehouseById($id)->toArray();
        $this->inventoryService->deleteWarehouse($id);
        $this->logActivity('deleted', 'warehouses', $id, $old);

        return redirect()->route('warehouses.index')->with('success', 'Warehouse deleted successfully.');
    }
}
