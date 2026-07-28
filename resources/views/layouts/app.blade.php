<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Libro de Actas de Guardia')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <style>
        body {
            background: #f5f7fb;
        }

        .app-shell {
            min-height: 100vh;
        }

        .app-main {
            padding: 1.5rem 0 2rem;
        }

        .app-brand {
            font-weight: 600;
            letter-spacing: .2px;
        }

        .app-user {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="page app-shell">
        <header class="navbar navbar-expand-md navbar-light bg-white border-bottom sticky-top">
            <div class="container-xl">
                <a class="navbar-brand app-brand" href="{{ Auth::check() ? route('eventos.index') : url('/login') }}">
                    Libro de Actas de Guardia
                </a>

                @if (Auth::check())
                    <div class="d-flex flex-column flex-md-row align-items-md-center ms-md-auto gap-2 gap-md-3 w-100 w-md-auto">
                        <nav class="nav nav-pills flex-column flex-md-row gap-1 gap-md-2">
                            <a class="nav-link" href="{{ route('eventos.index') }}">Eventos</a>
                            <a class="nav-link" href="{{ route('usuarios.index') }}">Usuarios</a>
                        </nav>

                        <span class="text-muted small app-user" title="{{ Auth::user()->name }}">
                            {{ Auth::user()->name }}
                        </span>

                        <a class="btn btn-outline-danger btn-sm" href="{{ url('/logout') }}">Cerrar sesión</a>
                    </div>
                @endif
            </div>
        </header>

        <main class="app-main">
            <div class="container-xl">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
</body>
</html>