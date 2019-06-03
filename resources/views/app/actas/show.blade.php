@extends('print.layout')

@section('title', 'Actas - ' . $curso_programado->datoscurso->Nombre)

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Acta de notas finales</h1>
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
                <h3>{{$curso_programado->datoscurso->Nombre}}
                    <small>{{$curso_programado->datoscurso->Curso}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{$curso_programado->datoscurso->escuela->nombre}}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{$curso_programado->datoscurso->Curricula}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>{{utf8_encode($curso_programado->trabajador->NombreCompleto)}}</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th>CÓDIGO</th>
                        <th>NOMBRES Y APELLIDOS</th>
                        <th class="text-center">NOTA FINAL</th>
                        <th class="text-center">APLAZADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($matriculas as $matricula)
                        <tr>
                            <td>{{$matricula->alumno->codigo}}</td>
                            <td>{{$matricula->alumno->nombre_completo}}</td>
                            <td class="text-center">{{$matricula->aplazado?sprintf('%02d', $matricula->promedio_final).'('.sprintf('%02d', $matricula->promedio_anterior).')':sprintf('%02d', $matricula->promedio_final)}}</td>
                            <td class="text-center">{{$matricula->aplazado?sprintf('%02d', $matricula->promedio_aplazado):'NP'}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Criterio</th>
                        <th class="text-right">Número</th>
                        <th class="text-right">Porcentaje</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Aprobados</td>
                        <td class="text-right">{{$matriculas->where('aprobado', true)->count()}}</td>
                        <td class="text-right">{{100*$matriculas->where('aprobado', true)->count()/($matriculas->count()?:1)}}%</td>
                    </tr>
                    <tr>
                        <td>Desaprobados</td>
                        <td class="text-right">{{$matriculas->where('aprobado', false)->count()}}</td>
                        <td class="text-right">{{100*$matriculas->where('aprobado', false)->count()/($matriculas->count()?:1)}}%</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection