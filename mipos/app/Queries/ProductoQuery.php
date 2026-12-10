<?php

namespace App\Queries;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductoQuery
{
    /**
     * @param  array{q?: ?string, estado?: string, fecha_desde?: ?string, fecha_hasta?: ?string, page?: int|string, per_page?: int|string}  $filtros
     * @return LengthAwarePaginator<int, Producto>
     */
    public function listar(array $filtros): LengthAwarePaginator
    {
        $query = Producto::query();

        if (($filtros['estado'] ?? 'activos') === 'archivados') {
            $query->onlyTrashed();
        }

        if (($busqueda = $filtros['q'] ?? '') !== '') {
            $query->where(function (Builder $query) use ($busqueda): void {
                $query->whereLike('nombre', "%{$busqueda}%")
                    ->orWhereLike('codigo_interno', "%{$busqueda}%")
                    ->orWhereLike('codigo_barras', "%{$busqueda}%");
            });
        }

        if (! empty($filtros['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $filtros['fecha_desde']);
        }

        if (! empty($filtros['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $filtros['fecha_hasta']);
        }

        return $query->orderBy('id')
            ->paginate((int) ($filtros['per_page'] ?? 15), page: (int) ($filtros['page'] ?? 1))
            ->appends(array_diff_key($filtros, ['page' => true]));
    }
}
