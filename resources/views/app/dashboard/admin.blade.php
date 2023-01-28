@extends('layout.principal')
@section('title')
    <div class="text-center">
        <h1 class="page-header text-center">Sistema de Gestión Académica</h1>
        <p1 class="text-light text-center">Universidad Nacional Santiago Antúnez de Mayolo</p1>
    </div>
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-6">
            <div class="panel">
                <div class="panel-body text-center clearfix">
                    <div class="col-sm-4 pad-top">
                        <div class="text-lg">
                            <p class="text-5x text-thin text-main">{{$datos->alumnos_matriculados + $datos->docentes + 101}}</p>
                        </div>
                        <p class="text-sm text-bold text-uppercase">Usuarios del SGA</p>
                    </div>
                    <div class="col-sm-8">

                        <button class="btn btn-pink mar-ver">Ver indicadores</button>
                        <p class="text-xs">Indicadores de gestión generales de la Universidad. <br> En el
                            semestre {{config('settings.semestre')}}</p>
                        <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$datos->escuelas_con_cursos}}</span>
                                <p class="text-sm text-muted mar-no">Escuelas</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">11</span>
                                <p class="text-sm text-muted mar-no">Facultades</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$datos->cursos_aperturados}}</span>
                                <p class="text-sm text-muted mar-no">Cursos ofertados</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-success panel-colorful">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Matriculas</p>
                </div>
                <div class="list-group bg-trans pad-btm">
                    <a class="list-group-item"
                       href="{{route('escuela.alumnos.index', [user()->escuelas()->first()->id])}}">
                        <i class="pli-students icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->alumnos_matriculados}}</span>
                        Alumnos
                    </a>
                    <a class="list-group-item" href="{{route('cursos.index')}}">
                        <i class="pli-books icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->cursos_aperturados}}</span>
                        Cursos
                    </a>
                    <a class="list-group-item" href="{{route('escuela.index')}}">
                        <i class="pli-building icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->escuelas_con_cursos}}</span>
                        Escuelas
                    </a>
                </div>
                <div class="pad-btm text-center">
                    <a href="{{route('alumno.index')}}"
                       class="btn btn-success btn-labeled fa fa-search">Buscar alumnos</a>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-info panel-colorful">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Docentes</p>
                </div>
                <div class="list-group bg-trans pad-btm">
                    <a class="list-group-item" href="#">
                        <i class="pli-id-2 icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->docentes_nombrados}}</span>
                        Nombrados
                    </a>
                    <a class="list-group-item" href="#">
                        <i class="pli-paper icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->docentes_contratados}}</span>
                        Contratados
                    </a>
                    <a class="list-group-item" href="#">
                        <i class="pli-professor icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->docentes}}</span>
                        Total
                    </a>
                </div>
                <div class="pad-btm text-center">
                    <a href="{{route('trabajador.index')}}"
                       class="btn btn-info btn-labeled fa fa-search">Buscar docentes</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-5 col-xs-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Procesos y reportes</h3>
                </div>
                <div class="list-group bg-trans">
                    {{--Caraa--}}
                    <a target="_blank"
                       href="{{route('departamento.carga.create', user()->departamentos->first()->id)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Distribución de carga académica</h5>
                            <small class="text-muted">Programar la carga académica a los docentes en este semestre.
                            </small>
                        </div>
                    </a>
                    {{--Cumplimiento--}}
                    <a target="_blank"
                       href="{{route('departamento.cumplimiento.index', user()->departamentos->first()->id)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                <i class="ti-check-box"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Cumplimiento de ingreso de recursos al SGA</h5>
                            <small class="text-muted">Resumen general de docentes que ingresaron datos al SGA</small>
                        </div>
                    </a>
                    {{--Revision--}}
                    <a target="_blank"
                       href="{{route('departamento.formula.index', user()->departamentos->first()->id)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                                <i class="ti-pencil-alt"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Validación de formulas</h5>
                            <small class="text-muted">Comparación entre fórmulas ingresadas y sílabos</small>
                        </div>
                    </a>
                    {{--Alternativas
                    <a target="_blank"
                       href="{{route('departamento.report.alternativas_mismodocente', $departamento)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Alternativas de docentes</h5>
                            <small class="text-muted">Para alumnos que han llevado una misma materia por 3 veces con el mismo docente</small>
                        </div>
                    </a>--}}
                    {{--Carga y horarios--}}
                    <a target="_blank"
                       href="{{route('departamento.carga.index', user()->departamentos()->first()->id)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                <i class="fa fa-table"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar carga y horarios</h5>
                            <small class="text-muted">Carga académica del semestre actual.</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('departamento.asistencia.show',[user()->departamentos->first()->id,$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                <i class="pli  pli-fax"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar el uso del registro de asistencia</h5>
                            <small class="text-muted">Uso del registro de asistencia por docente</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('departamento.asistencia.index',[$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                <i class="pli  pli-folder-block"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar el uso del registro de asistencia por Departamento Académico</h5>
                            <small class="text-muted">Uso del registro de asistencia por Departamento Académico</small>
                        </div>
                    </a>
                    <a target="_blank"
                           href="{{route('departamento.sva.show',[user()->departamentos->first()->id,$semestre])}}"
                           class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                                <i class="pli pli-printer"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar el uso del SVA</h5>
                            <small class="text-muted">Uso del Sistema Virtual de Aprendizaje</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('departamento.sva.index',[$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-dark">
                                <i class="pli pli-big-data"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar el uso del SVA por Departamento Académico</h5>
                            <small class="text-muted">Uso del Sistema Virtual de Aprendizaje por Departamento Académico</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('escuela.sva.show',[user()->escuelas->first()->id,$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                <i class="pli pli-data-sharing"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar el uso del SVA por materia</h5>
                            <small class="text-muted">Uso del Sistema Virtual de Aprendizaje por cada materia</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('escuela.sva.index',[$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                                <i class="pli pli-data-cloud"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar el uso del SVA por Escuela Profesional</h5>
                            <small class="text-muted">Uso del Sistema Virtual de Aprendizaje por Escuela Profesional</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('escuela.horario.cruces.index',array($semestre,'estudiantes'))}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                <i class="pli pli-spell-check"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="mar-no">Consultar cruces de horario por Escuela Profesional</h5>
                            <small class="text-muted">Reporte de estudiantes y matrículas con cruces de horarios por escuela</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @include('home.widgets._widget_mainlink_small', ['size' => 6, 'bg' => 'warning', 'icon' => 'fa-warning', 'text' => 'Riesgo académico', 'desc'=>'Alumnos matriculados por 3ra o 4ta vez durante el semestre ' . $semestre, 'a' => route('riesgo_academico.index')])
        @include('home.widgets._widget_mainlink_small', ['size' => 6, 'bg' => 'info', 'icon' => 'fa-download', 'text' => 'Descargar fotos de los alumnos', 'a' => '/download/2022-1/foto'])
        @include('home.widgets._widget_mainlink_small', ['size' => 6, 'bg' => 'danger', 'icon' => 'fa-download', 'text' => 'Descargar sílabos docentes', 'a' => route('silabo.export', $semestre)])
    </div>
@endsection