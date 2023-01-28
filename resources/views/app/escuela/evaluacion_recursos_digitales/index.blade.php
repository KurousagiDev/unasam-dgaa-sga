@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Evaluación de recursos digitales</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$semestre}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">CRITERIOS DE CALIDAD PARA EVALUAR LOS RECURSOS DIGITALES</h3>
            </div>
            <div class="panel-body">
                @include('app.escuela._selector_escuelas', compact('semestres','escuelas') + ['modulo' => 'evaluacion_recursos_digitales'])
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Cursos programados</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            Solo se muestran los cursos declarados como <b>NO PRESENCIALES</b> en el siguiente módulo:
                            <a class="text-light" href="{{route('escuela.no_presenciales.index', [$escuela->id])}}">
                                <b>
                                    <ins>Módulo de declaración de cursos no presenciales</ins>
                                </b></a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th>N</th>
                                <th>Código</th>
                                <th>Cur.</th>
                                <th>Curso</th>
                                <th>Sec.</th>
                                <th>Ciclo</th>
                                <th>Créd.</th>
                                <th>Tipo</th>
                                <th>Docente</th>
                                <th>Estado</th>
                                <th>Puntaje</th>
                                <!--th>Departamento</th-->
                                @if(!user()->esConsultas())
                                    <th>Evaluar</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($cargas as $carga)
                                <tr>
                                    <td>{{$carga->n}}</td>
                                    <td>{{$carga->curso->codigo}}</td>
                                    <td>{{$carga->curso->curricula}}</td>
                                    <td>{{$carga->curso->nombre}}</td>
                                    <td>{{$carga->seccion}}</td>
                                    <td>{{$carga->curso->ciclo->romano}}</td>
                                    <td>{{$carga->curso->numero_creditos}}</td>
                                    <td>{{$carga->curso->tipo}}</td>
                                    <td>{{$carga->docente->nombre_completo}}</td>
                                    <td>
                                        <div class="label label-{{$carga->color}}">
                                            {{$carga->evaluacion}}
                                        </div>
                                    </td>
                                    <td>
                                        {{$carga->total}}
                                    </td>
                                <!--td>{{$carga->departamento->nombre}}</td-->
                                    @unless(user()->esConsultas())
                                        <td>
                                            <a href="/escuela/{{$carga->escuela->id}}/evaluacion_recursos_digitales/{{$carga->id}}/edit"
                                               class="add-tooltip btn btn-mint btn-labeled btn-xs btn-hover-mint"
                                               target="_blank" data-toggle="tooltip" data-original-title="Evaluar">
                                                <i class="btn-label pli-check-2"></i> Evaluar
                                            </a>
                                        </td>
                                    @endunless

                                </tr>
                            @endforeach
                            </tbody>
                        </table>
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
            },
            ready: function () {

            },
            methods: {
                iniciarTabla() {
                    $("#tabla_silabos").DataTable();
                }
            }
        });
    </script>
@endsection