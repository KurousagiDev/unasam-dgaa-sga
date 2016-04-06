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
                    <div class="list-group">
                        @foreach($cursos as $curso)
                            <a class="list-group-item" v-on:click='showSilabo({{$curso->datoscurso}})'>
                                {{$curso->datoscurso->Nombre}}
                                <br>
                                {{$curso->escuela->nombre}}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-8">
                    <h4 v-if="escuela" class="panel-title">@{{escuela.nombre}}
                        <br>
                        <small>@{{ curso.Nombre }}</small>
                    </h4>
                    <form v-if="escuela" action="/silabo" method="POST">
                        {{csrf_field()}}
                        <div class="col-md-10">
                            <div class="form-group">
                                <label for="silabo" class="control-label">Silabo</label>
                                <input type="file" class="form-control" id="silabo" name="silabo"
                                       placeholder="Silabo" value="asdasd">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="control-label">&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary btn-labeled fa fa-upload">Subir</button>
                        </div>
                    </form>
                    <object v-if="silabo" :data="'/res/' + silabo.nombre + '.pdf'" type="application/pdf" width="100%"
                            height="600px">
                        <p>Alternative text - include a link <a href="myfile.pdf">to the PDF!</a></p>
                    </object>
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
                curso: '',
                escuela: '',
                silabo: ''
            },
            methods: {
                showSilabo: function (curso) {
                    this.$http.get('/silabo', curso).then(function (response) {
                        this.escuela = response.data.escuela;
                        this.silabo = response.data.silabo;
                    });
                    this.curso = curso;
                }
            }
        });
    </script>
@endsection