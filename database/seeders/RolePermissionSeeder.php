<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ChartOfAccount;
use App\Models\Department;
use App\Models\Designation;
use App\Models\LeaveType;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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
            // User Management
            'view-users' => 'User Management',
            'create-users' => 'User Management',
            'edit-users' => 'User Management',
            'delete-users' => 'User Management',

            // HR Management
            'view-departments' => 'HR Management',
            'create-departments' => 'HR Management',
            'edit-departments' => 'HR Management',
            'delete-departments' => 'HR Management',
            'view-designations' => 'HR Management',
            'create-designations' => 'HR Management',
            'edit-designations' => 'HR Management',
            'delete-designations' => 'HR Management',
            'view-employees' => 'HR Management',
            'create-employees' => 'HR Management',
            'edit-employees' => 'HR Management',
            'delete-employees' => 'HR Management',
            'view-attendance' => 'HR Management',
            'create-attendance' => 'HR Management',
            'edit-attendance' => 'HR Management',
            'view-leaves' => 'HR Management',
            'approve-leaves' => 'HR Management',

            // Inventory
            'view-categories' => 'Inventory',
            'create-categories' => 'Inventory',
            'edit-categories' => 'Inventory',
            'delete-categories' => 'Inventory',
            'view-brands' => 'Inventory',
            'create-brands' => 'Inventory',
            'edit-brands' => 'Inventory',
            'delete-brands' => 'Inventory',
            'view-units' => 'Inventory',
            'create-units' => 'Inventory',
            'edit-units' => 'Inventory',
            'delete-units' => 'Inventory',
            'view-warehouses' => 'Inventory',
            'create-warehouses' => 'Inventory',
            'edit-warehouses' => 'Inventory',
            'delete-warehouses' => 'Inventory',
            'view-products' => 'Inventory',
            'create-products' => 'Inventory',
            'edit-products' => 'Inventory',
            'delete-products' => 'Inventory',
            'view-stock' => 'Inventory',
            'adjust-stock' => 'Inventory',
            'transfer-stock' => 'Inventory',

            // Suppliers
            'view-suppliers' => 'Suppliers',
            'create-suppliers' => 'Suppliers',
            'edit-suppliers' => 'Suppliers',
            'delete-suppliers' => 'Suppliers',

            // Customers
            'view-customers' => 'Customers',
            'create-customers' => 'Customers',
            'edit-customers' => 'Customers',
            'delete-customers' => 'Customers',

            // Sales
            'view-quotations' => 'Sales',
            'create-quotations' => 'Sales',
            'edit-quotations' => 'Sales',
            'delete-quotations' => 'Sales',
            'view-orders' => 'Sales',
            'create-orders' => 'Sales',
            'edit-orders' => 'Sales',
            'delete-orders' => 'Sales',
            'view-invoices' => 'Sales',
            'create-invoices' => 'Sales',
            'edit-invoices' => 'Sales',
            'delete-invoices' => 'Sales',
            'view-payments' => 'Sales',
            'create-payments' => 'Sales',
            'view-returns' => 'Sales',
            'create-returns' => 'Sales',

            // Purchases
            'view-purchase-requests' => 'Purchases',
            'create-purchase-requests' => 'Purchases',
            'view-purchase-orders' => 'Purchases',
            'create-purchase-orders' => 'Purchases',
            'edit-purchase-orders' => 'Purchases',

            // Accounting
            'view-chart-of-accounts' => 'Accounting',
            'create-chart-of-accounts' => 'Accounting',
            'edit-chart-of-accounts' => 'Accounting',
            'view-journal-entries' => 'Accounting',
            'create-journal-entries' => 'Accounting',
            'view-bank-accounts' => 'Accounting',
            'create-bank-accounts' => 'Accounting',

            // Projects
            'view-projects' => 'Projects',
            'create-projects' => 'Projects',
            'edit-projects' => 'Projects',
            'delete-projects' => 'Projects',
            'view-tasks' => 'Projects',
            'create-tasks' => 'Projects',
            'edit-tasks' => 'Projects',

            // Documents
            'view-documents' => 'Documents',
            'upload-documents' => 'Documents',
            'delete-documents' => 'Documents',

            // Reports
            'view-reports' => 'Reports',
            'export-reports' => 'Reports',

            // Settings
            'view-settings' => 'Settings',
            'update-settings' => 'Settings',
        ];

        foreach ($permissions as $permission => $group) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                [
                    'description' => ucfirst(str_replace('-', ' ', $permission)),
                    'group' => $group,
                ]
            );
        }

        $superAdmin = Role::where('name', 'Super Admin')->first();
        $admin = Role::where('name', 'Admin')->first();
        $manager = Role::where('name', 'Manager')->first();
        $employee = Role::where('name', 'Employee')->first();
        $accountant = Role::where('name', 'Accountant')->first();
        $hr = Role::where('name', 'HR')->first();
        $inventoryMgr = Role::where('name', 'Inventory Manager')->first();
        $salesMgr = Role::where('name', 'Sales Manager')->first();

        if ($superAdmin) {
            $superAdmin->syncPermissions(Permission::all());
        }

        if ($admin) {
            $admin->syncPermissions(Permission::all()->pluck('name')->reject(fn ($p) => in_array($p, [
                'delete-users',
                'update-settings',
            ]))->toArray());
        }

        if ($manager) {
            $manager->syncPermissions([
                'view-users',
                'view-employees',
                'view-departments',
                'view-designations',
                'view-categories',
                'view-brands',
                'view-units',
                'view-warehouses',
                'view-products',
                'create-products',
                'edit-products',
                'view-stock',
                'view-suppliers',
                'create-suppliers',
                'edit-suppliers',
                'view-customers',
                'create-customers',
                'edit-customers',
                'view-orders',
                'create-orders',
                'edit-orders',
                'view-invoices',
                'create-invoices',
                'view-payments',
                'view-purchase-requests',
                'view-purchase-orders',
                'view-projects',
                'view-tasks',
                'create-tasks',
                'view-documents',
                'upload-documents',
                'view-reports',
                'export-reports',
            ]);
        }

        if ($employee) {
            $employee->syncPermissions([
                'view-products',
                'view-customers',
                'view-orders',
                'view-invoices',
                'view-payments',
                'view-purchase-requests',
                'view-purchase-orders',
                'view-projects',
                'view-tasks',
                'view-documents',
                'view-reports',
            ]);
        }

        if ($accountant) {
            $accountant->syncPermissions([
                'view-users',
                'view-customers',
                'view-suppliers',
                'view-chart-of-accounts',
                'create-chart-of-accounts',
                'edit-chart-of-accounts',
                'view-journal-entries',
                'create-journal-entries',
                'view-bank-accounts',
                'create-bank-accounts',
                'view-invoices',
                'create-invoices',
                'edit-invoices',
                'view-payments',
                'create-payments',
                'view-reports',
                'export-reports',
            ]);
        }

        if ($hr) {
            $hr->syncPermissions([
                'view-users',
                'view-departments',
                'create-departments',
                'edit-departments',
                'view-designations',
                'create-designations',
                'edit-designations',
                'view-employees',
                'create-employees',
                'edit-employees',
                'delete-employees',
                'view-attendance',
                'create-attendance',
                'edit-attendance',
                'view-leaves',
                'approve-leaves',
                'view-reports',
                'export-reports',
            ]);
        }

        if ($inventoryMgr) {
            $inventoryMgr->syncPermissions([
                'view-categories',
                'create-categories',
                'edit-categories',
                'delete-categories',
                'view-brands',
                'create-brands',
                'edit-brands',
                'delete-brands',
                'view-units',
                'create-units',
                'edit-units',
                'delete-units',
                'view-warehouses',
                'create-warehouses',
                'edit-warehouses',
                'delete-warehouses',
                'view-products',
                'create-products',
                'edit-products',
                'delete-products',
                'view-stock',
                'adjust-stock',
                'transfer-stock',
                'view-suppliers',
                'view-purchase-requests',
                'create-purchase-requests',
                'view-purchase-orders',
                'view-documents',
                'upload-documents',
                'view-reports',
                'export-reports',
            ]);
        }

        if ($salesMgr) {
            $salesMgr->syncPermissions([
                'view-customers',
                'create-customers',
                'edit-customers',
                'delete-customers',
                'view-quotations',
                'create-quotations',
                'edit-quotations',
                'view-orders',
                'create-orders',
                'edit-orders',
                'delete-orders',
                'view-invoices',
                'create-invoices',
                'edit-invoices',
                'view-payments',
                'create-payments',
                'view-returns',
                'create-returns',
                'view-products',
                'view-documents',
                'upload-documents',
                'view-reports',
                'export-reports',
            ]);
        }

        $this->seedDemoData();
    }

    private function seedDemoData(): void
    {
        $departments = [
            'IT',
            'HR',
            'Finance',
            'Sales',
            'Marketing',
            'Operations',
        ];

        $departmentDesignations = [
            'IT' => ['Software Engineer', 'System Admin', 'IT Support', 'DevOps Engineer'],
            'HR' => ['HR Manager', 'Recruiter', 'Payroll Specialist'],
            'Finance' => ['Finance Manager', 'Accountant', 'Financial Analyst'],
            'Sales' => ['Sales Manager', 'Sales Representative', 'Account Executive'],
            'Marketing' => ['Marketing Manager', 'Content Writer', 'SEO Specialist'],
            'Operations' => ['Operations Manager', 'Logistics Coordinator', 'Quality Assurance'],
        ];

        foreach ($departments as $deptName) {
            $department = Department::firstOrCreate(['name' => $deptName]);

            if (isset($departmentDesignations[$deptName])) {
                foreach ($departmentDesignations[$deptName] as $desigName) {
                    Designation::firstOrCreate([
                        'name' => $desigName,
                        'department_id' => $department->id,
                    ]);
                }
            }
        }

        $leaveTypes = [
            ['name' => 'Annual', 'days_per_year' => 20],
            ['name' => 'Sick', 'days_per_year' => 12],
            ['name' => 'Personal', 'days_per_year' => 5],
            ['name' => 'Maternity', 'days_per_year' => 90],
            ['name' => 'Paternity', 'days_per_year' => 10],
        ];

        foreach ($leaveTypes as $lt) {
            LeaveType::firstOrCreate(
                ['name' => $lt['name']],
                ['days_per_year' => $lt['days_per_year']]
            );
        }

        $accounts = [
            ['code' => '1000', 'name' => 'Cash', 'type' => 'asset', 'sub_type' => 'Current Asset'],
            ['code' => '1100', 'name' => 'Accounts Receivable', 'type' => 'asset', 'sub_type' => 'Current Asset'],
            ['code' => '1200', 'name' => 'Inventory', 'type' => 'asset', 'sub_type' => 'Current Asset'],
            ['code' => '1300', 'name' => 'Equipment', 'type' => 'asset', 'sub_type' => 'Fixed Asset'],
            ['code' => '1400', 'name' => 'Furniture & Fixtures', 'type' => 'asset', 'sub_type' => 'Fixed Asset'],
            ['code' => '2000', 'name' => 'Accounts Payable', 'type' => 'liability', 'sub_type' => 'Current Liability'],
            ['code' => '2100', 'name' => 'Salaries Payable', 'type' => 'liability', 'sub_type' => 'Current Liability'],
            ['code' => '2200', 'name' => 'Tax Payable', 'type' => 'liability', 'sub_type' => 'Current Liability'],
            ['code' => '3000', 'name' => "Owner's Equity", 'type' => 'equity', 'sub_type' => "Owner's Equity"],
            ['code' => '3100', 'name' => 'Retained Earnings', 'type' => 'equity', 'sub_type' => "Owner's Equity"],
            ['code' => '4000', 'name' => 'Sales Revenue', 'type' => 'income', 'sub_type' => 'Operating Revenue'],
            ['code' => '4100', 'name' => 'Service Revenue', 'type' => 'income', 'sub_type' => 'Operating Revenue'],
            ['code' => '5000', 'name' => 'Cost of Goods Sold', 'type' => 'expense', 'sub_type' => 'Cost of Sales'],
            ['code' => '6000', 'name' => 'Salaries Expense', 'type' => 'expense', 'sub_type' => 'Operating Expense'],
            ['code' => '6100', 'name' => 'Rent Expense', 'type' => 'expense', 'sub_type' => 'Operating Expense'],
            ['code' => '6200', 'name' => 'Utilities Expense', 'type' => 'expense', 'sub_type' => 'Operating Expense'],
            ['code' => '6300', 'name' => 'Office Supplies Expense', 'type' => 'expense', 'sub_type' => 'Operating Expense'],
        ];

        foreach ($accounts as $acct) {
            ChartOfAccount::firstOrCreate(
                ['code' => $acct['code']],
                [
                    'name' => $acct['name'],
                    'type' => $acct['type'],
                    'sub_type' => $acct['sub_type'],
                    'balance' => 0,
                    'status' => 'active',
                ]
            );
        }

        Warehouse::firstOrCreate(
            ['name' => 'Main Warehouse'],
            ['location' => 'Head Office', 'capacity' => 10000]
        );

        $categories = ['Electronics', 'Office Supplies', 'Furniture', 'Clothing', 'Food & Beverages'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }

        $brands = ['Generic', 'Premium', 'Eco-Friendly', 'Pro', 'Standard'];
        foreach ($brands as $brand) {
            Brand::firstOrCreate(['name' => $brand]);
        }

        $units = [
            ['name' => 'Pieces', 'short_name' => 'Pcs'],
            ['name' => 'Kilogram', 'short_name' => 'Kg'],
            ['name' => 'Liter', 'short_name' => 'Ltr'],
            ['name' => 'Box', 'short_name' => 'Box'],
            ['name' => 'Meter', 'short_name' => 'M'],
        ];
        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['name' => $unit['name']],
                ['short_name' => $unit['short_name']]
            );
        }
    }
}
