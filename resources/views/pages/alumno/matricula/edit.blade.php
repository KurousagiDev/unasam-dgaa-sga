@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matricula')

@section('title')
    <h1 class="page-header text-overflow">Matrícula</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{route('alumno.matricula.create',[$alumno->alumno])}}">Matrícula</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-{{$alumno->Activo?'primary':'danger panel-overlay-wrap'}} " id="app">
                @unless ($alumno->Activo)
                    <div class="panel-overlay">
                        <div class="panel-overlay-content pad-all unselectable">
                            <span class="panel-overlay-icon text-dark">
                                <i class="fa fa-remove fa-2x"></i>
                            </span>
                            <h4 class="panel-overlay-title">{{$alumno->razon_desactivado}}</h4>
                            <p>Matricula Desactivada
                            </p>
                        </div>
                    </div>
                @endunless

                <div class="panel-heading">
                    <div class="panel-control">
                        @if (guard()=='admin')
                            <button class="btn btn-dark btn-labeled fa fa-adn hidden-print"
                                    v-on:click="verificar(alumno)">
                                Verificar Matrícula
                            </button>
                        @endif
                        <a target="_blank" class="btn btn-mint btn-labeled fa fa-rebel hidden-print"
                           href="{{route('alumno.rci.show',$alumno)}}">RCI</a>
                        <a target="_blank" class="btn btn-mint btn-labeled fa fa-angellist hidden-print"
                           href="{{route('alumno.matricula.show',[$alumno, config('settings')->semestre])}}">Ficha de
                            Matricula</a>
                    </div>
                    <h3 class="panel-title">{{$alumno->Activo?'Matricula':'Matricula Deshabilitada'}}
                        <small>{{$alumno->Activo?'':'El alumno se encuentra inactivo'}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <table class="table table-hover table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th>Curso</th>
                                    <th>Sec-Gp</th>
                                    <th>Nombre del Curso</th>
                                    <th>Ci</th>
                                    <th>Cr</th>
                                    <th>Ti</th>
                                    <th>Vz</th>
                                    <th>++</th>
                                    <th>-</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos_matriculados as $curso)
                                <tr>
                                    <td>{{$curso->cursito}}</td>
                                    <td>{{$curso->seccion." - ".$curso->grupo}}</td>
                                    <td style="text-align: left">{{$curso->nombre}}</td>
                                    <td>{{$curso->ciclo}}</td>
                                    <td>{{$curso->numerocreditos}}</td>
                                    <td>{{$curso->tipocurso}}</td>
                                    <td>{{$curso->vez}}</td>
                                    <td></td>
                                    <td>

                                    </td>
                                </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            @if($alumno->Activo)
                            <input type="hidden" value="{{$alumno}}" id="alumno">
                            <input type="hidden" value="{{$cursos}}" id="cursos">
                            <input type="hidden" value="{{$promedios}}" id="promedios">
                            @endif
                            @unless (guard()=='alumno')
                                @if ($alumno->Activo)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{--<label class="control-label">Semestre:</label>
                                            <select v-model="semestre" class="form-control">
                                                <option v-for="semestre in semestres"
                                                        selected>@{{ semestre.Semestre }}</option>
                                            </select>--}}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Tipo:
                                                <p v-if="tipoMatricula == 'T'" class="text-danger">Recuerde que quitar
                                                    la
                                                    validación puede causar inconsistencias en el horario del alumno
                                                </p>
                                            </label><br>
                                            <label class="form-radio form-icon btn btn-labeled btn-purple form-text active">
                                                <input type="radio" v-model="tipoMatricula" name="tipoMatricula"
                                                       value="P"
                                                       checked="">
                                                Normal
                                            </label>
                                            <label class="form-radio form-icon btn btn-labeled btn-purple form-text">
                                                <input type="radio" v-model="tipoMatricula" name="tipoMatricula"
                                                       value="T">
                                                Quitar validación
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">{{--
                                    <label for="">&nbsp;</label><br>
                                    <button class="btn btn-primary btn-labeled fa fa-search" @click.prevent="change">
                                        Buscar
                                    </button>--}}
                                    </div>
                                @endif
                            @endunless
                        </div>
                        <datosgeneralesalumno :alumno='alumno' :semestre="semestre" :promedios="promedios">
                        </datosgeneralesalumno>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-8">
                                <p>
                                    <span class="text-bold"> Total de Creditos Matriculados:</span> @{{creditosMatriculados}}
                                </p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <div class="col-md-12">
                                <div id="cursos-general" class="tab-pane fade active in">
                                    <h4 class="text-thin">Cursos</h4>
                                    <table id="matricula"
                                           class="table table-bordered table-condensed table-hover"
                                           style="width: 100%">
                                        <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th>Sección - Grupo</th>
                                            <th>Curso</th>
                                            <th>Ciclo</th>
                                            <th class="hidden-xs">Créditos</th>
                                            <th class="hidden-xs">Tipo</th>
                                            <th class="hidden-xs">Vez</th>
                                            <th>Control</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr is="MatriculaCursos" :curso="curso" :alumno='alumno.id'
                                            :semestre="semestre" :creditos="creditosMatriculados"
                                            :ciclominimo="cicloMinimo" :promedios="promedios"
                                            :vezmaxima="vecesMaximas" :tipomatricula="tipoMatricula"
                                            v-for="curso in cursos | orderBy ciclo">
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="alumno.pago" class="panel-overlay">
                        <div class="panel-overlay-content pad-all unselectable">
                            <span class="panel-overlay-icon text-dark">
                                <i class="fa fa-check fa-2x"></i>
                            </span>
                            <h4 class="panel-overlay-title">No se pueden hacer cambios</h4>

                            <p>La matrícula del alumno ya está verificada</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>
    <script src='{{elixir('js/pages/matriculacursos.js')}}'></script>
@endsection