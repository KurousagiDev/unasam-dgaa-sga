@extends('layout.principal')
@section('pagetitle', 'Silabo por Competencias')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar silabo por competencias</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Silabos
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="semestres" class="control-label">Semestre: </label>
                        <select class="form-control" id="semestres" v-model="semestre"
                                v-on:change="showCursos(semestre)">
                            @foreach($semestres as $key => $semestre)
                                <option value="{{$semestre}}" {{$key == 0?'selected':''}}>{{$semestre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" id="cursos" value="{{$cursos}}">

                    <div class="list-group">
                        {{--  :href="'/trabajador/{{$trabajador->Trabajador}}/silabo_competencias/'+curso.CursoProgramado+'/edit'"
 --}}
                        <a v-for="curso in cursos" class="list-group-item" href="#"
                           v-on:click='showSilabo(curso)'>
                            <span v-if="!curso.tienesilabo" class="badge badge-danger">Falta silabo</span>
                            <span v-if="curso.tienesilabo" class="badge badge-success">Correcto</span>
                            @{{ curso.nombre_curso }} - Sección @{{ curso.seccion }}
                            <br>
                            @{{ curso.escuela.nombre}}
                        </a>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <h4 v-if="curso" class="panel-title">@{{curso.nombre_escuela}}
                            <br>
                            <small>@{{ curso.nombre_curso }}</small>
                        </h4>
                    </div>


                    <div class="row">
                        <a v-if="curso.tienesilabo"
                           :href="'/trabajador/{{$trabajador->Trabajador}}/silabo_competencias/'+curso.CursoProgramado"
                           class="btn btn-xs btn-info btn-labeled fa fa-plus">
                            Ver Silabo
                        </a>
                        <a v-if="curso.tienesilabo"
                           :href="'/trabajador/{{$trabajador->Trabajador}}/silabo_competencias/'+curso.CursoProgramado+'/mostrarSilabo'"
                           class="btn btn-xs btn-info btn-labeled fa fa-plus">
                            Editar Silabo
                        </a>

                        <a v-if="curso.tienesilabo"
                           href="#"
                           v-on:click='eliminarSilabo(curso.CursoProgramado)'
                           class="btn btn-xs btn-danger btn-labeled fa fa-plus">
                            Eliminar Silabo
                        </a>
                    </div>

                    <div class="row" v-if="!!curso">
                        <a v-if="!curso.tienesilabo"
                           :href="'/trabajador/{{$trabajador->Trabajador}}/silabo_competencias/'+curso.CursoProgramado+'/edit'"
                           class="btn btn-xs btn-info btn-labeled fa fa-plus">
                            Registrar Silabo
                        </a>
                        <p v-if="!curso.tienesilabo" class="text-danger text-2x">No se encontró un silabo para este
                            curso</p>
                    </div>
                    <div class="row" v-else>
                        No se ha seleccionado un curso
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
            el: '#app',
            data: {
                cursos: '',
                semestre: '',
                curso: '',
                CursoProgramado: ''
            },
            ready: function () {
                this.cursos = JSON.parse($('#cursos').val());
            },
            methods: {
                showCursos: function (semestre) {
                    this.$http.get('/trabajador/{{$trabajador->Trabajador}}/silabo_competencias', {
                        semestre: semestre
                    }).then(function (response) {
                        console.log(response.data);
                        this.cursos = response.data;
                    });
                },
                showSilabo: function (curso) {
                    this.curso = curso;
                    $('#silabo-container').load(curso.silabo);
                },
                eliminarSilabo: function (cursoprogramado) {
                    var self = this;
                    swal({
                            title: "Eliminar silabo",
                            text: "¿Está seguro de que desea eliminar este silabo? Una vez que elimine el silabo, no podrá recuperar los datos eliminados.",
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, eliminar',
                            showLoaderOnConfirm: true
                        }, function () {
                            self.$http.delete('/trabajador/{{$trabajador->Trabajador}}/silabo_competencias/' + cursoprogramado, {}).then(function (response) {
                                swal('Correcto', 'Silabo eliminado', 'success');
                                location.reload;
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                            });
                        }
                    );
                }
            }
        });
    </script>
@endsection