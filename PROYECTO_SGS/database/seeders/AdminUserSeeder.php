<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@postventa.test']);

        
        $admin->forceFill([
            'name'     => 'Administrador de Prueba',
            'password' => Hash::make('Admin-Prueba-2026!'),
            'role'     => UserRole::Admin,
        ])->save();

        $operator = User::firstOrNew(['email' => 'operador@postventa.test']);
        $operator->forceFill([
            'name'     => 'Operador de Prueba',
            'password' => Hash::make('Operador-Prueba-2026!'),
            'role'     => UserRole::Operator,
        ])->save();
    }
}