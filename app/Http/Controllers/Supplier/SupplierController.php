<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Services\SupplierService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    protected SupplierService $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->supplierService = $supplierService;
    }

    public function index(Request $request)
    {
        $suppliers = $this->supplierService->getAll($request->all());
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'supplier_code' => 'required|string|unique:suppliers,supplier_code|max:50',
            'balance' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier = $this->supplierService->create($validated);
        $this->logActivity('created', 'suppliers', $supplier->id, null, $validated);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function show(int $id)
    {
        $supplier = $this->supplierService->findById($id);
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(int $id)
    {
        $supplier = $this->supplierService->findById($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'supplier_code' => 'required|string|max:50|unique:suppliers,supplier_code,' . $id,
            'balance' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $old = $this->supplierService->findById($id)->toArray();
        $supplier = $this->supplierService->update($id, $validated);
        $this->logActivity('updated', 'suppliers', $supplier->id, $old, $supplier->toArray());

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->supplierService->findById($id)->toArray();
        $this->supplierService->delete($id);
        $this->logActivity('deleted', 'suppliers', $id, $old);

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
