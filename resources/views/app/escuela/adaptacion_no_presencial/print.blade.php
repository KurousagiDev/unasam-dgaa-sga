@extends('print.layout')
@section('title', 'Alcances de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula)

{{--Content--}}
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
                <h2>Alcances de la adaptación de la educación NO presencial con carácter excepcional de las asignaturas
                    (Art 7)
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-12">
                    <table class="table table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                        <thead>
                        <tr class="bg-gray">
                            <th class="text-center" rowspan="3">N°</th>
                            <th class="text-center" rowspan="3" width="25%">
                                7.1 Identifica las asignaturas de programas de pregrado
                            </th>
                            <th class="text-center" rowspan="3">
                                Ciclo <br> Créd. <br> Tipo
                            </th>
                            <th class="text-center" rowspan="3">
                                Declarado como virtual?
                            </th>
                            <th class="text-center" colspan="7">
                                7.2. Requieran de un ambiente o instalación especializado y su uso se
                                vea imposibilitado de ejecutarse por el COVID-19
                            </th>
                        </tr>
                        <tr class="bg-gray">
                            <th width="5%" class="text-center" rowspan="2">Laboratorio</th>
                            <th width="5%" class="text-center" rowspan="2">Taller</th>
                            <th width="5%" class="text-center" rowspan="2"><b>[1]</b> <br>Centro de cómputo <br></th>
                            <th class="text-center" colspan="2">Responder en caso la respuesta en <b>[1]</b> sea Sí,
                                caso contrario seguir con Trabajo de campo
                            </th>
                            <th class="text-center" rowspan="2">Trabajo de campo (Sí o No)</th>
                            <th class="text-center" rowspan="2">Por lo tanto, se identifica que la asignatura puede ser
                                impartida de forma no presencial - Curso virtualizado (Sí o No)
                            </th>
                        </tr>
                        <tr class="bg-gray">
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
                                <td>{{ $curso->nombre}} <small class="text-muted">{{ $curso->codigo}}</small></td>
                                <td class="text-center"><span class="label label-info">{{ $curso->ciclo->romano}} - {{ $curso->numero_creditos}} - {{ $curso->tipo}}</span>
                                </td>
                                <td class="text-center">{{ $curso->virtual?'Sí':'No' }}</td>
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
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }

        td {
            vertical-align: middle !important;
        }

        td, th, tr, thead, tbody {
            page-break-inside: avoid !important;
        }

        .row {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection
