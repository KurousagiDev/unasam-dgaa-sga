@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Matrícula por reincoporación</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$semestre}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Alumnos reincorporados</h3>
                </div>
                <div class="panel-body">
                    @include('app.escuela._selector_escuelas', compact('semestres','escuelas') + ['modulo' => 'reincorporacion'])
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <p style="font-size: 18px">
                                    <strong>Atención</strong><br>Para los alumnos reincorporados, la validación de
                                    capacidad de secciones y grupos se
                                    encuentra deshabilitada.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            @if(count($reincorporaciones) > 0)
                                <table class="table ">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Alumno</th>
                                        <th>Estado</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($reincorporaciones as $reincorporacion)
                                        <tr>
                                            <td>{{$reincorporacion->alumno_id}}</td>
                                            <td>{{$reincorporacion->alumno->nombre_completo}}</td>
                                            <td>
                                                @if($reincorporacion->puede_matricularse)
                                                    <div class="label label-success">Puede matricularse</div>
                                                @else
                                                    <div class="label label-danger">No puede matricularse</div>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{route('alumno.matricula.create', [$reincorporacion->alumno_id, $semestre])}}"
                                                   class="btn btn-xs btn-mint btn-labeled" target="_blank">
                                                    <i class="btn-label pli-pen-3"></i> Ir a matrícula
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-danger">
                                    <p>
                                        No se han encontrado reincorporaciones pendientes de matrícula en esta escuela.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{$escuela->id}}',
                semestre_id: '{{$semestre}}'
            }
        });
    </script>
@endsection