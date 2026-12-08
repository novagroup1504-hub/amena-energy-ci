<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'station.view', 'station.create', 'station.edit', 'station.delete',
            'transport.view', 'transport.create', 'transport.edit-own', 'transport.edit-any', 'transport.cancel',
            'expense.view', 'expense.create', 'expense.edit',
            'document.view', 'document.upload',
            'report.view', 'report.export',
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'settings.view', 'settings.edit',
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $gestionnaire = Role::firstOrCreate(['name' => 'gestionnaire', 'guard_name' => 'web']);
        $gestionnaire->syncPermissions([
            'station.view',
            'transport.view', 'transport.create', 'transport.edit-own',
            'expense.view', 'expense.create', 'expense.edit',
            'document.view', 'document.upload',
            'report.view',
        ]);

        $comptable = Role::firstOrCreate(['name' => 'comptable', 'guard_name' => 'web']);
        $comptable->syncPermissions([
            'station.view',
            'transport.view',
            'expense.view',
            'document.view',
            'report.view', 'report.export',
        ]);
    }
}
