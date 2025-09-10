<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $permissions = [
            'documents.create',
            'documents.delete',
            'announcements.manage',
            'users.manage',
            'roles.manage',
        ];

        foreach ($permissions as $permName) {
            Permission::firstOrCreate(['name' => $permName]);
        }

        $adminRole->permissions()->sync(
            Permission::whereIn('name', $permissions)->pluck('id')
        );

        $editorRole->permissions()->sync(
            Permission::whereIn('name', ['documents.create', 'announcements.manage'])->pluck('id')
        );

        $userRole->permissions()->sync([]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'role_id' => $adminRole->id]
        );

        if ($admin->role_id !== $adminRole->id) {
            $admin->role_id = $adminRole->id;
            $admin->save();
        }
    }
}
