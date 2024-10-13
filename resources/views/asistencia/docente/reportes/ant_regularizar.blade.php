@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Regularizar asistencia</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-sm-8">
            <div class="row">
                @foreach ($cursos as $curso)
                    <div class="col-sm-6">
                        <div class="panel pos-rel panel-bordered-primary">
                            <div class="pad-all">
                                <div class="media pad-ver">
                                    <div class="media-left">
                                        <a href="#" class="box-inline">
                                            <div
                                                class="icon-wrap icon-wrap-sm icon-circle {{ $curso->curso_programado_type == 'App\CursoProgramado' ? 'bg-primary' : 'bg-danger' }}">
                                                <i class="ti-agenda"></i>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="media-body pad-top">
                                        <a href="#" class="box-inline">
                                            <span class="text-lg text-semibold text-main">{{ $curso->nombre }}</span>
                                            <p class="text-sm">{{ $curso->nombre_escuela }}</p>
                                        </a>
                                    </div>
                                </div>
                                <p class="pad-btm bord-bt text-sm">Código: {{ $curso->curso }},
                                    Tipo: {{ $curso->curso_programado_type ? 'Teoría' : 'Práctica' }}<br> Seccion:
                                    {{ $curso->seccion }}
                                </p>
                                <div class="text-center pad-to">
                                    <div class="row">
                                        <div class="btn-group">
                                            @if ($curso->tipo_integracion != 'H')
                                                @if (user()->administrador())
                                                    <a href="{{ route('asistencia.curso.reprogramacion.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type, 'tipo_sesion' => $curso->tipo]) }}"
                                                        class="btn btn-sm btn-default btn-hover-info">
                                                        <i class="pli-pen-4 icon-lg icon-fw"></i>Reprogramación</a>
                                                @endif
                                                <a href="{{ route('asistencia.curso.s02.regularizar', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type]) }}"
                                                    class="btn btn-sm btn-default btn-hover-primary">
                                                    <i class="pli-consulting icon-lg icon-fw"></i>Regularizar asistencia</a>
                                            @else
                                                <h5>No puede regularizar las asistencias de un curso hijo. Regularízelas en
                                                    el
                                                    curso padre</h5>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!---------------------------------->


                    </div>
                @endforeach
            </div>
        </div>
        @if (user()->administrador())
            <div class="col-sm-4">
                <div class="panel">
                    <div class="panel-heading">
                        <h3 class="panel-title">Información</h3>
                    </div>
                    <div class="panel-body">
                        <p>En esta sección se muestra los cursos que tiene a cargo, para registrar la asistencia de los
                            estudiantes.</p>
                        <p>Seleccione el curso que desea registrar la asistencia. Solo aparecerán los cursos en los que
                            tiene
                            clases en este momento.</p>
                        <hr>
                        <h4>Corrección detallada</h4>
                         <a href="{{ route('asistencia.trabajador.status.index', $docente->Trabajador) }}">
                            <button class="btn btn-primary">Ir a detalles</button>
                        </a>
                        <hr>
                        <h4>¿Problemas?</h4>
                        <p>Si tiene problemas al acceder al registro de asistencia, y no puede abrir el módulo, haga click
                            en el
                            botón reparar para intentar corregir el problema.</p>
                       
                            <a href="{{ route('asistencia.trabajador.reparar', $docente->Trabajador) }}">
                                <button class="btn btn-primary">Reparar</button>
                            </a>
                        <p class="mar-top">Si no está corregido, es posible que necesite reiniciar la asistencia del
                            docente. Esto eliminará cualquier asistencia registrada y volverá a programar el registro de
                            asistencia para el docente</p>
                        <form action="{{ route('asistencia.trabajador.reiniciar', $docente->Trabajador) }}"
                            onsubmit="return confirm('¿Realmente quiere reiniciar?')">
                            <label for="">Fecha de inicio de semestre</label>
                            <input type="date" class="form-control" name="fecha_inicio">
                            <button type="submit" class="btn btn-danger">Reiniciar</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
