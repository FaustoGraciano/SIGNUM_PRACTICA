@extends('layouts.app')

@section('content')
    <h2>Editar usuario</h2>

    @if (count($errors) > 0)
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}">
        {{ csrf_field() }}
        {{ method_field('PUT') }}

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $usuario->name) }}">
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $usuario->email) }}">
        </div>

        <div>
            <label>Password (dejar en blanco para no modificar)</label>
            <input type="password" name="password">
        </div>

        <div>
            <label>Confirmar password</label>
            <input type="password" name="password_confirmation">
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>
@endsection