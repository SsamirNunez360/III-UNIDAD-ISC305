<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Curso extends ModelBase
{
    protected $table = 'cursos';

    protected $fillable = ['codigo', 'nombre'];

    public function personas(): BelongsToMany
    {
        return $this->belongsToMany(Persona::class, 'curso_persona', 'curso_id', 'persona_id')
            ->withTimestamps();
    }
}
