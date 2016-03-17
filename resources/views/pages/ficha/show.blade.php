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
                                {{$alumno->apellido_paterno}} {{$alumno->apellido_materno}} {{$alumno->nombre}}</p>
                        </div>
                        <div class="col-xs-4">
                            <p><span class="text-bold">Facultad: </span>{{$alumno->escuela->facultad->nombre}}</p>
                        </div>
                        <div class="col-xs-4">
                            <p><span class="text-bold">Escuela: </span> {{$alumno->escuela->nombre}}</p>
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
                                <span class="text-bold">DNI: </span> {{$alumno->dni}}
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4">
                            <p>
                                <span class="text-bold">Fecha de nacimiento: </span> {{$alumno->fecha_nacimiento}}
                            </p>
                        </div>
                        <div class="col-xs-4">
                            <p>
                                <span class="text-bold">Edad: </span> {{$alumno->fecha_nacimiento->diff(Carbon::now())->y}}
                            </p>
                        </div>
                        <div class="col-xs-4">
                            <p>
                                <span class="text-bold">Sexo: </span> {{$alumno->es_varon?'Masculino':'Femenino'}}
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
                <div class="panel-body" style="page-break-after: always;">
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
                </div>
            </div>

        </div>
    </div>
@endsection
