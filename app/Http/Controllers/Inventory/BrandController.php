<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $brands = $this->inventoryService->getAllBrands();
        return view('inventory.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('inventory.brands.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $brand = $this->inventoryService->createBrand($validated);
        $this->logActivity('created', 'brands', $brand->id, null, $validated);

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }

    public function edit(int $id)
    {
        $brand = $this->inventoryService->findBrandById($id);
        return view('inventory.brands.edit', compact('brand'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $old = $this->inventoryService->findBrandById($id)->toArray();
        $brand = $this->inventoryService->updateBrand($id, $validated);
        $this->logActivity('updated', 'brands', $brand->id, $old, $brand->toArray());

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->inventoryService->findBrandById($id)->toArray();
        $this->inventoryService->deleteBrand($id);
        $this->logActivity('deleted', 'brands', $id, $old);

        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}
