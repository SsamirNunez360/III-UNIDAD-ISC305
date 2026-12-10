<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProductoService
{
    /** @param array{nombre: string, codigo_interno: string, codigo_barras?: ?string} $datos */
    public function guardar(array $datos, ?Producto $producto = null): Producto
    {
        try {
            return DB::transaction(function () use ($datos, $producto): Producto {
                $registro = $producto === null
                    ? new Producto
                    : Producto::query()->lockForUpdate()->findOrFail($producto->getKey());

                $registro->fill($datos + ['codigo_barras' => null]);
                $registro->save();

                return $registro;
            });
        } catch (UniqueConstraintViolationException $exception) {
            $campo = str_contains($exception->getMessage(), 'codigo_barras') ? 'codigo_barras' : 'codigo_interno';

            throw ValidationException::withMessages([$campo => 'Este código ya está en uso.']);
        }
    }

    public function archivar(Producto $producto): void
    {
        DB::transaction(function () use ($producto): void {
            $registro = Producto::query()->lockForUpdate()->findOrFail($producto->getKey());

            if ($registro->delete() === false) {
                throw new RuntimeException('No se pudo archivar el producto.');
            }
        });
    }

    public function restaurar(string $id): Producto
    {
        return DB::transaction(function () use ($id): Producto {
            $producto = Producto::onlyTrashed()->lockForUpdate()->findOrFail($id);

            if ($producto->restore() === false) {
                throw new RuntimeException('No se pudo restaurar el producto.');
            }

            return $producto;
        });
    }
}
