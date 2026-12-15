<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ImportKomponenGajiPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $items = [
            'Gaji' => 'gaji.import',
            'Insentif' => 'insentif.import',
            'BPJS Kesehatan' => 'bpjskesehatan.import',
            'BPJS Tenaga Kerja' => 'bpjstenagakerja.import',
        ];

        $createdPermissions = [];
        foreach ($items as $groupName => $permName) {
            $group = Permission_group::firstOrCreate(['name' => $groupName]);
            $createdPermissions[] = Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web',
            ], [
                'id_permission_group' => $group->id,
            ]);
        }

        $role = Role::where('name', 'super admin')->first();
        if ($role) {
            $role->givePermissionTo($createdPermissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
