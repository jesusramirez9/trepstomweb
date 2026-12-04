<?php

namespace Database\Seeders;

use App\AdminRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Equipo de ejemplo. Todos usan la contraseña "password".
     */
    public function run(): void
    {
        User::factory()->owner()->create([
            'name' => 'Administrador',
            'email' => 'atencion@trepstom.com',
        ]);

        User::factory()->withRole(AdminRole::Ventas)->create([
            'name' => 'Valeria Campos',
            'email' => 'ventas@trepstom.com',
        ]);

        User::factory()->withRole(AdminRole::Soporte)->create([
            'name' => 'Renzo Díaz',
            'email' => 'soporte@trepstom.com',
        ]);

        User::factory()->invited()->withRole(AdminRole::Ventas)->create([
            'name' => 'Camila Rojas',
            'email' => 'camila@trepstom.com',
        ]);
    }
}
