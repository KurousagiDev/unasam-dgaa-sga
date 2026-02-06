@extends('print.layout')

@section('title', 'Ficha de matricula - ' . $alumno->getId())

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                @if ($validacion)
                    <h2>Ficha de Matrícula
                        <small>{{ $semestre->Semestre }}</small>
                    </h2>
                @else
                    <h2>Proforma de matrícula
                        <small>{{ $semestre->Semestre }}</small>
                    </h2>
                @endif
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right" style="font-size: 9px">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }} - {{ $alumno->id }} - {{ $estado_alumno ? $estado_alumno->id : 0 }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>{{ $alumno->NombreCompleto }}
                    <small>{{ $alumno->getId() }}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p>
                    <strong>Escuela: </strong>{{ $alumno->escuela->nombre }}
                </p>
            </div>
            <div class="col-xs-2">
                <p><strong>Currícula: </strong>{{ $alumno->Curricula }}</p>
            </div>
            <div class="col-xs-4 text-right">
                <p><strong>Fecha de matrícula: </strong>{{ $cursos->first() ? $cursos->first()->fecha_creacion : '' }}
                    <br> {{ $cursos->first() ? $cursos->first()->usuario_creacion : '' }}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">

            @if (!$validacion)
                <div style="position: absolute; padding-left: 20px; margin-top: 100px" class="rotate">
                    <h1 class="text-danger" style="position:absolute; opacity: .25; font-size: 100px">NO VALIDADO</h1>
                </div>
            @endif

            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" width="100%" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th>N{{ user()->administrador() ? '-' : '°' }}</th>
                            <th>Curso</th>
                            <th width="5%" class="text-center">Grupo</th>
                            <th width="5%" class="text-center">Ciclo</th>
                            <th width="5%" class="text-center">Créditos</th>
                            <th width="5%" class="text-center">Vez</th>
                            <th width="5%" class="text-right">Costo{{ !$validacion ? '.' : '' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $key => $curso)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td style="white-space: nowrap">
                                    {{ $curso->nombre }} <br><small>{{ $curso->curricula }} {{ $curso->codigo }}</small>
                                    <div class="text-muted" style="float: right; font-size: 10px">{{ $curso->fecha_creacion }}</div>
                                </td>
                                <td class="text-center">{{ $curso->seccion }} - {{ $curso->grupo }}</td>
                                <td class="text-center">{{ $curso->ciclo->romano }}</td>
                                <td class="text-center">{{ $curso->numero_creditos }}</td>
                                <td class="text-center">{{ $curso->veces }}</td>
                                <td class="text-right">{{ number_format($curso->costo_creditos, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right"><span style="font-size: 8px; color: #FFFFFF">{{ $alumno->NombreCompleto }} -
                                    {{ $alumno->getId() }} -
                                    {{ $alumno->id }} - {{ $estado_alumno ? $estado_alumno->id : 0 }}</span></td>
                            <td class="text-bold">Créditos:</td>
                            <td class="text-bold text-center">{{ $cursos->sum('numero_creditos') }}</td>
                            <td class="text-bold">Costo:</td>
                            <td class="text-bold text-right">S/{{ number_format($cursos->sum('costo_creditos'), 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" rowspan="2" class="text-center">
                                {!! DNS1D::getBarcodeHTML( $cursos->count() . 0 . $cursos->pluck('curso_id')->implode(0) . 0 . $alumno->id . 0 . ($estado_alumno ? $estado_alumno->id : 0), 'I25+' ) !!}
                            </td>
                            <td colspan="2" class="text-bold">Costo por matrícula:</td>
                            <td class="text-bold text-right">
                                S/{{ number_format($alumno->getCostoMatricula($semestre->Semestre), 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-bold">Costo total: {{ $semestre->tipo->costo_fijo ? '**' : '' }}
                            </td>
                            <td class="text-bold text-right">
                                S/{{ number_format($cursos->sum('costo_creditos') + $alumno->getCostoMatricula($semestre->Semestre), 2) }}

                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if ($semestre->tipo->costo_fijo)
            <div class="row">
                <div class="col-xs-12">
                    <p>
                        ** Monto referencial. El monto real puede <b>aumentar</b> dependiendo del número de alumnos matrículados en el semestre.
                    </p>
                </div>
            </div>
        @endif
        @if ($estado_alumno && !$estado_alumno->puede_matricularse)
            <div class="row">
                <div class="col-xs-12">
                    <div class="alert alert-danger">
                        <p class="text-danger">Motivo: {{ encode($estado_alumno->detalle_estado->descripcion) }}</p>
                    </div>
                </div>
            </div>
        @endif
        @if ($validacion && $validacion->uuid)
            <div class="row">
                <div class="col-xs-8 mt-5" style="font-size: 10px; margin-top: 50px">
                    <p class="text-muted"><b> Puede verificar la validez de esta constancia en la siguiente url: </b>
                        <br>
                        <span class="text-muted">{{ config('app.url') . '/constancias/verificar/' . $validacion->uuid }}</span>
                    </p>
                    <p class="text-muted">
                        Su matrícula fue validada por <b>{{ $validacion->validador->NombreCompleto }}</b>
                        en fecha y hora <b>{{ Carbon::parse($validacion->fecha_validacion)->format('d/m/Y h:i A') }}</b>, con
                        <b>{{ $validacion->cursos }}</b> curso(s) registrados.
                    </p>
                </div>
                <div class="col-xs-4 text-right">
                    {!! QrCode::errorCorrection('M')->margin(0)->size(140)->generate(config('app.url') . '/constancias/verificar/' . $validacion->uuid) !!}
                </div>
            </div>
        @endif
    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

        .rotate {

            /* Safari */
            -webkit-transform: rotate(-30deg);

            /* Firefox */
            -moz-transform: rotate(-30deg);

            /* IE */
            -ms-transform: rotate(-30deg);

            /* Opera */
            -o-transform: rotate(-30deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);

        }
    </style>
@endsection
