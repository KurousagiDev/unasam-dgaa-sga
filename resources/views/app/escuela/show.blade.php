@extends('layout.principal')
@section('content')
    <div class="fluid" id="app" data-target="#app">
        <div class="col-md-4">
            <div class="panel">
                <div class="pad-all bg-success">
                    <div class="media">
                        <div class="media-left">
                            <img alt="Profile Picture" class="img-md img-circle" src="/images/av3.png">
                        </div>
                        <div class="media-body pad-top">
                            <span class="text-lg text-semibold">{{$escuela->nombre}}</span>

                            <p class="text-sm">{{$escuela->facultad->nombre}}</p>
                        </div>
                    </div>
                </div>
                <hr>
                <p class="mar-all text-muted" style="font-size: 12px">El SGA (Sistema de Gestión Académica)
                    Web de la Univesidad Nacional Santiago Antúnez de
                    Mayolo, a travéz de la Oficina General de Estudios pone a disposición su nueva plataforma web para
                    la gestión académica, haciéndo uso de las últimas tecnologías de información con la finalidad de
                    facilitar, agilizar y auditar la información.
                </p>
                <hr>
                <div class="list-group bg-trans mar-no">
                    <a class="list-group-item list-item-sm" href="{{route('escuela.alumnos.index', [$escuela->id])}}">
                        <span class="label label-primary pull-right">{{$escuela->matriculas_totales}}</span>
                        Alumnos
                    </a>
                    <a class="list-group-item list-item-sm" href="{{route('escuela.alumnos.index', [$escuela->id])}}">
                        <span class="label label-danger pull-right">{{$escuela->cursos()->count()}}</span>
                        Cursos
                    </a>
                    <a class="list-group-item list-item-sm"
                       href="{{route('escuela.asistencia.index', [$escuela->id])}}">
                        <span class="label label-success pull-right">{{$escuela->cursos()->count()}}</span>
                        Reportes de asistencia
                    </a>
                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="panel">
                <div class="pad-all bg-info text-center">

                    <!--Placeholder-->
                    <div id="grafico_matriculas_validadas"
                         data-percent="{{round(100*$escuela->matriculas_validadas / ($escuela->matriculas_totales>0?$escuela->matriculas_totales:1),2)}}"
                         class="pie-title-center">
                        <span class="pie-value">{{round(100*$escuela->matriculas_validadas / ($escuela->matriculas_totales>0?$escuela->matriculas_totales:1),2)}}
                            %</span>
                    </div>

                </div>
                <div class="pad-all text-center">
                    <p class="text-semibold mar-no">Matrículas validadas</p>

                    <p class="text-2x">{{$escuela->matriculas_validadas}} de {{$escuela->matriculas_totales}}</p>

                    <div class="row">
                        <a href="{{route('escuela.matricula.sinpago.index', $escuela)}}" class="btn btn-info btn-block">Ver
                            matriculados sin pago</a>
                    </div>
                </div>
            </div>
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Procesos y reportes</h3>
                </div>
                <div class="list-group bg-trans">
                    @if(!user()->esDecano())
                        <a target="_blank"
                           href="{{route('app.escuela.reportes.orden_merito',[$escuela])}}"
                           class="list-group-item">
                            <div class="media-left pos-rel">
                                <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                                    <i class="pli pli-diploma-2"></i>
                                </div>
                            </div>
                            <div class="media-body">
                                <p class="mar-no">Constancia de Rendimiento Académico</p>
                                <small class="text-muted">Orden de mérito de rendimiento académico acumulado al
                                    2018-II
                                </small>
                            </div>
                        </a>
                    @endif
                    <a target="_blank"
                       href="{{route('escuela.sva.show',[$escuela,$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                <i class="pli pli-data-sharing"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Consultar el uso del SVA por materia</p>
                            <small class="text-muted">Uso del Sistema Virtual de Aprendizaje por cada materia</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('app.escuela.horario.cruces.show',[$escuela,$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                <i class="pli pli-calendar"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Consultar estudiantes con cruce de horario</p>
                            <small class="text-muted">Lista de estuadiantes con cruce de horario en su escuela</small>
                        </div>
                    </a>
                    <a target="_blank"
                       {{--href="{{route('app.escuela.indicadores.gestion_horarios.show',[$escuela,$semestre])}}"--}}
                       href="{{route('app.escuela.indicadores.gestion_horarios.index',[$escuela,$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Indicadores de gestión</p>
                            <small class="text-muted">Indicadores de gestión del director de escuela</small>
                        </div>
                    </a>
                </div>

            </div>

        </div>

        <div class="col-md-3">
            <div class="panel panel-danger panel-colorful">
                <div class="pad-all media">
                    <div class="media-left">
                        <i class="ti-pencil-alt icon-3x icon-fw"></i>
                    </div>
                    <div class="media-body">
                        <p class="h3 text-light mar-no media-heading">{{$escuela->encuestas}}
                            de {{$escuela->matriculas}}</p>
                        <span>Encuestas realizadas</span>
                    </div>
                </div>
                <div class="progress progress-xs progress-success mar-no">
                    <div role="progressbar" aria-valuenow="{{$escuela->pocentaje_encuestas}}" aria-valuemin="0"
                         aria-valuemax="100" class="progress-bar progress-bar-light"
                         style="width: {{$escuela->pocentaje_encuestas}}%"></div>
                </div>
                <div class="pad-all text-sm">
                    <span class="text-semibold">{{$escuela->pocentaje_encuestas}}%</span> Del total de matrículas en el
                    semestre
                </div>
            </div>
            <div class="panel panel-primary panel-colorful">
                <div class="pad-all media">
                    <div class="media-left">
                        <i class="ti-bookmark-alt icon-3x icon-fw"></i>
                    </div>
                    <div class="media-body">
                        <p class="h3 text-light mar-no media-heading">{{$escuela->numero_silabos}}
                            de {{$escuela->cursos}}</p>
                        <span>Silabos</span>
                    </div>
                </div>
                <div class="progress progress-xs progress-dark-base mar-no">
                    <div role="progressbar" aria-valuenow="{{$escuela->porcentaje_silabos}}" aria-valuemin="0"
                         aria-valuemax="100"
                         class="progress-bar progress-bar-light" style="width: {{$escuela->porcentaje_silabos}}%"></div>
                </div>
                <div class="pad-all text-sm bg-trans-dark">
                    <span class="text-semibold">{{$escuela->porcentaje_silabos}}%</span> De sílabos ingresados al
                    sistema
                </div>
            </div>
            <div class="panel panel-bordered-{{$escuela->activo?'success':'danger'}}">
                <div class="text-center pad-top">
                    <p class="text-lg text-bold">
                        <i class="ti-check-box icon-fw icon-2x"></i><br>Escuela {{$escuela->activo?'activa':'no activa'}}
                    </p>
                </div>
            </div>

            <!--===================================================-->

        </div>

        {{--}}
        @include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'pink', 'icon' => 'fa-file', 'text'=>'Directiva 2018-II','desc' => 'Proyecto de Directiva de implementación del semestre académico 2018-II', 'a' => '/encuesta'])
 --}}
    </div>

@endsection

@section('containerclass','aside-bright')
@section('aside')
    <div class="searchbox pad-all">
        <div class="input-group custom-search-form">
            <input type="text" class="form-control" v-model="filtro" placeholder="Filtrar...">
            <span class="input-group-btn">
                    <button class="text-muted" type="button">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
        </div>
    </div>

    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">@{{semestres.length}}</span>Semestres
    </p>
    <!--Family-->
    <div class="list-group bg-trans" id="semestres" style="font-size: 12px">
        <a href="#" class="list-group-item" v-for="semestre in semestres_filtrados | filterBy filtro in 'Semestre'">
            <div class="media-left pos-rel">
                <img class="img-circle img-xs" src="/images/av2.png" alt="Seleccionar">
            </div>
            <div class="media-body">
                <p class="mar-no">@{{semestre.Semestre}}</p>
                <small class="text-muted">@{{semestre.Semestre}}</small>
            </div>
        </a>
    </div>
@endsection
@section('js')
    <script src="{{asset('js/plugins/easypiechart.min.js')}}"></script>
    <script>
        new Vue({
            el: "#container",
            data: {
                semestre: '',
                semestres: [],
                filtro: ''
            },
            ready: function () {
                $("#semestres").niftyOverlay();
                this.cargarSemestres("#semestres");
                this.iniciarGraficoMatriculasValidadas();
            },
            methods: {
                iniciarGraficoMatriculasValidadas: function () {
                    $('#grafico_matriculas_validadas').easyPieChart({
                        barColor: '#ffffff',
                        scaleColor: '#037684',
                        trackColor: '#037684',
                        lineCap: 'round',
                        lineWidth: 8,
                        onStep: function (from, to, percent) {
                            $(this.el).find('.pie-value').text(Math.round(percent) + '%');
                        }
                    });
                }
            },
            computed: {
                semestres_filtrados: function () {
                    if (this.filtro.length < 2)
                        return this.semestres.slice(0, 10);

                    return this.semestres;
                }
            }

        });
    </script>
@endsection
