<?php

namespace App\Enums;

enum CategoriaReporte: string
{
    case Basura = 'basura';
    case Luminaria = 'luminaria';
    case Calle = 'calle';
    case EspacioPublico = 'espacio_publico';
    case Agua = 'agua';
    case Seguridad = 'seguridad';
    case Otro = 'otro';

    public function label(): string
    {
        return match ($this) {
            self::Basura => 'Basura acumulada',
            self::Luminaria => 'Luminaria dañada',
            self::Calle => 'Calle deteriorada',
            self::EspacioPublico => 'Espacio público',
            self::Agua => 'Agua y alcantarillado',
            self::Seguridad => 'Seguridad ciudadana',
            self::Otro => 'Otro problema',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Basura => '🗑️',
            self::Luminaria => '💡',
            self::Calle => '🛣️',
            self::EspacioPublico => '🌳',
            self::Agua => '💧',
            self::Seguridad => '🚨',
            self::Otro => '📍',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Basura => '#2f9e6e',
            self::Luminaria => '#d99a00',
            self::Calle => '#b5651d',
            self::EspacioPublico => '#3d8b5f',
            self::Agua => '#2b7fc4',
            self::Seguridad => '#c0392b',
            self::Otro => '#6b7280',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function opciones(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $categoria) => [$categoria->value => $categoria->label()])
            ->all();
    }
}
