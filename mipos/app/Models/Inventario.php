<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['producto_id', 'cantidad', 'precio_compra', 'precio_venta'])]
class Inventario extends ModelBase
{
    protected $table = 'inventario';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:3',
            'precio_compra' => 'decimal:2',
            'precio_venta' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<Producto, $this> */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    /** @return HasMany<DetalleVenta, $this> */
    public function detallesVenta(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'inventario_id');
    }
}
