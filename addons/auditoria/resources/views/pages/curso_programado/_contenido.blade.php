{{-- Contenido compartido del informe técnico (HTML y PDF) --}}
@php
    $fmt = function ($fecha) {
        if (!$fecha) {
            return '—';
        }
        try {
            return \Carbon\Carbon::parse($fecha)->format('d/m/Y H:i:s');
        } catch (\Exception $e) {
            return (string) $fecha;
        }
    };
@endphp

<div class="row">
    <div class="col-xs-12">
        <h4>1. Identificación del curso</h4>
        <table class="table table-bordered table-condensed">
            <tbody>
                <tr>
                    <th style="width: 30%">Curso programado</th>
                    <td>{{ $curso_programado->CursoProgramado }}</td>
                </tr>
                <tr>
                    <th>Escuela</th>
                    <td>{{ $curso_programado->datoscurso && $curso_programado->datoscurso->escuela ? $curso_programado->datoscurso->escuela->nombre : ($curso_programado->Escuela ?? '—') }}</td>
                </tr>
                <tr>
                    <th>Currícula / Código</th>
                    <td>{{ $curso_programado->Curricula }} / {{ $curso_programado->Curso }}</td>
                </tr>
                <tr>
                    <th>Nombre</th>
                    <td>{{ $curso_programado->datoscurso ? $curso_programado->datoscurso->Nombre : '—' }}</td>
                </tr>
                <tr>
                    <th>Sección / Semestre</th>
                    <td>{{ $curso_programado->Seccion }} / {{ $curso_programado->Semestre }}</td>
                </tr>
                <tr>
                    <th>Duración del semestre</th>
                    <td>
                        @if (!empty($rango['duracion']))
                            {{ $rango['duracion']->semestre }}:
                            {{ \Carbon\Carbon::parse($rango['duracion']->fecha_inicio)->format('d/m/Y') }}
                            –
                            {{ \Carbon\Carbon::parse($rango['duracion']->fecha_fin)->format('d/m/Y') }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Docente</th>
                    <td>
                        {{ $docente ? $docente->NombreCompleto : '—' }}
                        @if ($curso_programado->TrabajadorTeoria)
                            ({{ $curso_programado->TrabajadorTeoria }})
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Fecha de emisión</th>
                    <td>{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <h4>2. Sílabo — edición, guardado y validación</h4>
        @if (!$silabo_data)
            <p>No se registró sílabo para este curso programado.</p>
        @else
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th>Evento</th>
                        <th>Fecha</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Guardado / creación</td>
                        <td>{{ $fmt($silabo_data['fecha_creacion']) }}</td>
                        <td>Fecha de registro del sílabo</td>
                    </tr>
                    @if ($silabo_data['edicion_posterior'])
                        <tr>
                            <td>Edición posterior</td>
                            <td>{{ $fmt($silabo_data['edicion_posterior']) }}</td>
                            <td>Última actualización registrada (updated_at)</td>
                        </tr>
                    @endif
                    <tr>
                        <td>Validación</td>
                        <td>{{ $fmt($silabo_data['fecha_validacion']) }}</td>
                        <td>
                            @if ($silabo_data['fecha_validacion'])
                                {{ $silabo_data['valido'] ? 'Válido' : 'No válido' }}
                                @if ($silabo_data['validador'])
                                    — {{ $silabo_data['validador'] }}
                                @endif
                            @else
                                Sin validación registrada
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Revisión</td>
                        <td>{{ $fmt($silabo_data['fecha_revision']) }}</td>
                        <td>{{ $silabo_data['revisado'] ? 'Revisado' : 'Sin revisión' }}</td>
                    </tr>
                </tbody>
            </table>
            <p class="small text-muted">
                No existe historial de copias ni de versiones intermedias del sílabo; solo se documentan las fechas disponibles en el registro actual.
            </p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <h4>3. Fórmula vigente</h4>
        @if ($formulas->isEmpty())
            <p>No hay fórmula registrada.</p>
        @else
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th>Variable</th>
                        <th class="text-center">Peso</th>
                        <th>Descripción</th>
                        <th class="text-center">Fecha programada</th>
                        <th class="text-center">Fecha de ingreso</th>
                        <th class="text-center">Tipo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($formulas as $maestro)
                        <tr>
                            <td><strong>{{ $maestro->variable }}</strong></td>
                            <td class="text-center"><strong>{{ $maestro->peso }}</strong></td>
                            <td><strong>{{ $maestro->descripcion }}</strong></td>
                            <td class="text-center">{{ $maestro->fecha_programada }}</td>
                            <td class="text-center">{{ $fmt($maestro->created_at) }}</td>
                            <td class="text-center">{{ $maestro->tipo }}</td>
                        </tr>
                        @foreach ($maestro->detalles as $detalle)
                            <tr>
                                <td style="padding-left: 18px;">↳ {{ $detalle->variable }}</td>
                                <td class="text-center">{{ $detalle->peso }}</td>
                                <td>{{ $detalle->descripcion }}</td>
                                <td class="text-center">{{ $detalle->fecha_programada }}</td>
                                <td class="text-center">{{ $fmt($detalle->created_at) }}</td>
                                <td class="text-center">{{ $detalle->tipo }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <h4>4. Versiones de la fórmula</h4>
        @if ($versiones_formula->isEmpty())
            <p>No hay historial de fórmulas (formulas_historial).</p>
        @else
            @foreach ($versiones_formula as $i => $version)
                <p class="mar-btm">
                    <strong>Versión {{ $i + 1 }}</strong>
                    — {{ $fmt($version['fecha']) }}
                    — {{ $version['accion'] }}
                    — Usuario: {{ $version['usuario'] }}
                    @if ($version['es_modificacion_posterior'])
                        <span class="label label-warning">Modificación posterior</span>
                    @endif
                </p>
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Variable</th>
                            <th class="text-center">Peso</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($version['variables'] as $v)
                            <tr>
                                <td>{{ $v['variable'] }}</td>
                                <td class="text-center">{{ $v['peso'] }}</td>
                                <td>{{ $v['descripcion'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <h4>5. Fechas de registro de notas</h4>
        @if ($notas_ingresadas->isEmpty())
            <p>No hay registros en audit.notas_ingresadas para este curso.</p>
        @else
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">N</th>
                        <th>Fecha de ingreso</th>
                        <th>Usuario</th>
                        <th>Observación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notas_ingresadas as $i => $nota)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $fmt($nota['fecha']) }}</td>
                            <td>{{ $nota['usuario'] }}</td>
                            <td>
                                @if ($nota['es_modificacion_posterior'])
                                    Modificación posterior
                                @else
                                    Primer registro
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <h4>6. Accesos al SGA (docente)</h4>
        <p>
            Docente: {{ $docente ? $docente->NombreCompleto : ($curso_programado->TrabajadorTeoria ?: '—') }}.
            Rango:
            @if ($rango['fecha_inicio'] || $rango['fecha_fin'])
                {{ $rango['fecha_inicio'] ? \Carbon\Carbon::parse($rango['fecha_inicio'])->format('d/m/Y') : '—' }}
                –
                {{ $rango['fecha_fin'] ? \Carbon\Carbon::parse($rango['fecha_fin'])->format('d/m/Y') : '—' }}
                @if ($rango['duracion'] && !$rango['desde_query'])
                    <small>(duración {{ $rango['duracion']->semestre }})</small>
                @endif
            @else
                sin acotar
            @endif
        </p>
        @if ($accesos->isEmpty())
            <p>No hay ingresos registrados en el rango indicado.</p>
        @else
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">N</th>
                        <th>Fecha</th>
                        <th>IP</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($accesos as $i => $acceso)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $fmt($acceso['fecha']) }}</td>
                            <td>{{ $acceso['ip'] }}</td>
                            <td>{{ $acceso['nombre_usuario'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
