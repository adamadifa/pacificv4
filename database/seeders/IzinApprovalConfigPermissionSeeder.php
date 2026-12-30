<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class IzinApprovalConfigPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'Config Approval Pengajuan Izin'
        ]);

        $permissions = [
            'pengajuanizin.config.index',
            'pengajuanizin.config.create',
            'pengajuanizin.config.edit',
            'pengajuanizin.config.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'id_permission_group' => $permissiongroup->id,
            ]);
        }

        $roles = [
            'super admin',
            'asst. manager hrd',
            'spv presensi',
        ];

        foreach ($roles as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }
    }
}
