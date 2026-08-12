<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Seed the application's roles and permissions.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = collect([
            'access-backoffice',
            'manage-users',
        ])->map(fn (string $permission) => Permission::findOrCreate($permission));

        $admin = Role::findOrCreate('admin');
        $admin->syncPermissions($permissions);

        Role::findOrCreate('user');
    }
}
