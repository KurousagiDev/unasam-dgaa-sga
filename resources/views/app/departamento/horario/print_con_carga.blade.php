@extends('print.layout')
@section('title', 'Carga académica - ' . $departamento->nombre)

{{--Content--}}
@section('content')
    @foreach($docentes as $key=>$docente)
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                         style="float: left;"
                         width="350px" height="90px" alt="Unasam">
                    <h4 class="text-center pull-right">Vicerrectorado académico <br>
                        <small> Oficina General de Estudios</small>
                    </h4>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-8">
                    <h1>Horario
                        <small>{{$semestre}}</small>
                    </h1>
                </div>
                <div class="col-xs-4 pull-right">
                    <div class="text-right">
                        {{Carbon::now()}}
                        <br>
                        {{user()->getId()}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-8">
                    <h3>{{utf8_encode($docente->nombre)}}
                        <small>{{$docente->codigo}}</small>
                    </h3>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Departamento académico: </b>{{utf8_encode($departamento->nombre)}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Cargo: </b>{{utf8_encode($docente->cargo)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3">
                    <p><b>Condición: </b>{{utf8_encode($docente->condicion)}}</p>
                </div>
                <div class="col-xs-3">
                    <p><b>Categoría: </b>{{utf8_encode($docente->categoria)}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Dedicación: </b>{{utf8_encode($docente->dedicacion)}}</p>
                </div>
            </div>
            <hr>
            <table class="table table-condensed table-bordered">
                <tbody>
                <tr>
                    <th colspan="11">Carga académica <span
                                class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{config('settings')->semestre}}</span>
                    </th>
                </tr>
                <tr>
                    <th width="3%">N°</th>
                    <th width="5%"></th>
                    <th>Cursos asignados</th>
                    <th width="5%">Ciclo</th>
                    <th>Escuela</th>
                    <th width="4%">Cred.</th>
                    <th width="5%">Sec.</th>
                    <th width="4%">Grup.</th>
                    <th width="4%">HT</th>
                    <th width="6%">HP</th>
                    <th width="4%">Total</th>
                </tr>
                {{-- */$x=0;/* --}}
                @foreach($docente->cargas as $curso)
                    @foreach($curso->cursos as $key=>$hora)
                        <tr>
                            @if($key == 0)
                                <td>0{{$curso->color}}</td>
                                <td style="background-color: {{$curso->codigo_color}}"></td>
                                <td>{{utf8_encode($hora->nombre)}}</td>
                                <td class="text-center">{{$hora->ciclo}}</td>
                                <td>{{utf8_encode($hora->escuelita) }}</td>
                                <td class="text-center">{{$hora->numerocreditos}}</td>
                            @else
                                <td colspan="6"></td>
                            @endif
                            <td class="text-center">{{$hora->seccion?:'--'}}</td>
                            <td class="text-center">{{$hora->grupo?:'--'}}</td>
                            <td class="text-center">{{$hora->horasteoria?:'--'}}</td>
                            <td class="text-center" style="white-space: nowrap">{{$hora->horaspractica?:'--'}} ({{$hora->horasreales?:'--'}})</td>
                            <td class="text-center">{{$hora->horasteoria + $hora->horasreales}}</td>
                        </tr>
                    @endforeach
                    {{-- */$x = $x + $curso->cursos->sum('horasteoria') + + $curso->cursos->sum('horasreales');/* --}}
                @endforeach

                <tr>
                    <td colspan="10" class="text-right text-bold">Total de horas asignadas:</td>
                    <td class="text-center">{{$x}}
                    </td>
                </tr>
                </tbody>
            </table>
            <table class="table table-bordered table-condensed">
                <tr>
                    <td style="width:100px">Hora</td>
                    <td style="width:85px">Lunes</td>
                    <td style="width:85px">Martes</td>
                    <td style="width:85px">Miércoles</td>
                    <td style="width:85px">Jueves</td>
                    <td style="width:85px">Viernes</td>
                    <td style="width:85px">Sábado</td>
                    <td style="width:85px">Domingo</td>
                </tr>
                @foreach ($docente->horarios as $cuerpo)
                    <tr style="height:20px">
                        <td width="12.5%" class="text-center"
                            style="font-size:11px; background: {{substr($cuerpo->horario,0,7)}}">{{$cuerpo->horario}}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->lunes,0,7)}}">{{substr($cuerpo->lunes,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->martes,0,7)}}">{{substr($cuerpo->martes,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->miercoles,0,7)}}">{{substr($cuerpo->miercoles,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->jueves,0,7)}}">{{substr($cuerpo->jueves,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->viernes,0,7)}}">{{substr($cuerpo->viernes,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->sabado,0,7)}}">{{substr($cuerpo->sabado,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->domingo,0,7)}}">{{substr($cuerpo->domingo,7) }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }

        .row {
            page-break-inside: avoid !important;
        }

        .container {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection