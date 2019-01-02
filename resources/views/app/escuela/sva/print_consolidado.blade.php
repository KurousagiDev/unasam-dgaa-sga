@extends('print.layout')
@section('title', 'Reporte uso del sistema virtual de aprendizaje por materia-'.'UNASAM')

{{--Content--}}
@section('content')
    <div class="col-md-12">
        <div class="row">
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
            </div>
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_ogevl_md.png'}}"
                     style="float: right;"
                     width="280px" height="90px">
            </div>
        </div>
        <h3 class="panel-title text-center text-bold text-3x">Uso del Sistema Virtual de Aprendizaje por
            Escuela Profesional <br>UNASAM</h3>
    </div>
    <div class="row">
        <div class="col-md-12">
            <table class="table table-condensed table-hover" id="tab">
                <thead>
                <tr>
                    <th class="text-center" width="3%">N°</th>
                    <th class="text-center" width="20%">Escuela Profesional</th>
                    <th class="text-center" width="8%">Materias Programadas</th>
                    <th class="text-center" width="10%">Cuentan con actividades o recursos</th>
                    <th class="text-center" width="10%">No cuentan con actividades o recursos</th>
                    <th class="text-center" width="10%">% que cuenta con actividades o recursos</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sva as $k=>$svad)
                    <tr>
                        <td class="text-center">{{$k+1}}</td>
                        <td class="text-left">{{$svad->escuela}}</td>
                        <td class="text-center">{{$svad->num_cursos}}</td>
                        <td class="text-center">{{$svad->usan_sva}}</td>
                        <td class="text-center">{{$svad->no_usan_sva}}</td>
                        <td class="no-bord-rgt text-center">
                            {{sprintf('%0.2f',$svad->usan_sva/$svad->num_cursos*100)}}
                            %
                            <div class="progress progress-sm">
                                <div style="width:{{$svad->usan_sva/$svad->num_cursos*100}}%"
                                     class="progress-bar {{$svad->usan_sva/$svad->num_cursos*100<=25?'progress-bar-danger':
                                                ($svad->usan_sva/$svad->num_cursos*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                    {{sprintf('%0.2f',$svad->usan_sva/$svad->num_cursos*100)}}%
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="panel panel-bordered-primary">
            <div class="panel panel-success ">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Resumen
                        estadístico, Semestre: {{config('settings.semestre')}}</p>
                </div>
                <table class="table table-condensed table-hover " id="tab2">
                    <thead>
                    <tr>
                        <th class="text-center " width="10%">N°</th>
                        <th class="text-center " width="40%">Criterio</th>
                        <th class="text-center " width="50%">Resultado</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td class="text-left">Materias</td>
                        <td class="text-center">{{$tcursos}}</td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td class="text-left">Cuentan con actividades o recursos</td>
                        <td class="text-center">{{$tcursosusan}}</td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td class="text-left">No cuentan con actividades o recursos</td>
                        <td class="text-center">{{$tcursosnousan}}</td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td class="text-left">% que cuenta con actividades o recursos</td>
                        <td class="text-center">
                            <i class="ti-stats-down icon-lg icon-fw"></i>
                            <span class="text-bold">
                                 {{sprintf('%0.2f',$tcursosusan/$tcursos*100)}}
                                %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$tcursosusan/$tcursos*100}}%"
                                                     class="progress-bar {{$tcursosusan/$tcursos*100<=25?'progress-bar-danger':
                                                ($tcursosusan/$tcursos*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$tcursosusan/$tcursos*100)}}%
                                                </div>
                                            </div>
                                </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center">5</td>
                        <td class="text-left">% que no cuenta con ninguna actividad o recurso</td>
                        <td class="text-center">
                            <i class="ti-stats-down icon-lg icon-fw"></i>
                            <span class="text-bold">
                                            {{sprintf('%0.2f',$tcursosnousan/$tcursos*100)}}
                                %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$tcursosnousan/$tcursos*100}}%"
                                                     class="progress-bar {{$tcursosnousan/$tcursos*100<=25?'progress-bar-warning':
                                                ($tcursosnousan/$tcursos*100<=50?'progress-bar-warning':'progress-bar-danger') }}">
                                                    {{sprintf('%0.2f',$tcursosnousan/$tcursos*100)}}%
                                                </div>
                                            </div>
                                </span>
                        </td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection