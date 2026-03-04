<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view-books',
            'create-books',
            'edit-books',
            'delete-books',
            'borrow-book',
            'return-book',
            'view-reports',
            'manage-users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions($permissions);

        $pustakawanRole = Role::firstOrCreate(['name' => 'pustakawan']);
        $pustakawanRole->syncPermissions([
            'view-books',
            'create-books',
            'edit-books',
            'delete-books',
            'borrow-book',
            'return-book',
            'view-reports',
        ]);

        $guruRole = Role::firstOrCreate(['name' => 'guru']);
        $guruRole->syncPermissions(['view-books', 'borrow-book']);

        $siswaRole = Role::firstOrCreate(['name' => 'siswa']);
        $siswaRole->syncPermissions(['view-books', 'borrow-book']);

        $kepsekRole = Role::firstOrCreate(['name' => 'kepala_sekolah']);
        $kepsekRole->syncPermissions(['view-reports', 'view-books']);
    }
}
