@extends('layouts.excel')
@section('title', 'Alcances de la adaptacion')

{{--Content--}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="14">
                            <h2>Alcances de la adaptación de la educación NO presencial con carácter excepcional de las
                                asignaturas
                            </h2>
                        </th>
                    </tr>
                    <tr class="bg-gray">
                        <th class="text-center">N°</th>
                        <th class="text-center">
                            7.1 Identifica las asignaturas de programas de pregrado
                        </th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Departamento</th>
                        <th class="text-center">Ciclo</th>
                        <th class="text-center">Créditos</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center">
                            Declarado previamente como virtual?
                        </th>
                        <th class="text-center">Laboratorio</th>
                        <th class="text-center">Taller</th>
                        <th class="text-center"><b>[1]</b> <br>Centro de cómputo <br></th>
                        <th class="text-center">Trabajo de campo (Sí o No)</th>
                        <th class="text-center">Por lo tanto, se identifica que la asignatura puede ser
                            impartida de forma no presencial - Curso virtualizado (Sí o No)
                        </th>
                        <th class="text-center">Se cuenta con sistemas basados en TIC, como oportunidad para ser
                            impartido como curso virtualizado (Sí o No)
                        </th>
                        <th class="text-center">No se cuenta con sistemas basados en TIC (Sí o No)</th>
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
                            <td class="text-center">{{ $curso->virtual && $curso->virtualizable?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->laboratorio?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->taller?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->centro_computo?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->sistemas_tic?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->no_sistemas_tic?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->trabajo_campo?'Sí':'No' }}</td>
                            <td class="text-center">{{ $curso->virtualizable?'Sí':'No' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
