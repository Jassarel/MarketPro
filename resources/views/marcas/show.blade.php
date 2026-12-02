
@extends('adminlte::page')

@section('title', 'Detalle de Marca')

@section('content_header')
    <h1>Detalle de Marca</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de la Marca</h3>
        </div>

        <div class="card-body">

            <div class="form-group">
                <label>ID:</label>
                <p>{{ $marca->id }}</p>
            </div>

            <div class="form-group">
                <label>Nombre:</label>
                <p>{{ $marca->nombre }}</p>
            </div>

            <div class="form-group">
                <label>Descripción:</label>
                <p>{{ $marca->descripcion ?? 'Sin descripción' }}</p>
            </div>

            <div class="form-group">
                <label>Estado:</label>

                @if ($marca->estado)
                    <span class="badge badge-success">Activo</span>
                @else
                    <span class="badge badge-danger">Inactivo</span>
                @endif
            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('marcas.edit', $marca->id) }}"
               class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('marcas.index') }}"
               class="btn btn-secondary">
                Volver
            </a>
        </div>
    </div>

@stop
