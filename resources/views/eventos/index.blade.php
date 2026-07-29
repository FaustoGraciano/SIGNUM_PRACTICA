@extends('layouts.app')

@section('title', 'Libro de Actas')

@section('content')
    <div id="eventos-page" class="eventos-page d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div class="eventos-page__header">
            <h1 class="h2 mb-1">Libro de Actas</h1>
            <p class="text-muted mb-0">Historial cronológico de los eventos registrados en la guardia.</p>
        </div>

        <a href="{{ route('eventos.create') }}" class="btn btn-primary eventos-page__new-event-button">
            Nuevo evento
        </a>
    </div>

    <div id="eventos-table-card" class="card eventos-page__card">
        <div class="table-responsive">
            <table id="eventos-table" class="table table-vcenter card-table eventos-table">
                <thead>
                    <tr class="eventos-table__header-row">
                        <th id="eventos-column-fecha" class="eventos-table__header eventos-table__header--fecha">Fecha</th>
                        <th id="eventos-column-hora" class="eventos-table__header eventos-table__header--hora">Hora</th>
                        <th id="eventos-column-tipo" class="eventos-table__header eventos-table__header--tipo">Tipo</th>
                        <th id="eventos-column-turno" class="eventos-table__header eventos-table__header--turno">Turno</th>
                        <th id="eventos-column-usuario" class="eventos-table__header eventos-table__header--usuario">Usuario</th>
                        <th id="eventos-column-descripcion" class="eventos-table__header eventos-table__header--descripcion">Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($eventos as $evento)
                        <tr class="eventos-table__row">
                            <td class="text-nowrap">{{ $evento->fecha_evento }}</td>
                            <td class="text-nowrap">{{ $evento->hora_evento }}</td>
                            <td>
                                @if ($evento->tipo_evento == 'ingreso')
                                    <span class="badge bg-green-lt">{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</span>
                                @elseif ($evento->tipo_evento == 'egreso')
                                    <span class="badge bg-red-lt">{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</span>
                                @elseif ($evento->tipo_evento == 'novedad')
                                    <span class="badge bg-blue-lt">{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</span>
                                @elseif ($evento->tipo_evento == 'incidente')
                                    <span class="badge bg-orange-lt">{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</span>
                                @elseif ($evento->tipo_evento == 'ronda')
                                    <span class="badge bg-indigo-lt">{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</span>
                                @else
                                    <span class="badge bg-secondary-lt">{{ App\Evento::$tiposEvento[$evento->tipo_evento] }}</span>
                                @endif
                            </td>
                            <td>
                                @if (trim($evento->turno) != '')
                                    <span class="text-capitalize">{{ $evento->turno }}</span>
                                @else
                                    <span class="text-muted">Sin turno</span>
                                @endif
                            </td>
                            <td class="fw-medium eventos-table__user-name">{{ $evento->user->name }}</td>
                            <td class="eventos-table__description-cell" style="max-width: 420px; white-space: normal; word-break: break-word;">
                                <span class="text-body">{{ $evento->descripcion }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr class="eventos-table__empty-row">
                            <td colspan="6" class="text-center text-muted py-5">Todavía no hay eventos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer d-flex justify-content-center eventos-page__pagination">
            {{ $eventos->links() }}
        </div>
    </div>

    <script src="{{ url('/js/eventos.js') }}"></script>
@endsection