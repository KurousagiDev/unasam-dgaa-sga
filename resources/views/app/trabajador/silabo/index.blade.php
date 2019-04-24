@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de sílabos</h1>
@endsection
@section('breadcrumb')
    <li>{{$trabajador->NombreCompleto}}</li>
    <li class="active">@{{semestre}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-5">
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">Cursos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <input type="hidden" value="{{$semestre}}" id="semestre">
                        <input type="hidden" value="{{route('api.trabajador.silabo.index', [$trabajador->Trabajador])}}"
                               id="ruta_index">
                        <div class="col-md-12">
                            <h5 class="text-thin">Semestre: </h5>
                            <select name="semestres" id="semestres" v-model="semestre" class="form-control">
                                <option value="0">Seleccionar el semestre</option>
                                @foreach($semestres as $s)
                                    <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" v-for="curso in cursos">

                        </div>
                        <div class="list-group">
                            <!--v-for-start--><a class="list-group-item" href="#">
                                <span class="badge badge-danger">Falta silabo</span><!--v-if-->
                                <!--v-if-->                            INGENIERÍA DEL SOFTWARE I - Sección 1 <br>
                                INGENIERÍA DE SISTEMAS E INFORMÁTICA </a><a class="list-group-item" href="#">
                                <!--v-if-->
                                <span class="badge badge-success">Correcto</span><!--v-if-->
                                PLANEAMIENTO ESTRATÉGICO DE LOS SISTEMAS DE INFORMACIÓN - Sección 1 <br> INGENIERÍA DE
                                SISTEMAS E INFORMÁTICA </a><!--v-for-end-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#container",
            data: {
                semestre: 0,
                cursos: []
            },
            ready: function () {
                this.semestre = $("#semestre").val();
            },
            methods: {
                obtenerSilabos: function () {
                    this.$http.get($("#ruta_index").val(), {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                    }).catch(function (response) {
                        this.notify('danger', 'Error', 'No se pudo cargar');
                    });
                }
            },
            watch: {
                semestre: function () {
                    if (parseInt(this.semestre) !== 0)
                        this.obtenerSilabos();
                }
            }
        });
    </script>
@endsection