<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $categories = $this->inventoryService->getAllCategories();
        return view('inventory.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('inventory.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = $this->inventoryService->createCategory($validated);
        $this->logActivity('created', 'categories', $category->id, null, $validated);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(int $id)
    {
        $category = $this->inventoryService->findCategoryById($id);
        return view('inventory.categories.edit', compact('category'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $old = $this->inventoryService->findCategoryById($id)->toArray();
        $category = $this->inventoryService->updateCategory($id, $validated);
        $this->logActivity('updated', 'categories', $category->id, $old, $category->toArray());

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->inventoryService->findCategoryById($id)->toArray();
        $this->inventoryService->deleteCategory($id);
        $this->logActivity('deleted', 'categories', $id, $old);

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
