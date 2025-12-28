<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $moderatorRole = Role::firstOrCreate(['name' => 'moderator']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // 2. Assign default role to the Admin (ID 1)
        $admin = User::find(1);
        if ($admin) {
            $admin->assignRole($superAdminRole);
        }

        // 3. Assign default 'user' role to all other existing users
        User::where('id', '!=', 1)->get()->each(function ($user) use ($userRole) {
            $user->assignRole($userRole);
        });
    }
}
