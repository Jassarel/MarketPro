
@extends('adminlte::auth.auth-master', ['authType' => 'register'])

@section('auth_body')

    <div class="text-center mb-3">
        <h3><b>Market</b>Pro</h3>
        <p class="text-muted">Sistema de gestión comercial</p>
    </div>

    <p class="login-box-msg">Creá tu cuenta para continuar</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="input-group mb-3">
            <input type="text" name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Nombre completo" required autofocus>

            <div class="input-group-text">
                <span class="bi bi-person"></span>
            </div>

            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="Correo electrónico" required>

            <div class="input-group-text">
                <span class="bi bi-envelope"></span>
            </div>

            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Contraseña" required>

            <div class="input-group-text">
                <span class="bi bi-lock"></span>
            </div>

            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password_confirmation"
                class="form-control"
                placeholder="Confirmar contraseña" required>

            <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
            </div>
        </div>

        <div class="row">
            <div class="col-7">
                <a href="{{ route('login') }}" class="btn btn-link px-0">
                    Ya tengo una cuenta
                </a>
            </div>

            <div class="col-5">
                <button type="submit" class="btn btn-success w-100">
                    Registrarme
                </button>
            </div>
        </div>
    </form>

@endsection
