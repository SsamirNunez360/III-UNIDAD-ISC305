<?php

namespace Tests\Feature;

use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RelacionesMiPosTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_relaciona_varios_lotes_con_un_producto_y_registra_el_creador(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario);
        $producto = Producto::query()->create(['nombre' => 'Arroz', 'codigo_interno' => 'ARROZ']);

        $primerLote = $producto->lotes()->create(['cantidad' => '2.125', 'precio_compra' => '16.50', 'precio_venta' => '20.00']);
        $segundoLote = $producto->lotes()->create(['cantidad' => '3.000', 'precio_compra' => '17.00', 'precio_venta' => '21.25']);

        $this->assertSame([$primerLote->id, $segundoLote->id], $producto->lotes()->orderBy('id')->pluck('id')->all());
        $this->assertTrue($segundoLote->producto->is($producto));
        $this->assertSame('2.125', $primerLote->fresh()->cantidad);
        $this->assertDatabaseHas('inventario', ['id' => $segundoLote->id, 'created_by' => $usuario->id]);
    }

    public function test_conserva_el_lote_y_el_precio_historico_cuando_se_archiva_inventario(): void
    {
        $this->actingAs(User::factory()->create());
        $producto = Producto::query()->create(['nombre' => 'Arroz', 'codigo_interno' => 'ARROZ']);
        $lote = $producto->lotes()->create(['cantidad' => '3.250', 'precio_compra' => '16.50', 'precio_venta' => '20.00']);
        $venta = Venta::query()->create(['total' => '10.00']);
        $detalle = $venta->detalles()->create([
            'inventario_id' => $lote->id,
            'cantidad' => '0.500',
            'precio_unitario' => '20.00',
            'subtotal' => '10.00',
        ]);

        $lote->update(['precio_venta' => '21.00']);
        DB::transaction(fn () => Inventario::query()->lockForUpdate()->findOrFail($lote->id)->delete());

        $this->assertTrue($venta->detalles()->sole()->is($detalle));
        $this->assertTrue($detalle->venta->is($venta));
        $this->assertTrue($lote->detallesVenta()->sole()->is($detalle));
        $this->assertFalse($producto->lotes()->exists());
        $this->assertTrue($detalle->lote->trashed());
        $this->assertSame('21.00', $detalle->lote->precio_venta);
        $this->assertSame('20.00', $detalle->fresh()->precio_unitario);
    }
}
