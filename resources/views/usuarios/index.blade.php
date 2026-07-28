@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Usuarios</h1>
            <p class="text-muted mb-0">Listado de usuarios registrados en el sistema.</p>
        </div>

        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
            Nuevo usuario
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th class="w-1">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td class="fw-medium">{{ $usuario->name }}</td>
                            <td class="text-muted">{{ $usuario->email }}</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-outline-primary btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Dar de baja este usuario?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer d-flex justify-content-center">
            {{ $usuarios->links() }}
        </div>
    </div>
@endsection