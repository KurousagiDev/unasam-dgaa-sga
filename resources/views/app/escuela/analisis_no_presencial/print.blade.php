@extends('print.layout')
@section('title', 'Condiciones de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula)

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
                <h2>Condiciones de la adaptación de la educación NO presencial con carácter excepcional de las
                    asignaturas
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
                            <th class="text-center">N°</th>
                            <th class="text-center">Asignatura</th>
                            <th class="text-center">
                                Ciclo <br> Créd. <br> Tipo
                            </th>
                            <th width="10%" class="text-center">Accesibilidad</th>
                            <th width="10%" class="text-center">Adaptabilidad</th>
                            <th width="10%" class="text-center">Calidad</th>
                            <th width="10%" class="text-center">Disponibilidad</th>
                            <th width="10%" class="text-center">Seguimiento</th>
                            <th width="10%" class="text-center">Pertinencia y coherencia</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos as $curso)
                            <tr>
                                <td>{{ $curso->n}}</td>
                                <td>{{ $curso->nombre}} <small class="text-muted">{{ $curso->codigo}}</small></td>
                                <td class="text-center"><span class="label label-info">{{ $curso->ciclo->romano}} - {{ $curso->numero_creditos}} - {{ $curso->tipo}}</span>
                                </td>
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
