<?php

namespace App\Models;

use Database\Factories\ProductoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'codigo_interno', 'codigo_barras'])]
class Producto extends ModelBase
{
    /** @use HasFactory<ProductoFactory> */
    use HasFactory;

    protected $table = 'productos';

    /** @return HasMany<Inventario, $this> */
    public function lotes(): HasMany
    {
        return $this->hasMany(Inventario::class, 'producto_id');
    }
}
