<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Services\HRService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected HRService $hrService;

    public function __construct(HRService $hrService)
    {
        $this->hrService = $hrService;
    }

    public function index(Request $request)
    {
        $attendances = $this->hrService->getAllAttendances();
        return view('hr.attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = $this->hrService->getAllEmployees();
        return view('hr.attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'in_time' => 'nullable',
            'out_time' => 'nullable',
            'status' => 'required|in:present,absent,late,half-day,holiday',
        ]);

        $attendance = $this->hrService->markAttendance($validated);
        $this->logActivity('created', 'attendances', $attendance->id, null, $validated);

        return redirect()->route('attendances.index')->with('success', 'Attendance marked successfully.');
    }

    public function edit(int $id)
    {
        $attendance = $this->hrService->findById($id);
        $employees = $this->hrService->getAllEmployees();
        return view('hr.attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'in_time' => 'nullable',
            'out_time' => 'nullable',
            'status' => 'required|in:present,absent,late,half-day,holiday',
        ]);

        $old = $this->hrService->findById($id)->toArray();
        $attendance = $this->hrService->updateAttendance($id, $validated);
        $this->logActivity('updated', 'attendances', $attendance->id, $old, $attendance->toArray());

        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully.');
    }
}
