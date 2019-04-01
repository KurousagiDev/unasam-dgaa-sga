@extends('layout.principal')
@section('content')
    <div class="fluid" id="app" data-target="#app">
        <div class="col-md-4">
            <div class="panel">
                <div class="pad-all bg-info">
                    <div class="media">
                        <div class="media-left">
                            <img alt="Profile Picture" class="img-md img-circle" src="/images/av3.png">
                        </div>
                        <div class="media-body pad-top">
                            <span class="text-lg text-bold">Solución de Inteligencia de Negocios</span>
                            <hr>
                            <span class="text-light text-semibold">{{$escuela->nombre}}</span>
                            <p class="text-sm">{{$escuela->facultad->nombre}}</p>
                        </div>
                    </div>
                </div>
                <hr>
                <p class="mar-all text-muted" style="font-size: 12px"> La inteligencia de negocios se define como el
                    soporte que cubre el conjunto de estrategias y herramientas
                    enfocadas a la administración y creación de conocimiento mediante
                    el análisis de datos existentes en una organización o empresa que
                    apoya a los tomadores de decisiones con la información correcta,
                    en el momento y lugar correcto.
                </p>
                <hr>
            </div>
        </div>

        <div class="col-md-4">

            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Indicadores de gestión</h3>
                </div>
                <div class="list-group bg-trans">
                    <a target="_blank"
                       href="{{route('app.escuela.indicadores.gestion_horarios.show',[$escuela])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                <i class="pli pli-calendar"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Gestión de horarios</p>
                            <small class="text-muted">Indicadores del proceso de elaboración de horarios</small>
                        </div>
                    </a>
                    <a target="_blank"
                      {{--href="{{route('app.escuela.horario.cruces.show',[$escuela,$semestre])}}"--}}
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                <i class="pli pli-bar-chart-5"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Gestión de matrículas</p>
                            <small class="text-muted">Indicadores del proceso de matrícula</small>
                        </div>
                    </a>

                </div>
            </div>

        </div>



        {{--}}
        @include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'pink', 'icon' => 'fa-file', 'text'=>'Directiva 2018-II','desc' => 'Proyecto de Directiva de implementación del semestre académico 2018-II', 'a' => '/encuesta'])
 --}}
    </div>
@endsection