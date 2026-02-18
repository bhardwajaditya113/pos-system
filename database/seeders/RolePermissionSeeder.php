<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            // POS
            'pos.menu',
            
            // Employee
            'employee.menu',
            'employee.all',
            'employee.add',
            'employee.edit',
            'employee.delete',
            
            // Customer
            'customer.menu',
            'customer.all',
            'customer.add',
            'customer.edit',
            'customer.delete',
            
            // Supplier
            'supplier.menu',
            'supplier.all',
            'supplier.add',
            'supplier.edit',
            'supplier.delete',
            
            // Salary
            'salary.menu',
            'salary.all',
            'salary.add',
            'salary.pay',
            
            // Attendance
            'attendance.menu',
            'attendance.all',
            'attendance.add',
            'attendance.edit',
            'attendance.delete',
            
            // Category
            'category.menu',
            'category.all',
            'category.add',
            'category.edit',
            'category.delete',
            
            // Product
            'product.menu',
            'product.all',
            'product.add',
            'product.edit',
            'product.delete',
            'product.import',
            
            // Expense
            'expense.menu',
            'expense.all',
            'expense.add',
            'expense.edit',
            'expense.delete',
            
            // Orders
            'orders.menu',
            'orders.all',
            'orders.pending',
            'orders.complete',
            'orders.pending.approve',
            
            // Stock
            'stock.menu',
            'stock.report',
            'stock.supplier.product.wise',
            'stock.product.wise',
            
            // Roles
            'roles.menu',
            'roles.all',
            'roles.add',
            'roles.edit',
            'roles.delete',
            
            // Admin
            'admin.menu',
            'admin.all',
            'admin.add',
            'admin.edit',
            'admin.delete',
            
            // Database Backup
            'database.menu',
            'database.backup',
            'database.download',
            'database.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Super Admin Role
        $superAdminRole = Role::firstOrCreate(['name' => 'SuperAdmin']);
        $superAdminRole->syncPermissions(Permission::all());

        // Create Admin Role
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->syncPermissions(Permission::all());

        // Create Manager Role
        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $managerPermissions = [
            'pos.menu',
            'employee.menu',
            'employee.all',
            'customer.menu',
            'customer.all',
            'customer.add',
            'supplier.menu',
            'supplier.all',
            'product.menu',
            'product.all',
            'orders.menu',
            'orders.all',
            'stock.menu',
            'stock.report',
        ];
        $managerRole->syncPermissions($managerPermissions);

        // Create Employee Role
        $employeeRole = Role::firstOrCreate(['name' => 'Employee']);
        $employeePermissions = [
            'pos.menu',
            'customer.menu',
            'customer.all',
            'orders.menu',
            'orders.all',
        ];
        $employeeRole->syncPermissions($employeePermissions);

        // Assign SuperAdmin role to admin@pos.com
        $admin = User::where('email', 'admin@pos.com')->first();
        if ($admin) {
            $admin->assignRole('SuperAdmin');
            echo "SuperAdmin role assigned to admin@pos.com\n";
        }

        echo "Roles and Permissions seeded successfully!\n";
    }
}
