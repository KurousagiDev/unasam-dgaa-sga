@extends('print.layout')

@section('title', 'Carga académica - ' . $trabajador->getId() . ' - ' . $semestre->Semestre)

@section('content')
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
                <h1>Carga académica
                    <small>{{$semestre->Semestre}}</small>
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
                <h3>{{encode($trabajador->NombreCompleto)}}
                    <small>{{$trabajador->getId()}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Departamento Académico: </strong>{{$trabajador->departamento?$trabajador->departamento->nombre:''}}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                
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
                @foreach($cargas as $curso)
                    @foreach($curso->cursos as $key=>$hora)
                        <tr>
                            @if($key == 0)
                                <td>0{{$curso->color}}</td>
                                <td>{{$hora->curso}}</td>
                                <td>{{encode($hora->nombre)}}</td>
                                <td class="text-center">{{$hora->ciclo}}</td>
                                <td>{{encode($hora->escuelita) }}</td>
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
                    <td class="text-center">{{$x}}</td>
                </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
    </style>
@endsection