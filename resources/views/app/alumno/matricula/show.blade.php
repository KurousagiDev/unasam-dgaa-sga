@extends('print.layout')

@section('title', 'Ficha de matricula - ' . $alumno->getId())

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                @if ($alumno->pago)
                    <h2>Ficha de Matrícula
                        <small>{{ $semestre->Semestre }}</small>
                    </h2>
                @else
                    <h2>Vista previa de matrícula
                        <small>{{ $semestre->Semestre }}</small>
                    </h2>
                @endif
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right" style="font-size: 9px">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }} - {{ $alumno->id }} - {{ $estado_alumno->id }}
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
                <p><strong>Fecha de matrícula: </strong>{{ $matricula->fecha_creacion }}
                    <br> {{ $matricula->usuario_creacion }}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" width="100%">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Código</th>
                            <th>Grupo</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Créditos</th>
                            <th>Vez</th>
                            <th>Costo{{ !$alumno->pago || $semestre->Semestre != '2020-0' ? '.' : '' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $key => $curso)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td style="white-space: nowrap">{{ $curso->Curricula }} {{ $curso->Curso }}</td>
                                <td>{{ $curso->Seccion }} - {{ $curso->Grupo }}</td>
                                <td>{{ $curso ? $curso->curso->Nombre : '' }}</td>
                                <td class="text-center">{{ $curso ? $curso->curso->Ciclo : '' }}</td>
                                <td class="text-center">{{ $curso ? $curso->curso->NumeroCreditos : '' }}</td>
                                <td class="text-center">{{ $curso->veces }}</td>
                                @if ($semestre->Semestre == '2020-1')
                                    <td class="text-right">{{ $curso ? ($curso->costo = $curso->curso->NumeroCreditos * 0) : '' }}.00

                                    </td>
                                @else
                                    <td class="text-right">
                                        {{ $curso ? ($curso->costo = $curso->curso->NumeroCreditos * (($curso->veces <= 4 ? $curso->veces : 4) - ($curso->veces > 0 ? 1 : 0))) : '' }}
                                        {{-- $curso?$curso->costo=$curso->curso->NumeroCreditos*40:''}}
                                    .00 --}}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4"></td>
                            <td class="text-bold">Créditos:</td>
                            <td class="text-bold">{{ $cursos->sum('curso.NumeroCreditos') }}</td>
                            <td class="text-bold">Costo:</td>
                            <td class="text-bold text-right">S/. {{ $cursos->sum('costo') }}.00 {{ $semestre->Semestre == '2020-0' ? '**' : '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="5"></td>
                            <td colspan="2" class="text-bold">Costo por matrícula:</td>
                            <td class="text-bold text-right">
                                S/. {{ $alumno->costo_matricula }}
                                @if (user()->administrador())
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5"><span style="font-size: 8px; color: #FFFFFF">{{ $alumno->NombreCompleto }} - {{ $alumno->getId() }} -
                                    {{ $alumno->id }} - {{ $estado_alumno->id }}</span></td>
                            <td colspan="2" class="text-bold">Costo total:</td>
                            <td class="text-bold text-right">
                                S/. {{ $cursos->sum('costo') + $alumno->costo_matricula }}
                                .00 {{ $semestre->Semestre == '2020-0' ? '**' : '' }}
                                @if (user()->administrador())
                                    -
                                @endif
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if ($semestre->Semestre == '2020-0')
            <div class="row">
                <div class="col-xs-12">
                    <p>
                        ** Monto referencial. El monto real puede <b>aumentar</b> dependiendo del número de alumnos matrículados en el semestre.
                    </p>
                </div>
            </div>
        @endif

        @if ($alumno->pago)
            <div class="row">
                <div class="col-xs-12">
                    <p>
                        Mediante la impresión de esta ficha de matrícula, reconozco no tener cruces de horarios ni
                        inconsistencias en mi matrícula.
                        En caso contrario, tengo conocimiento de que tales inconsistencias serán corregidas automáticamente por
                        el SGA.
                    </p>
                </div>
            </div>
        @else
        @endif
        <div class="row">
            <div class="col-xs-12">
                <p>
                    El comprobante de pago debe subirse al SGA inmediatamente realizado el pago y dentro de las fechas señaladas. <b>caso contrario al no ser
                        validado el pago se considerará al estudiante como NO MATRICULADO</b>
                </p>
            </div>
        </div>

        @if (!$alumno->pago)
            @if ($semestre->Semestre != '2020-0')
                <div class="row">
                    <div class="col-xs-12">
                        <h3 class="text-bold">Documento de caracter informativo. La información contenidad en este documento
                            es
                            solamente de índole informativo y no tiene validez para trámites oficiales.</h3>
                    </div>
                </div>
            @endif
        @endif
        @if ($estado_alumno && !$estado_alumno->puede_matricularse)
            <div class="row">
                <h4 class="text-danger">Motivo: {{ utf8_encode($estado_alumno->detalle_estado->razon) }}</h4>
            </div>
        @endif
        @if ($validacion)
            <div class="row">
                <div class="col-xs-8 mt-5" style="font-size: 10px; margin-top: 50px">
                    <p class="text-muted"><b> Puede verificar la validez de esta constancia en la siguiente url: </b>
                        <br>
                        <span class="text-muted">{{config('app.url').'/constancias/verificar/'.$validacion->uuid}}</span></p>
                </div>
                <div class="col-xs-4 text-right">
                    {!! QrCode::errorCorrection('M')->margin(0)->size(140)->generate(config('app.url') . '/constancias/verificar/' . $validacion->uuid) !!}
                </div>
            </div>
        @endif
    </div>
@endsection
