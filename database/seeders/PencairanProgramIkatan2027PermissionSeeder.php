<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PencairanProgramIkatan2027PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'Pencairan Program Ikatan 2027'
        ]);

        $permissions = [
            'pencairanprogramikatan2027.index',
            'pencairanprogramikatan2027.create',
            'pencairanprogramikatan2027.store',
            'pencairanprogramikatan2027.edit',
            'pencairanprogramikatan2027.update',
            'pencairanprogramikatan2027.show',
            'pencairanprogramikatan2027.delete',
            'pencairanprogramikatan2027.approve',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'id_permission_group' => $permissiongroup->id
            ]);
        }

        $roles = [
            'super admin',
            'operation manager',
            'regional sales manager',
            'gm marketing',
            'direktur',
            'manager keuangan',
            'staff keuangan',
        ];

        foreach ($roles as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }
    }
}
