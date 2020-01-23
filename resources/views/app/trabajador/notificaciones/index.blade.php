@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Notificaciones</h1>
@endsection
@section('breadcrumb')
    <li>{{$trabajador->NombreCompleto}}</li>
    <li class="active">{{$semestre}}</li>
@endsection
@section('content')
    <ul class="sortable-list tasklist list-unstyled">
        @foreach($notificaciones as $notificacion)
            <li id="notificacion-{{$notificacion->id}}" class="task-{{$notificacion->color?:'default'}}"
                style="cursor: default;">
                <p class="text-bold text-main text-sm">{{ucfirst($notificacion->motivo_notificacion)}}</p>
                <p class="">{{$notificacion->mensaje}}

                </p>
                <div class="pad-btm bord-btm">

                    <form method="POST" action="{{route('trabajador.notificaciones.update', [$notificacion->trabajador_id, $notificacion->id])}}">
                        {{csrf_field()}}
                        {{method_field('PATCH')}}
                        <a class="btn btn-labeled btn-{{$notificacion->color}}" href="{{$notificacion->url}}">
                            <i class="btn-label fa fa-external-link"></i>Ir al vínculo</a>
                        <button class="btn btn-default btn-labeled" type="submit" name="corregido" value="1">
                            <i class="btn-label fa fa-check"></i>  Marcar como corregido
                          </button>
                    </form>
                </div>
                <a href="#" class="task-footer">
                    <span class="box-inline">
                        <b>{{$notificacion->notificador?$notificacion->notificador->username:''}}</b>,
                        {{$notificacion->notificador?$notificacion->notificador->NombreCompleto:''}}
                    </span>
                    <span class="box-inline text-sm">
                        <i class="pli-clock icon-fw text-main"></i>{{$notificacion->created_at}}
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
@endsection
@section('js')
    <script></script>
@endsection