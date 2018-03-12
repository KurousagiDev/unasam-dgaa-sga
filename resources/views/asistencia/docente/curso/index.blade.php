@extends('layout.principal')

@section('content')
    <div class="row" id="app">
        <div class="col-sm-6">
            <div class="row">
                <div class="col-md-6">
                    <!--Tile-->
                    <input type="hidden" id="trabajador_id" value="{{$docente->Trabajador}}">

                    <!--===================================================-->
                    <div class="panel media middle" v-for='c in cursos'>
                        <div class="media-body pad-all">
                            <p class="text-1x mar-no text-semibold" style="color: #000000;">@{{c.Nombre}}</p>

                            <p class="text-1x mar-no"><b>@{{c.Escuela}}</b></p>

                            <p class="text-1x mar-no" v-if="c.TipoHora=='T'"><b>Teoría</b></p>

                            <p class="text-1x mar-no" v-if="c.TipoHora=='P'"><b>Práctica</b></p>
                        </div>
                        <div class="media-left bg-default pad-all">
                            <form method="GET" role="form"
                                  action="{{route('asistencia.trabajador.edit', [$docente->Trabajador])}}">
                                <input type="hidden" name="hora" value="@{{c.TipoHora}}">
                                <input type="hidden" name="clase_id" value="@{{c.clase_id}}">
                                <button class="btn  btn-lg btn-default btn-hover-warning">Asistencia</button>
                            </form>
                        </div>
                    </div>
                    <!--===================================================-->
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{asset('js/asistencia/angular.min.js')}}"></script>
    <script src="{{asset('js/asistencia/controladores/cursocontroller.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                alumnos: [],
                cursos: [],
                list: false,
                theme: true,
                mensaje: false
            },
            ready: function () {
                this.listarCursos($("#trabajador_id").val());
            },
            methods: {
                listarCursos: function (trabajador) {
                    this.$http.get('/asistencia/curso/' + trabajador).success(function (data) {
                        this.cursos = data;
                    });

                }
            }
        })
    </script>
@endsection