<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        if (!$adminRole) {
            $this->call(RolesAndPermissionsSeeder::class);
            $adminRole = Role::where('name', 'admin')->first();
        }

        User::firstOrCreate(
            ['email' => 'admin@milar.local'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );
    }
}
