<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · MiPOS</title>
    <style>
        :root { font: 1rem/1.5 system-ui, sans-serif; color: #172931; background: #f4f7f7; }
        body { margin: 0; }
        main { max-width: 64rem; margin: 0 auto; padding: 1.5rem; }
        h1 { margin: .6rem 0 1rem; }
        a { color: #075e5c; }
        .panel { padding: 1rem; background: white; border: 1px solid #d5e1e1; border-radius: .65rem; }
        .acciones, .filtros { display: flex; flex-wrap: wrap; gap: .75rem; align-items: end; }
        .filtros { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; }
        input, select, button { font: inherit; padding: .4rem .55rem; border-radius: .35rem; border: 1px solid #829b9d; }
        button, .boton { background: #075e5c; color: white; cursor: pointer; }
        .boton { display: inline-block; border-radius: .35rem; padding: .45rem .7rem; text-decoration: none; }
        [role="alert"] { color: #902020; }
        .tabla { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; border-bottom: 1px solid #e2eaea; padding: .6rem; }
        .campo { margin-bottom: .85rem; }
        .campo input { box-sizing: border-box; max-width: 100%; width: 28rem; }
        :focus-visible { outline: 2px solid #0a7270; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <nav aria-label="Ubicación">
            <a href="{{ route('dashboard') }}">Panel</a>
            @unless (request()->routeIs('productos.index'))
                / <a href="{{ route('productos.index') }}">Productos</a>
            @endunless
        </nav>
        <h1>@yield('titulo')</h1>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif
        @yield('contenido')
    </main>
    @stack('scripts')
</body>
</html>
