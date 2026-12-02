@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Panel principal</h1>
@stop

@section('content')

    <div class="mb-3">
        <h4>¡Bienvenido, {{ auth()->user()->name }}!</h4>
        <p class="text-muted">Resumen general del sistema MarketPro.</p>
    </div>

    <div class="row">
        <div class="col-md-3">
            <x-adminlte-info-box title="Productos" :text="0"
                icon="bi bi-box-seam" theme="primary" />
        </div>

        <div class="col-md-3">
            <x-adminlte-info-box title="Categorías" :text="0"
                icon="bi bi-tags" theme="danger" />
        </div>

        <div class="col-md-3">
            <x-adminlte-info-box title="Usuarios" :text="$totalUsuarios"
                icon="bi bi-people" theme="success" />
        </div>

        <div class="col-md-3">
            <x-adminlte-info-box title="Ventas" :text="0"
                icon="bi bi-cart-check" theme="warning" />
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <x-adminlte-card title="Resumen mensual">
                <h5>Ingresos: C$0.00</h5>
                <h5>Costos: C$0.00</h5>
                <h5>Ganancias: C$0.00</h5>
                <h5>Ventas: 0</h5>
            </x-adminlte-card>
        </div>

        <div class="col-md-6">
            <x-adminlte-card title="Información del sistema">
                <p><strong>Sistema:</strong> MarketPro</p>
                <p><strong>Versión:</strong> 1.0</p>
                <p><strong>Estado:</strong> En desarrollo</p>
            </x-adminlte-card>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <x-adminlte-direct-chat
                title="Direct Chat - Comunicación interna"
                :items="$mensajes">

                <div class="text-center text-muted small p-2">
                    Chat de demostración.
                    La comunicación persistente se implementará posteriormente.
                </div>
            </x-adminlte-direct-chat>
        </div>

        <div class="col-md-6">
            <x-adminlte-card title="Últimos usuarios registrados">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ultimosUsuarios as $usuario)
                                <tr>
                                    <td>{{ $usuario->name }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-adminlte-card>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <x-adminlte-card title="Productos recientes">
                <p class="text-muted text-center">
                    No hay productos registrados.
                </p>
            </x-adminlte-card>
        </div>
    </div>

@stop