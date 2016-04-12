@extends('layout.principal')
@section('pagetitle', 'Silabo')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva ficha</h1>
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
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <input type="hidden" id="cursos" value="{{$cursos}}">

                    <div class="list-group">
                        <a v-for="curso in cursos" class="list-group-item" v-on:click='showSilabo(curso)'>
                            <span v-if="!curso.silabo" class="badge badge-danger">Falta silabo</span>
                            <span v-if="curso.silabo" class="badge badge-success">Correcto</span>
                            @{{ curso.nombre_curso }}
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
                        <form v-if="curso" action="/silabo" method="POST">
                            {{csrf_field()}}
                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="silabo" class="control-label">Silabo</label>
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
                    {{--
                    <form id="demo-dropzone" action="/silabo" method="POST" class="dropzone dz-clickable">
                        {{csrf_field()}}
                        <div class="dz-default dz-message">
                            <div class="dz-icon icon-wrap icon-circle icon-wrap-md">
                                <i class="fa fa-cloud-upload fa-3x"></i>
                            </div>
                            <div>
                                <p class="dz-text">Arrastra aquí los archivos para subir</p>

                                <p class="text-muted">o haz click aquií para selccionarlo manualmente</p>
                            </div>
                        </div>
                    </form>
                    --}}
                    <div class="row">
                        <object v-if="curso.silabo" :data="'/res/' + curso.silabo.nombre + '.pdf'"
                                type="application/pdf"
                                width="100%"
                                height="600px">
                            <p>Alternative text - include a link <a href="myfile.pdf">to the PDF!</a></p>
                        </object>
                    </div>
                    <div class="row">
                        <p v-if="!curso.silabo" class="text-danger text-2x">No se encontró un silabo para este curso</p>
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
                    this.$http.get('/silabo', {
                        semestre: semestre
                    }).then(function (response) {
                        console.log(response.data);
                        this.cursos = response.data;
                    });
                },
                showSilabo: function (curso) {
                    this.curso = curso
                }
            }
        });
    </script>
@endsection