@extends('layouts.app')

@section('title', 'Libro de Actas')

@section('content')
    <h2>Libro de Actas</h2>

    <a href="{{ route('eventos.create') }}">Registrar nuevo evento</a>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Tipo</th>
                <th>Turno</th>
                <th>Descripción</th>
                <th>Registrado por</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($eventos as $evento)
                <tr>
                    <td>{{ $evento->fecha_evento }}</td>
                    <td>{{ $evento->hora_evento }}</td>
                    <td>{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</td>
                    <td>{{ ucfirst($evento->turno) }}</td>
                    <td>{{ $evento->descripcion }}</td>
                    <td>{{ $evento->user->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Todavía no hay eventos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $eventos->links() }}
@endsection