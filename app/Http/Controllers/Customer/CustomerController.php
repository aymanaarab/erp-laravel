<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index(Request $request)
    {
        $customers = $this->customerService->getAll($request->all());
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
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
            'customer_code' => 'required|string|unique:customers,customer_code|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $customer = $this->customerService->create($validated);
        $this->logActivity('created', 'customers', $customer->id, null, $validated);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(int $id)
    {
        $customer = $this->customerService->findById($id);
        return view('customers.show', compact('customer'));
    }

    public function edit(int $id)
    {
        $customer = $this->customerService->findById($id);
        return view('customers.edit', compact('customer'));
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
            'customer_code' => 'required|string|max:50|unique:customers,customer_code,' . $id,
            'credit_limit' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $old = $this->customerService->findById($id)->toArray();
        $customer = $this->customerService->update($id, $validated);
        $this->logActivity('updated', 'customers', $customer->id, $old, $customer->toArray());

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->customerService->findById($id)->toArray();
        $this->customerService->delete($id);
        $this->logActivity('deleted', 'customers', $id, $old);

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
