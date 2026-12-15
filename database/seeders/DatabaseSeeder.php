<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Siembra la base de datos con las cuentas y reportes de demostración.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ReporteSeeder::class,
        ]);
    }
}
