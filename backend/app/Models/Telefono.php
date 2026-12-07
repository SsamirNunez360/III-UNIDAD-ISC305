<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Telefono extends ModelBase
{
    protected $table = 'telefonos';

    protected $fillable = [
        'numero',
        'tipo',
    ];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }
}