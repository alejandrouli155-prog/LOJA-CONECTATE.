<?php

namespace App\Enums;

enum EstadoReporte: string
{
    case Pendiente = 'pendiente';
    case EnProceso = 'en_proceso';
    case Resuelto = 'resuelto';
    case Rechazado = 'rechazado';

    public function label(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente',
            self::EnProceso => 'En proceso',
            self::Resuelto => 'Resuelto',
            self::Rechazado => 'Rechazado',
        };
    }

    public function descripcion(): string
    {
        return match ($this) {
            self::Pendiente => 'El reporte fue recibido y espera revisión.',
            self::EnProceso => 'El equipo municipal ya está atendiendo el caso.',
            self::Resuelto => 'El problema fue solucionado. ¡Gracias por participar!',
            self::Rechazado => 'El reporte no pudo ser atendido.',
        };
    }

    /**
     * Nombre de la clase CSS usada para pintar la etiqueta de estado.
     */
    public function badge(): string
    {
        return match ($this) {
            self::Pendiente => 'badge--pendiente',
            self::EnProceso => 'badge--proceso',
            self::Resuelto => 'badge--resuelto',
            self::Rechazado => 'badge--rechazado',
        };
    }

    /**
     * Icono (emoji) representativo del estado.
     */
    public function icono(): string
    {
        return match ($this) {
            self::Pendiente => '🕓',
            self::EnProceso => '🛠️',
            self::Resuelto => '✅',
            self::Rechazado => '⛔',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function opciones(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $estado) => [$estado->value => $estado->label()])
            ->all();
    }
}
