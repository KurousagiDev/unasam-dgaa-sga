@extends('layouts.excel')
@section('title', 'Condiciones de la adaptacion')

{{--Content--}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="14">
                            <h2>Condiciones de la adaptación de la educación NO presencial con carácter excepcional de las
                                asignaturas
                            </h2>
                        </th>
                    </tr>
                    <tr class="bg-gray">
                        <th class="text-center">N°</th>
                        <th class="text-center">Asignatura</th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Departamento</th>
                        <th class="text-center">Ciclo</th>
                        <th class="text-center">Créditos</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center">Accesibilidad</th>
                        <th class="text-center">Adaptabilidad</th>
                        <th class="text-center">Calidad</th>
                        <th class="text-center">Disponibilidad</th>
                        <th class="text-center">Seguimiento</th>
                        <th class="text-center">Pertinencia y coherencia</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cursos as $curso)
                        <tr>
                            <td>{{ $curso->n}}</td>
                            <td>{{ $curso->nombre}}</td>
                            <td>{{ $curso->codigo}}</td>
                            <td>{{ $curso->departamento->nombre}}</td>
                            <td>{{ $curso->ciclo->romano}}</td>
                            <td>{{ $curso->numero_creditos}}</td>
                            <td>{{ $curso->tipo}}</td>
                            <td class="text-center">{{$curso->accesibilidad?'Sí':'No'}}</td>
                            <td class="text-center">{{$curso->adaptabilidad?'Sí':'No'}}</td>
                            <td class="text-center">{{$curso->calidad?'Sí':'No'}}</td>
                            <td class="text-center">{{$curso->disponibilidad?'Sí':'No'}}</td>
                            <td class="text-center">{{$curso->seguimiento?'Sí':'No'}}</td>
                            <td class="text-center">{{$curso->pertinencia?'Sí':'No'}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
