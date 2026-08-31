@extends('layout.principal')

@section('pagetitle', 'Validación de horarios - ' . $escuela->abreviatura)
@section('title')
    <h1 class="page-header text-overflow">Validación de horarios - {{$escuela->nombre}}</h1>
@endsection
@section('content')
    <div id="app" class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary" id="tabla_horarios" data-target="#tabla_horarios">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Horarios validados por semestre
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>N°</th>
                            <th>Semestre</th>
                            <th>Validado</th>
                            <th>Fecha de validación</th>
                            @if(user()->administrador())
                                <th>Validado por</th>
                            @endif
                            <th>Validar</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($horarios as $index=>$horario)
                            <tr>
                                <td> {{$index+1}} </td>
                                <td> {{$horario->semestre}} </td>
                                <td>
                                    @if($horario->validado)
                                        <span class="label label-success">Validado</span>
                                    @else
                                        <span class="label label-danger">No validado</span>
                                    @endif
                                </td>
                                <td> {{$horario->fecha_validacion?$horario->fecha_validacion:'--'}} </td>
                                @if(user()->administrador())
                                    <td> {{$horario->validador?$horario->validador->getName():'--'}}</td>
                                @endif
                                <td>
                                    @if(!$horario->validado)
                                        <a href="{{route('escuela.validacion_horario.edit', [$escuela, $horario])}}"
                                           class="btn btn-hover-primary btn-bordered-primary">
                                            <i class="ti-check-box"></i>&nbsp;
                                            Ir a validación
                                        </a>
                                    @else
                                        <form action="{{route('api.escuela.validacion_horario.destroy', [$escuela, $horario])}}"
                                              method="POST"
                                              onsubmit="return confirm('¿Quitar la validación de este horario? La carga lectiva volverá a ser modificable.');">
                                            {{csrf_field()}}
                                            {{method_field('DELETE')}}
                                            <button type="submit" class="btn btn-hover-danger btn-bordered-danger">
                                                <i class="ti-close"></i>&nbsp;
                                                Quitar validación
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
@endsection