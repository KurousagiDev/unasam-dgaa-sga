<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Mis documentos</h3>
    </div>
    <div class="row">
        <div class="col-md-12">
            <select class="form-control" id="semestre" name="semestre" v-modeL="semestre">
                <option :value="semestre.Semestre" v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
            </select>
        </div>
    </div>
    <div class="list-group bg-trans">
        {{--Carga Académica--}}
        <a target="_blank" :href="'/trabajador/{{$trabajador->Trabajador}}/carga/'+semestre" class="list-group-item">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                    <i class="ti-file"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Carga académica</p>
                <small class="text-muted">@{{ semestre }}</small>
            </div>
        </a>
        {{--Horario--}}
        <a target="_blank"
           :href="'/trabajador/{{$trabajador->Trabajador}}/horario/'+semestre"
           class="list-group-item">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                    <i class="ti-id-badge"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Horario</p>
                <small class="text-muted">@{{ semestre }}</small>
            </div>
        </a>
        @unless(user()->esConsultas())
            {{--Encuesta--}}
            <a target="_blank"
               :href="'/trabajador/{{$trabajador->Trabajador}}/encuesta/'+semestre"
               class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                        <i class="fa fa-archive"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Encuesta académica</p>
                    <small class="text-muted">@{{ semestre }}</small>
                </div>
            </a>
        @endunless

        @if($trabajador->docente()->count() > 0)
            @unless(user()->esConsultas())
                {{--Legajo--}}
                <a target="_blank"
                   href="{{route('trabajador.docente.index', [$trabajador->Trabajador])}}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-pink">
                            <i class="fa fa-file-pdf-o"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Legajo docente</p>
                        <small class="text-muted">Mi ficha de información docente</small>
                    </div>
                </a>
            @endunless
        @endif
        @if($trabajador->actividad_semestral()->count() > 0)
            {{--40 horas--}}
            <a target="_blank"
               href="{{route('trabajador.actividad_semestral.show', [$trabajador->Trabajador, 'actividad_semestral' => $trabajador->actividad_semestral()->first()->id])}}"
               class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                        <i class="ti-calendar"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Plan de acción semanal</p>
                    <small class="text-muted">Imprimir mi declaración académica semestral</small>
                </div>
            </a>
        @endif
        {{--Reporte de asistencia--}}
       {{-- href="{{route('asistencia.trabajador.reporte.index', [$trabajador->Trabajador, 'semestre' => '2019-0'])}}--}}
        <a :href="'/asistencia/trabajador/{{$trabajador->Trabajador}}/reporte?semestre='+semestre"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-mint">
                    <i class="ti-check-box"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Reportes de asistencia</p>
                <small class="text-muted">Formatos S01, S02 y S03: @{{ semestre }}</small>
            </div>
        </a>
        {{--Regularizar Asistencia

        href="{{route('asistencia.trabajador.reporte.regularizar', $trabajador->Trabajador)}}"
        --}}
{{--@if(user()->administrador())--}}
        <a :href="'/asistencia/trabajador/{{$trabajador->Trabajador}}/regularizar?semestre='+semestre"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                    <i class="ti-write"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Regularizar asistencia</p>
                <small class="text-muted">Ingresar asistencias de sesiones pasadas: @{{ semestre }}</small>
            </div>
        </a>
        {{--@endif--}}
        {{--Reporte de asistencia del docente
        href="{{route('asistencia.trabajador.reporte.asistenciadocente', $trabajador->Trabajador)}}
        --}}
        <a :href="'/asistencia/trabajador/{{$trabajador->Trabajador}}/asistenciaDocente?semestre='+semestre"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                    <i class="fa fa-vcard"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Reporte de asistencia del docente</p>
                <small class="text-muted">@{{semestre}}</small>
            </div>
        </a>
        {{--Regularizar Asistencia--}}
        <a :href="'/trabajador/{{$trabajador->Trabajador}}/carpeta/'+semestre"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                    <i class="fa fa-file"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Carpeta digital docente</p>
                <small class="text-muted">Resumen digital de documentos</small>
            </div>
        </a>
    </div>
</div>