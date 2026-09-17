@extends('layout.principal')

@section('title')
    <h1 class="page-header text-overflow">Intentos de validación</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <a href="{{ url()->previous() }}" class="btn btn-default btn-sm">Volver</a>
                    </div>
                    <h3 class="panel-title">
                        Validaciones fallidas — clase #{{ $clase->id }}
                    </h3>
                </div>
                <div class="panel-body">
                    <p class="text-muted" style="margin-bottom: 15px">
                        Inicio: {{ $clase->fecha_inicio ? \Carbon\Carbon::parse($clase->fecha_inicio)->format('d/m/Y h:i a') : '—' }}
                        &nbsp;|&nbsp;
                        Fin: {{ $clase->fecha_fin ? \Carbon\Carbon::parse($clase->fecha_fin)->format('d/m/Y h:i a') : '—' }}
                    </p>

                    @if ($validaciones->isEmpty())
                        <div class="alert alert-info">
                            No hay registros de validación para esta clase.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-condensed" style="font-size: 12px">
                                <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Alumno</th>
                                    <th>Password ingresado</th>
                                    <th>Password actual</th>
                                    <th>Usuario</th>
                                    <th>Fecha registro</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($validaciones as $index => $item)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $item->Alumno }}</td>
                                        <td><code>{{ $item->password_ingresado }}</code></td>
                                        <td><code>{{ $item->password_actual }}</code></td>
                                        <td>{{ $item->usuario }}</td>
                                        <td>
                                            {{ $item->fecha_registro
                                                ? \Carbon\Carbon::parse($item->fecha_registro)->format('d/m/Y h:i:s a')
                                                : '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
