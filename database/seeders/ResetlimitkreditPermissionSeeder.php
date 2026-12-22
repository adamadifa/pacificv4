<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ResetlimitkreditPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $group = Permission_group::firstOrCreate(['name' => 'Reset Limit Kredit']);

        $permissions = [];
        foreach (['resetlimitkredit.index', 'resetlimitkredit.create', 'resetlimitkredit.store'] as $permName) {
            $permissions[] = Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web',
            ], [
                'id_permission_group' => $group->id,
            ]);
        }

        $role = Role::where('name', 'super admin')->first();
        if ($role) {
            $role->givePermissionTo($permissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
