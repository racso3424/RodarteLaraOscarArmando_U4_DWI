<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Socio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BibliotecaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@biblioteca.com')->first();
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Biblioteca DWI')->assertSee('alertify');
    }

    public function test_login_correcto_e_incorrecto(): void
    {
        $this->post('/login', ['email' => 'admin@biblioteca.com', 'password' => 'mala'])
            ->assertSessionHas('error');
        $this->assertGuest();

        $this->post('/login', ['email' => 'admin@biblioteca.com', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_paginas_principales_cargan(): void
    {
        $this->actingAs($this->admin);
        foreach (['/', '/libros', '/libros/create', '/socios', '/socios/create',
            '/prestamos', '/prestamos?estado=vencidos', '/prestamos?estado=todos', '/prestamos/create'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get(route('libros.edit', Libro::first()))->assertOk();
        $this->get(route('socios.edit', Socio::first()))->assertOk();
        $this->getJson('/servidor')->assertOk()->assertJsonStructure(['servidor', 'https']);
    }

    public function test_crud_de_libros_con_validacion(): void
    {
        $this->actingAs($this->admin);

        $this->post('/libros', [])->assertSessionHasErrors(['titulo', 'autor', 'isbn', 'categoria']);

        $this->post('/libros', [
            'titulo' => 'Rayuela', 'autor' => 'Julio Cortázar', 'isbn' => '9788437604572',
            'categoria' => 'Literatura', 'ejemplares_totales' => 2,
        ])->assertRedirect('/libros')->assertSessionHas('success');

        $libro = Libro::where('isbn', '9788437604572')->first();
        $this->assertSame(2, $libro->ejemplares_disponibles);

        $this->put(route('libros.update', $libro), $libro->only(['titulo', 'autor', 'isbn', 'categoria']) + ['ejemplares_totales' => 5])
            ->assertSessionHas('success');
        $this->assertSame(5, $libro->fresh()->ejemplares_disponibles);

        $this->delete(route('libros.destroy', $libro))->assertSessionHas('success');
        $this->assertModelMissing($libro);
    }

    public function test_prestamo_y_devolucion_actualizan_existencias(): void
    {
        $this->actingAs($this->admin);
        $socio = Socio::where('matricula', 'UTD2026005')->first();
        $libro = Libro::where('titulo', 'Pedro Páramo')->first();
        $disponibles = $libro->ejemplares_disponibles;

        $this->post('/prestamos', [
            'socio_id' => $socio->id, 'libro_id' => $libro->id,
            'fecha_limite' => today()->addDays(7)->toDateString(),
        ])->assertRedirect('/prestamos')->assertSessionHas('success');

        $this->assertSame($disponibles - 1, $libro->fresh()->ejemplares_disponibles);

        $prestamo = Prestamo::where('socio_id', $socio->id)->where('libro_id', $libro->id)->first();
        $this->patch(route('prestamos.devolver', $prestamo))->assertSessionHas('success');
        $this->assertSame($disponibles, $libro->fresh()->ejemplares_disponibles);
        $this->assertSame('Devuelto', $prestamo->fresh()->estado);
    }

    public function test_socio_con_prestamo_vencido_no_puede_pedir_otro(): void
    {
        $this->actingAs($this->admin);
        $socio = Socio::where('matricula', 'UTD2026002')->first(); // tiene un préstamo vencido (seeder)

        $this->post('/prestamos', [
            'socio_id' => $socio->id, 'libro_id' => Libro::first()->id,
            'fecha_limite' => today()->addDays(7)->toDateString(),
        ])->assertSessionHas('error');
    }

    public function test_no_se_presta_libro_sin_ejemplares(): void
    {
        $this->actingAs($this->admin);
        $libro = Libro::where('titulo', 'Así habló Zaratustra')->first();
        $libro->update(['ejemplares_disponibles' => 0]);

        $this->post('/prestamos', [
            'socio_id' => Socio::where('matricula', 'UTD2026005')->first()->id, 'libro_id' => $libro->id,
            'fecha_limite' => today()->addDays(7)->toDateString(),
        ])->assertSessionHas('error');
    }
}
