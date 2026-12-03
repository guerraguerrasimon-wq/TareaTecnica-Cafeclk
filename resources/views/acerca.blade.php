@extends('layouts.app')

@section('title', 'Acerca | Café BLCK')

@section('content')
    <h1 class="h3 mb-4">Acerca de Café BLCK</h1>

    <div class="card bg-black border-secondary">
        <div class="card-body">
            <p class="mb-0">
                Café BLCK es el sistema interno de gestión de la cafetería. Desde este panel se
                administran los usuarios y sus roles, y se controla el acceso a las distintas áreas
                según el perfil autenticado.
            </p>
        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-outline-light mt-4">Volver al dashboard</a>
@endsection
