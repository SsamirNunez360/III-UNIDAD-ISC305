@if ($productos->isEmpty())
    <p>{{ $archivados ? 'No hay productos archivados para estos filtros.' : 'No hay productos activos para estos filtros.' }}</p>
@else
    <div class="tabla">
        <table>
            <caption>{{ $archivados ? 'Productos archivados' : 'Productos activos' }}</caption>
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Código interno</th>
                    <th scope="col">Código de barras</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->codigo_interno }}</td>
                        <td>{{ $producto->codigo_barras ?? '—' }}</td>
                        <td>
                            @if ($archivados)
                                <form action="{{ route('productos.restore', $producto->id) }}" method="POST">
                                    @csrf
                                    <button type="submit">Restaurar</button>
                                </form>
                            @else
                                <div class="acciones">
                                    <a href="{{ route('productos.show', $producto) }}">Ver</a>
                                    <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
<p>{{ $productos->total() }} productos encontrados</p>
@if ($productos->hasPages())
    <nav aria-label="Paginación de productos" class="acciones">
        @if ($productos->previousPageUrl())
            <a href="{{ $productos->previousPageUrl() }}" data-pagina>Anterior</a>
        @endif
        <span>Página {{ $productos->currentPage() }} de {{ $productos->lastPage() }}</span>
        @if ($productos->nextPageUrl())
            <a href="{{ $productos->nextPageUrl() }}" data-pagina>Siguiente</a>
        @endif
    </nav>
@endif
