@extends('print.layout')
@section('title', $ficha->alumno->apellido_paterno.' '.$ficha->alumno->apellido_materno. ' ' . $ficha->alumno->nombre)
{{--Content--}}
@section('content')
    <div class="container-fluid" style="font-size: 10px">
        <div class="row">
            <div class="col-xs-4">
                <h6 class="text-center">UNIVERSIDAD NACIONAL DE ANCASH<br> "SANTIAGO ANTÚNEZ DE MAYOLO"</h6>
            </div>
            <div class="col-xs-4">

            </div>
            <div class="col-xs-4">
                <h6 class="text-center">UNIDAD DE SERVICIO SOCIAL<br>Y PRESTACIONES</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <h6 class="text-center">OFICINA DE BIENESTAR UNIVERSITARIO<br>Y ASUNTOS ESTUDIANTILES</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4 col-xs-offset-4">
                <h5 class="text-center text-bold">FICHA SOCIO-ECONÓMICA</h5>
            </div>
            <div class="col-xs-4 visible-print">
                <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
            </div>
        </div>
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-primary btn-labeled fa fa-print hidden-print" onclick="print()">
                            Imprimir
                        </button>
                    </div>
                    <h3 class="panel-title">I. DATOS GENERALES</h3>
                </div>
                <div class="panel-body">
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
                                <span class="text-bold">Código: </span> {{$alumno->id}}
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
                                {{--  <span class="text-bold">Edad: </span> {{Carbon::parse($alumno->FechaNacimiento)->diff(Carbon::now())->y}} --}}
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
                <div class="panel-heading">
                    <h3 class="panel-title">II. DATOS GENERALES DE LA FAMILIA</h3>
                </div>
                <div class="panel-body" {{--style="page-break-after: always;"--}}>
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
                                    <tr>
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
                                    <tr>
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
                <div class="panel-heading">
                    <h3 class="panel-title">III. SITUACIÓN ECONÓMICA</h3>
                </div>
                <div class="panel-body">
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
                                <tr>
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
                <div class="panel-heading">
                    <h3 class="panel-title">IV. SITUACIÓN DE VIVIENDA</h3>
                </div>
                <div class="panel-body" style="page-break-after: always;">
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
                <div class="panel-heading">
                    <h3 class="panel-title">V. SITUACIÓN DE SALUD</h3>
                </div>
                <div class="panel-body">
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
                <div class="panel-heading">
                    <h3 class="panel-title">VI. OBSERVACIONES</h3>
                </div>
                <div class="panel-body">
                    <div class="col-xs-12">
                        <p>
                            {{$ficha->observaciones}}
                        </p>
                    </div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">VII. RESUMEN</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Procedencia del estudiante: </span>{{$resumen['procedencia']}}
                                ptos
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Carga familiar de los padres: </span>{{$resumen['carga']}} ptos
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Situación de orfandad: </span>{{$resumen['orfandad']}} ptos
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Situación económica familiar: </span>{{$resumen['economica']}}
                                ptos
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Dependencia económica del estudiante: </span>{{$resumen['dependencia']}}
                                ptos
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Pensión mensual que recibe el estudiante: </span>{{$resumen['pension']}}
                                ptos
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Vivienda del estudiante: </span>{{$resumen['vivienda']}} ptos
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Creditos Matriculados en el ciclo inmediato </span>{{$matriculados}}
                                ptos
                                ({{$matriculados1}} créditos) 2016-1
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Creditos Aprobados en el ciclo anterior </span>{{$aprobados}}
                                ptos
                                ({{$aprobados1}} créditos) {{$semestreAnterior}}
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Promedio ponderado del estudiante </span>{{number_format($promedios->promediosemestreanterior,2)}}
                            </p>
                        </div>
                        <div class="col-xs-3">
                            <p>
                                <span class="text-bold">Clasificación del estudiante: </span>{{$clase}} ({{$total}}
                                ptos)
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
