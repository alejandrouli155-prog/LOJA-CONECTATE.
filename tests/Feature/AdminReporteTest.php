<?php

namespace Tests\Feature;

use App\Enums\EstadoReporte;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReporteTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_ciudadano_no_puede_entrar_al_panel_administrativo(): void
    {
        $ciudadano = User::factory()->create(['role' => 'ciudadano']);

        $this->actingAs($ciudadano)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($ciudadano)->get(route('admin.reportes.index'))->assertForbidden();
    }

    public function test_un_administrador_puede_ver_el_panel_y_la_bandeja(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Reporte::factory()->create(['titulo' => 'Reporte para la bandeja']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Panel de control');

        $this->actingAs($admin)
            ->get(route('admin.reportes.index'))
            ->assertOk()
            ->assertSee('Reporte para la bandeja');
    }

    public function test_un_administrador_puede_cambiar_el_estado_y_dejar_seguimiento(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporte = Reporte::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.reportes.estado', $reporte), [
                'estado' => 'en_proceso',
                'comentario' => 'Cuadrilla asignada para revisar el sector.',
            ])
            ->assertRedirect();

        $this->assertSame(EstadoReporte::EnProceso, $reporte->fresh()->estado);

        $this->assertDatabaseHas('reporte_historials', [
            'reporte_id' => $reporte->id,
            'user_id' => $admin->id,
            'estado' => 'en_proceso',
            'comentario' => 'Cuadrilla asignada para revisar el sector.',
        ]);
    }

    public function test_al_marcar_un_reporte_como_resuelto_se_registra_la_fecha(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporte = Reporte::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.reportes.estado', $reporte), [
                'estado' => 'resuelto',
                'comentario' => 'Problema solucionado por el equipo municipal.',
            ]);

        $this->assertNotNull($reporte->fresh()->resuelto_at);
    }

    public function test_no_se_puede_asignar_un_estado_invalido(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporte = Reporte::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.reportes.estado', $reporte), ['estado' => 'inventado'])
            ->assertSessionHasErrors('estado');

        $this->assertSame(EstadoReporte::Pendiente, $reporte->fresh()->estado);
    }

    public function test_un_administrador_puede_abrir_el_detalle_de_un_reporte(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporte = Reporte::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.reportes.show', $reporte))
            ->assertOk()
            ->assertSee($reporte->codigo);
    }

    public function test_un_administrador_puede_eliminar_un_reporte_y_su_seguimiento(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporte = Reporte::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.reportes.destroy', $reporte))
            ->assertRedirect(route('admin.reportes.index'));

        $this->assertDatabaseMissing('reportes', ['id' => $reporte->id]);
        $this->assertDatabaseMissing('reporte_historials', ['reporte_id' => $reporte->id]);
    }

    public function test_un_ciudadano_no_puede_eliminar_un_reporte(): void
    {
        $ciudadano = User::factory()->create(['role' => 'ciudadano']);
        $reporte = Reporte::factory()->create();

        $this->actingAs($ciudadano)
            ->delete(route('admin.reportes.destroy', $reporte))
            ->assertForbidden();

        $this->assertDatabaseHas('reportes', ['id' => $reporte->id]);
    }
}
