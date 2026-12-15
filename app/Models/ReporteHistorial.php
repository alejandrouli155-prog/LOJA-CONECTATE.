<?php

namespace App\Models;

use App\Enums\EstadoReporte;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['reporte_id', 'user_id', 'estado', 'comentario'])]
class ReporteHistorial extends Model
{
    /**
     * Reporte al que pertenece este avance.
     *
     * @return BelongsTo<Reporte, $this>
     */
    public function reporte(): BelongsTo
    {
        return $this->belongsTo(Reporte::class);
    }

    /**
     * Usuario (administrador o ciudadano) que registró el avance.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estado' => EstadoReporte::class,
        ];
    }
}
