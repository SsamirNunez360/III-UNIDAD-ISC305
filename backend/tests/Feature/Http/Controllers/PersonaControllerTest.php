<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Curso;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PersonaControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_devuelve_perfil_telefonos_y_cursos_de_la_persona(): void
    {
        $usuario = User::factory()->create();
        Sanctum::actingAs($usuario);
        $persona = Persona::create([
            'dni' => '0000000000091',
            'nombre' => 'Ana Lopez',
            'fecha_nacimiento' => '2000-05-15',
        ]);
        $persona->perfil()->create(['direccion' => 'Choluteca', 'ocupacion' => 'Estudiante']);
        $persona->telefonos()->createMany([
            ['numero' => '99990001', 'tipo' => 'movil'],
            ['numero' => '27820001', 'tipo' => 'casa'],
        ]);
        $cursoWeb = Curso::create(['codigo' => 'WEB-01', 'nombre' => 'Desarrollo web']);
        $cursoBd = Curso::create(['codigo' => 'BD-01', 'nombre' => 'Bases de datos']);
        $persona->cursos()->attach([$cursoWeb->id, $cursoBd->id]);

        $respuesta = $this->getJson("/api/personas/{$persona->id}");

        $respuesta->assertOk()
            ->assertJsonPath('created_by', $usuario->id)
            ->assertJsonPath('perfil.direccion', 'Choluteca')
            ->assertJsonCount(2, 'telefonos')
            ->assertJsonCount(2, 'cursos')
            ->assertJsonFragment(['codigo' => 'WEB-01'])
            ->assertJsonFragment(['codigo' => 'BD-01'])
            ->assertJsonStructure(['cursos' => ['*' => ['pivot' => ['persona_id', 'curso_id', 'created_at', 'updated_at']]]]);
        $this->assertSame([$persona->id], $cursoWeb->personas()->pluck('personas.id')->all());
    }

    public function test_devuelve_401_si_la_consulta_no_esta_autenticada(): void
    {
        $this->getJson('/api/personas/1')->assertUnauthorized();
    }
}
