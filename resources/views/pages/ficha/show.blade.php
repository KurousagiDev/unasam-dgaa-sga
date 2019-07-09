@extends('print.layout')
@section('title', $ficha->alumno->apellido_paterno.' '.$ficha->alumno->apellido_materno. ' ' . $ficha->alumno->nombre)
{{--Content--}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">UNIDAD DE SERVICIO SOCIAL Y PRESTACIONES<br>
                    <small>OFICINA DE BIENESTAR UNIVERSITARIO Y ASUNTOS ESTUDIANTILES</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h1>Ficha socioeconómica para matrícula
                    <small>{{$ficha->semestre}}</small>
                </h1>
            </div>
            <div class="col-xs-4" style="float: right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3 class="panel-title">{{$ficha->alumno->NombreCompleto}}
                    <small>{{$ficha->alumno->getId()}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{$ficha->alumno->escuela->nombre}}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{$ficha->alumno->Curricula}}</p>
            </div>
        </div>
        <div style="page-break-inside: avoid">
            <div class="row">
                <h3>I. DATOS GENERALES</h3>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p><span class="text-bold">Apellidos y Nombres: </span>
                        {{$alumno->NombreCompleto}}</p>
                </div>
                <div class="col-xs-4">
                    <p><span class="text-bold">Facultad: </span>{{$alumno->escuelas->facultad->nombre}}</p>
                </div>
                <div class="col-xs-4">
                    <p><span class="text-bold">Escuela: </span> {{$alumno->escuelas->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Colegio de procedencia: </span> {{$ficha->datos_generales->colegio_procedencia}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Año que egresó secundaria: </span> {{$ficha->datos_generales->egreso_secundaria}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Ubicación del colegio: </span> {{$ficha->datos_generales->ubicacion_colegio}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Fecha de ingreso a esta universidad: </span> {{$ficha->datos_generales->fecha_ingreso_universidad}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Modalidad: </span> {{$ficha->datos_generales->modalidad->modalidad}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Código: </span> {{$alumno->getId()}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Fecha de ingreso al comedor universitario: </span> {{$ficha->datos_generales->fecha_ingreso_comedor}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">DNI: </span> {{$alumno->Dni}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Fecha de nacimiento: </span> {{$alumno->FechaNacimiento}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Celular: </span> {{$alumno->Celular}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Sexo: </span> {{$alumno->Varon?'Masculino':'Femenino'}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Estado civil: </span> {{$ficha->datos_generales->estado_civil}}
                    </p>
                </div>
            </div>
        </div>
        <div style="page-break-inside: avoid">
            <div class="row">
                <h3>II. DATOS GENERALES DE LA FAMILIA</h3>
            </div>
            <h5>Padres y hermanos</h5>

            <div class="row">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Apellidos y nombres</th>
                        <th>Parentesco</th>
                        <th>Lugar de nacimiento</th>
                        <th>Edad</th>
                        <th>Estado civil</th>
                        <th>Grado Inst.</th>
                        <th>Ocupación</th>
                        <th>Centro de trabajo</th>
                        <th>Ingresos</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($ficha->composicion_familiar as $familiar)
                        @if (in_array($familiar->parentesco, ['Padre','Madre','Hermano','Hermana']) )
                            <tr style="page-break-inside: avoid">
                                <td>{{$familiar->nombre_completo}}</td>
                                <td>{{$familiar->parentesco}}</td>
                                <td>{{$familiar->lugar_nacimiento}}</td>
                                <td>{{$familiar->edad}}</td>
                                <td>{{$familiar->estado_civil}}</td>
                                <td>{{$familiar->grado_instruccion}}</td>
                                <td>{{$familiar->ocupacion}}</td>
                                <td>{{$familiar->centro_trabajo}}</td>
                                <td>{{$familiar->ingresos}}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
            <h6>Observaciones</h6>

            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">N° de hectareas de terreno: </span> {{$ficha->datos_generales->observacion}}
                    </p>
                </div>
                <div class="col-xs-8">
                    <p>
                        <span class="text-bold">Problemas sociales en el hogar: </span> {{$ficha->datos_generales->problemas_hogar}}
                    </p>
                </div>
            </div>
            <h5>Esposa e hijos</h5>

            <div class="row">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Apellidos y nombres</th>
                        <th>Parentesco</th>
                        <th>Lugar de nacimiento</th>
                        <th>Edad</th>
                        <th>Estado civil</th>
                        <th>Grado Inst.</th>
                        <th>Ocupación</th>
                        <th>Centro de trabajo</th>
                        <th>Ingresos</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($ficha->composicion_familiar as $familiar)
                        @if (in_array($familiar->parentesco, ['Esposa','Esposo','Hijo','Hija']) )
                            <tr style="page-break-inside: avoid">
                                <td>{{$familiar->nombre_completo}}</td>
                                <td>{{$familiar->parentesco}}</td>
                                <td>{{$familiar->lugar_nacimiento}}</td>
                                <td>{{$familiar->edad}}</td>
                                <td>{{$familiar->estado_civil}}</td>
                                <td>{{$familiar->grado_instruccion}}</td>
                                <td>{{$familiar->ocupacion}}</td>
                                <td>{{$familiar->centro_trabajo}}</td>
                                <td>{{$familiar->ingresos}}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">N° de hermanos: </span> {{$ficha->datos_generales->hermanos_dependientes + $ficha->datos_generales->hermanos_independientes}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">N° de hermanos independientes: </span> {{$ficha->datos_generales->hermanos_independientes}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">N° de hermanos dependientes: </span> {{$ficha->datos_generales->hermanos_dependientes}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <p>
                        <span class="text-bold">Observaciones: </span> {{$ficha->datos_generales->observaciones_familia}}
                    </p>
                </div>
            </div>
        </div>
        <div style="page-break-inside: avoid">
            <h3>III. SITUACIÓN ECONÓMICA</h3>
            <h5>Situación económica de los padres o la persona que depende</h5>

            <div class="row">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Parentesco</th>
                        <th>Ocupación</th>
                        <th>Ingreso económico</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($ficha->dependencia_economica as $dependencia)
                        <tr style="page-break-inside: avoid">
                            <td>{{$dependencia->parentesco}}</td>
                            <td>{{$dependencia->ocupacion}}</td>
                            <td>{{$dependencia->ingreso}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <p>
                        <span class="text-bold">Observaciones: </span>{{$ficha->situacion_economica->observaciones}}
                    </p>
                </div>
            </div>

            <h5>Situación económica del alumno</h5>

            <div class="row">
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Trabajo estable: </span>{{$ficha->situacion_economica->trabajo_estable?'Sí':'No'}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Trabajo eventual: </span>{{$ficha->situacion_economica->trabajo_eventual?'Sí':'No'}}
                    </p>
                </div>
                <div class="col-xs-6">
                    <p>
                        <span class="text-bold">Trabajo: </span>{{$ficha->situacion_economica->trabajo}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Lugar: </span>{{$ficha->situacion_economica->lugar_trabajo}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Ingreso: </span>{{$ficha->situacion_economica->ingreso}}
                    </p>
                </div>
                <div class="col-xs-6">
                    <p>
                        <span class="text-bold">Observaciones: </span>{{$ficha->situacion_economica->observacion_trabajo}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Toma sus alimentos en: </span>{{$ficha->situacion_economica->lugar_alimentos}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Pension económica que recibe: </span>{{$ficha->situacion_economica->pension}}
                    </p>
                </div>
            </div>
            <h5>
                Distribución de gastos
            </h5>

            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Alquiler de cuarto: </span>{{$ficha->situacion_economica->gasto_alquiler}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Alimentación: </span>{{$ficha->situacion_economica->gasto_alimentacion}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Agua y luz: </span>{{$ficha->situacion_economica->gasto_agua_luz}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Pasajes: </span>{{$ficha->situacion_economica->gasto_pasaje}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Útiles de estudio: </span>{{$ficha->situacion_economica->gasto_estudio}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Otros: </span>{{$ficha->situacion_economica->gasto_otro}}
                    </p>
                </div>
            </div>
        </div>
        <div style="page-break-inside: avoid">
            <h3>IV. SITUACIÓN DE VIVIENDA</h3>
            <h4>Vivienda Familiar</h4>

            <div class="row">
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Tipo: </span>{{$ficha->situacion_vivienda->tipo_vivienda_familiar}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Tenencia: </span>{{$ficha->situacion_vivienda->tenencia}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Material de Construcción: </span>{{$ficha->situacion_vivienda->material}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Ubicación: </span>{{$ficha->situacion_vivienda->ubicacion}}
                        , {{$ficha->situacion_vivienda->ubicacion_ref}}
                    </p>
                </div>
            </div>
            <h5>Número de Piezas</h5>

            <div class="row">
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Dormitorio: </span>{{$ficha->situacion_vivienda->piezas_dormitorio}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Sala: </span>{{$ficha->situacion_vivienda->piezas_sala}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Comedor: </span>{{$ficha->situacion_vivienda->piezas_comedor}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Baños: </span>{{$ficha->situacion_vivienda->piezas_bano}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Cocina: </span>{{$ficha->situacion_vivienda->piezas_cocina}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Otros: </span>{{$ficha->situacion_vivienda->piezas_otros}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span clahss="text-bold">Pisos: </span>{{$ficha->situacion_vivienda->pisos}}
                    </p>
                </div>
                <div class="col-xs-3">
                    <p>
                        <span class="text-bold">Habitantes: </span>{{$ficha->situacion_vivienda->habitantes}}
                    </p>
                </div>
            </div>
            <h5>Servicios</h5>

            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Agua: </span>{{$ficha->situacion_vivienda->agua}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Desagüe: </span>{{$ficha->situacion_vivienda->desague}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Alumbrado: </span>{{$ficha->situacion_vivienda->alumbrado}}
                    </p>
                </div>
            </div>

            <h4>Vivienda del estudiante</h4>

            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Vive en casa: </span>{{$ficha->situacion_vivienda->lugar_vivienda}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Forma de ocuparla: </span>{{$ficha->situacion_vivienda->forma_ocupacion}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Tipo: </span>{{$ficha->situacion_vivienda->tipo_vivienda_estudiante}}
                    </p>
                </div>

            </div>
        </div>
        <div style="page-break-inside: avoid">
            <h3>V. SITUACIÓN DE SALUD</h3>
            <h4>Salud del Estudiante</h4>

            <div class="row">
                <div class="col-xs-6">
                    <p>
                        <span class="text-bold">Enfermedades: </span>{{$ficha->situacion_salud->enfermedades}}
                    </p>
                </div>
                <div class="col-xs-6">
                    <p>
                        <span class="text-bold">Accidentes: </span>{{$ficha->situacion_salud->accidentes}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Parentesco</th>
                            <th>Enfermedad</th>
                            <th>Lugar de atención</th>
                            <th>Gastos en tratamiento</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($ficha->salud_familiar as $salud)
                            <tr>
                                <td>{{$salud->parentesco}}</td>
                                <td>{{$salud->enfermedad}}</td>
                                <td>{{$salud->lugar_atencion}}</td>
                                <td>{{$salud->gastos_tratamiento}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div style="page-break-inside: avoid">
            <h3>VI. OBSERVACIONES</h3>

            <div class="col-xs-12">
                <p>
                    {{$ficha->observaciones}}
                </p>
            </div>
        </div>
        <div style="page-break-inside: avoid">
            <h3>VII. RESUMEN</h3>

            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Procedencia del estudiante: </span>{{$resumen['procedencia']}}
                        ptos <br>
                        ({{$ficha->datos_generales->distrito->nombre}})
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Carga familiar de los padres: </span>{{$resumen['carga']}} ptos
                        <br>
                        ({{$ficha->datos_generales->hermanos_dependientes}}) hijo(s) dependiente(s)
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Situación de orfandad: </span>{{$resumen['orfandad']}} ptos <br>
                        @if($ficha->situacion_orfandad==1)
                            (Huerfano de padres o Independizado)
                        @endif
                        @if($ficha->situacion_orfandad==2)
                            (Huerfano de padre o madre)
                        @endif
                        @if($ficha->situacion_orfandad==3)
                            (Aunsencia de padre o madre por separación)
                        @endif
                        @if($ficha->situacion_orfandad==4)
                            (Con padres)
                        @endif
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Situación económica familiar: </span>{{$resumen['economica']}}
                        ptos <br>
                        ({{$ficha->dependencia_economica->sum('ingreso')}})
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Dependencia económica del estudiante: </span>{{$resumen['dependencia']}}
                        ptos <br>
                        (Depende de: {{$ficha->dependencia_economica->count()}} personas)
                    </p>
                </div>
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Pensión mensual que recibe el estudiante: </span>{{$resumen['pension']}}
                        ptos <br> ({{$ficha->situacion_economica->pension}})
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <span class="text-bold">Vivienda del estudiante: </span>{{$resumen['vivienda']}} ptos
                        ({{ $ficha->situacion_vivienda->lugar_vivienda}})
                    </p>
                </div>
                @if(!$alumno->esCachimbo())
                    <div class="col-xs-4">
                        <p>
                            <span class="text-bold">Creditos Matriculados en el ciclo inmediato </span>{{$matriculados}}
                            ptos
                            ({{$matriculados1}} créditos) 2016-2
                        </p>
                    </div>
                    <div class="col-xs-4">
                        <p>
                            <span class="text-bold">Creditos Aprobados en el ciclo anterior </span>{{$aprobados}}
                            ptos
                            ({{$aprobados1}} créditos) {{$semestreAnterior}}
                        </p>
                    </div>
                @endif

                @if($alumno->esCachimbo())
                    <div class="col-xs-4">
                        <p>
                            <span class="text-bold">Clasificación del estudiante: </span>{{$clase}} ({{$total}}
                            ptos)
                        </p>
                    </div>
                @endif
            </div>
            <div class="row">
                @if(!$alumno->esCachimbo())
                    <div class="col-xs-4">
                        <p>
                            <span class="text-bold">Promedio ponderado del estudiante </span>{{number_format($promedios->promediosemestreanterior,2)}}
                        </p>
                    </div>
                    <div class="col-xs-4">
                        <p>
                            <span class="text-bold">Clasificación del estudiante: </span>{{$clase}} ({{$total}}
                            ptos)
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    </div>
@endsection
