@extends('productos.layout')

@section('titulo', $producto->exists ? 'Editar producto' : 'Nuevo producto')

@section('contenido')
    <form class="panel" method="POST" action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}">
        @csrf
        @if ($producto->exists)
            @method('PUT')
        @endif
        @foreach (['nombre' => ['Nombre', 255], 'codigo_interno' => ['Código interno', 64], 'codigo_barras' => ['Código de barras (opcional)', 64]] as $campo => [$etiqueta, $maximo])
            @php($valor = old($campo, $producto->{$campo}))
            <div class="campo">
                <label for="{{ $campo }}">{{ $etiqueta }}</label>
                <input id="{{ $campo }}" name="{{ $campo }}" value="{{ is_string($valor) ? $valor : '' }}"
                    maxlength="{{ $maximo }}" @required($campo !== 'codigo_barras')
                    @error($campo) aria-invalid="true" aria-describedby="{{ $campo }}-error" @enderror>
                @error($campo)
                    <p id="{{ $campo }}-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
        <div class="acciones">
            <button type="submit">Guardar producto</button>
            <a href="{{ $producto->exists ? route('productos.show', $producto) : route('productos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
