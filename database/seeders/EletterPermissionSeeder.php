<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EletterPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'E-letter',
        ]);

        $permission = Permission::firstOrCreate(
            ['name' => 'eletter.index', 'guard_name' => 'web'],
            ['id_permission_group' => $permissiongroup->id]
        );

        $roles = Role::whereIn('name', ['super admin', 'gm administrasi'])->get();
        foreach ($roles as $role) {
            $role->givePermissionTo($permission);
        }
    }
}
