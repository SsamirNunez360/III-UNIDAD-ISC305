<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListarProductosRequest;
use App\Http\Requests\ProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    public function index(ListarProductosRequest $request, ProductoQuery $query): AnonymousResourceCollection
    {
        return ProductoResource::collection($query->listar($request->validated()));
    }

    public function store(ProductoRequest $request, ProductoService $service): JsonResponse
    {
        $producto = $service->guardar($request->validated());

        return (new ProductoResource($producto))->response()->setStatusCode(201)
            ->header('Location', route('api.productos.show', $producto));
    }

    public function show(Producto $producto): ProductoResource
    {
        return new ProductoResource($producto);
    }

    public function update(ProductoRequest $request, Producto $producto, ProductoService $service): ProductoResource
    {
        return new ProductoResource($service->guardar($request->validated(), $producto));
    }

    public function destroy(Producto $producto, ProductoService $service): Response
    {
        $service->archivar($producto);

        return response()->noContent();
    }

    public function restore(string $id, ProductoService $service): ProductoResource
    {
        return new ProductoResource($service->restaurar($id));
    }
}
