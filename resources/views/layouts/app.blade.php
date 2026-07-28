<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Libro de Actas de Guardia')</title>
</head>
<body>

    @if (Auth::check())
        <nav>
            <a href="{{ route('eventos.index') }}">Libro de Actas</a>
            <a href="{{ route('usuarios.index') }}">Usuarios</a>

            <span>{{ Auth::user()->name }}</span>

            <a href="{{ url('/logout') }}">Salir</a>
        </nav>
    @endif

    <main>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')

    </main>

</body>
</html>