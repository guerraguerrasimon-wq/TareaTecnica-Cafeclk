@extends('layouts.app')

@section('title', 'Dashboard | Café BLCK')

@section('content')
    <h1 class="h3 mb-1">Hola, {{ auth()->user()->name }}</h1>
    <p class="text-secondary mb-4">Bienvenido al panel de Café BLCK.</p>

    @if(auth()->user()->esAdministrador())
        <div class="alert alert-warning" role="alert">
            Tienes acceso de administrador.
        </div>
    @endif

    <div class="card bg-black border-secondary">
        <div class="card-body">
            <h2 class="h6 text-warning text-uppercase mb-3">Tu cuenta</h2>
            <p class="mb-1"><span class="text-secondary">Rol:</span> {{ auth()->user()->role?->nombre ?? 'Sin rol' }}</p>
            <p class="mb-0">
                <span class="text-secondary">Teléfono:</span>
                {{ auth()->user()->telefono ?: 'No registrado' }}
            </p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('acerca') }}" class="btn btn-warning">Acerca de Café BLCK</a>
    </div>
@endsection
