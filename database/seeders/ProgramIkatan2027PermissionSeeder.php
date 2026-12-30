<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use App\Models\Programikatan;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ProgramIkatan2027PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Programikatan::firstOrCreate(
            ['kode_program' => config('programikatan2027.kode_program_default', 'PRIK271')],
            [
                'nama_program' => 'PROGRAM IKATAN TARGET PRODUK 2027',
                'produk' => json_encode(config('programikatan2027.produk_target')),
                'keterangan' => 'Program Ikatan Target Produk 2027 (BB, DEP, BP500, SP, SP500, P1000, PP500)',
                'status' => 1,
            ]
        );

        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'Program Ikatan 2027'
        ]);

        $permissions = [
            'programikatan2027.index',
            'programikatan2027.create',
            'programikatan2027.store',
            'programikatan2027.edit',
            'programikatan2027.update',
            'programikatan2027.delete',
            'programikatan2027.show',
            'programikatan2027.approve',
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
            'direktur'
        ];

        foreach ($roles as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }
    }
}
