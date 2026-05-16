<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Services\HRService;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    protected HRService $hrService;

    public function __construct(HRService $hrService)
    {
        $this->hrService = $hrService;
    }

    public function index(Request $request)
    {
        $leaves = $this->hrService->getAllLeaveRequests();
        return view('hr.leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = $this->hrService->getAllEmployees();
        $leaveTypes = $this->hrService->getLeaveTypes();
        return view('hr.leaves.create', compact('employees', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $leave = $this->hrService->createLeaveRequest($validated);
        $this->logActivity('created', 'leave_requests', $leave->id, null, $validated);

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully.');
    }

    public function approve(int $id)
    {
        $leave = $this->hrService->approveLeave($id);
        $this->logActivity('approved', 'leave_requests', $leave->id);

        return redirect()->route('leaves.index')->with('success', 'Leave request approved.');
    }

    public function reject(int $id)
    {
        $leave = $this->hrService->rejectLeave($id);
        $this->logActivity('rejected', 'leave_requests', $leave->id);

        return redirect()->route('leaves.index')->with('success', 'Leave request rejected.');
    }
}
