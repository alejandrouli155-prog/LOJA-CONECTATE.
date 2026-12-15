<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['reporte_id', 'mime', 'contenido'])]
#[Hidden(['contenido'])]
class ReporteFoto extends Model
{
    /**
     * Reporte al que pertenece la fotografía.
     *
     * @return BelongsTo<Reporte, $this>
     */
    public function reporte(): BelongsTo
    {
        return $this->belongsTo(Reporte::class);
    }

    /**
     * Devuelve la imagen en formato binario lista para enviar al navegador.
     */
    public function binario(): string
    {
        return (string) base64_decode($this->contenido, true);
    }
}
