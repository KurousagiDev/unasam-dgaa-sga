@extends('layout.principal')
@section('pagetitle', 'Validación de actas')
@section('title')
    <h1 class="page-header text-overflow">Validación final de acta
    </h1>
@endsection

@section('content')
    <div class="container-fluid" style="font-size: 9px;" id="app">
        <input type="hidden" id="notas" value="{{$notas}}">
        <input type="hidden" id="variables" value="{{$variables}}">

        <div class="col-md-10">
            <div v-for="(pagina, nota) in notas">
                <div class="panel panel-bordered-primary">
                    <div class="panel-overlay" v-if="cargando">
                        <div class="pad-all unselectable">
                        </div>
                    </div>
                    @if($curso_programado->acta && $curso_programado->acta->aprobado)
                        <div class="panel-overlay">
                            <div class="panel-overlay-content pad-all unselectable">
                            <span class="panel-overlay-icon text-dark">
                                <i class="fa fa-check fa-2x"></i>
                            </span>
                                <h4 class="panel-overlay-title">Acta validada</h4>

                                <p>Validación desactivada</p>
                            </div>
                        </div>
                    @endif

                    <div class="panel-body">
                        <img src="{{asset('/images/logo_frase_md.png')}}" width="175px" height="50px" alt="Unasam"
                             style="float: left; position: absolute">

                        <div class="table-responsive">
                            <div class="row">
                                <div class="col-xs-12">
                                    <h4 class="text-center">Universidad Nacional Santiago Antúnez de Mayolo <br></h4>
                                    <h5 class="text-center">Vicerrectorado Académico<br>
                                        Oficina General de Estudios</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-xs-3">
                                        <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
                                    </div>
                                    <div class="col-xs-3">
                                    </div>
                                    <div class="col-xs-3">
                                        <p class="text-center">
                                            <strong>Semestre: </strong>{{$curso_programado->Semestre}}</p>
                                    </div>
                                    <div class="col-xs-3">
                                        <p class="text-center"><strong>Página: </strong>@{{ pagina + 1 }}
                                            / @{{ notas.length }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-4">
                                    <table class="" style="width:100%">
                                        <tr>
                                            <td style='width:10%'><b>Sede: </b></td>
                                            <td>Huaraz
                                        </tr>
                                        <tr>
                                            <td><b>Escuela: </b></td>
                                            <td>{{$escuela->nombre}}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Curso: </b></td>
                                            <td>{{$curso->Nombre}}
                                                &nbsp;&nbsp;<b>Grupo: </b>{{$curso_programado->Seccion}}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Docente: </b></td>
                                            <td>{{utf8_encode($curso_programado->Nombredocente)}}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-xs-4 col-xs-offset-4">
                                    @if($curso_programado->acta)
                                        @if($curso_programado->acta->aprobado)
                                            <table class="pull-right">
                                                <tr>
                                                    <td><b>Fecha y hora de aprobación:</b></td>
                                                    <td class="text-right">  {{$curso_programado->acta->updated_at}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Código:</b></td>
                                                    <td class="text-right">  {{$curso_programado->acta->codigo}}</td>
                                                </tr>
                                            </table>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="row" style="page-break-after: always">
                                <notas :notas="nota" :pagina="pagina" :variables="variables"
                                       docente="{{utf8_encode($curso_programado->Nombredocente)}}"></notas>
                                @if($curso_programado->acta)
                                    @if(!$curso_programado->acta->aprobado)
                                        <div style="position: absolute; opacity: 0.35">
                                            <h2 class="text-danger">Preacta sin validar</h2>

                                            <h4>Las notas en esta preacta aun no han sido aprobadas por el docente y
                                                pueden
                                                estar
                                                sujetas a
                                                cambios. <br>El docente no autoriza la impresión oficial de esta preacta
                                                ni su
                                                uso
                                                para
                                                la
                                                impresión de las Actas finales.</h4>
                                        </div>
                                    @endif
                                @else
                                    <div style="position: absolute; opacity: 0.35">
                                        <h2 class="text-warning">Preacta sin validar</h2>

                                        <h4>Las notas en esta preacta aun no han sido aprobadas por el docente y pueden
                                            estar
                                            sujetas a
                                            cambios. <br>El docente no autoriza la impresión oficial de esta preacta ni
                                            su uso
                                            para
                                            la
                                            impresión de las Actas finales.</h4>
                                    </div>
                                @endif
                                <table class="table table-bordered" style="font-size: 9px">
                                    <tbody>
                                    <tr>
                                        <td class="bold" style="width:117px;text-align: center;vertical-align: middle"
                                            rowspan="4">
                                            INFORMACIÓN<br>ESTADÍSTICA
                                        </td>
                                        <td class="bold" style="width:126px;text-align: center;padding: 2px">
                                            DESCRIPCIÓN
                                        </td>
                                        <td class="bold" style="width:69px;text-align: center;padding: 2px">Cantidad
                                        </td>
                                        <td class="bold" style="width:22px;text-align: center;padding: 2px">%</td>
                                        <td class="bold" style="width:275px;text-align: center; font-size: 8px"
                                            rowspan="4">
                                            FÓRMULA<br><br><br>
                                            @foreach($variables as $key=>$variable)
                                                @if($key==0)
                                                    {{$variable->peso . '(' . $variable->variable . ')' }}
                                                @else
                                                    {{' + ' . $variable->peso . '(' . $variable->variable . ')' }}
                                                @endif
                                            @endforeach
                                            <br>
                                            __________________________________________
                                            <br>
                                            {{$variables->sum('peso')}}
                                        </td>
                                        <td class="bold" style="width:259px;text-align: center; vertical-align: bottom"
                                            rowspan="4">
                                            <br>
                                            <br>
                                            <br>
                                            ______________________________________
                                            <br>
                                            {{$trabajador?utf8_encode($trabajador->NombreCompleto):''}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 2px" class="text-center">Matriculados</td>
                                        <td style="text-align: center; padding: 2px">@{{ (notas.length - 1)*25 + notas[notas.length-1].length }}</td>
                                        <td style="text-align: center; padding: 2px"> 100%</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 2px" class="text-center">Aprobados <p
                                                    style="display: none">@{{ countAprobados() }}</p></td>
                                        <td style="text-align: center; padding: 2px">@{{ aprobados }}</td>
                                        <td style="text-align: center; padding: 2px">@{{  ((aprobados*100)/((notas.length - 1)*25 + notas[notas.length-1].length)).toFixed(2) }}
                                            %
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 2px" class="text-center">Desaprobados</td>
                                        <td style="text-align: center; padding: 2px">@{{( (notas.length - 1)*25 + notas[notas.length-1].length) - aprobados }}</td>
                                        <td style="text-align: center; padding: 2px">@{{ (100 - ((aprobados*100)/((notas.length - 1)*25 + notas[notas.length-1].length)).toFixed(2)).toFixed(2) }}
                                            %
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-overlay" v-if="cargando">
                    <div class="pad-all unselectable">
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h4>Validación final de preacta</h4>
                    </div>
                    <div class="row">
                        @if($curso_programado->acta && !$curso_programado->acta->aprobado || user()->administrador())
                            <button class="btn btn-mint btn-labeled fa fa-check" @click.prevent="validarPreActa()">
                                Validar preacta
                            </button>
                        @endif
                        @if(!$curso_programado->acta)
                            <button class="btn btn-mint btn-labeled fa fa-check" @click.prevent="validarPreActa()">
                                Validar preacta
                            </button>
                        @endif
                    </div>
                    <hr>
                    <div class="row">
                        <a href="/nota/{{$curso_programado->CursoProgramado}}"
                           class="btn btn-success btn-labeled fa fa-print">
                            Ver acta</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>

    </style>
@endsection
@section('js')

    <script>
        <?php include(public_path() . '/js/nota.js');?>

$.niftyNav('collapse');
    </script>
@endsection