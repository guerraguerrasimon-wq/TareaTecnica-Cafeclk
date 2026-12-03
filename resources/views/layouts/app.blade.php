<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Café BLCK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">Café BLCK</a>
            <div class="d-flex align-items-center gap-3">
                <a class="nav-link text-light" href="{{ route('dashboard') }}">Dashboard</a>
                <span class="text-secondary small">{{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm">Salir</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        @yield('content')
    </main>
</body>
</html>
