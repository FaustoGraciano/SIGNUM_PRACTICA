@extends('layouts.app')

@section('title', 'Registrar evento')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <h1 class="h2 mb-1">Nuevo evento</h1>
                    <p class="text-muted mb-0">Registrá una nueva novedad en el libro de actas.</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    @if (count($errors) > 0)
                        <div class="alert alert-danger mb-3" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('eventos.store') }}">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="fecha_evento">Fecha</label>
                                <input type="date" class="form-control" id="fecha_evento" name="fecha_evento" value="{{ old('fecha_evento', date('Y-m-d')) }}">
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="hora_evento">Hora</label>
                                <input type="time" class="form-control" id="hora_evento" name="hora_evento" value="{{ old('hora_evento', date('H:i')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="tipo_evento">Tipo de evento</label>
                                <select class="form-select" id="tipo_evento" name="tipo_evento">
                                    <option value="">-- Seleccionar --</option>
                                    @foreach ($tiposEvento as $valor => $etiqueta)
                                        <option value="{{ $valor }}" {{ old('tipo_evento') == $valor ? 'selected' : '' }}>
                                            {{ $etiqueta }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label" for="turno">Turno</label>
                                <select class="form-select" id="turno" name="turno">
                                    <option value="">-- Sin especificar --</option>
                                    <option value="mañana" {{ old('turno') == 'mañana' ? 'selected' : '' }}>Mañana</option>
                                    <option value="tarde" {{ old('turno') == 'tarde' ? 'selected' : '' }}>Tarde</option>
                                    <option value="noche" {{ old('turno') == 'noche' ? 'selected' : '' }}>Noche</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="descripcion">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="6">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                            <a href="{{ route('eventos.index') }}" class="btn btn-outline-secondary">Cancelar / Volver</a>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection