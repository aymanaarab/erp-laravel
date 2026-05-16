<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Services\HRService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    protected HRService $hrService;

    public function __construct(HRService $hrService)
    {
        $this->hrService = $hrService;
    }

    public function index(Request $request)
    {
        $employees = $this->hrService->getAllEmployees();
        return view('hr.employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = $this->hrService->getDepartmentsForDropdown();
        return view('hr.employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'employee_code' => 'required|string|unique:employees,employee_code',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $employee = $this->hrService->createEmployee($validated);
        $this->logActivity('created', 'employees', $employee->id, null, $validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(int $id)
    {
        $employee = $this->hrService->findById($id);
        return view('hr.employees.show', compact('employee'));
    }

    public function edit(int $id)
    {
        $employee = $this->hrService->findById($id);
        $departments = $this->hrService->getDepartmentsForDropdown();
        return view('hr.employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . optional($this->hrService->findById($id)->user)->id,
            'phone' => 'nullable|string|max:20',
            'employee_code' => 'required|string|unique:employees,employee_code,' . $id,
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $old = $this->hrService->findById($id)->toArray();
        $employee = $this->hrService->updateEmployee($id, $validated);
        $this->logActivity('updated', 'employees', $employee->id, $old, $employee->toArray());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->hrService->findById($id)->toArray();
        $this->hrService->deleteEmployee($id);
        $this->logActivity('deleted', 'employees', $id, $old);

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
