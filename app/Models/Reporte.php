<?php

namespace App\Models;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'codigo',
    'titulo',
    'categoria',
    'estado',
    'prioridad',
    'descripcion',
    'barrio',
    'direccion',
    'referencia',
    'latitud',
    'longitud',
    'tiene_foto',
    'resuelto_at',
])]
class Reporte extends Model
{
    use HasFactory;

    /**
     * Barrios de referencia del cantón Loja usados en los formularios.
     *
     * @var list<string>
     */
    public const BARRIOS = [
        'Centro Histórico',
        'El Sagrario',
        'San Sebastián',
        'La Tebaida',
        'Las Pitas',
        'El Valle',
        'San Pedro',
        'Carigán',
        'Punzara',
        'Turunuma',
        'Zamora Huayco',
        'Chontacruz',
        'Sector Norte',
        'Sector Sur',
    ];

    /**
     * Ciudadano que registró el reporte.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Fotografía del problema almacenada en la base de datos.
     *
     * @return HasOne<ReporteFoto, $this>
     */
    public function foto(): HasOne
    {
        return $this->hasOne(ReporteFoto::class);
    }

    /**
     * Seguimiento del reporte (línea de tiempo).
     *
     * @return HasMany<ReporteHistorial, $this>
     */
    public function historial(): HasMany
    {
        return $this->hasMany(ReporteHistorial::class)->latest();
    }

    public function urlFoto(): ?string
    {
        return $this->tiene_foto ? route('reportes.foto', $this) : null;
    }

    public function tieneUbicacion(): bool
    {
        return $this->latitud !== null && $this->longitud !== null;
    }

    /**
     * Filtros del explorador de reportes.
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        return $query
            ->when($filtros['categoria'] ?? null, fn (Builder $q, string $categoria) => $q->where('categoria', $categoria))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $estado) => $q->where('estado', $estado))
            ->when($filtros['barrio'] ?? null, fn (Builder $q, string $barrio) => $q->where('barrio', $barrio))
            ->when($filtros['buscar'] ?? null, function (Builder $q, string $buscar): void {
                $q->where(function (Builder $sub) use ($buscar): void {
                    $sub->where('titulo', 'like', "%{$buscar}%")
                        ->orWhere('descripcion', 'like', "%{$buscar}%")
                        ->orWhere('direccion', 'like', "%{$buscar}%")
                        ->orWhere('codigo', 'like', "%{$buscar}%");
                });
            });
    }

    /**
     * Genera el código legible de un reporte a partir de su identificador.
     */
    public static function codigoPara(int $id): string
    {
        return sprintf('LC-%s-%04d', now()->format('Y'), $id);
    }

    /**
     * Asigna un código definitivo después de insertar el reporte.
     */
    protected static function booted(): void
    {
        static::creating(function (Reporte $reporte): void {
            if (blank($reporte->codigo)) {
                $reporte->codigo = 'LC-TMP-'.Str::upper(Str::random(10));
            }
        });

        static::created(function (Reporte $reporte): void {
            if (str_starts_with((string) $reporte->codigo, 'LC-TMP-')) {
                $reporte->forceFill(['codigo' => self::codigoPara($reporte->id)])->saveQuietly();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estado' => EstadoReporte::class,
            'categoria' => CategoriaReporte::class,
            'latitud' => 'float',
            'longitud' => 'float',
            'tiene_foto' => 'boolean',
            'resuelto_at' => 'datetime',
        ];
    }
}
