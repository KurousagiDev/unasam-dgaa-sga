@extends('print.layout')
@section('title', 'Reporte uso del sistema virtual de aprendizaje -'.'UNASAM')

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
                     width="280px" height="90px" >
            </div>
        </div>
        <h3 class="panel-title text-center text-bold text-3x">Uso del Sistema Virtual de Aprendizaje por
            Departamento Académico <br> UNASAM</h3>
    </div>
    <div class="row">
        <div class="col-md-12">
            <table class="table table-condensed table-hover" id="tab">
                <thead>
                <tr>
                    <th class="text-center" width="%5">N°</th>
                    {{-- <th class="text-center">Facultad</th>--}}
                    <th class="text-center">Departamento</th>
                    <th class="text-center">Número de docentes</th>
                    <th class="text-center">Usan el SVA</th>
                    <th class="text-center">No usan el SVA</th>
                    <th class="text-center" width="20%">% que usan</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sva as $k=>$svad)
                    <tr>
                        <td class="text-center">{{$k+1}}</td>
                        {{--<td>{{$svad->Facultad}}</td>--}}
                        <td>{{$svad->Departamento}}</td>
                        <td class="text-center">{{$svad->num_docentes}}</td>
                        <td class="text-center">{{$svad->usan_sva}}</td>
                        <td class="text-center">{{$svad->no_usan_sva}}</td>
                        <td class="no-bord-rgt text-center">
                            {{sprintf('%0.2f',$svad->usan_sva/$svad->num_docentes*100)}}
                            %
                            <div class="progress progress-sm">
                                <div style="width:{{$svad->usan_sva/$svad->num_docentes*100}}%"
                                     class="progress-bar {{$svad->usan_sva/$svad->num_docentes*100<=25?'progress-bar-danger':
                                                ($svad->usan_sva/$svad->num_docentes*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                    {{sprintf('%0.2f',$svad->usan_sva/$svad->num_docentes*100)}}%
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach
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
                        <td class="text-left">Docentes</td>
                        <td class="text-center">{{$tdocentes}}</td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td class="text-left">Usan el Sistema Virtual de Aprendizaje</td>
                        <td class="text-center">{{$tdocentesusan}}</td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td class="text-left">No usan el Sistema Virtual de Aprendizaje</td>
                        <td class="text-center">{{$tdocentesnousan}}</td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td class="text-left">% que usa el Sistema Virtual de Aprendizaje</td>
                        <td class="text-center">
                            <i class="ti-stats-down icon-lg icon-fw"></i>
                            <span class="text-bold">
                                 {{sprintf('%0.2f',$tdocentesusan/$tdocentes*100)}}
                                %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$tdocentesusan/$tdocentes*100}}%"
                                                     class="progress-bar {{$tdocentesusan/$tdocentes*100<=25?'progress-bar-danger':
                                                ($tdocentesusan/$tdocentes*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$tdocentesusan/$tdocentes*100)}}%
                                                </div>
                                            </div>
                                </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center">5</td>
                        <td class="text-left">% que no usa el Sistema Virtual de Aprendizaje</td>
                        <td class="text-center">
                            <i class="ti-stats-down icon-lg icon-fw"></i>
                            <span class="text-bold">
                                            {{sprintf('%0.2f',$tdocentesnousan/$tdocentes*100)}}
                                %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$tdocentesnousan/$tdocentes*100}}%"
                                                     class="progress-bar {{$tdocentesnousan/$tdocentes*100<=25?'progress-bar-warning':
                                                ($tdocentesnousan/$tdocentes*100<=50?'progress-bar-warning':'progress-bar-danger') }}">
                                                    {{sprintf('%0.2f',$tdocentesnousan/$tdocentes*100)}}%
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