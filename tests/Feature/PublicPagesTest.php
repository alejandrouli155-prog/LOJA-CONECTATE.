<?php

namespace Tests\Feature;

use App\Models\Reporte;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_de_inicio_carga_correctamente(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tu barrio habla')
            ->assertSee('Loja Conecta');
    }

    public function test_el_explorador_de_reportes_muestra_los_casos_publicados(): void
    {
        $reporte = Reporte::factory()->create([
            'titulo' => 'Luminaria apagada en el parque central',
        ]);

        $this->get(route('reportes.index'))
            ->assertOk()
            ->assertSee('Luminaria apagada en el parque central')
            ->assertSee($reporte->codigo);
    }

    public function test_el_detalle_del_reporte_es_publico_y_muestra_su_seguimiento(): void
    {
        $reporte = Reporte::factory()->create();

        $this->get(route('reportes.show', $reporte))
            ->assertOk()
            ->assertSee($reporte->titulo)
            ->assertSee($reporte->codigo);
    }

    public function test_las_paginas_de_acceso_y_registro_cargan(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Bienvenido de nuevo');
        $this->get(route('registro'))->assertOk()->assertSee('Crea tu cuenta');
        $this->get(route('acerca'))->assertOk()->assertSee('necesidad social');
    }

    public function test_un_reporte_inexistente_devuelve_404(): void
    {
        $this->get('/reportes/9999')->assertNotFound();
    }

    public function test_el_panel_administrativo_requiere_autenticacion(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
