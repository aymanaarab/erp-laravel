<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $users = $this->userService->getAll($request->all());
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = $this->userService->getAllRoles();
        $permissions = $this->userService->getPermissionsByGroup();
        return view('users.create', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user = $this->userService->create($validated);
        $this->logActivity('created', 'users', $user->id, null, $validated);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(int $id)
    {
        $user = $this->userService->findById($id);
        $roles = $this->userService->getAllRoles();
        $permissions = $this->userService->getPermissionsByGroup();
        $userRoles = $user->roles->pluck('id')->toArray();
        $userPermissions = $user->permissions->pluck('id')->toArray();
        return view('users.edit', compact('user', 'roles', 'permissions', 'userRoles', 'userPermissions'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $oldUser = $this->userService->findById($id)->toArray();
        $user = $this->userService->update($id, $validated);
        $this->logActivity('updated', 'users', $user->id, $oldUser, $user->toArray());

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(int $id)
    {
        $oldUser = $this->userService->findById($id)->toArray();
        $this->userService->delete($id);
        $this->logActivity('deleted', 'users', $id, $oldUser);

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
