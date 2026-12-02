<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class WaKomplainPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'Komplain WA',
        ]);

        $permissionNames = [
            'wakomplain.index',
            'wakomplain.show',
            'wakomplain.update',
        ];

        $permissions = collect($permissionNames)->map(function ($name) use ($permissiongroup) {
            return Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['id_permission_group' => $permissiongroup->id]
            );
        });

        $roles = Role::whereIn('name', ['super admin', 'gm administrasi'])->get();
        foreach ($roles as $role) {
            $role->givePermissionTo($permissions);
        }
    }
}
