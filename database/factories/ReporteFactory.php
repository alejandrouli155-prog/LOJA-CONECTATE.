<?php

namespace Database\Factories;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reporte>
 */
class ReporteFactory extends Factory
{
    protected $model = Reporte::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'codigo' => 'LC-'.fake()->unique()->numerify('######'),
            'titulo' => fake()->sentence(6),
            'categoria' => fake()->randomElement(CategoriaReporte::cases()),
            'estado' => EstadoReporte::Pendiente,
            'prioridad' => 'media',
            'descripcion' => fake()->paragraph(),
            'barrio' => fake()->randomElement(Reporte::BARRIOS),
            'direccion' => fake()->streetAddress(),
            'referencia' => null,
            'latitud' => -3.9931,
            'longitud' => -79.2042,
            'tiene_foto' => false,
            'resuelto_at' => null,
        ];
    }

    public function resuelto(): static
    {
        return $this->state(fn () => [
            'estado' => EstadoReporte::Resuelto,
            'resuelto_at' => now(),
        ]);
    }
}
