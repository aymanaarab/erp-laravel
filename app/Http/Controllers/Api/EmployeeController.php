<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return Employee::with(['user', 'department', 'designation'])->paginate(20);
    }

    public function show(Employee $employee)
    {
        return $employee->load(['user', 'department', 'designation', 'attendances', 'leaveRequests']);
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'salary' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|string|in:active,inactive,on_leave',
        ]);

        $employee->update($validated);

        return response()->json($employee->load(['user', 'department', 'designation']));
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->json(null, 204);
    }
}
