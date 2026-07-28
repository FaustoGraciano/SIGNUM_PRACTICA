@extends('layouts.app')

@section('title', 'Registrar evento')

@section('content')
    <h2>Registrar evento</h2>

    @if (count($errors) > 0)
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('eventos.store') }}">
        {{ csrf_field() }}

        <div>
            <label>Fecha</label>
            <input type="date" name="fecha_evento" value="{{ old('fecha_evento', date('Y-m-d')) }}">
        </div>

        <div>
            <label>Hora</label>
            <input type="time" name="hora_evento" value="{{ old('hora_evento', date('H:i')) }}">
        </div>

        <div>
            <label>Tipo de evento</label>
            <select name="tipo_evento">
                <option value="">-- Seleccionar --</option>
                @foreach ($tiposEvento as $valor => $etiqueta)
                    <option value="{{ $valor }}" {{ old('tipo_evento') == $valor ? 'selected' : '' }}>
                        {{ $etiqueta }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Turno</label>
            <select name="turno">
                <option value="">-- Sin especificar --</option>
                <option value="mañana" {{ old('turno') == 'mañana' ? 'selected' : '' }}>Mañana</option>
                <option value="tarde" {{ old('turno') == 'tarde' ? 'selected' : '' }}>Tarde</option>
                <option value="noche" {{ old('turno') == 'noche' ? 'selected' : '' }}>Noche</option>
            </select>
        </div>

        <div>
            <label>Descripción</label>
            <textarea name="descripcion" rows="4">{{ old('descripcion') }}</textarea>
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('eventos.index') }}">Cancelar</a>
    </form>
@endsection