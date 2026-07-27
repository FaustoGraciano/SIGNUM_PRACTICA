@extends('layouts.app')

@section('content')
    <h2>Nuevo usuario</h2>

    @if (count($errors) > 0)
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('usuarios.store') }}">
        {{ csrf_field() }}

        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password">
        </div>

        <div>
            <label>Confirmar password</label>
            <input type="password" name="password_confirmation">
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>
@endsection