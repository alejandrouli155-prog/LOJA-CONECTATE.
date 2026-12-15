<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_ciudadano_puede_registrarse_y_queda_autenticado(): void
    {
        $respuesta = $this->post(route('registro.store'), [
            'name' => 'Andrea Torres',
            'email' => 'andrea@lojaconecta.ec',
            'telefono' => '0991112233',
            'barrio' => 'El Valle',
            'password' => 'Clave12345',
            'password_confirmation' => 'Clave12345',
            'terminos' => '1',
        ]);

        $respuesta->assertRedirect(route('mis-reportes'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'andrea@lojaconecta.ec',
            'role' => 'ciudadano',
        ]);

        $this->assertNotSame('Clave12345', User::query()->where('email', 'andrea@lojaconecta.ec')->value('password'));
    }

    public function test_el_registro_valida_los_datos_obligatorios(): void
    {
        $this->post(route('registro.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'password', 'terminos']);

        $this->assertGuest();
    }

    public function test_un_usuario_puede_iniciar_sesion_con_sus_credenciales(): void
    {
        $usuario = User::factory()->create([
            'email' => 'ciudadano@lojaconecta.ec',
            'password' => 'Secreta123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ciudadano@lojaconecta.ec',
            'password' => 'Secreta123',
        ])->assertRedirect(route('mis-reportes'));

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_no_se_puede_iniciar_sesion_con_una_contrasena_incorrecta(): void
    {
        User::factory()->create([
            'email' => 'ciudadano@lojaconecta.ec',
            'password' => 'Secreta123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ciudadano@lojaconecta.ec',
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_un_usuario_autenticado_puede_cerrar_sesion(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_un_visitante_no_puede_acceder_al_formulario_de_reportes(): void
    {
        $this->get(route('reportes.create'))->assertRedirect(route('login'));
        $this->get(route('mis-reportes'))->assertRedirect(route('login'));
    }
}
