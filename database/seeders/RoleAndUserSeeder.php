<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Reset cached roles and permissions (PENTING)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Daftar Permissions
        $permissions = [
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view products', 'create products', 'edit products', 'delete products', 'adjust stock',
            'create transaction', 'view reports'
        ];

        collect($permissions)->each(function ($permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        });

        // Role Staff
        $roleStaff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $roleStaff->syncPermissions(['view products', 'create transaction']);

        // Role Owner
        $roleOwner = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $roleOwner->syncPermissions($permissions); 

        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        // 4. Create Users
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@tokoadmin.com',
                'role' => 'super-admin'
            ],
            [
                'name' => 'Pak Bos Owner',
                'email' => 'owner@tokoadmin.com',
                'role' => 'owner'
            ],
            [
                'name' => 'Mas Kasir',
                'email' => 'kasir@tokoadmin.com',
                'role' => 'staff'
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                ]
            );
            $user->syncRoles($userData['role']);
        }
    }

}