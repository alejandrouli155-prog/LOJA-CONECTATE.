<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use App\Http\Controllers\Controller;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $porEstado = collect(EstadoReporte::cases())
            ->map(fn (EstadoReporte $estado) => [
                'estado' => $estado,
                'total' => Reporte::query()->where('estado', $estado->value)->count(),
            ]);

        $total = Reporte::query()->count();

        $porCategoria = collect(CategoriaReporte::cases())
            ->map(fn (CategoriaReporte $categoria) => [
                'categoria' => $categoria,
                'total' => Reporte::query()->where('categoria', $categoria->value)->count(),
            ])
            ->sortByDesc('total')
            ->values();

        $porBarrio = Reporte::query()
            ->selectRaw('barrio, count(*) as total')
            ->groupBy('barrio')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $ultimos = Reporte::query()
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        $usuarios = [
            'total' => User::query()->count(),
            'ciudadanos' => User::query()->where('role', 'ciudadano')->count(),
            'nuevos_semana' => User::query()->where('created_at', '>=', now()->subDays(7))->count(),
        ];

        $semana = collect(range(6, 0))->map(function (int $dias) {
            $fecha = now()->subDays($dias);

            return [
                'dia' => $fecha->translatedFormat('D'),
                'fecha' => $fecha->format('d/m'),
                'total' => Reporte::query()->whereDate('created_at', $fecha->toDateString())->count(),
            ];
        });

        return view('admin.dashboard', [
            'porEstado' => $porEstado,
            'total' => $total,
            'porCategoria' => $porCategoria,
            'porBarrio' => $porBarrio,
            'ultimos' => $ultimos,
            'usuarios' => $usuarios,
            'semana' => $semana,
            'maxSemana' => max(1, $semana->max('total')),
            'resueltos' => $porEstado->firstWhere('estado', EstadoReporte::Resuelto)['total'] ?? 0,
        ]);
    }
}
