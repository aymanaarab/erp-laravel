<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveType;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HRService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Employee());
    }

    // Department methods
    public function createDepartment(array $data): Department
    {
        return Department::create($data);
    }

    public function updateDepartment(int $id, array $data): Department
    {
        $dept = Department::findOrFail($id);
        $dept->update($data);
        return $dept;
    }

    public function deleteDepartment(int $id): bool
    {
        return Department::findOrFail($id)->delete();
    }

    public function getAllDepartments()
    {
        return Department::paginate(15);
    }

    public function getDepartmentsForDropdown(): array
    {
        return Department::pluck('name', 'id')->toArray();
    }

    // Designation methods
    public function createDesignation(array $data): Designation
    {
        return Designation::create($data);
    }

    public function updateDesignation(int $id, array $data): Designation
    {
        $des = Designation::findOrFail($id);
        $des->update($data);
        return $des;
    }

    public function deleteDesignation(int $id): bool
    {
        return Designation::findOrFail($id)->delete();
    }

    public function getAllDesignations()
    {
        return Designation::with('department')->paginate(15);
    }

    public function getDesignationsByDepartment(int $departmentId): array
    {
        return Designation::where('department_id', $departmentId)->pluck('name', 'id')->toArray();
    }

    // Employee methods
    public function createEmployee(array $data): Employee
    {
        // Create user account first
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'] ?? 'password123'),
            'phone' => $data['phone'] ?? null,
            'status' => 'active',
        ]);
        $user->assignRole('Employee');

        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_code' => $data['employee_code'],
            'department_id' => $data['department_id'],
            'designation_id' => $data['designation_id'],
            'hire_date' => $data['hire_date'],
            'salary' => $data['salary'],
            'status' => $data['status'] ?? 'active',
        ]);

        return $employee->load(['user', 'department', 'designation']);
    }

    public function updateEmployee(int $id, array $data): Employee
    {
        $employee = Employee::findOrFail($id);
        $employee->update($data);
        
        if (isset($data['name']) || isset($data['email']) || isset($data['phone'])) {
            $userData = [];
            if (isset($data['name'])) $userData['name'] = $data['name'];
            if (isset($data['email'])) $userData['email'] = $data['email'];
            if (isset($data['phone'])) $userData['phone'] = $data['phone'];
            $employee->user->update($userData);
        }

        return $employee->fresh()->load(['user', 'department', 'designation']);
    }

    public function deleteEmployee(int $id): bool
    {
        $employee = Employee::findOrFail($id);
        $employee->user->delete();
        return $employee->delete();
    }

    public function getAllEmployees()
    {
        return Employee::with(['user', 'department', 'designation'])->paginate(15);
    }

    // Attendance methods
    public function markAttendance(array $data): Attendance
    {
        return Attendance::create($data);
    }

    public function updateAttendance(int $id, array $data): Attendance
    {
        $att = Attendance::findOrFail($id);
        $att->update($data);
        return $att;
    }

    public function getAllAttendances()
    {
        return Attendance::with('employee.user')->latest('date')->paginate(15);
    }

    public function getAttendanceByDate(string $date)
    {
        return Attendance::with('employee.user')
            ->where('date', $date)
            ->paginate(15);
    }

    // Leave methods
    public function createLeaveType(array $data): LeaveType
    {
        return LeaveType::create($data);
    }

    public function createLeaveRequest(array $data): LeaveRequest
    {
        return LeaveRequest::create($data);
    }

    public function approveLeave(int $id): LeaveRequest
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);
        return $leave;
    }

    public function rejectLeave(int $id): LeaveRequest
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);
        return $leave;
    }

    public function getAllLeaveRequests()
    {
        return LeaveRequest::with(['employee.user', 'leaveType', 'approver'])
            ->latest()
            ->paginate(15);
    }

    public function getPendingLeaveRequests()
    {
        return LeaveRequest::with(['employee.user', 'leaveType'])
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    public function getLeaveTypes()
    {
        return LeaveType::paginate(15);
    }
}
