<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Mis documentos</h3>
    </div>
    @if(isset($semestre) && $semestre)
        <div class="row">
            <div class="col-md-12">
                <select class="form-control" id="semestre" name="semestre" v-modeL="semestre">
                    <option :value="semestre.Semestre" v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
                </select>
            </div>
        </div>
    @endif
    <div class="list-group bg-trans">
        {{--RCI--}}
            <a target="_blank" href="{{route('alumno.rci.show', $alumno)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                        <i class="ti-file"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">RCI</p>
                    <small class="text-muted">Record Curricular Integral</small>
                </div>
            </a>
        {{--Consolidado Histórico--}}

        @if(isset($semestre) && $semestre)
            {{--Ficha de Matricula--}}
            <a :href="'/alumno/{{$alumno->getId()}}/'+semestre=='2019-0'?'prematricula':'matricula'+'/'+semestre"
               target="_blank" class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                        <i class="ti-id-badge"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Ficha de Matrícula</p>
                    <small class="text-muted">@{{ semestre }}</small>
                </div>
            </a>
            {{--Horario--}}
            <a :href="'/alumno/{{$alumno->getId()}}/horario/'+semestre"
               target="_blank" class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-mint">
                        <i class="ti-layout"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Horario personalizado</p>
                    <small class="text-muted">Semestre @{{ semestre }}</small>
                </div>
            </a>
            @unless(user()->esConsultas())

                {{--Boleta de notas--}}
                <a :href="'/alumno/{{$alumno->getId()}}/boleta_notas/'+semestre"
                   target="_blank" class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                            <i class="ti-bar-chart"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Boleta de notas</p>
                        <small class="text-muted">Notas finales del semestre @{{ semestre }}</small>
                    </div>
                </a>
                {{--Avance de notas--}}
                <a :href="'/alumno/{{$alumno->getId()}}/nota/'+semestre"
                   target="_blank" class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                            <i class="ti-calendar"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Avance de notas</p>
                        <small class="text-muted">Detalle de notas del semestre @{{ semestre }}</small>
                    </div>
                </a>

                {{--Consolidado Aprobados--}}
                <a :href="'/alumno/{{$alumno->getId()}}/consolidado_notas/'+semestre+'?tipo=historico'"
                   class="list-group-item" target="_blank">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                            <i class="ti-agenda"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Consolidado de notas histórico</p>
                        <small class="text-muted">Todos los cursos</small>
                    </div>
                </a>
                <a :href="'/alumno/{{$alumno->getId()}}/consolidado_notas/'+semestre+'?tipo=aprobados'"
                   class="list-group-item" target="_blank">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                            <i class="ti-check-box"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Consolidado de notas</p>
                        <small class="text-muted">Solo notas aprobatorias</small>
                    </div>
                </a>
                {{--Cursos Faltantes--}}
                <a :href="'/alumno/{{$alumno->getId()}}/cursos_faltantes?semestre='+semestre"
                   class="list-group-item" target="_blank">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-dark">
                            <i class="ti-layout-list-thumb-alt"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Cursos Faltantes</p>
                        <small class="text-muted">Cursos pendientes de aprobar</small>
                    </div>
                </a>
                {{--Asistencias--}}
                <a :href="'/alumno/{{$alumno->getId()}}/inasistencias?semestre='+semestre"
                   class="list-group-item" target="_blank">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-pink">
                            <i class="ti-layout-list-thumb"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Listado de asistencias</p>
                        <small class="text-muted">Mis asistencias @{{ semestre }}</small>
                    </div>
                </a>
            @endunless
        @else
            {{--Ficha de Matricula--}}
            @if(isset($prematricula) && $prematricula)
                <a target="_blank"
                   href="{{route('alumno.prematricula.show', [$alumno, config('settings')->semestre])}}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                            <i class="ti-id-badge"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Constancia de prematrícula</p>
                        <small class="text-muted">{{config('settings')->semestre}}</small>
                    </div>  
                </a>
            @else
                <a target="_blank"
                   href="{{route('alumno.prematricula.show', [$alumno, config('settings')->semestre])}}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                            <i class="ti-id-badge"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Ficha de Matrícula</p>
                        <small class="text-muted">{{config('settings')->semestre}}</small>
                    </div>
                </a>
            @endif
            @unless(user()->esConsultas())
                @unless(isset($prematricula) && $prematricula)
                    {{--Boleta de notas--}}
                    <a target="_blank"
                       href="{{route('alumno.horario.show', [$alumno, config('settings')->semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Horario</p>
                            <small class="text-muted">Mi horario personalizado</small>
                        </div>
                    </a>
                @endunless
                {{--Consolidado Histórico--}}
                <a href="{{route('alumno.consolidado_notas.show', [$alumno, config('settings')->semestre, 'tipo' => 'historico'])}}"
                   class="list-group-item" target="_blank">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                            <i class="ti-agenda"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Consolidado Histórico</p>
                        <small class="text-muted">Consolidado de notas histórico</small>
                    </div>
                </a>
                {{--Consolidado Aprobados--}}
                <a href="{{route('alumno.consolidado_notas.show', [$alumno, config('settings')->semestre, 'tipo' => 'aprobados'])}}"
                   class="list-group-item" target="_blank">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                            <i class="ti-check-box"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Consolidado de notas</p>
                        <small class="text-muted">Solo notas aprobatorias</small>
                    </div>
                </a>
                {{--Asistencias--}}
                    <a href="{{route('alumno.reporteInasistencias',[$alumno,'semestre'=>config('settings')->semestre])}}" class="list-group-item" target="_blank">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-pink">
                                <i class="ti-layout-list-thumb"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Listado de Asistencias</p>
                            <small class="text-muted">Mis asistencias {{config('settings')->semestre}}</small>
                        </div>

                    </a>
            @endunless
        @endif
    </div>
</div>