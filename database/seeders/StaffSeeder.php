<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@gmail.com'],
            [
                'name' => 'Kasir Cafe Senja',
                'password' => 'Kasir aja',
                'role' => 'kasir',
                'phone' => null,
                'must_change_password' => false,
            ]
        );

        // Akun Manajer
        User::updateOrCreate(
            ['email' => 'manajer@gmail.com'],
            [
                'name' => 'Manajer Cafe Senja',
                'password' => 'Manajer aja',
                'role' => 'manajer',
                'phone' => null,
                'must_change_password' => false,
            ]
        );
    }
}
