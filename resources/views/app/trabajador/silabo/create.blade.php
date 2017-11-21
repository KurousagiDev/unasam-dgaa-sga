
@extends('layout.principal')
@section('pagetitle', 'Silabo')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar silabo</h1>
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
                        <a v-for="curso in cursos" class="list-group-item" href="#" v-on:click='showSilabo(curso)'>
                            <span v-if="!curso.silabo" class="badge badge-danger">Falta silabo</span>
                            <span v-if="curso.silabo" class="badge badge-success">Correcto</span>
                            @{{ curso.nombre_curso }} - Sección @{{ curso.seccion }}
                            <br>
                            @{{ curso.nombre_escuela }}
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
                        <form v-if="curso" action="/silabo" method="POST" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="silabo" class="control-label">Silabo</label>
                                    <input type="hidden" v-model="curso | json" name="curso">
                                    <input type="hidden" v-model="semestre" name="semestre">
                                    <input type="file" class="form-control" id="silabo" name="silabo"
                                           placeholder="Silabo">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">&nbsp;</label><br>
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-upload">Subir</button>
                            </div>
                        </form>
                    </div>
                    <div class="row">
                        <object v-if="curso.silabo" id="silabo-container"
                                :data="'/res/silabos/' + curso.silabo.nombre + '.pdf?v={{random_int(1,1000)}}'"
                                type="application/pdf"
                                width="100%"
                                height="600px">
                        </object>
                    </div>
                    <div class="row">
                        <p v-if="!curso.silabo" class="text-danger text-2x">No se encontró un silabo para este curso</p>
                    </div>
                    <div class="row">
                        <p v-if="!curso.silabo">* Debe subir un archivo en formato PDF.</p>
                    </div>
                    <div class="row">
                        <form action="{{route('trabajador.silabo.destroy', [$trabajador,'1'])}}" method="POST">
                            {{csrf_field()}}
                            {{method_field('DELETE')}}
                            <button type="submit" class="btn btn-danger" >Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/dropzone.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/dropzone.js')}}"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                cursos: '',
                semestre: '',
                curso: ''
            },
            ready: function () {
                this.cursos = JSON.parse($('#cursos').val());
            },
            methods: {
                showCursos: function (semestre) {
                    this.$http.get('.', {
                        semestre: semestre
                    }).then(function (response) {
                        console.log(response.data);
                        this.cursos = response.data;
                    });
                },
                showSilabo: function (curso) {
                    this.curso = curso;
                    $('#silabo-container').load(curso.silabo);
                }
            }
        });
    </script>
@endsection