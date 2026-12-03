<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Café BLCK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black text-light d-flex align-items-center min-vh-100">
    <div class="container" style="max-width: 430px;">
        <div class="card bg-dark text-light border-secondary shadow">
            <div class="card-body p-4 p-md-5">
                <h1 class="h4 text-center mb-1">Café BLCK</h1>
                <p class="text-center text-secondary mb-4">Inicia sesión para continuar</p>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="{{ old('email') }}" required autofocus autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password"
                               required autocomplete="current-password">
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Mantener sesión</label>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
