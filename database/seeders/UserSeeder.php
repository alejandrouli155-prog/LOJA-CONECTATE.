<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Crea las cuentas de demostración del proyecto.
     */
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Administrador Loja Conecta',
                'email' => 'admin@lojaconecta.ec',
                'role' => 'admin',
                'telefono' => '072570000',
                'barrio' => 'Centro Histórico',
                'password' => 'Admin123!',
            ],
            [
                'name' => 'María Fernanda Jaramillo',
                'email' => 'maria@lojaconecta.ec',
                'role' => 'ciudadano',
                'telefono' => '0991234567',
                'barrio' => 'El Sagrario',
                'password' => 'Ciudadano123!',
            ],
            [
                'name' => 'Carlos Andrade',
                'email' => 'carlos@lojaconecta.ec',
                'role' => 'ciudadano',
                'telefono' => '0987654321',
                'barrio' => 'San Sebastián',
                'password' => 'Ciudadano123!',
            ],
            [
                'name' => 'Ana Lucía Celi',
                'email' => 'ana@lojaconecta.ec',
                'role' => 'ciudadano',
                'telefono' => '0976543210',
                'barrio' => 'La Tebaida',
                'password' => 'Ciudadano123!',
            ],
            [
                'name' => 'José Miguel Torres',
                'email' => 'jose@lojaconecta.ec',
                'role' => 'ciudadano',
                'telefono' => '0965432109',
                'barrio' => 'Carigán',
                'password' => 'Ciudadano123!',
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::query()->updateOrCreate(
                ['email' => $usuario['email']],
                $usuario,
            );
        }
    }
}
