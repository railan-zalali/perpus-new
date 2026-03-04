<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $pustakawan = User::firstOrCreate([
            'email' => 'pustakawan@pib.sch.id',
        ], [
            'name' => 'Pustakawan',
            'password' => Hash::make('password'),
        ]);
        $pustakawan->assignRole('pustakawan');
    }
}
