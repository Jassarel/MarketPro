@extends('adminlte::page')

@section('title', $modulo)

@section('content_header')
    <h3>{{ $modulo }}</h3>
@stop

@section('content')

    <div class="card">

        <div class="card-header">
            <h5 class="card-title">
                Módulo de {{ $modulo }}
            </h5>
        </div>

        <div class="card-body text-center py-5">

            <i class="bi bi-cone-striped fs-1 text-warning"></i>

            <h4 class="mt-3">Próximamente</h4>

            <p class="text-muted">
                Este módulo será desarrollado
                durante las siguientes sesiones.
            </p>

            <a href="{{ route('dashboard') }}"
               class="btn btn-primary">
                Regresar al Dashboard
            </a>

        </div>

    </div>

@stop