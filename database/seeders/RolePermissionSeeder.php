<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Super Admin',
            'Admin',
            'Manager',
            'Employee',
            'Accountant',
            'HR',
            'Inventory Manager',
            'Sales Manager',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $permissions = [
            'view-users' => 'User Management',
            'create-users' => 'User Management',
            'edit-users' => 'User Management',
            'delete-users' => 'User Management',
            'view-products' => 'Inventory',
            'create-products' => 'Inventory',
            'edit-products' => 'Inventory',
            'delete-products' => 'Inventory',
            'view-invoices' => 'Sales',
            'create-invoices' => 'Sales',
            'edit-invoices' => 'Sales',
            'delete-invoices' => 'Sales',
            'view-reports' => 'Reports',
            'export-reports' => 'Reports',
        ];

        foreach ($permissions as $permission => $group) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web'], ['description' => ucfirst(str_replace('-', ' ', $permission)), 'group' => $group]);
        }

        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole) {
            $superAdminRole->syncPermissions(Permission::all());
        }
    }
}
