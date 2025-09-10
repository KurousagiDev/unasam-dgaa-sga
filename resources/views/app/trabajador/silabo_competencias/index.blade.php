@extends('layout.principal')
@section('pagetitle', 'Silabo por Competencias')

{{-- Cabecera --}}
@section('title')
    <div class="row" id="app" data-target="#app">
        <h1 class="page-header text-overflow">Registrar silabo</h1>
        <div class="col-lg-12">

            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <img src="/images/unasam-logo2.png" style="height: 95px">
                        </div>
                        <div class="col-md-8">
                            <p><b>SILABO DE {{ $cursoprogramado->datoscurso->Nombre }}</b></p>
                        </div>
                        @if (user()->administrador())
                            <div class="col-md-2">

                                <div class="checkbox">
                                    <input type="checkbox" v-model="modificable" id="modificable" class="magic-checkbox">
                                    <label for="modificable">Modificar</label>
                                </div>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-8">
                                <p><b>Facultad</b>: {{ $cursoprogramado->escuela->facultad->nombre }}</p>
                            </div>

                            <div class="col-md-6">
                                <p><b>Carrera Profesional:</b> {{ strtoupper($cursoprogramado->escuela->nombre) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <p><b>Semestre Académico:</b> {{ $cursoprogramado->Semestre }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><b>Duración:</b> Fecha de inicio: {{ $duracion->fecha_inicio }}
                                Fecha de término: {{ $duracion->fecha_fin }}</p>
                        </div>
                        <div class="col-md-2">
                            <p><b>Ciclo Académico:</b> {{ $cursoprogramado->datoscurso->ciclo->Ciclo }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <p><b>Código de curso:</b> {{ $cursoprogramado->datoscurso->Curso }}</p>
                        </div>
                        <div class="col-md-3">
                            <p><b>Crédito(s):</b> {{ $cursoprogramado->datoscurso->NumeroCreditos }}</p>
                        </div>
                        <div class="col-md-5">
                            <p>
                                <b>Requisitos:</b> {{ implode($cursoprogramado->datoscurso->prerequisitos->pluck('CursoPre')->toArray(), ', ') }}
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <p><b>Sección:</b> {{ $cursoprogramado->Seccion }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><b>Extensión horaria:</b> Teoría : {{ $cursoprogramado->datoscurso->HorasTeoria }}
                                Practica: {{ $cursoprogramado->datoscurso->HorasPractica }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <p><b>Docente:</b> {{ encode($trabajador->NombreCompleto) }}</p>
                        </div>
                        <div class="col-md-2">
                            <p><b>Condición:</b> {{ $trabajador->condicion->Descripcion }}</p>
                        </div>
                        <div class="col-md-2">
                            <p><b>Categoría:</b> {{ $trabajador->categoria->Descripcion }}</p>
                        </div>
                        <div class="col-md-2">
                            <p><b>Dedicación:</b> {{ $trabajador->dedicacion->Descripcion }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <p><b>Email:</b> {{ $trabajador->Email }}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="panel">
                <!-- Bubble Numbers Form Wizard -->
                <div id="demo-step-wz">
                    <div class="wz-heading wz-w-label bg-info">
                        <!--Progress bar-->
                        <div class="progress progress-xs">
                            <div style="width: 0%; margin: 0px 12.5%;" class="progress-bar progress-bar-dark"></div>
                        </div>
                        <!--Nav-->
                        <ul class="wz-steps wz-icon-bw wz-nav-off text-lg">
                            <li class="col-xs-2 active">
                                <a data-toggle="tab" href="#demo-step-tab1" aria-expanded="true">
                                    <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
                                        <span class="wz-icon icon-txt text-bold">1</span>
                                        <i class="wz-icon-done psi-like"></i>
                                    </span>
                                    <small class="wz-desc box-block text-semibold">Sumilla</small>
                                </a>
                            </li>
                            <li class="col-xs-2">
                                <a data-toggle="tab" href="#demo-step-tab2">
                                    <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
                                        <span class="wz-icon icon-txt text-bold">2</span>
                                        <i class="wz-icon-done psi-like"></i>
                                    </span>
                                    <small class="wz-desc box-block text-semibold">Programación y Evaluación</small>
                                </a>
                            </li>
                            <li class="col-xs-3">
                                <a data-toggle="tab" href="#demo-step-tab3">
                                    <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
                                        <span class="wz-icon icon-txt text-bold">3</span>
                                        <i class="wz-icon-done psi-like"></i>
                                    </span>
                                    <small class="wz-desc box-block text-semibold">Procedimientos de Evaluación</small>
                                </a>
                            </li>
                            <li class="col-xs-3">
                                <a data-toggle="tab" href="#demo-step-tab4">
                                    <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
                                        <span class="wz-icon icon-txt text-bold">4</span>
                                        <i class="wz-icon-done psi-like"></i>
                                    </span>
                                    <small class="wz-desc box-block text-semibold">Investigación Informativa y Consejería
                                    </small>
                                </a>
                            </li>
                            <li class="col-xs-2">
                                <a data-toggle="tab" href="#demo-step-tab5">
                                    <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
                                        <span class="wz-icon icon-txt text-bold">5</span>
                                        <i class="wz-icon-done psi-like"></i>
                                    </span>
                                    <small class="wz-desc box-block text-semibold">Bibliografía</small>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!--Form-->
                    <form class="form-horizontal">
                        <input type="hidden" id="ruta_datos"
                               value="{{ route('trabajador.silabo_competencias.store', [$trabajador->Trabajador, 'cursoprogramado' => $cursoprogramado, 'duracion' => $duracion->id]) }}">
                        <div class="panel-body">
                            <div class="tab-content">
                                <input type="hidden" id="silabo" value="{{ $cursoprogramado2 }}">

                                <!--First tab-->
                                <div id="demo-step-tab1" class="tab-pane active in">
                                    @if($curricula && $curricula->Vigente)
                                    <div class="row">
                                        <div class="col-md-8 col-md-offset-2">
                                            <div class="alert alert-mint">
                                                <b>No se pudieron detectar las capacidades de este curso automáticamente</b>. <br>
                                                 Puede ingresarlas a continuación, recuerde que podrá editarlas más adelante y que serán actualizadas en un tiempo prudente. 
                                                 <br>
                                                 <br>
                                                 <b>Todos los datos de esta página son requeridos.</b>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="col-lg-2 control-label"><b>Resumen</b></label>
                                        <div class="col-lg-6">
                                            <textarea class="form-control z-depth-1" v-model="silabo.resumen" cols="20"
                                                      rows="5" :disabled="modificable"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-lg-3 control-label"><b>Relación con el perfil del
                                                egresado: </b></label>
                                        <label class="col-lg-2 control-label"><b>Tipo de competencia</b></label>
                                        <div class="col-lg-2">
                                            <select class="form-control" v-model="silabo.tipocompetencia" :disabled="modificable">

                                                @foreach ($tipocompetencia as $tipo)
                                                    <option value="{{ $tipo->id }}">{{ encode($tipo->descripcion) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-1 control-label"><b>Competencia:</b></label>
                                        <div class="col-lg-4">
                                            <textarea class="form-control z-depth-1" v-model="silabo.competencia"
                                                      cols="20"
                                                      rows="5" :disabled="modificable"></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-lg-3 control-label"><b>Unidad de Competencia</b></label>
                                        <div class="col-lg-4">
                                            <textarea class="form-control z-depth-1" v-model="silabo.unidadcompetencia"
                                                      cols="20"
                                                      rows="5" :disabled="modificable"></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-lg-3 control-label"><b>Capacidades</b></label>
                                            <div class="col-lg-4">
                                                <button class="btn btn-xs btn-primary btn-labeled fa fa-plus"
                                                        @click="agregarCapacidad" type="button" :disabled="modificable">
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row" v-for="capacidad in silabo.capacidades" style="padding-top: 5px">
                                            <div class="col-md-5 col-md-offset-3">
                                                <input type="text" placeholder="capacidad" v-model="capacidad.capacidad"
                                                       class="form-control" :disabled="modificable">
                                            </div>
                                            <div class="col-md-4">
                                                <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                        @click.prevent="silabo.capacidades.$remove(capacidad)" :disabled="modificable">Eliminar
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-lg-3 control-label"><b>Problemas que resuelve</b></label>
                                            <div class="col-lg-4">
                                                <button class="btn btn-xs btn-primary btn-labeled fa fa-plus"
                                                        v-on:click="agregarProblema" type="button">
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row" v-for="problema in silabo.problemas" style="padding-top: 5px">
                                            <div class="col-md-5 col-md-offset-3">
                                                <input type="text" placeholder="problema" v-model="problema.problema"
                                                       class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                        v-on:click.prevent="silabo.problemas.$remove(problema)">Eliminar
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!--Second tab-->
                                <div id="demo-step-tab2" class="tab-pane fade">
                                    <div class="form-group">
                                        <label class="col-lg-3 control-label"><b>Unidades</b></label>

                                        <div class="col-md-4">
                                            <button class="btn btn-xs btn-info btn-labeled fa fa-plus"
                                                    v-on:click.prevent="agregarUnidad()" :disabled="modificable">Agregar
                                            </button>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12" v-for="(numunidad,unidad) in silabo.unidades">
                                                <table class="table table-responsive table-bordered">
                                                    <thead>
                                                        <tr>Unidad Didáctica @{{ numunidad + 1 }}:
                                                            <input type="text" class="form-control" v-model="unidad.nombre"
                                                                   placeholder="Nombre de Unidad" required>
                                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                                    v-on:click.prevent="silabo.unidades.$remove(unidad)" :disabled="modificable">
                                                                Eliminar
                                                                Unidad
                                                            </button>
                                                        </tr>
                                                        <tr>
                                                            <th width="10%">Semana
                                                                <button class="btn btn-xs btn-info btn-labeled fa fa-plus"
                                                                        v-on:click.prevent="agregarSemana(unidad)">Agregar
                                                                </button>
                                                            </th>
                                                            <th width="15%">Saber</th>
                                                            <th width="15%">Saber hacer</th>
                                                            <th width="15%">Saber ser</th>
                                                            <th width="22%">Actividad(es) de aprendizaje</th>
                                                            <th width="22%">Recurso(s)</th>
                                                            <th width="22%">Control</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(index,semana) in unidad.semanas">
                                                            <td>
                                                                <div class="form-group">
                                                                    <input type="text" class="form-control"
                                                                           v-model="semana.semana"
                                                                           :value="obtenerNumero(numunidad, index)"
                                                                           disabled="true" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="semana.saber"
                                                                              placeholder="Saber" required></textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="semana.saberHacer"
                                                                              placeholder="Saber Hacer" required></textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="semana.saberSer"
                                                                              placeholder="Saber ser" required></textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="semana.actividad"
                                                                              placeholder="Actividades de aprendizaje" required>

                                                            </textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="semana.recurso"
                                                                              placeholder="Recurso(s)" required>

                                                            </textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                                        v-on:click.prevent="unidad.semanas.$remove(semana)">
                                                                    Eliminar Semana
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--Third tab-->
                                <div id="demo-step-tab3" class="tab-pane">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <table class="table table-responsive table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th width="10%">Unidad</th>
                                                            <th width="20%">Indicadores de Evaluación</th>
                                                            <th width="20%">Instrumento(s)</th>
                                                            <th width="20%">Procedimiento</th>
                                                            <th width="20%">Evidencia</th>
                                                            <th width="15%">Peso</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(index,unidad) in silabo.unidades">
                                                            <td>
                                                                <div class="form-group">
                                                                    <input type="text" class="form-control"
                                                                           v-model="unidad.numero"
                                                                           :value="index + 1" required disabled="true">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="unidad.indicador"
                                                                              placeholder="Indicadores de evaluación" required>
                                                            </textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="unidad.instrumento"
                                                                              placeholder="Procedimiento" required>
                                                            </textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="unidad.procedimiento"
                                                                              placeholder="Instrumento" required>
                                                            </textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control z-depth-1" cols="20"
                                                                              rows="5" v-model="unidad.evidencia"
                                                                              placeholder="Evidencia" required>
                                                            </textarea>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <input class="form-control z-depth-1" cols="20" type="number"
                                                                           rows="5" v-model="unidad.peso"
                                                                           placeholder="Peso" required>
                                                                    </input>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-ld-3">
                                                <a target="_blank"
                                                   href="{{ route('trabajador.formula.create', $trabajador->Trabajador) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i class="pli-pen-4 icon-lg icon-fw"></i>Ingreso de formulas</a></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--Fourth tab-->
                                <div id="demo-step-tab4" class="tab-pane">
                                    <div class="form-group">
                                        <label class="col-lg-3 control-label"><b>Investigación formativa</b></label>
                                        <div class="col-lg-4">
                                            <textarea class="form-control z-depth-1" v-model="silabo.investigacion"
                                                      cols="20"
                                                      rows="5" required></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-lg-3 control-label"><b>Responsabilidad social</b></label>
                                        <div class="col-lg-4">
                                            <textarea class="form-control z-depth-1" v-model="silabo.responsabilidad"
                                                      cols="20"
                                                      rows="5" required></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-lg-3 control-label"><b>Consejería/tutoría</b></label>
                                        <div class="col-lg-4">
                                            <textarea class="form-control z-depth-1" v-model="silabo.consejeria" cols="20"
                                                      rows="5" required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!--five tab-->
                                <div id="demo-step-tab5" class="tab-pane mar-btm">
                                    <!-- Book Selector Section -->
                                    <div class="panel panel-bordered-primary">
                                        <div class="panel-heading">
                                            <div class="panel-title"><i class="fa fa-book"></i> Selector de Libros</div>
                                        </div>
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="control-label text-semibold">Seleccionar libros de la biblioteca:</label>
                                                        <select class="form-control input-lg" v-model="selectedBook" @change="agregarLibroSeleccionado">
                                                            <option value="">-- Seleccionar libro de la biblioteca --</option>
                                                            <optgroup label="📚 Libros de la Escuela">
                                                                @foreach($schoolBooks as $book)
                                                                    <option value="school-{{ $book->biblionumber }}">{{ $book->title }} - {{ $book->author }}</option>
                                                                @endforeach
                                                            </optgroup>
                                                            <optgroup label="📖 Libros del Curso">
                                                                @foreach($courseBooks as $book)
                                                                    <option value="course-{{ $book->biblionumber }}">{{ $book->title }} - {{ $book->author }}</option>
                                                                @endforeach
                                                            </optgroup>
                                                        </select>
                                                        <p class="help-block">Seleccione un libro de la biblioteca para agregarlo automáticamente a la bibliografía</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Manual Entry Section -->
                                        <div class="panel-heading">
                                            <div class="panel-title"><i class="fa fa-edit"></i> Entrada Manual de Referencias</div>
                                        </div>
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group text-center">
                                                        <label class="control-label text-semibold">Referencia Bibliográfica</label>
                                                        <br>
                                                        <button class="btn btn-sm btn-success btn-labeled" v-on:click.prevent="agregarLibro()">
                                                            <span class="btn-label"><i class="fa fa-plus"></i></span>
                                                            Agregar Libro
                                                        </button>
                                                        <p class="help-block">Para libros, revistas, tesis, etc.</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group text-center">
                                                        <label class="control-label text-semibold">Referencia Electrónica</label>
                                                        <br>
                                                        <button class="btn btn-sm btn-primary btn-labeled" v-on:click.prevent="agregarPagina()">
                                                            <span class="btn-label"><i class="fa fa-plus"></i></span>
                                                            Agregar Web
                                                        </button>
                                                        <p class="help-block">Para páginas web, documentos digitales, etc.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Bibliography Display Section -->
                                    <div class="panel panel-info" v-if="silabo.libros.length > 0">
                                        <div class="panel-heading">
                                            <h3 class="panel-title"><i class="fa fa-list-alt"></i> Referencias Bibliográficas Agregadas</h3>
                                        </div>
                                        <div class="panel-body">
                                            <div class="row" v-for="(index, libro) in silabo.libros">
                                                <div class="col-md-12">
                                                    <div class="well well-sm">
                                                        <div class="row">
                                                            <div class="col-md-1">
                                                                <span class="badge badge-primary">@{{ index + 1 }}</span>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <div class="form-group">
                                                                    <label class="sr-only">Referencia bibliográfica</label>
                                                                    <textarea class="form-control" rows="2" 
                                                                            placeholder="Ingrese la referencia bibliográfica completa..."
                                                                            v-model="libro.referencia" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button class="btn btn-sm btn-danger btn-block" 
                                                                        v-on:click.prevent="silabo.libros.$remove(libro)">
                                                                    <i class="fa fa-trash"></i> Eliminar
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Electronic References Display Section -->
                                    <div class="panel panel-warning" v-if="silabo.paginas.length > 0">
                                        <div class="panel-heading">
                                            <h3 class="panel-title"><i class="fa fa-globe"></i> Referencias Electrónicas Agregadas</h3>
                                        </div>
                                        <div class="panel-body">
                                            <div class="row" v-for="(index, pagina) in silabo.paginas">
                                                <div class="col-md-12">
                                                    <div class="well well-sm">
                                                        <div class="row">
                                                            <div class="col-md-1">
                                                                <span class="badge badge-warning">@{{ index + 1 }}</span>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <div class="form-group">
                                                                    <label class="sr-only">Referencia electrónica</label>
                                                                    <textarea class="form-control" rows="2" 
                                                                            placeholder="Ingrese la URL o referencia electrónica completa..."
                                                                            v-model="pagina.referenciaelectronica" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button class="btn btn-sm btn-danger btn-block" 
                                                                        v-on:click.prevent="silabo.paginas.$remove(pagina)">
                                                                    <i class="fa fa-trash"></i> Eliminar
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Empty State Messages -->
                                    <div v-if="silabo.libros.length === 0 && silabo.paginas.length === 0" class="text-center">
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i>
                                            <strong>Sin referencias agregadas.</strong> 
                                            Utilice el selector de libros o los botones de entrada manual para agregar referencias bibliográficas.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Footer button-->
                            <div class="panel-footer text-right">
                                <div class="box-inline">
                                    <button type="button" class="previous btn btn-info disabled">Anterior</button>
                                    <button type="button" class="next btn btn-info">Siguiente</button>
                                    <button type="button" @click="guardarSilabo" class="finish btn btn-info" disabled=""
                                            style="display: none;">
                                        Guardar Silabo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!--===================================================-->
                <!-- End Bubble Numbers Form Wizard -->
                <div class="panel text-center">
                    <button type="button" @click="guardarSilabo" class="btn btn-info">
                        Guardar Silabo
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="/js/plugins/wizard_components.js"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                silabo: {
                    resumen: '',
                    tipocompetencia: 1,
                    competencia: '',
                    unidadcompetencia: '',
                    consejeria: '',
                    investigacion: '',
                    responsabilidad: '',
                    capacidades: [],
                    problemas: [],
                    unidades: [],
                    libros: [],
                    paginas: []
                },
                selectedBook: '',
                schoolBooks: {!! json_encode($schoolBooks) !!},
                courseBooks: {!! json_encode($courseBooks) !!},
                c: 0,
                modificable: {{$curricula->Vigente?'false':'true'}},
                cargando: false,
            },
            ready: function() {
                this.silabo = JSON.parse($('#silabo').val());
                /*this.silabo2 = JSON.parse($('#silabo2').val());
                this.silabo.capacidades=this.silabo2.capacidades;
                this.silabo.problemas=this.silabo2.problemas;
                this.silabo.unidades=this.silabo2.unidades;
                */
                $("#app").niftyOverlay();
            },
            methods: {
                agregarCapacidad: function() {
                    this.silabo.capacidades.push({
                        capacidad: ''
                    });
                },
                agregarProblema: function() {
                    this.silabo.problemas.push({
                        problema: ''
                    });
                },
                agregarUnidad: function() {
                    this.silabo.unidades.push({
                        unidad: '',
                        semanas: [],
                        nombre: '',
                        numero: 0,
                        indicador: '',
                        procedimiento: '',
                        instrumento: '',
                        evidencia: '',
                        peso: '1'
                    });
                },
                agregarSemana: function(unidad) {
                    let c = 0;

                    for (let u in this.silabo.unidades) {
                        console.log(this.silabo.unidades[u].semanas);
                        for (let semana in this.silabo.unidades[u].semanas) {
                            c++;
                        }
                    }
                    if (c == 16) {
                        swal('Alerta', 'No se puede agregar mas de 16 semanas', 'error');
                        return
                    }
                    unidad.semanas.push({
                        saber: '',
                        saberHacer: '',
                        saberSer: '',
                        actividad: '',
                        recurso: ''
                    });
                },
                agregarLibro: function() {
                    this.silabo.libros.push({
                        referencia: ''
                    });
                },
                agregarLibroSeleccionado: function() {
                    if (this.selectedBook === '') return;
                    
                    let [tipo, biblionumber] = this.selectedBook.split('-');
                    let libro = null;
                    
                    if (tipo === 'school') {
                        libro = this.schoolBooks.find(b => b.biblionumber == biblionumber);
                    } else if (tipo === 'course') {
                        libro = this.courseBooks.find(b => b.biblionumber == biblionumber);
                    }
                    
                    if (libro) {
                        let referencia = `${libro.author} (${libro.año || 'S.A.'}). ${libro.title}. ${libro.editorial || 'S.E.'}.`;
                        if (libro.ciudad) {
                            referencia += ` ${libro.ciudad}.`;
                        }
                        
                        this.silabo.libros.push({
                            referencia: referencia
                        });
                        
                        this.selectedBook = ''; // Reset selection
                    }
                },
                agregarPagina: function() {
                    this.silabo.paginas.push({
                        referenciaelectronica: ''
                    });
                },
                guardarSilabo: function() {
                    var ruta = $("#ruta_datos").val();
                    $("#app").niftyOverlay('show');
                    this.cargando = true;
                    this.$http.post(ruta, {
                        silabo: this.silabo
                    }).then(function(response) {
                        $("#app").niftyOverlay('hide');
                        this.cargando = false;
                        this.notify('success', 'Completado', '');
                        window.location = '/trabajador/{{ $trabajador->Trabajador }}/silabo';
                    }).catch(function(response) {
                        this.notify('danger', response.data, '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                obtenerNumero: function(numunidad, index) {
                    let c = 1;

                    for (unidad in this.silabo.unidades) {
                        console.log(this.silabo.unidades[unidad].semanas);
                        for (semana in this.silabo.unidades[unidad].semanas) {
                            console.log(unidad + ' -- ' + numunidad);
                            console.log(semana + ' -- ' + index);
                            if (unidad == numunidad && index == semana) {
                                return c;
                            }
                            c++;
                        }
                    }
                    return c;
                }
            }
        })

        $('#demo-step-wz').bootstrapWizard({
            tabClass: 'wz-steps',
            nextSelector: '.next',
            previousSelector: '.previous',
            onTabClick: function(tab, navigation, index) {
                return false;
            },
            onInit: function() {
                $('#demo-step-wz').find('.finish').hide().prop('disabled', true);
            },
            onTabShow: function(tab, navigation, index) {
                var $total = navigation.find('li').length;
                var $current = index + 1;
                var $percent = (index / $total) * 100;
                var wdt = 100 / $total;
                var lft = wdt * index;
                var margin = (100 / $total) / 2;
                $('#demo-step-wz').find('.progress-bar').css({
                    width: $percent + '%',
                    'margin': 0 + 'px ' + margin + '%'
                });

                // If it's the last tab then hide the last button and show the finish instead
                if ($current >= $total) {
                    $('#demo-step-wz').find('.next').hide();
                    $('#demo-step-wz').find('.finish').show();
                    $('#demo-step-wz').find('.finish').prop('disabled', false);
                } else {
                    $('#demo-step-wz').find('.next').show();
                    $('#demo-step-wz').find('.finish').hide().prop('disabled', true);
                }
            }
        });
    </script>
@endsection
