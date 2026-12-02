
@extends('adminlte::page')

@section('title', 'Detalle de Categoría')

@section('content_header')
    <h1>Detalle de Categoría</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de la Categoría</h3>
        </div>

        <div class="card-body">

            <div class="form-group">
                <label>ID:</label>
                <p>{{ $categoria->id }}</p>
            </div>

            <div class="form-group">
                <label>Nombre:</label>
                <p>{{ $categoria->nombre }}</p>
            </div>

            <div class="form-group">
                <label>Descripción:</label>
                <p>{{ $categoria->descripcion ?? 'Sin descripción' }}</p>
            </div>

            <div class="form-group">
                <label>Estado:</label>

                @if ($categoria->estado)
                    <span class="badge badge-success">Activo</span>
                @else
                    <span class="badge badge-danger">Inactivo</span>
                @endif
            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('categorias.edit', $categoria->id) }}"
               class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('categorias.index') }}"
               class="btn btn-secondary">
                Volver
            </a>
        </div>
    </div>

@stop
