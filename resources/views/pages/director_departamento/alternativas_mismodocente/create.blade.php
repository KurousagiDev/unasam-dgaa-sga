@extends('layout.principal')
@section('pagetitle', 'Alternativas docentes - ' . $departamento->nombre)

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Alternativas para estudiantes de tercera y cuarta matricula con el mismo docente
                <input type="hidden" id="alternativas_curso" value="{{$alternativas_curso}}">
                <input type="hidden" id="alternativas_docente" value="{{$alternativas_docente}}">
            </h3>
        </div>
        <div class="panel-body">
            <h3>{{$departamento->nombre}} <a href="./" class="btn btn-labeled btn-mint fa fa-print" target="_blank">Imprimir</a>
            </h3>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <h4>Alternativas por materia similar en otras departamentos</h4>
                    <table class="table table-bordered table-condensed" style="font-size: 11px"
                           id="table_aternativa_curso">
                        <thead>
                        <tr>
                            <th width="12%">Código</th>
                            <th width="18%">Curso</th>
                            <th width="20%">Departamento</th>
                            <th width="40%">Docente</th>
                            <th width="10%">Semestre</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in alternativas_curso">
                            <td>@{{ curso.curso }}</td>
                            <td>@{{ curso.nombre_curso }}</td>
                            <td>@{{ curso.departamento }}</td>
                            <td>@{{ curso.docente }}</td>
                            <td>@{{ curso.semestre }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-md-6">
                    <h4>Alternativas por docentes que dictaron la materia en semestres anteriores</h4>

                    <table class="table table-bordered table-condensed" style="font-size: 11px"
                           id="table_aternativa_docente">
                        <thead>
                        <tr>
                            <th width="12%">Código</th>
                            <th width="18%">Curso</th>
                            <th width="20%">Departamento</th>
                            <th width="40%">Docente</th>
                            <th width="10%">Semestre</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in alternativas_docente">
                            <td>@{{ curso.curso }}</td>
                            <td>@{{ curso.nombre_curso }}</td>
                            <td>@{{ curso.departamento }}</td>
                            <td>@{{ curso.docente }}</td>
                            <td>@{{ curso.semestre }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$departamentos->count()}}</span>Departamentos
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($departamentos as $departamento)
            <a href="{{route('departamento.report.alternativas_mismodocente', $departamento)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$departamento->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$departamento->nombre}}</p>
                    <small class="text-muted">{{$departamento->facultad->abreviatura}}</small>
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
                alternativas_curso: [],
                alternativas_docente: []
            },
            ready: function () {
                var alternativas_curso = $("#alternativas_curso");
                var alternativas_docente = $("#alternativas_docente");

                this.alternativas_curso = JSON.parse(alternativas_curso.val());
                this.alternativas_docente = JSON.parse(alternativas_docente.val());

                alternativas_curso.remove();
                alternativas_docente.remove();

                Vue.nextTick(function () {
                    $("#table_aternativa_curso").DataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            'excelHtml5'
                        ]
                    });
                    $("#table_aternativa_docente").DataTable({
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