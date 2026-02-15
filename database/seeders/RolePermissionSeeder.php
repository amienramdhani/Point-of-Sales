<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Permissions
        $permissions = [
            // User Management
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',

            // Menu Management
            'menu-list',
            'menu-create',
            'menu-edit',
            'menu-delete',

            // Category Management
            'category-list',
            'category-create',
            'category-edit',
            'category-delete',

            // Table Management
            'table-list',
            'table-create',
            'table-edit',
            'table-delete',

            // Order Management
            'order-list',
            'order-create',
            'order-edit',
            'order-delete',

            // Transaction Management
            'transaction-list',
            'transaction-create',

            // Kitchen
            'kitchen-view',
            'kitchen-update',

            // Report
            'report-view',
            'report-export',

            // Settings
            'settings-view',
            'settings-edit',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Buat Roles dan Assign Permissions

        // 1. Admin - Full Access
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // 2. Kasir - Transaction focused
        $cashierRole = Role::create(['name' => 'kasir']);
        $cashierRole->givePermissionTo([
            'menu-list',
            'transaction-list',
            'transaction-create',
            'order-list',
            'order-create',
            'order-edit',
            'table-list',
        ]);

        // 3. Waiter - Order & Table Management
        $waiterRole = Role::create(['name' => 'waiter']);
        $waiterRole->givePermissionTo([
            'menu-list',
            'table-list',
            'order-list',
            'order-create',
            'order-edit',
        ]);

        // 4. Kitchen - Kitchen Display System
        $kitchenRole = Role::create(['name' => 'kitchen']);
        $kitchenRole->givePermissionTo([
            'kitchen-view',
            'kitchen-update',
            'order-list',
        ]);

        // Buat User Default

        // Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@restaurant.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Kasir User
        $kasir = User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@restaurant.com',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
            'is_active' => true,
        ]);
        $kasir->assignRole('kasir');

        // Waiter User
        $waiter = User::create([
            'name' => 'Waiter 1',
            'email' => 'waiter@restaurant.com',
            'password' => Hash::make('password'),
            'phone' => '081234567892',
            'is_active' => true,
        ]);
        $waiter->assignRole('waiter');

        // Kitchen User
        $kitchen = User::create([
            'name' => 'Kitchen Staff',
            'email' => 'kitchen@restaurant.com',
            'password' => Hash::make('password'),
            'phone' => '081234567893',
            'is_active' => true,
        ]);
        $kitchen->assignRole('kitchen');
    }
}
