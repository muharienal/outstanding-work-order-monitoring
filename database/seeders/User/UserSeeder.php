<?php

namespace Database\Seeders\User;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed demo accounts for local development.
     *
     * All accounts use the password "password".
     * Roles are assigned in RoleSeederTableSeeder.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            ['name' => 'Super Admin',  'nik' => '000000'], // Super Admin
            ['name' => 'Demo Drafter', 'nik' => 'DRF001'], // Drafter
            ['name' => 'Demo Drafter 2', 'nik' => 'DRF002'], // Drafter
            ['name' => 'Demo Requester', 'nik' => 'USR001'], // User
            ['name' => 'Demo Requester 2', 'nik' => 'USR002'], // User
        ];

        foreach ($users as $user) {
            User::factory()->create([
                'name' => $user['name'],
                'nik' => $user['nik'],
                'password' => Hash::make('password'),
                'status' => 1,
            ]);
        }
    }
}
