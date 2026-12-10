<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use LogicException;

abstract class ModelBase extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            $model->created_by = static::actorId();
            $model->updated_by = null;
            $model->deleted_by = null;
            $model->deleted_at = null;
        });

        static::updating(function (self $model): void {
            $model->updated_by = static::actorId();
        });

        static::deleting(function (self $model): void {
            if ($model->isForceDeleting()) {
                throw new LogicException('Solo se permite el borrado suave.');
            }

            $model->deleted_by = static::actorId();
            $model->saveQuietly();
        });

        static::restoring(function (self $model): void {
            static::actorId();
            $model->deleted_by = null;
        });
    }

    protected static function actorId(): int
    {
        $id = Auth::id();

        if ($id === null) {
            throw new LogicException('Se requiere un usuario autenticado para auditar.');
        }

        return (int) $id;
    }
}
