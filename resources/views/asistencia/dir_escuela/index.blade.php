@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <input type="hidden" id="ruta_datos"
               value="">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="panel" data-target="#panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Aprobar la reprogramación de clases</h3>
                </div>

                <div class="panel-body">
                    <div class="row table-responsive" >
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered" style="font-size: 11px">

                                <thead>
                                <tr class="bg-gray-dark">
                                    <th>N°</th>
                                    <th>ESCUELA</th>
                                    <th>DOCENTE</th>
                                    <th>CURSO</th>
                                    <th>SECCIÓN</th>
                                    <th>SEMANA A REPROGRAMAR</th>
                                    <th>FECHA DE RECUPERACIÓN</th>
                                    <th>AMBIENTE REQUERIDO</th>
                                    <th>ESTADO</th>
                                    <th>CONDICIÓN</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $contador=1 ?>
                                @foreach($escuelas as $escuela)
                                @foreach($escuela->reprogramaciones as  $esc)
                                    <tr>
                                        <th class="text-center">{{$contador++}}</th>
                                        <th>{{utf8_encode($esc->escuela->nombre)}}</th>
                                        <th>{{utf8_encode($esc->clase->sesion->curso_programado->trabajador->NombreCompleto)}}</th>
                                        <th>{{utf8_encode($esc->clase->sesion->curso_programado->datoscurso->Nombre)}}</th>
                                        <th class="text-center">{{$esc->clase->sesion->curso_programado->Seccion}}</th>
                                        <th class="text-center">{{$esc->clase->numero_semana}}</th>
                                        <th class="text-center">{{$esc->fecha_inicio}}</th>
                                        <th class="text-center">{{$esc->ambiente}}</th>
                                        <th>{{$esc->estado}}</th>
                                        <td class="text-center" v-if="!a.cargando">
                                            <form action="{{route('reprogramacion.update',$esc->id)}}" method="POST">
                                                {{csrf_field()}}
                                                {{method_field('PATCH')}}
                                                @if($esc->estado=='PENDIENTE')

                                                    <button class="btn btn-success btn-icon btn-xs" type="submit" name="estado" value="REPROGRAMADO">
                                                        <i class="fa fa-check-square add-tooltip unselectable"
                                                           data-html="true"
                                                           data-title="REPROGRAMAR"
                                                           data-original-title="" title=""></i></button>

                                                    <button class="btn btn-danger btn-icon btn-xs" type="submit" name="estado" value="DENEGADO">
                                                        <i class="fa fa-window-close add-tooltip unselectable"
                                                           data-html="true"
                                                           data-title="DENEGAR"
                                                           data-original-title="" title=""></i></button>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                    @if($escuela->reprogramaciones->count()==0)
                        <div class="col-md-12">
                            <div class="alert alert-primary media fade in">
                                <button class="close"><i class="pci-cross pci-circle"></i></button>
                                <strong>No se reprogramaron clases</strong>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }

        .cssload-loader {
            width: 150px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            position: absolute;
            left: 65%;
            transform: translate(-50%, -50%);
            -o-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            -webkit-transform: translate(-50%, -50%);
            -moz-transform: translate(-50%, -50%);
            font-family: helvetica, arial, sans-serif;
            text-transform: uppercase;
            font-weight: 900;
            font-size: 11px;
            color: rgba(0, 0, 0, 0.75);
            letter-spacing: 0.2em;
        }

        .cssload-loader::before, .cssload-loader::after {
            content: "";
            display: block;
            width: 9px;
            height: 9px;
            background: rgb(8, 165, 204);
            position: absolute;
            animation: cssload-load 0.81s infinite alternate ease-in-out;
            -o-animation: cssload-load 0.81s infinite alternate ease-in-out;
            -ms-animation: cssload-load 0.81s infinite alternate ease-in-out;
            -webkit-animation: cssload-load 0.81s infinite alternate ease-in-out;
            -moz-animation: cssload-load 0.81s infinite alternate ease-in-out;
        }

        .cssload-loader::before {
            top: 0;
        }

        .cssload-loader::after {
            bottom: 0;
        }

        @keyframes cssload-load {
            0% {
                left: 0;
                height: 18px;
                width: 9px;
            }
            50% {
                height: 5px;
                width: 24px;
            }
            100% {
                left: 141px;
                height: 18px;
                width: 9px;
            }
        }

        @-o-keyframes cssload-load {
            0% {
                left: 0;
                height: 18px;
                width: 9px;
            }
            50% {
                height: 5px;
                width: 24px;
            }
            100% {
                left: 141px;
                height: 18px;
                width: 9px;
            }
        }

        @-ms-keyframes cssload-load {

        0
        %
        {
            left: 0
        ;
            height: 18px
        ;
            width: 9px
        ;
        }
        50
        %
        {
            height: 5px
        ;
            width: 24px
        ;
        }
        100
        %
        {
            left: 141px
        ;
            height: 18px
        ;
            width: 9px
        ;
        }
        }

        @-webkit-keyframes cssload-load {
            0% {
                left: 0;
                height: 18px;
                width: 9px;
            }
            50% {
                height: 5px;
                width: 24px;
            }
            100% {
                left: 141px;
                height: 18px;
                width: 9px;
            }
        }

        @-moz-keyframes cssload-load {
            0% {
                left: 0;
                height: 18px;
                width: 9px;
            }
            50% {
                height: 5px;
                width: 24px;
            }
            100% {
                left: 141px;
                height: 18px;
                width: 9px;
            }
        }
    </style>
@endsection