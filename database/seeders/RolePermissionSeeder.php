<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view-dashboard',
            'manage-users',
            'manage-roles',
            'manage-permissions',
            'view-documents',
            'create-documents',
            'edit-documents',
            'delete-documents',
            'view-announcements',
            'create-announcements',
            'edit-announcements',
            'delete-announcements',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);

        // Assign permissions to admin role (all permissions)
        $adminRole->permissions()->sync(Permission::pluck('id'));

        // Assign permissions to manager role
        $managerPermissions = Permission::whereIn('name', [
            'view-dashboard',
            'view-documents',
            'create-documents',
            'edit-documents',
            'view-announcements',
            'create-announcements',
            'edit-announcements',
        ])->pluck('id');
        $managerRole->permissions()->sync($managerPermissions);

        // Assign permissions to user role
        $userPermissions = Permission::whereIn('name', [
            'view-dashboard',
            'view-documents',
            'view-announcements',
        ])->pluck('id');
        $userRole->permissions()->sync($userPermissions);

        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@intranet.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Create regular user
        User::firstOrCreate(
            ['email' => 'user@intranet.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
            ]
        );

        // Create manager user
        User::firstOrCreate(
            ['email' => 'manager@intranet.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
                'role_id' => $managerRole->id,
            ]
        );
    }
}