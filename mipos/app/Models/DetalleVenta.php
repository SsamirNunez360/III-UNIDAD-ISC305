<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['venta_id', 'inventario_id', 'cantidad', 'precio_unitario', 'subtotal'])]
class DetalleVenta extends ModelBase
{
    protected $table = 'detalle_ventas';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:3',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<Venta, $this> */
    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    /** @return BelongsTo<Inventario, $this> */
    public function lote(): BelongsTo
    {
        return $this->belongsTo(Inventario::class, 'inventario_id')->withTrashed();
    }
}
