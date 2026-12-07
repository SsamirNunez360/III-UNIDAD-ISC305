<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perfil extends ModelBase
{
    protected $table = 'perfiles';

    protected $fillable = [
        'persona_id',
        'direccion',
        'ocupacion',
    ];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }
}