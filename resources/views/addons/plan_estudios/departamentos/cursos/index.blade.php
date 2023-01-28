@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Cursos por departamento académico</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="#">{{$departamento->nombre}}</a>
    </li>
    <li class="active">Cursos</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    @if(guard()==='admin')
                        <div class="row">
                            <div class="col-md-4">
                                <h5 class="text-thin">Departamento académico</h5>
                                <select name="departamento" id="departamento" v-model="departamento_id"
                                        class="form-control">
                                    @foreach($departamentos as $d)
                                        <option value="{{$d->id}}">{{$d->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <h5 class="text-thin">&nbsp;</h5>
                                <a :href="'/plan_estudios/departamento/'+departamento_id+'/cursos?grupo='+grupo"
                                   class="btn btn-primary">Seleccionar</a>
                            </div>
                        </div>
                        <hr>
                    @endif
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-thin">Cursos</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered table-condensed table-small text-middle">
                                <thead>
                                <tr>
                                    <th class="text-bold text-center text-uppercase" colspan="7">Datos del curso</th>
                                    <th class="text-bold text-center text-uppercase" colspan="4">Sumilla</th>
                                    @if(guard()==='admin')
                                        <th class="text-bold text-center text-uppercase" colspan="2">Observaciones</th>
                                    @else
                                        <th class="text-bold text-center text-uppercase" colspan="1" rowspan="2">
                                            Observaciones
                                        </th>
                                    @endif
                                </tr>
                                <tr>
                                    <th>Escuela</th>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th class="text-center">Tipo</th>
                                    <th class="text-center">Ciclo</th>
                                    <th class="text-center">Créd.</th>
                                    <th class="text-center">Horas <br> T - P</th>
                                    <th class="text-center">Resumen</th>
                                    <th class="text-center">Unidad de <br>competencia</th>
                                    <th class="text-center">Capacidades</th>
                                    <th class="text-center">Problemas</th>
                                    @if(guard()==='admin')
                                        <th class="text-center">Observaciones</th>
                                        <th class="text-center">Acción</th>
                                    @endif
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos as $curso)
                                    <tr>
                                        <td>{{$curso->escuela->abreviacion}}</td>
                                        <td>{{$curso->codigo}} - {{$curso->curricula}}</td>
                                        <td>{{$curso->nombre}}</td>
                                        <td class="text-center">{{$curso->tipo}}</td>
                                        <td class="text-center">{{$curso->ciclo}}</td>
                                        <td class="text-center">{{$curso->numero_creditos}}</td>
                                        <td class="text-center">
                                            <div class="badge badge-primary">{{$curso->horas_teoria}}
                                                - {{$curso->horas_practica}}</div>
                                        </td>
                                        <td class="text-center">
                                            @if($curso->resumen)
                                                <div class="label label-success">Sí</div>
                                            @else
                                                <div class="label label-danger">No</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($curso->unidad_competencia)
                                                <div class="label label-success">Sí</div>
                                            @else
                                                <div class="label label-danger">No</div>
                                            @endif
                                        </td>
                                        <td class="text-center">{{$curso->capacidades}}</td>
                                        <td class="text-center">{{$curso->problemas}}</td>
                                        @if(guard()==='admin')
                                            <td class="text-center">{{$curso->observaciones}}</td>
                                            <td class="text-center">
                                                <a href="/plan_estudios/departamento/{{$departamento->id}}/cursos/{{$curso->id}}"
                                                   class="btn btn-xs btn-flat-mint btn-hover-mint btn-labeled">
                                                    <i class="btn-label pli-arrow-forward-2"></i>Ver
                                                </a>
                                            </td>
                                        @else
                                            <td class="text-center">
                                                <a href="/plan_estudios/departamento/{{$departamento->id}}/cursos/{{$curso->id}}/edit"
                                                   class="btn btn-xs btn-flat-mint btn-hover-mint btn-labeled">
                                                    <i class="btn-label pli-pen-2"></i> Registrar
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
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
            el: "#main_app",
            data: {
                departamento_id: '{{$departamento->id}}',
                grupo: '{{$grupo}}'
            },
            created: function () {

            },
            mounted: function () {
                //   $("#panel").niftyOverlay('hide');
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }
    </style>
@endsection