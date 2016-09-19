@extends('layout.principal')
@section('pagetitle', 'Proyeccion de Matricula')

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Registro de proyeccion de matricula
                <input type="hidden" id="cursos" value="{{$cursos}}">
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="row">
                    <h4>Cursos</h4>
                </div>
                <div class="row">
                    <h5>Recuerde cambiar la currícula a la que es usada actualmente, en caso de que no se le muestren
                        datos.</h5>
                </div>
                <div class="row">
                    <form action="">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="curricula" class="control-label">Curricula: </label>
                                <select class="form-control" name="curricula">
                                    @foreach($curriculas as $curr)
                                        <option value="{{$curr->Curricula}}"
                                                {{$curr->Curricula==$curricula?'selected':''}}>
                                            {{$curr->Curricula}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label">&nbsp; </label><br>
                            <button type="submit" class="btn btn-primary btn-labeled fa fa-search">Cambiar Curricula
                            </button>
                        </div>
                    </form>
                </div>
                <table class="table table-bordered table-condensed" id="table_proyeccion">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Ciclo</th>
                        <th>Tipo</th>
                        <th>PreMatriculados</th>
                        <th>Estimación</th>
                        <th>Matriculados</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="curso in cursos">
                        <td width="10%">@{{ curso.Curso }}</td>
                        <td width="40%">@{{ curso.Nombre }}</td>
                        <td width="5%">@{{ curso.Ciclo }}</td>
                        <td width="5%">@{{ curso.TipoCurso }}</td>
                        <td width="10%" :class="{'success': Math.abs(curso.prematriculados-curso.proyeccion) < Math.abs(curso.matriculados-curso.proyeccion) }">@{{ curso.prematriculados }}</td>
                        <td width="10%" :class="{'success': Math.abs(curso.matriculados-curso.proyeccion) < Math.abs(curso.prematriculados-curso.proyeccion) }">@{{ curso.matriculados }}</td>
                        <td width="20%">
                            @{{ curso.proyeccion }}
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="row">
                    <div class="form-group">
                        <button class="btn btn-default btn-hover-purple btn-lg btn-labeled fa fa-save"
                                v-on:click="guardarProyeccion()">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($escuelas as $escuela)
            <a href="{{route('escuela.matricula.comparacion', $escuela)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$escuela->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$escuela->nombre}}</p>
                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="{{asset('js/plugins/datatables.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                ciclos: [],
                ciclo: 1
            },
            ready: function () {
                var cursos = $("#cursos");

                this.cursos = JSON.parse(cursos.val());

                cursos.remove();

                Vue.nextTick(function () {
                    $("#table_proyeccion").DataTable({
                        pageLength: 50,
                        dom: 'Bfrtip',
                        buttons: [
                            'excelHtml5'
                        ]
                    });
                });
            },
            methods: {
                guardarProyeccion: function () {
                    this.$http.post('', {
                        cursos: this.cursos
                    });
                }
            }

        });
    </script>
@endsection