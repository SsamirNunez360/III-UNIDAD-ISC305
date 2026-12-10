<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel · MiPOS</title>
</head>
<body>
    <main>
        <h1>Panel MiPOS</h1>
        <p>Sesión iniciada como {{ auth()->user()->name }}.</p>
        <p><a href="{{ route('productos.index') }}">Productos</a></p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </main>
</body>
</html>
