@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="panel panel-bordered-primary panel-primary" id="app">
            <div class="panel-heading">
                <h1 class="panel-title text-center text-bold">CONSTANCIA</h1>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <h3 class="text-bold text-lg-center">
                        El/La director(a) de escuela profesional de {{$resultados->Escuela}} , <br> deja constancia de
                        la condición académica del estudiante según el siguiente detalle:
                    </h3>
                </div>

            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">Apellidos y Nombres:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text">{{$nombre}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">DNI:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text">{{$dni}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">Codigo de Estudiante:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text" id="codigo" name="codigo" v-model="codigo" value="{{$codigo}}">
                        {{$codigo}}
                    </h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">Escuela Profesional:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text">{{$resultados->Escuela}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">Ciclo académico matriculado <br> en el semestre 2019-I:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text">{{$resultados->ciclo_actual}}° ciclo  </h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">Total de ciclos académicos <br> de la carrera:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text">{{$resultados->total_ciclos}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-4">
                    <h4 class="text-bold text-right">Orden de mérito al 2018-II:</h4>
                </div>
                <div class="col-md-8">
                    <h4 class="text">{{$resultados->orden_merito}}</h4>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <p class="text-bold">
                        <div class="panel-body">
                            <div class="col-md-12">
                    <h3 class="text-bold text-lg-center">
                        La mencionada constancia es válida para el “Concurso Beca de Permanencia de <br>
                        Estudios Nacional Convocatoria 2019”; RDE N° 131-2019-MINEDU/VMGI-PRONABEC
                    </h3>
                </div>
                    </div>

                </div>
                <div class="col-md-4 col-md-offset-4">
                    <div class="form-group pull-right">
                        <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                           id="btn_seleccionar"
                        >Imprimir
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>


@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

        <script>
        new Vue({
            el: "#app",
            data: {
                codigo: '{{$codigo}}',
            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });

            },
            methods: {},
            computed: {
                link: function () {
                    return '/alumno/' + this.codigo + '/constancia/'
                }
            }
        });
    </script>
@endsection