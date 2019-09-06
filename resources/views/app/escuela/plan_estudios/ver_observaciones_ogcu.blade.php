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
                                        <button class="btn-link"
                                                @click="mostrarPdf('{{$observacion->observacion}}')">Observacion en pdf {{$observacion->fecha_observacion}}</button>
                                    @else
                                        <p>{{$observacion->observacion}}</p>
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
                    <h3 class="panel-title">Observación de pdf</h3>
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
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                mostrando: false,
                pdf: ''
            },
            methods: {
                mostrarPdf: function (e) {
                    this.mostrando = true;
                    this.pdf = e;
                }
            }
        });
    </script>
@endsection

