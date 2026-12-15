<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use App\Http\Controllers\Controller;
use App\Models\Reporte;
use App\Models\ReporteHistorial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = [
            'categoria' => $request->query('categoria'),
            'estado' => $request->query('estado'),
            'barrio' => $request->query('barrio'),
            'buscar' => $request->query('buscar'),
        ];

        $reportes = Reporte::query()
            ->with('user')
            ->filtrar($filtros)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $resumen = collect(EstadoReporte::cases())
            ->mapWithKeys(fn (EstadoReporte $estado) => [
                $estado->value => Reporte::query()->where('estado', $estado->value)->count(),
            ])
            ->all();

        return view('admin.reportes.index', [
            'reportes' => $reportes,
            'filtros' => $filtros,
            'categorias' => CategoriaReporte::cases(),
            'estados' => EstadoReporte::cases(),
            'barrios' => Reporte::BARRIOS,
            'resumen' => $resumen,
        ]);
    }

    public function show(Reporte $reporte): View
    {
        $reporte->load(['user', 'historial.user', 'foto']);

        return view('admin.reportes.show', [
            'reporte' => $reporte,
            'estados' => EstadoReporte::cases(),
        ]);
    }

    public function updateEstado(Request $request, Reporte $reporte): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'string', 'in:'.collect(EstadoReporte::cases())->pluck('value')->implode(',')],
            'comentario' => ['nullable', 'string', 'max:1000'],
        ]);

        $nuevoEstado = EstadoReporte::from($datos['estado']);

        $reporte->update([
            'estado' => $nuevoEstado,
            'resuelto_at' => $nuevoEstado === EstadoReporte::Resuelto ? ($reporte->resuelto_at ?? now()) : null,
        ]);

        ReporteHistorial::query()->create([
            'reporte_id' => $reporte->id,
            'user_id' => $request->user()->id,
            'estado' => $nuevoEstado,
            'comentario' => $datos['comentario'] ?: 'El estado del reporte cambió a '.$nuevoEstado->label().'.',
        ]);

        return back()->with('exito', 'El reporte '.$reporte->codigo.' se actualizó a "'.$nuevoEstado->label().'".');
    }

    public function destroy(Reporte $reporte): RedirectResponse
    {
        $codigo = $reporte->codigo;

        $reporte->delete();

        return redirect()
            ->route('admin.reportes.index')
            ->with('exito', 'El reporte '.$codigo.' y su seguimiento fueron eliminados.');
    }
}
