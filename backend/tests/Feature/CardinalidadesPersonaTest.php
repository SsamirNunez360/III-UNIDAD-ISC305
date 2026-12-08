<?php

namespace Tests\Feature;

use App\Models\Curso;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CardinalidadesPersonaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recupera_perfil_telefonos_y_cursos_en_ambos_sentidos(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario);
        $persona = Persona::create([
            'dni' => '0000000000091',
            'nombre' => 'Ana Lopez',
            'fecha_nacimiento' => '2000-05-15',
        ]);
        $perfil = $persona->perfil()->create([
            'direccion' => 'Choluteca',
            'ocupacion' => 'Estudiante',
        ]);
        $persona->telefonos()->createMany([
            ['numero' => '99990001', 'tipo' => 'movil'],
            ['numero' => '27820001', 'tipo' => 'casa'],
        ]);
        $cursoWeb = Curso::create(['codigo' => 'WEB-01', 'nombre' => 'Desarrollo web']);
        $cursoBd = Curso::create(['codigo' => 'BD-01', 'nombre' => 'Bases de datos']);
        $persona->cursos()->attach([$cursoWeb->id, $cursoBd->id]);

        $persona->load(['perfil', 'telefonos.persona', 'cursos']);

        $this->assertSame($perfil->id, $persona->perfil->id);
        $this->assertSame($persona->id, $perfil->persona->id);
        $this->assertSame($usuario->id, $persona->perfil->created_by);
        $this->assertSame(['27820001', '99990001'], $persona->telefonos->pluck('numero')->sort()->values()->all());
        $this->assertSame([$persona->id, $persona->id], $persona->telefonos->pluck('persona.id')->all());
        $this->assertSame(['BD-01', 'WEB-01'], $persona->cursos->pluck('codigo')->sort()->values()->all());
        $this->assertSame([$persona->id], $cursoWeb->personas()->pluck('personas.id')->all());
    }
}
