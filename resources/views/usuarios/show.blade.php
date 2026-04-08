@extends('layouts.app')
@section('content')

<h1 class="mb-4">Detalles del Usuario</h1>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-user"></i> Información de {{ $usuario->nombre }}
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush mb-4">
            <li class="list-group-item"><strong>ID:</strong> {{ $usuario->id }}</li>
            <li class="list-group-item"><strong>Nombre:</strong> {{ $usuario->nombre }}</li>
            <li class="list-group-item"><strong>Email:</strong> {{ $usuario->email }}</li>
            <li class="list-group-item"><strong>Fecha de Registro:</strong> {{ $usuario->created_at->format('d/m/Y H:i') }}</li>
        </ul>
        
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a la lista
        </a>
        <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
    </div>
</div>
@endsection