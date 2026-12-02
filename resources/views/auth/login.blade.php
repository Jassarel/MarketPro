
@extends('adminlte::auth.auth-master', ['authType' => 'login'])

@section('auth_body')

    <div class="text-center mb-3">
        <h3><b>Market</b>Pro</h3>
        <p class="text-muted">Sistema de gestión comercial</p>
    </div>

    <p class="login-box-msg">Iniciá sesión para continuar</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="input-group mb-3">
            <input type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Correo electrónico"
                required autofocus>

            <div class="input-group-text">
                <span class="bi bi-envelope"></span>
            </div>

            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Contraseña"
                required>

            <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
            </div>

            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-8">
                <div class="form-check">
                    <input type="checkbox" name="remember"
                        class="form-check-input" id="remember">

                    <label class="form-check-label" for="remember">
                        Recordarme
                    </label>
                </div>
            </div>

            <div class="col-4">
                <button type="submit" class="btn btn-primary w-100">
                    Ingresar
                </button>
            </div>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mb-0 mt-3">
            <a href="{{ route('register') }}">Crear una cuenta</a>
        </p>
    @endif

@endsection
