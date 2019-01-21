@extends('print.layout')
@section('title', 'Reporte de estudiantes y matrículas con cruces de horarios por escuela')

{{--Content--}}
@section('content')
    <div class="col-md-12">
        <div class="row">
            <div class="col-xs-12">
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
        </div>


        <h3 class="panel-title text-center text-bold text-3x">Reporte de {{$tipos}} con cruces de horarios por
            escuela: {{config('settings.semestre')}}
        </h3>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-condensed table-hover" id="tab">
                    <thead>
                    <tr>
                        <th class="text-center" width="%5">N°</th>
                        {{-- <th class="text-center">Facultad</th>--}}
                        <th class="text-center">Escuela</th>
                        <th class="text-center">{{$titu3}}</th>
                        <th class="text-center">{{$titu4}}</th>
                        <th class="text-center">{{$titu5}}</th>
                        <th class="text-center">% de cruces</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if($tipoc=='estudiantes')
                        @foreach($rcruces as $k=>$cruces)
                            <tr>
                                <td class="text-center">{{$k+1}}</td>
                                {{--<td>{{$svad->Facultad}}</td>--}}
                                <td class="text-left">{{$cruces->Descripcion}}</td>
                                <td class="text-center">{{$cruces->num_estudiante}}</td>
                                <td class="text-center">{{$cruces->num_cruces_estudiantes}}</td>
                                <td class="text-center">{{$cruces->num_estudiante-$cruces->num_cruces_estudiantes}}</td>
                                <td class="no-bord-rgt text-center">
                                    {{sprintf('%0.2f',$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100)}}
                                    %
                                    <div class="progress progress-sm">
                                        <div style="width:{{$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100}}%"
                                             class="progress-bar {{$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100<=25?'progress-bar-danger':
                                                ($cruces->num_cruces_estudiantes/$cruces->num_estudiante*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                            {{sprintf('%0.2f',$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100)}}
                                            %
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    @if($tipoc=='matriculas')
                        @foreach($rcruces as $k=>$cruces)
                            <tr>
                                <td class="text-center">{{$k+1}}</td>
                                {{--<td>{{$svad->Facultad}}</td>--}}
                                <td class="text-left">{{$cruces->Descripcion}}</td>
                                <td class="text-center">{{$cruces->num_matriculas}}</td>
                                <td class="text-center">{{$cruces->num_cruces_matriculas}}</td>
                                <td class="text-center">{{$cruces->num_matriculas-$cruces->num_cruces_matriculas}}</td>
                                <td class="no-bord-rgt text-center">
                                    {{sprintf('%0.2f',$cruces->num_cruces_matriculas/$cruces->num_matriculas*100)}}
                                    %
                                    <div class="progress progress-sm">
                                        <div style="width:{{$cruces->num_cruces_matriculas/$cruces->num_matriculas*100}}%"
                                             class="progress-bar {{$cruces->num_cruces_matriculas/$cruces->num_matriculas*100<=25?'progress-bar-danger':
                                                ($cruces->num_cruces_matriculas/$cruces->num_matriculas*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                            {{sprintf('%0.2f',$cruces->num_cruces_matriculas/$cruces->num_matriculas*100)}}
                                            %
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-bordered-primary">
                <div class="panel panel-success ">
                    <div class="pad-all">
                        <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Resumen
                            estadístico, Semestre: {{config('settings.semestre')}}</p>
                    </div>
                    <table class="table table-condensed table-hover "  id="tab2">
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
                            <td class="text-left">{{$titu3}}</td>
                            <td class="text-center">{{$total}}</td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td class="text-left">{{$titu4}}</td>
                            <td class="text-center">{{$total_cruces}}</td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td class="text-left">{{$titu5}}</td>
                            <td class="text-center">{{$total_sin_cruces}}</td>
                        </tr>
                        <tr>
                            <td class="text-center">4</td>
                            <td class="text-left">% de {{$tipos}} con cruces de horario</td>
                            <td class="text-center">
                                <i class="ti-stats-down icon-lg icon-fw"></i>
                                <span class="text-bold">
                                 {{sprintf('%0.2f',$total_cruces/$total*100)}}
                                    %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$total_cruces/$total*100}}%"
                                                     class="progress-bar {{$total_cruces/$total*100<=25?'progress-bar-warning':
                                                ($total_cruces/$total*100<=50?'progress-bar-warning':'progress-bar-danger') }}">
                                                    {{sprintf('%0.2f',$total_cruces/$total*100)}}%
                                                </div>
                                            </div>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">5</td>
                            <td class="text-left">% de {{$tipos}} con cruces de horario</td>
                            <td class="text-center">
                                <i class="ti-stats-down icon-lg icon-fw"></i>
                                <span class="text-bold">
                                 {{sprintf('%0.2f',$total_sin_cruces/$total*100)}}
                                    %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$total_sin_cruces/$total*100}}%"
                                                     class="progress-bar {{$total_sin_cruces/$total*100<=25?'progress-bar-warning':
                                                ($total_sin_cruces/$total*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$total_sin_cruces/$total*100)}}%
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
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection