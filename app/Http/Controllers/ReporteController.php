<?php

namespace App\Http\Controllers;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use App\Models\Reporte;
use App\Models\ReporteFoto;
use App\Models\ReporteHistorial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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
            ->paginate(9)
            ->withQueryString();

        $marcadores = Reporte::query()
            ->filtrar($filtros)
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->take(300)
            ->get(['id', 'codigo', 'titulo', 'barrio', 'estado', 'categoria', 'latitud', 'longitud'])
            ->map(fn (Reporte $reporte) => [
                'id' => $reporte->id,
                'codigo' => $reporte->codigo,
                'titulo' => $reporte->titulo,
                'barrio' => $reporte->barrio,
                'estado' => $reporte->estado->label(),
                'estado_clase' => $reporte->estado->value,
                'categoria' => $reporte->categoria->label(),
                'lat' => $reporte->latitud,
                'lng' => $reporte->longitud,
                'url' => route('reportes.show', $reporte),
            ])
            ->values();

        return view('reportes.index', [
            'reportes' => $reportes,
            'marcadores' => $marcadores,
            'filtros' => $filtros,
            'categorias' => CategoriaReporte::cases(),
            'estados' => EstadoReporte::cases(),
            'barrios' => Reporte::BARRIOS,
            'total' => $reportes->total(),
        ]);
    }

    public function create(): View
    {
        return view('reportes.create', [
            'categorias' => CategoriaReporte::cases(),
            'barrios' => Reporte::BARRIOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'titulo' => ['required', 'string', 'min:5', 'max:150'],
            'categoria' => ['required', 'string', 'in:'.collect(CategoriaReporte::cases())->pluck('value')->implode(',')],
            'descripcion' => ['required', 'string', 'min:15', 'max:2000'],
            'barrio' => ['required', 'string', 'in:'.implode(',', Reporte::BARRIOS)],
            'direccion' => ['required', 'string', 'min:5', 'max:200'],
            'referencia' => ['nullable', 'string', 'max:200'],
            'latitud' => ['nullable', 'numeric', 'between:-90,90'],
            'longitud' => ['nullable', 'numeric', 'between:-180,180'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'aceptar' => ['accepted'],
        ]);

        $reporte = Reporte::query()->create([
            'user_id' => $request->user()->id,
            'titulo' => $datos['titulo'],
            'categoria' => $datos['categoria'],
            'estado' => EstadoReporte::Pendiente,
            'prioridad' => 'media',
            'descripcion' => $datos['descripcion'],
            'barrio' => $datos['barrio'],
            'direccion' => $datos['direccion'],
            'referencia' => $datos['referencia'] ?? null,
            'latitud' => $datos['latitud'] ?? null,
            'longitud' => $datos['longitud'] ?? null,
            'tiene_foto' => $request->hasFile('foto'),
        ]);

        if ($request->hasFile('foto')) {
            $archivo = $request->file('foto');

            ReporteFoto::query()->create([
                'reporte_id' => $reporte->id,
                'mime' => $archivo->getMimeType() ?: 'image/jpeg',
                'contenido' => base64_encode((string) file_get_contents($archivo->getRealPath())),
            ]);
        }

        ReporteHistorial::query()->create([
            'reporte_id' => $reporte->id,
            'user_id' => $request->user()->id,
            'estado' => EstadoReporte::Pendiente,
            'comentario' => 'Reporte recibido. El equipo de Loja Conecta lo revisará y asignará a la dependencia municipal correspondiente.',
        ]);

        return redirect()
            ->route('reportes.show', $reporte)
            ->with('exito', '¡Gracias! Tu reporte '.$reporte->codigo.' fue registrado y ya puede ser consultado.');
    }

    public function show(Reporte $reporte): View
    {
        $reporte->load(['user', 'historial.user', 'foto']);

        return view('reportes.show', [
            'reporte' => $reporte,
        ]);
    }

    /**
     * Sirve la fotografía almacenada en la base de datos.
     */
    public function foto(Reporte $reporte): Response
    {
        $foto = $reporte->foto;

        abort_if($foto === null, 404);

        $contenido = $foto->binario();

        return response($contenido, 200, [
            'Content-Type' => $foto->mime,
            'Content-Length' => (string) strlen($contenido),
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function mios(Request $request): View
    {
        $reportes = $request->user()
            ->reportes()
            ->latest()
            ->paginate(8);

        $resumen = [
            'total' => $request->user()->reportes()->count(),
            'resueltos' => $request->user()->reportes()->where('estado', EstadoReporte::Resuelto->value)->count(),
            'en_proceso' => $request->user()->reportes()->where('estado', EstadoReporte::EnProceso->value)->count(),
            'pendientes' => $request->user()->reportes()->where('estado', EstadoReporte::Pendiente->value)->count(),
        ];

        return view('reportes.mios', [
            'reportes' => $reportes,
            'resumen' => $resumen,
        ]);
    }
}
