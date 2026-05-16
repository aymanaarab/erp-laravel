<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $products = $this->inventoryService->getAll($request->all());
        return view('inventory.products.index', compact('products'));
    }

    public function create()
    {
        $categories = $this->inventoryService->getCategoryDropdown();
        $brands = $this->inventoryService->getBrandDropdown();
        $units = $this->inventoryService->getUnitDropdown();
        return view('inventory.products.create', compact('categories', 'brands', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|unique:products,sku|max:100',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        $product = $this->inventoryService->createProduct($validated);
        $this->logActivity('created', 'products', $product->id, null, $validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(int $id)
    {
        $product = $this->inventoryService->findById($id);
        return view('inventory.products.show', compact('product'));
    }

    public function edit(int $id)
    {
        $product = $this->inventoryService->findById($id);
        $categories = $this->inventoryService->getCategoryDropdown();
        $brands = $this->inventoryService->getBrandDropdown();
        $units = $this->inventoryService->getUnitDropdown();
        return view('inventory.products.edit', compact('product', 'categories', 'brands', 'units'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:100|unique:products,sku,' . $id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        $old = $this->inventoryService->findById($id)->toArray();
        $product = $this->inventoryService->update($id, $validated);
        $this->logActivity('updated', 'products', $product->id, $old, $product->toArray());

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->inventoryService->findById($id)->toArray();
        $this->inventoryService->delete($id);
        $this->logActivity('deleted', 'products', $id, $old);

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
