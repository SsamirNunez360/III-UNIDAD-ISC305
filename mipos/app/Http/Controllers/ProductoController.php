<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListarProductosRequest;
use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductoController extends Controller
{
    public function index(ListarProductosRequest $request, ProductoQuery $query): View
    {
        $filtros = $request->validated();
        $productos = $query->listar($filtros);
        $archivados = ($filtros['estado'] ?? 'activos') === 'archivados';

        return view($request->ajax() ? 'productos.tabla' : 'productos.index', compact('productos', 'filtros', 'archivados'));
    }

    public function create(): View
    {
        return view('productos.formulario', ['producto' => new Producto]);
    }

    public function store(ProductoRequest $request, ProductoService $service): RedirectResponse
    {
        $producto = $service->guardar($request->validated());

        return to_route('productos.show', $producto)->with('status', 'Producto creado.');
    }

    public function show(Producto $producto): View
    {
        return view('productos.detalle', compact('producto'));
    }

    public function edit(Producto $producto): View
    {
        return view('productos.formulario', compact('producto'));
    }

    public function update(ProductoRequest $request, Producto $producto, ProductoService $service): RedirectResponse
    {
        $service->guardar($request->validated(), $producto);

        return to_route('productos.show', $producto)->with('status', 'Producto actualizado.');
    }

    public function destroy(Producto $producto, ProductoService $service): RedirectResponse
    {
        $service->archivar($producto);

        return to_route('productos.index')->with('status', 'Producto archivado.');
    }

    public function restore(string $id, ProductoService $service): RedirectResponse
    {
        $service->restaurar($id);

        return to_route('productos.index', ['estado' => 'archivados'])->with('status', 'Producto restaurado.');
    }
}
