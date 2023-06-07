@extends('layout.principal')
@section('title')
    <hr class="new-section-sm bord-no mar-no">
    <div class="text-center">
        <h3>Distribución de carga académica</h3>
        <p class="text-light">{{ $departamento->nombre }}</p>
    </div>
    <hr class="new-section-md bord-no  mar-no">
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-body text-center">
                    <div class="pad-ver mar-top text-main"><i class="pli-tablet icon-4x"></i></div>
                    <p class="text-lg text-semibold mar-no text-main">Consultar requerimientos de materias</p>
                    <p class="text-muted"></p>
                    <p class="text-sm">Consultar e imprimir los requerimientos de materias realizados por las
                        direcciones de escuela.</p>
                    <a href="{{ route('departamento.requerimiento_materia.index', $departamento->id) }}"
                       class="btn btn-primary mar-ver">Ver ahora</a>
                </div>
            </div>
        </div>
        @if (user()->can('registrar_carga', user()->departamentos->first()))
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-body text-center">
                        <div class="pad-ver mar-top text-main"><i class="pli-notepad icon-4x"></i></div>
                        <p class="text-lg text-semibold mar-no text-main">Asignar carga académica</p>
                        <p class="text-muted"></p>
                        <p class="text-sm">Ir al módulo de programación de carga para asignar e imprimir la carga a los
                            docentes.</p>
                        <a href="{{ route('departamento.cargas.create', $departamento->id) }}" class="btn btn-primary mar-ver">Ir ahora</a>
                        @if (user()->administrador())
                            <a href="{{ route('departamento.carga.create', $departamento->id) }}" class="btn btn-primary mar-ver">Ir ahora (antiguo módulo)</a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-body text-center">
                    <div class="pad-ver mar-top text-main"><i class="pli-printer icon-4x"></i></div>
                    <p class="text-lg text-semibold mar-no text-main">Imprimir carga académica</p>
                    <p class="text-muted"></p>
                    <p class="text-sm">Consultar e imprimir el reporte de carga académica y horarios docentes.</p>
                    <a href="{{ route('departamento.carga.index', $departamento->id) }}" class="btn btn-primary mar-ver">Ver
                        ahora</a>
                </div>
            </div>
        </div>
    </div>
    @if (user()->can('cambiarDocenteEnCarga', 'App\DepartamentoAcademico'))
        <div class="row">
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-body text-center">
                        <div class="pad-ver mar-top text-main"><i class="pli-printer icon-4x"></i></div>
                        <p class="text-lg text-semibold mar-no text-main">Cambio de carga académica</p>
                        <p class="text-muted"></p>
                        <p class="text-sm">Cambiar el docente asignado a la carga académica.</p>
                        <a href="{{ route('departamentos.carga.cambios.index') }}" class="btn btn-primary mar-ver">Ir ahora</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
