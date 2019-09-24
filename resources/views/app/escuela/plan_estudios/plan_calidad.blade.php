@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Ver Plan de estudios actualizado</h1>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-5">
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">Escuelas profesionales</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="list-group">
                                <a href="#" class="list-group-item" v-for="escuela in escuelas"
                                   :class="{'list-group-item-primary' : escuela.seleccionado}"
                                   @click="seleccionar(escuela)" v-if="escuela.liberacion_calidad==1">
                                    <div class="badge"
                                         :class="{'badge-default' : escuela.seleccionado, 'badge-success': !escuela.seleccionado}"
                                         v-if="escuela.validacion_calidad==1">
                                        <i class="fa fa-check"></i> Validado por OGCU
                                    </div>
                                    <div class="badge"
                                         :class="{'badge-default' : escuela.seleccionado, 'badge-danger': !escuela.seleccionado}"
                                         v-else>
                                        <i class="fa fa-check"></i> Sin validación
                                    </div>

                                    <h5 class="text-normal mar-no" :class="{'text-light' : escuela.seleccionado}">
                                        @{{escuela.Descripcion}}
                                    </h5>

                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="panel">
                <div class="panel-body" v-if="escuela.Escuela !=0">
                    <div class="row">
                        <div class="col-md-9 col-sm-9">
                            <h4 style="margin-top: 0">@{{ escuela.Descripcion }}</h4>
                        </div>
                    </div>

                    <div class="row" v-if="escuela.validacion_calidad">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5>Plan de estudios actualizado</h5>
                                </div>
                                <div class="col-md-4 text-right" v-if="escuela.validacion_calidad==0">
                                    <button class="btn btn-success btn-icon btn-xs"
                                            @click="validarPlan(escuela.plan_id,escuela.validacion_calidad)">
                                        <i class="pli-check icon-2x"></i>Revisión conforme
                                    </button>
                                </div>
                                <div class="col-md-4 text-right" v-else>
                                    <button class="btn btn-danger btn-icon btn-xs"
                                            @click="validarPlan(escuela.plan_id,escuela.validacion_calidad)">
                                        <i class="pli-check icon-2x"></i>Quitar revisión
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <object id="silabo-container"
                                            :data="'/escuela/' + escuela.Escuela + '/verplan'"
                                            type="application/pdf"
                                            width="100%"
                                            height="600px">
                                    </object>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-bordered" style="font-size: 10px">
                                        <thead>
                                        <tr>
                                            <th>Observaciones</th>
                                            <th>Revisó</th>
                                            <th>Fecha</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="observacion in observaciones" v-if="observacion.user_id==observacion.usuario_actual">
                                            <td>@{{ observacion.observacion }}</td>
                                            <td>@{{ observacion.nombre }}</td>
                                            <td>@{{ observacion.fecha_observacion }}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if(!user()->administrador())
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="text-thin">¿Quién revisó el plan de estudios?: </h5>
                                    <input type="text" v-model="escuela.nombre" class="form-control"
                                           style="width: 350px;">
                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Como pdf: </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('guardar_observaciones_pdf')}}"
                                                  id="observacion_dropzone" method="POST" enctype="multipart/form-data"
                                                  class="dropzone dz-clickable">
                                                {{csrf_field()}}
                                                <input type="hidden" :value="escuela.plan_id" name="plan_id">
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
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Como texto: </h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <textarea v-model="escuela.observacion" rows="10" style="width: 100%"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="#"
                                               class="btn btn-info btn-block" @click="guardarObservacion">Enviar
                                                observaciones</a>
                                        </div>
                                    </div>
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
                escuelas: [],
                escuela: {
                    Escuela: 0,
                    observacion: '',
                    nombre: '',
                },
                observaciones: ''
            },
            ready: function () {
                this.obtenerPlan();
                Dropzone.autoDiscover = false;
            },
            methods: {
                obtenerPlan: function () {
                    $("#app").niftyOverlay('show');
                    this.cargando = true;
                    this.$http.get('/ver_escuelas')
                        .then(function (response) {
                            this.escuelas = response.data.escuelas;
                            $("#app").niftyOverlay('hide');
                            this.cargando = false;
                            this.notify('success', 'Se cargaron los datos correctamente', '');
                        }).catch(function (response) {
                        this.notify('danger', 'No se cargó el plan', '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                guardarObservacion: function () {
                    $("#app").niftyOverlay('show');
                    this.cargando = true;
                    this.$http.patch('/guardar_observacion/' + this.escuela.plan_id, {
                        escuela: this.escuela
                    }).then(function (response) {
                        $("#app").niftyOverlay('hide');
                        this.cargando = false;
                        this.notify('success', 'Completado', '');
                        this.obtenerPlan();
                    }).catch(function (response) {
                        this.notify('danger', response.data.mensaje, '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                validarPlan: function (plan_id, validacion) {
                    $("app").niftyOverlay('show');
                    this.cargando = true;
                    this.$http.patch('/validar_plan/' + plan_id + '/' + validacion, {}).then(function (response) {
                        $("#app").niftyOverlay('hide');
                        this.cargando = false;
                        this.notify('success', 'Completado', '');
                        this.obtenerPlan();
                    }).catch(function (response) {
                        this.notify('danger', response.data.mensaje, '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                seleccionar: function (escuela) {
                    for (let i in this.escuelas) {
                        this.escuelas[i].seleccionado = false;
                    }
                    escuela.seleccionado = true;
                    this.escuela = escuela;
                    this.$http.get('/cargar_observaciones/' + escuela.plan_id)
                        .then(function (response) {
                            this.observaciones = response.data.observaciones;
                            $("#app").niftyOverlay('hide');
                            this.notify('success', 'Se cargaron las observaciones', '');
                            Vue.nextTick(function () {
                                var myDropzone = new Dropzone("#observacion_dropzone");
                                myDropzone.on("success", function (file) {
                                    swal('Agregado', 'Observación registrada', 'success');
                                    location.reload()
                                });
                                myDropzone.on("error", function (file) {
                                    myDropzone.removeAllFiles();
                                    swal('Error', 'No se pudo subir, asegurese que sea un archivo pdf y el peso sea menor a 1.5Mb', 'error');
                                });
                            })
                        }).catch(function (response) {
                        this.notify('danger', 'No se cargó el plan', '');
                        $("#app").niftyOverlay('hide');
                    });
                },

            },

        });
    </script>
@endsection