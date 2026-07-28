@extends('layouts.app')

@section('title', 'Ingresar')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
            <div class="text-center mb-4">
                <h1 class="h2 mb-2">Iniciar sesión</h1>
                <p class="text-muted mb-0">Accedé con tu email y contraseña para ingresar al libro de actas.</p>
            </div>

            <div class="card card-md">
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

                    <form method="POST" action="{{ url('/login') }}" autocomplete="off">
                        {{ csrf_field() }}

                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input
                                class="form-control"
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Contraseña</label>
                            <input
                                class="form-control"
                                type="password"
                                id="password"
                                name="password"
                                required
                            >
                        </div>

                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection