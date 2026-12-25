<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Flush cache
        Artisan::call('permission:cache-reset');

        // Define permissions per role
        $rolesAndPermissions = [
            'admin' => [
                'manage users',
                'manage organisations',
            ],
            'user' => [
                'manage users',
            ],
        ];

        // Create roles and assign permissions
        foreach ($rolesAndPermissions as $role => $permissions) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission]);
            }

            $role = Role::firstOrCreate(['name' => $role]);
            $role->syncPermissions($permissions);
        }

        // Remove permissions that are not attached to a role
        $permissions = Permission::all();

        foreach ($permissions as $permission) {
            if ($permission->roles->isEmpty()) {
                $permission->delete();
            }
        }

        // Make sure that user "info@qpoly.nl" has the admin role
        $user = User::where('email', 'info@qpoly.nl')->first();

        if ($user) {
            $user->assignRole('admin');
        }

        // Make sure that every user without a role, gets the user role
        $users = User::whereDoesntHave('roles')->get();

        foreach ($users as $user) {
            $user->assignRole('user');
        }
    }
}
