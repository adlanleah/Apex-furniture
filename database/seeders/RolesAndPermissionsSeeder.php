<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage users', 'manage clients', 'manage catalog', 'manage materials',
            'create orders', 'view all orders', 'update design', 'update production',
            'manage invoices', 'record payments', 'view reports', 'use portal',
        ];
        foreach ($permissions as $p) {
            Permission::findOrCreate($p, 'web');
        }

        $roles = [
            'admin' => array_diff($permissions, ['use portal']),
            'sales_manager' => ['manage clients', 'create orders', 'view all orders', 'view reports'],
            'designer' => ['update design'],
            'craftsman' => ['update production'],
            'accountant' => ['view all orders', 'manage invoices', 'record payments', 'view reports'],
            'client' => ['use portal'],
        ];
        foreach ($roles as $name => $perms) {
            Role::findOrCreate($name, 'web')->syncPermissions($perms);
        }
    }
}
