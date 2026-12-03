<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's users.
     */
    public function run(): void
    {
        $administrador = Role::where('nombre', 'administrador')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@blckco.test'],
            [
                'name' => 'Administrador Café BLCK',
                'password' => 'Admin_2026*',
                'role_id' => $administrador->id,
                'activo' => true,
            ]
        );

        $cajero = Role::where('nombre', 'cajero')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'cajero@blckco.test'],
            [
                'name' => 'Cajero Café BLCK',
                'password' => 'Cajero_2026*',
                'role_id' => $cajero->id,
                'activo' => true,
            ]
        );
    }
}
