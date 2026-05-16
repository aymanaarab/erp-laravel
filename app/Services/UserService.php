<?php

namespace App\Services;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new User());
    }

    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        
        if (isset($data['roles'])) {
            $user->assignRole($data['roles']);
        }
        
        if (isset($data['permissions'])) {
            $user->givePermissionTo($data['permissions']);
        }
        
        return $user;
    }

    public function update(int $id, array $data): User
    {
        $user = $this->findById($id);
        
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        
        $user->update($data);
        
        if (isset($data['roles'])) {
            $user->syncRoles($data['roles']);
        }
        
        if (isset($data['permissions'])) {
            $user->syncPermissions($data['permissions']);
        }
        
        return $user->fresh();
    }

    public function getAllRoles(): array
    {
        return Role::pluck('name', 'id')->toArray();
    }

    public function getAllPermissions(): array
    {
        return Permission::pluck('name', 'id')->toArray();
    }

    public function getPermissionsByGroup(): array
    {
        return Permission::select('id', 'name', 'group')
            ->get()
            ->groupBy('group')
            ->toArray();
    }

    public function searchUsers(string $query): array
    {
        return User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->paginate(15)
            ->toArray();
    }
}
