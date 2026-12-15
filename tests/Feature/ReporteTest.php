<?php

namespace Tests\Feature;

use App\Enums\EstadoReporte;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ReporteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Imagen PNG mínima válida para probar la subida de fotografías.
     */
    private function fotoPng(): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent('problema.png', $png);
    }

    /**
     * @return array<string, string>
     */
    private function datosValidos(): array
    {
        return [
            'titulo' => 'Basura acumulada en la esquina del parque',
            'categoria' => 'basura',
            'descripcion' => 'Los contenedores están llenos y la basura se acumula sobre la vereda desde hace varios días.',
            'barrio' => 'El Sagrario',
            'direccion' => 'Av. Universitaria y Sucre',
            'referencia' => 'Frente al parque infantil',
            'latitud' => '-3.9931',
            'longitud' => '-79.2042',
            'aceptar' => '1',
        ];
    }

    public function test_un_ciudadano_autenticado_puede_registrar_un_reporte(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->post(route('reportes.store'), $this->datosValidos());

        $reporte = Reporte::query()->firstOrFail();

        $respuesta->assertRedirect(route('reportes.show', $reporte));

        $this->assertSame($usuario->id, $reporte->user_id);
        $this->assertSame(EstadoReporte::Pendiente, $reporte->estado);
        $this->assertSame('El Sagrario', $reporte->barrio);
        $this->assertSame('LC-'.now()->format('Y').'-'.str_pad((string) $reporte->id, 4, '0', STR_PAD_LEFT), $reporte->codigo);

        $this->assertDatabaseHas('reporte_historials', [
            'reporte_id' => $reporte->id,
            'estado' => 'pendiente',
        ]);
    }

    public function test_el_reporte_valida_los_campos_obligatorios(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)
            ->post(route('reportes.store'), [])
            ->assertSessionHasErrors(['titulo', 'categoria', 'descripcion', 'barrio', 'direccion', 'aceptar']);

        $this->assertDatabaseCount('reportes', 0);
    }

    public function test_la_fotografia_del_reporte_se_guarda_en_la_base_de_datos(): void
    {
        $usuario = User::factory()->create();

        $datos = $this->datosValidos();
        $datos['foto'] = $this->fotoPng();

        $this->actingAs($usuario)->post(route('reportes.store'), $datos);

        $reporte = Reporte::query()->firstOrFail();

        $this->assertTrue($reporte->tiene_foto);
        $this->assertNotNull($reporte->urlFoto());
        $this->assertDatabaseCount('reporte_fotos', 1);

        $this->get($reporte->urlFoto())
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_un_usuario_solo_ve_sus_propios_reportes_en_mi_historial(): void
    {
        $usuario = User::factory()->create();
        Reporte::factory()->create(['titulo' => 'Reporte de otra persona']);
        Reporte::factory()->create(['user_id' => $usuario->id, 'titulo' => 'Mi reporte del barrio']);

        $this->actingAs($usuario)
            ->get(route('mis-reportes'))
            ->assertOk()
            ->assertSee('Mi reporte del barrio')
            ->assertDontSee('Reporte de otra persona');
    }

    public function test_el_explorador_permite_filtrar_por_categoria(): void
    {
        Reporte::factory()->create(['titulo' => 'Calle con baches', 'categoria' => 'calle']);
        Reporte::factory()->create(['titulo' => 'Luminaria apagada', 'categoria' => 'luminaria']);

        $this->get(route('reportes.index', ['categoria' => 'calle']))
            ->assertOk()
            ->assertSee('Calle con baches')
            ->assertDontSee('Luminaria apagada');
    }
}
