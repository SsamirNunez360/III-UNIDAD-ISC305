@extends('productos.layout')

@section('titulo', 'Productos')

@section('contenido')
    <p><a class="boton" href="{{ route('productos.create') }}">Nuevo producto</a></p>
    <div class="panel">
        <form class="filtros" method="GET" action="{{ route('productos.index') }}" data-listado>
            <div>
                <label for="q">Buscar</label>
                <input id="q" type="search" name="q" maxlength="100" value="{{ $filtros['q'] ?? '' }}" placeholder="Nombre o código">
            </div>
            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="activos" @selected(! $archivados)>Activos</option>
                    <option value="archivados" @selected($archivados)>Papelera</option>
                </select>
            </div>
            <div>
                <label for="fecha_desde">Creado desde</label>
                <input id="fecha_desde" type="date" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}">
            </div>
            <div>
                <label for="fecha_hasta">Creado hasta</label>
                <input id="fecha_hasta" type="date" name="fecha_hasta" value="{{ $filtros['fecha_hasta'] ?? '' }}">
            </div>
            <div>
                <label for="per_page">Por página</label>
                <select id="per_page" name="per_page">
                    @foreach ([10, 15, 25, 50] as $cantidad)
                        <option value="{{ $cantidad }}" @selected((int) ($filtros['per_page'] ?? 15) === $cantidad)>{{ $cantidad }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Aplicar</button>
            <a href="{{ route('productos.index') }}" data-limpiar>Limpiar</a>
        </form>
        @if ($errors->any())
            <p role="alert">Revise los filtros. La fecha final debe ser igual o posterior a la inicial.</p>
        @endif
        <p id="estado-listado" aria-live="polite"></p>
        <div id="resultados-productos" aria-label="Resultados de productos">
            @include('productos.tabla')
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado-productos.js') }}" defer></script>
@endpush
