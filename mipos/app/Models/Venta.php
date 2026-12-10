<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['total'])]
class Venta extends ModelBase
{
    protected $table = 'ventas';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['total' => 'decimal:2'];
    }

    /** @return HasMany<DetalleVenta, $this> */
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }
}
