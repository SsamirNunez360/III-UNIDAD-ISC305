<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ProductoCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_exige_token_para_api_y_sesion_para_web(): void
    {
        $this->getJson('/api/productos')->assertUnauthorized();
        $this->postJson('/api/productos', $this->datos())->assertUnauthorized();
        $this->assertDatabaseCount('productos', 0);
        $this->get('/productos')->assertRedirectToRoute('login');
    }

    public function test_api_audita_creacion_edicion_archivo_y_restauracion(): void
    {
        $creador = User::factory()->create();
        $editor = User::factory()->create();
        $datos = $this->datos();

        $id = $this->conToken($creador)->postJson('/api/productos', $datos + ['created_by' => $editor->id])
            ->assertCreated()->assertJsonPath('data.codigo_interno', 'P-001')->json('data.id');
        $this->conToken($editor)->putJson("/api/productos/{$id}", ['nombre' => 'Azúcar blanca'] + $datos)
            ->assertOk()->assertJsonPath('data.nombre', 'Azúcar blanca');
        $this->assertDatabaseHas('productos', ['id' => $id, 'created_by' => $creador->id, 'updated_by' => $editor->id]);

        $this->conToken($creador)->deleteJson("/api/productos/{$id}")->assertNoContent();
        $this->assertSoftDeleted('productos', ['id' => $id]);
        $this->assertDatabaseHas('productos', ['id' => $id, 'deleted_by' => $creador->id]);
        $this->conToken($creador)->getJson("/api/productos/{$id}")->assertNotFound();
        $this->conToken($creador)->getJson('/api/productos')->assertJsonCount(0, 'data');
        $this->conToken($creador)->getJson('/api/productos?estado=archivados')->assertJsonPath('data.0.id', $id);

        $this->conToken($editor)->postJson("/api/productos/{$id}/restaurar")
            ->assertOk()->assertJsonPath('data.deleted_at', null);
        $this->assertDatabaseHas('productos', ['id' => $id, 'deleted_by' => null, 'deleted_at' => null, 'updated_by' => $editor->id]);
    }

    public function test_api_valida_datos_y_reserva_codigos_archivados(): void
    {
        $usuario = User::factory()->create();
        $this->conToken($usuario)->postJson('/api/productos')->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'codigo_interno']);
        $id = $this->conToken($usuario)->postJson('/api/productos', $this->datos())->assertCreated()->json('data.id');
        $this->conToken($usuario)->deleteJson("/api/productos/{$id}")->assertNoContent();
        $this->conToken($usuario)->postJson('/api/productos', $this->datos())->assertUnprocessable()
            ->assertJsonValidationErrors(['codigo_interno', 'codigo_barras']);
    }

    public function test_listados_comparten_busqueda_filtro_y_paginacion(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario);
        $this->travelTo(now()->setDate(2026, 1, 1));
        Producto::factory()->create(['nombre' => 'Arroz antiguo', 'codigo_interno' => 'AR-ANT']);
        $this->travelTo(now()->setDate(2026, 2, 1));
        Producto::factory()->count(11)->create(['nombre' => 'Arroz actual']);
        Producto::factory()->create(['nombre' => 'Café', 'codigo_barras' => '0712345']);

        $filtros = '?q=Arroz&fecha_desde=2026-02-01&per_page=10&page=2';
        $this->get('/productos'.$filtros)->assertOk()->assertViewIs('productos.index')
            ->assertSee('Página 2 de 2')->assertDontSee('Arroz antiguo');
        $this->get('/productos'.$filtros, ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html'])
            ->assertOk()->assertViewIs('productos.tabla')->assertSee('fecha_desde=2026-02-01');
        $this->conToken($usuario)->getJson('/api/productos'.$filtros)->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('meta.total', 11);
        $this->conToken($usuario)->getJson('/api/productos?q=0712345')->assertOk()
            ->assertJsonPath('data.0.nombre', 'Café');
        $this->conToken($usuario)->getJson('/api/productos?q=AR-ANT')->assertOk()
            ->assertJsonPath('data.0.nombre', 'Arroz antiguo');
    }

    public function test_web_gestiona_un_producto_y_escapa_su_nombre(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('productos.create'))->assertOk()->assertSee('Guardar producto');
        $this->post(route('productos.store'), ['nombre' => '<b>Arroz</b>'] + $this->datos())->assertRedirect();
        $producto = Producto::query()->sole();
        $this->get(route('productos.show', $producto))->assertOk()->assertSee('<b>Arroz</b>')
            ->assertDontSee('<b>Arroz</b>', false);
        $this->get(route('productos.edit', $producto))->assertOk()->assertSee('Editar producto');
        $this->put(route('productos.update', $producto), ['nombre' => 'Arroz blanco'] + $this->datos())
            ->assertRedirectToRoute('productos.show', $producto);
        $this->delete(route('productos.destroy', $producto))->assertRedirectToRoute('productos.index');
        $this->get(route('productos.index', ['estado' => 'archivados']))->assertOk()->assertSee('Arroz blanco');
        $this->post(route('productos.restore', $producto->id))->assertRedirect();
        $this->assertNotSoftDeleted($producto);
    }

    /** @return array{nombre: string, codigo_interno: string, codigo_barras: string} */
    private function datos(): array
    {
        return ['nombre' => 'Azúcar', 'codigo_interno' => 'P-001', 'codigo_barras' => '000001'];
    }

    private function conToken(User $usuario): self
    {
        Auth::forgetGuards();

        return $this->withToken($usuario->createToken('prueba')->plainTextToken);
    }
}
