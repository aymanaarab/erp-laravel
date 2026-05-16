<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Services\HRService;
use Illuminate\Http\Request;

class DesignationController extends Controller
{
    protected HRService $hrService;

    public function __construct(HRService $hrService)
    {
        $this->hrService = $hrService;
    }

    public function index(Request $request)
    {
        $designations = $this->hrService->getAllDesignations();
        return view('hr.designations.index', compact('designations'));
    }

    public function create()
    {
        $departments = $this->hrService->getDepartmentsForDropdown();
        return view('hr.designations.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        $designation = $this->hrService->createDesignation($validated);
        $this->logActivity('created', 'designations', $designation->id, null, $validated);

        return redirect()->route('designations.index')->with('success', 'Designation created successfully.');
    }

    public function edit(int $id)
    {
        $designation = $this->hrService->findById($id);
        $departments = $this->hrService->getDepartmentsForDropdown();
        return view('hr.designations.edit', compact('designation', 'departments'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        $old = $this->hrService->findById($id)->toArray();
        $designation = $this->hrService->updateDesignation($id, $validated);
        $this->logActivity('updated', 'designations', $designation->id, $old, $designation->toArray());

        return redirect()->route('designations.index')->with('success', 'Designation updated successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->hrService->findById($id)->toArray();
        $this->hrService->deleteDesignation($id);
        $this->logActivity('deleted', 'designations', $id, $old);

        return redirect()->route('designations.index')->with('success', 'Designation deleted successfully.');
    }
}
