@extends('print.layout')
@section('title', 'Carga académica - ' . $departamento->nombre)

{{--Content--}}
@section('content')
    @foreach($docentes as $key=>$cursos)
        <div class="container">
            {{-- */ $docente = $cursos->first()->first(); /*--}}
            <div class="row">
                <div class="col-xs-4">
                    <img src="{{ public_path() .'/images/logo.png'}}"
                         width="80px" height="90px" alt="Unasam">
                </div>
                <div class="col-xs-4">
                    <h3 class="text-center">Carga académica</h3>
                </div>
                <div class="col-xs-4">
                    <h4 class="text-center pull-right">Vicerrectorado académico <br>
                        <small> Oficina General de Estudios</small>
                    </h4>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4 pull-right">
                    <div class="text-right">
                        {{Carbon::now()}}, {{user()->getId()}}
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Docente: </b>{{utf8_encode($docente->nombretrabajador)}}</p>
                </div>
                <div class="col-xs-3">
                    <p><b>Código: </b>{{utf8_encode($docente->trabajador)}}</p>
                </div>
                <div class="col-xs-3">
                    <p><b>Semestre: </b>{{utf8_encode($docente->semestre)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Departamento académico: </b>{{utf8_encode($docente->departamento)}}</p>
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

            <div class="row">
                <div class="col-xs-12">
                    <table class="table table-condensed table-bordered" style="font-size: 11px">
                        <tbody>
                        <tr>
                            <th colspan="10">Carga académica <span
                                        class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{$docente->semestre}}</span>
                            </th>
                        </tr>
                        <tr>
                            <th width="10%">Codigo</th>
                            <th>Cursos</th>
                            <th width="5%">Cred.</th>
                            <th width="5%">Ciclo</th>
                            <th>Escuela</th>
                            <th width="5%">Matri</th>
                            <th width="5%">Sec.</th>
                            <th width="5%">Grup.</th>
                            <th width="4%">HT</th>
                            <th width="4%">HP</th>
                        </tr>
                        @foreach($cursos as $curso)
                            @foreach($curso as $key=>$hora)
                                <tr>
                                    @if($key == 0)
                                        <td>{{$hora->codigo}}</td>
                                        <td>{{utf8_encode($hora->nombre)}}</td>
                                        <td class="text-center">{{$hora->numerocreditos}}</td>
                                        <td class="text-center">{{$hora->ciclo}}</td>
                                        <td>{{utf8_encode($hora->escuelita) }}</td>
                                        <td class="text-center">{{$hora->matriculados?:'--'}}</td>
                                    @else
                                        <td colspan="6"></td>
                                    @endif
                                    <td class="text-center">{{$hora->seccion?:'--'}}</td>
                                    <td class="text-center">{{$hora->grupo?:'--'}}</td>
                                    <td class="text-center">{{$hora->horasteoria?:'--'}}</td>
                                    <td class="text-center">{{$hora->horaspractica?:'--'}}</td>
                                </tr>
                            @endforeach
                        @endforeach

                        <tr>
                            <td colspan="8" class="text-right text-bold"></td>
                            <td class="text-center">{{$cursos->flatten()->sum('horasteoria')}}</td>
                            <td class="text-center">{{$cursos->flatten()->sum('horaspractica')}}</td>
                        </tr>
                        <tr>
                            <td colspan="8" class="text-right text-bold">Total de horas asignadas:</td>
                            <td colspan="2" class="text-center">
                                {{$cursos->flatten()->sum('horasteoria') + $cursos->flatten()->sum('horaspractica')}}
                            </td>
                        </tr>
                        </tbody>
                    </table>

                </div>
            </div>
            <hr>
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