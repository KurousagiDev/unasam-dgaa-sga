@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Reportes de asistencia del docente</h1>
@endsection
@section('content')
    <div class="row" id="app">
        @foreach($cursos as $curso)
            <div class="col-sm-4 col-md-4">
                <div class="panel pos-rel panel-bordered-primary">
                    <div class="pad-all">
                        <div class="media pad-ver">
                            <div class="media-left">
                                <a href="#" class="box-inline">
                                    <div class="icon-wrap icon-wrap-sm icon-circle {{$curso->curso_programado_type=='App\CursoProgramado'?'bg-primary':'bg-danger'}}">
                                        <i class="ti-agenda"></i>
                                    </div>
                                </a>
                            </div>
                            <div class="media-body pad-top">
                                <a href="#" class="box-inline">
                                    <span class="text-lg text-semibold text-main">{{$curso->nombre}}</span>
                                    <p class="text-sm">{{$curso->nombre_escuela}}</p>
                                </a>
                            </div>
                        </div>
                        <p class="pad-btm bord-bt text-sm">Código: {{$curso->curso}},
                            Tipo: {{$curso->curso_programado_type?'Teoría':'Práctica'}}<br> Seccion: {{$curso->seccion}}
                        </p>
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                    @if($curso->tipo_integracion != 'H')
                                        <a href="{{route('asistencia.trabajador.reporte.mostrarasistenciadocente', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                           class="btn btn-sm btn-default btn-hover-mint">
                                            <i class="ti-hand-point-up icon-lg icon-fw"></i>Ver reporte de asistencia docente</a>
                                    @else
                                        <h5>El reporte se visualizará en el curso padre</h5>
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
@endsection