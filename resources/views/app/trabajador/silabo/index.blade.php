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
                            <h5 class="text-thin mar-no" style="margin-bottom: 5px !important;">Semestre: </h5>
                            <select name="semestres" id="semestres" v-model="semestre" class="form-control">
                                <option value="0">Seleccionar el semestre</option>
                                @foreach($semestres as $s)
                                    <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="list-group">
                                <a href="#" class="list-group-item" v-for="carga in cargas"
                                   :class="{'list-group-item-primary' : carga.seleccionado}"
                                   @click="seleccionar(carga)">
                                    <div class="badge"
                                         :class="{'badge-default' : carga.seleccionado, 'badge-success': !carga.seleccionado}"
                                         v-if="carga.tiene_silabo_competencias">
                                        <i class="fa fa-check"></i> Competencias
                                    </div>
                                    <div class="badge"
                                         :class="{'badge-default' : carga.seleccionado, 'badge-info': !carga.seleccionado}"
                                         v-if="carga.tiene_silabo && !carga.tiene_silabo_competencias">
                                        <i class="fa fa-check"></i> Objetivos
                                    </div>
                                    <div class="badge"
                                         :class="{'badge-default' : carga.seleccionado, 'badge-danger': !carga.seleccionado}"
                                         v-if="!carga.tiene_silabo && !carga.tiene_silabo_competencias">
                                        <i class="fa fa-remove"></i> No registrado
                                    </div>
                                    <h5 class="text-normal mar-no" :class="{'text-light' : carga.seleccionado}">
                                        @{{carga.curso.nombre}}
                                    </h5>
                                    <h6 class="text-thin" :class="{'text-light' : carga.seleccionado}">
                                        @{{ carga.curso.escuela.nombre }}
                                    </h6>
                                    Seccion: @{{ carga.seccion }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Sílabo</h3>
                </div>
                <div class="panel-body" v-if="carga.id != 0">
                    <div class="row">
                        <div class="col-md-9 col-sm-9">
                            <h4 style="margin-top: 0">@{{ carga.curso.nombre }}</h4>
                            <h5>@{{ carga.curso.escuela.nombre }}</h5>
                        </div>
                        <div class="col-md-3 col-sm-3">
                            <div class="label label-info">Sección @{{ carga.seccion }}</div>
                        </div>
                    </div>
                    <div class="row" v-if="!carga.tiene_silabo && !carga.tiene_silabo_competencias">
                        <div class="col-md-6 col-sm-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Por objetivos</h5>
                                    <p>Puede subir su sílabo por objetivos desde el siguiente menú:</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <form action="{{route('trabajador.silabo.store', [$trabajador->Trabajador])}}"
                                          id="silabo_dropzone" method="POST" enctype="multipart/form-data"
                                          class="dropzone dz-clickable">
                                        {{csrf_field()}}
                                        <div class="dz-default dz-message">
                                            <div class="dz-icon">
                                                <i class="ti-cloud-up icon-5x"></i>
                                            </div>
                                            <div>
                                                <span class="dz-text">Arrastra los archivos para subir</span>

                                                <p class="text-sm text-muted">o haz click para seleccionarlos
                                                    manualmente</p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <small>Peso máximo 1.5 Mb. Formatos permitidos: .pdf</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Por competencias</h5>
                                    <p>Para registrar su sílabo por competencias haga click en el botón REGISTRAR
                                        SÍLABO</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <a :href="'/trabajador/{{$trabajador->Trabajador}}/silabo_competencias/'+carga.curso_programado_id+'/edit'"
                                    class="btn btn-primary btn-block">Registrar sílabo</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-body" v-else>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe seleccionar un curso de la lista en la parte izquierda.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/dropzone.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/dropzone.js')}}"></script>
    <script>
        new Vue({
            el: "#container",
            data: {
                semestre: 0,
                cargas: [],
                carga: {
                    id: 0
                }
            },
            ready: function () {
                this.semestre = $("#semestre").val();
            },
            methods: {
                obtenerSilabos: function () {
                    this.$http.get($("#ruta_index").val(), {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cargas = response.data.cargas;
                    }).catch(function (response) {
                        this.notify('danger', 'Error', 'No se pudo cargar');
                    });
                },
                seleccionar: function (carga) {
                    for (let i in this.cargas) {
                        this.cargas[i].seleccionado = false;
                    }
                    carga.seleccionado = true;
                    this.carga = carga;
                    Vue.nextTick(function () {
                        $("#silabo_dropzone").dropzone();
                    })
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