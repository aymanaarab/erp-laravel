<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Services\HRService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected HRService $hrService;

    public function __construct(HRService $hrService)
    {
        $this->hrService = $hrService;
    }

    public function index(Request $request)
    {
        $departments = $this->hrService->getAllDepartments();
        return view('hr.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('hr.departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $department = $this->hrService->createDepartment($validated);
        $this->logActivity('created', 'departments', $department->id, null, $validated);

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function edit(int $id)
    {
        $department = $this->hrService->findById($id);
        return view('hr.departments.edit', compact('department'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $old = $this->hrService->findById($id)->toArray();
        $department = $this->hrService->updateDepartment($id, $validated);
        $this->logActivity('updated', 'departments', $department->id, $old, $department->toArray());

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->hrService->findById($id)->toArray();
        $this->hrService->deleteDepartment($id);
        $this->logActivity('deleted', 'departments', $id, $old);

        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
