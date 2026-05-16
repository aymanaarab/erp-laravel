<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $units = $this->inventoryService->getAllUnits();
        return view('inventory.units.index', compact('units'));
    }

    public function create()
    {
        return view('inventory.units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:50',
        ]);

        $unit = $this->inventoryService->createUnit($validated);
        $this->logActivity('created', 'units', $unit->id, null, $validated);

        return redirect()->route('units.index')->with('success', 'Unit created successfully.');
    }

    public function edit(int $id)
    {
        $unit = $this->inventoryService->findUnitById($id);
        return view('inventory.units.edit', compact('unit'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:50',
        ]);

        $old = $this->inventoryService->findUnitById($id)->toArray();
        $unit = $this->inventoryService->updateUnit($id, $validated);
        $this->logActivity('updated', 'units', $unit->id, $old, $unit->toArray());

        return redirect()->route('units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->inventoryService->findUnitById($id)->toArray();
        $this->inventoryService->deleteUnit($id);
        $this->logActivity('deleted', 'units', $id, $old);

        return redirect()->route('units.index')->with('success', 'Unit deleted successfully.');
    }
}
