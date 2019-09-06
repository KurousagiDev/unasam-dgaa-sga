@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Observacion(es) de la OGCU</h1>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$escuela->nombre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="list-group">

                                @foreach($observaciones as $observacion)
                                    @if($observacion->pdf)
                                        <a class="list-group-item" href="#"
                                           @click="mostrarPdf('{{$observacion->observacion}}')">
                                            <span class="btn-link">
                                                Observacion en pdf {{$observacion->fecha_observacion}}</span>
                                            <span class="badge badge-success">PDF</span>
                                        </a>
                                    @else
                                        @if(strlen($observacion->observacion) > 49)
                                            <a class="list-group-item" href="#"
                                               @click="mostrarObs('{!! nl2br($observacion->observacion) !!}')">
                                                <span class="btn-link">
                                                    {{substr($observacion->observacion, 0, 50)}} (...)
                                                </span>
                                            </a>
                                        @else
                                            <div class="list-group-item">
                                                <span>{{$observacion->observacion}}</span>
                                            </div>
                                        @endif
                                    @endif


                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6" v-if="mostrando">
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">Observación en pdf</h3>
                </div>
                <div class="panel-body">
                    <object id="silabo-container"
                            :data="'/res/observaciones_plan/'+pdf"
                            type="application/pdf"
                            width="100%"
                            height="600px">
                    </object>
                </div>
            </div>
        </div>
        <div class="col-md-6" v-if="mostrando_obs">
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">Observación</h3>
                </div>
                <div class="panel-body">
                    <span v-html="observacion"></span>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                mostrando: false,
                mostrando_obs: false,
                pdf: '',
                observacion: ''
            },
            methods: {
                mostrarPdf: function (e) {
                    this.mostrando_obs = false;
                    this.mostrando = true;
                    this.pdf = e;
                },
                mostrarObs: function (e) {
                    this.mostrando_obs = true;
                    this.mostrando = false;
                    this.observacion = e;
                }
            }
        });
    </script>
@endsection

