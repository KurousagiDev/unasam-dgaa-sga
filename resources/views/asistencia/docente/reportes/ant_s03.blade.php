@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Sesiones o grupos</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        @foreach ($grupo as $grup)
            <div class="col-sm-4 col-md-4">

                <div class="panel pos-rel  panel-bordered-primary">

                    <div class="pad-all">
                        <div class="media pad-ver">
                            <div class="media-left">
                                <a href="#" class="box-inline">
                                    <div class="icon-wrap icon-wrap-xs icon-circle bg-mint">
                                        <i class="ti-layout-list-thumb"></i>
                                    </div>
                                </a>
                            </div>
                            <div class="media-body pad-top">
                                <a href="#" class="box-inline">
                                    <span class="text-lg text-semibold text-main">{{ utf8_encode($datos_curso->Nombre) }}</span>
                                    <p class="text-sm"> {{ $nombre_esc->nombre }}</p>
                                </a>
                            </div>
                        </div>
                        <p class="pad-btm bord-bt text-sm">Código: {{ utf8_encode($datos_curso->Curso) }}<br> Grupo: {{ $grup->Grupo }}
                        </p>
                        <div class="text-center pad-to">
                            <div class="btn-group">

                                <a href="{{ route('asistencia.curso.s03.mostrar', [
                                    $grup->Curso,
                                    'seccion' => $grup->Seccion,
                                    'curricula' => $grup->Curricula,
                                    'escuela' => $grup->Escuela,
                                    'semestre' => $grup->Semestre,
                                    'grupo' => $grup->Grupo,
                                ]) }}"
                                   class="btn btn-sm btn-default btn-hover-primary">
                                    <i class="pli-consulting icon-lg icon-fw"></i>Formato S03</a>

                                @if(user()->administrador())
                                <a href="{{ route('asistencia.curso.s03.mostrar', [
                                    $grup->Curso,
                                    'seccion' => $grup->Seccion,
                                    'curricula' => $grup->Curricula,
                                    'escuela' => $grup->Escuela,
                                    'semestre' => $grup->Semestre,
                                    'grupo' => $grup->Grupo,
                                    'alt' => 1,
                                ]) }}"
                                   class="btn btn-sm btn-default btn-hover-primary">
                                    <i class="pli-consulting icon-lg icon-fw"></i>Formato S03 alternativa</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!---------------------------------->


            </div>
        @endforeach
    </div>
@endsection
