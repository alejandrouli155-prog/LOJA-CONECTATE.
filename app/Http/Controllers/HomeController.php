<?php

namespace App\Http\Controllers;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $estadisticas = [
            'reportes' => Reporte::query()->count(),
            'resueltos' => Reporte::query()->where('estado', EstadoReporte::Resuelto->value)->count(),
            'en_proceso' => Reporte::query()->where('estado', EstadoReporte::EnProceso->value)->count(),
            'ciudadanos' => User::query()->where('role', 'ciudadano')->count(),
            'barrios' => Reporte::query()->distinct()->count('barrio'),
        ];

        $ultimosReportes = Reporte::query()
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        $porCategoria = collect(CategoriaReporte::cases())
            ->map(fn (CategoriaReporte $categoria) => [
                'categoria' => $categoria,
                'total' => Reporte::query()->where('categoria', $categoria->value)->count(),
            ])
            ->sortByDesc('total')
            ->take(4)
            ->values();

        return view('home', [
            'estadisticas' => $estadisticas,
            'ultimosReportes' => $ultimosReportes,
            'porCategoria' => $porCategoria,
            'estados' => EstadoReporte::cases(),
        ]);
    }

    public function acerca(): View
    {
        return view('acerca');
    }
}
