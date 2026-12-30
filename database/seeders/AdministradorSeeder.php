<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        $administrador = User::firstOrCreate(
            ['email' => 'admin@sigef.local'],
            [
                'name' => 'Administrador SIGEF',
                'password' => Hash::make('SIGEF@2026Admin'),
            ]
        );

        $administrador->assignRole('Administrador');
    }
}
