@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de asistencia de estudiantes</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-sm-8">

            <div class="row">
                @foreach ($cursos->whereInLoose('tipo', ['P', 'N']) as $curso)
                    <div class="col-sm-6">
                        <div class="panel pos-rel  panel-bordered-primary">
                            <div class="pad-all">
                                <div class="media pad-ver">
                                    <div class="media-left">
                                        <a href="#" class="box-inline">
                                            <div
                                                class="icon-wrap icon-wrap-xs icon-circle {{ $curso->tipo_sesion == 'P' ? 'bg-success' : 'bg-danger' }}">
                                                <span class="text-2x">&nbsp;{{ $curso->tipo_sesion }}&nbsp;</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="media-body pad-top">
                                        <a href="#" class="box-inline">
                                            <span class="text-lg text-semibold text-main">{{ $curso->nombre_curso }}</span>
                                            <p class="text-sm">{{ $curso->nombre_escuela }}</p>
                                        </a>
                                    </div>
                                </div>
                                <p class="pad-btm bord-bt text-sm">Código: {{ $curso->curso_id }}<br> Seccion:
                                    {{ $curso->seccion }}
                                </p>
                                <div class="text-center pad-to">
                                    <div class="btn-group">
                                        @if ($curso->estado == 'pendiente' || $curso->estado == 'COMPLETADO')
                                            <a href="{{ route('asistencia.trabajador.clase.edit', [
                                                $docente->Trabajador,
                                                $curso->curso_programado_id,
                                                'curso_programado_type' => $curso->curso_programado_type,
                                                'clase_id' => $curso->id,
                                                'tipo' => $curso->tipo,
                                            ]) }}"
                                                class="btn btn-sm btn-default btn-hover-primary">
                                                <i class="pli-consulting icon-lg icon-fw"></i>Registrar asistencia</a>
                                        @else
                                            <div class="alert-danger" style="border-radius: 5px">
                                                {{ decode($curso->estado) }}
                                            </div>
                                        @endif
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
