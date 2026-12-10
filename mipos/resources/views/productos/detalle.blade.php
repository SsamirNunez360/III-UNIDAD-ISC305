@extends('productos.layout')

@section('titulo'){{ $producto->nombre }}@endsection

@section('contenido')
    <div class="panel">
        <dl>
            <dt>Código interno</dt>
            <dd>{{ $producto->codigo_interno }}</dd>
            <dt>Código de barras</dt>
            <dd>{{ $producto->codigo_barras ?? '—' }}</dd>
        </dl>
        <p><a class="boton" href="{{ route('productos.edit', $producto) }}">Editar producto</a></p>
        <details>
            <summary>Archivar producto</summary>
            <p>El producto pasará a la papelera y podrá restaurarse.</p>
            <form method="POST" action="{{ route('productos.destroy', $producto) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Confirmar archivo</button>
            </form>
        </details>
    </div>
@endsection
