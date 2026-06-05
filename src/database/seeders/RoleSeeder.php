<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Role
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->syncPermissions(Permission::all());

        // User Role (Limited Access)
        $userRole = Role::firstOrCreate(['name' => 'User']);
        $userRole->syncPermissions([
            'article-list',
            'category-list',
            'media-list',
        ]);
    }
}
