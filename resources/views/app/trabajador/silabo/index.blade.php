@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de sílabos</h1>
@endsection
@section('breadcrumb')
    <li>{{ $trabajador->NombreCompleto }}</li>
    <li class="active">@{{ semestre }}</li>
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
                        <input type="hidden" value="{{ $semestre }}" id="semestre">
                        <input type="hidden" value="{{ route('api.trabajador.silabo.index', [$trabajador->Trabajador]) }}"
                               id="ruta_index">
                        <div class="col-md-12">
                            <h5 class="text-thin mar-no" style="margin-bottom: 5px !important;">Semestre: </h5>
                            <select name="semestres" id="semestres" v-model="semestre" class="form-control">
                                <option value="0">Seleccionar el semestre</option>
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="list-group">
                                <a href="#" class="list-group-item" v-for="carga in cargas"
                                   :class="{ 'list-group-item-primary': carga.seleccionado }"
                                   @click="seleccionar(carga)">
                                    <div class="badge"
                                         :class="{ 'badge-default': carga.seleccionado, 'badge-success': !carga.seleccionado }"
                                         v-if="carga.tiene_competencias">
                                        <i class="fa fa-check"></i> Competencias
                                    </div>
                                    <div class="badge"
                                         :class="{ 'badge-default': carga.seleccionado, 'badge-info': !carga.seleccionado }"
                                         v-if="carga.tiene_silabo && !carga.tiene_competencias">
                                        <i class="fa fa-check"></i> Objetivos
                                    </div>
                                    <div class="badge"
                                         :class="{ 'badge-default': carga.seleccionado, 'badge-danger': !carga.seleccionado }"
                                         v-if="!carga.tiene_silabo && !carga.tiene_competencias">
                                        <i class="fa fa-remove"></i> No registrado
                                    </div>
                                    <h5 class="text-normal mar-no" :class="{ 'text-light': carga.seleccionado }">
                                        @{{ carga.curso.nombre }}
                                    </h5>
                                    <h6 class="text-thin" :class="{ 'text-light': carga.seleccionado }">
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
                    <div class="row" v-if="carga.tiene_competencias">
                        <div class="col-md-12 col-sm-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Sílabo por competencias</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p>Se ha registrado un sílabo por competencias.</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>Estados</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Estado de la revisión</h5>
                                            <div class="label label-success" v-if="carga.competencias.revisado">
                                                Revisado
                                            </div>
                                            <div class="label label-danger" v-else>No revisado</div>
                                        </div>
                                    </div>

                                    <div class="row" v-if="carga.competencias.revisado">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Estado de la validación</h5>
                                            <div class="label label-success"
                                                 v-if="carga.competencias.valido">
                                                Sílabo válido
                                            </div>
                                            <div class="label label-danger"
                                                 v-if="!carga.competencias.valido">
                                                Sílabo observado
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>Acciones</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Visualización</h5>
                                            <a :href="'/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + carga.curso_programado_id"
                                               class="btn btn-default btn-labeled">
                                                <i class="btn-label pli-tablet"></i>
                                                Ver sílabo
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row" v-if="carga.competencias.valido">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Socialización</h5>
                                            <a :href="'/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + carga.curso_programado_id"
                                               class="btn btn-default btn-labeled">
                                                <i class="btn-label pli-people-on-cloud"></i>
                                                Socializar sílabo
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="text-thin">Control</h5>
                                            @if (guard() != 'autoridad' && user()->id != 53)
                                                <div class="btn-group" v-if="!carga.competencias.valido">
                                                    <a :href="'/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + carga.curso_programado_id +
                                                        '/mostrarSilabo'"
                                                       class="btn btn-default btn-labeled">
                                                        <i class="btn-label pli-pen-5"></i>
                                                        Modificar
                                                    </a>
                                                    <button type="button" @click="eliminarSilabo(carga.curso_programado_id)"
                                                            class="btn btn-default btn-bordered-danger btn-hover-danger btn-labeled">
                                                        <i class="btn-label pli-trash"></i>
                                                        Eliminar
                                                    </button>
                                                </div>
                                                <div class="alert alert-info" v-if="carga.competencias.valido">
                                                    No puede modificar un sílabo validado
                                                </div>
                                            @else
                                                <a :href="'/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + carga.curso_programado_id +
                                                    '/mostrarSilabo'"
                                                   class="btn btn-default btn-labeled">
                                                    <i class="btn-label pli-pen-5"></i>
                                                    Modificación especial (Calidad)
                                                </a>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr v-if="!carga.competencias.valido">
                            <div class="row" v-if="!carga.competencias.valido">
                                <div class="col-md-12">
                                    <h3 class="text-danger"><i class="fa fa-warning"></i> Observaciones</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" v-if="!carga.competencias.valido && carga.competencias.revisado">
                                    <ul>
                                        <li v-for="notificacion in carga.notificaciones">@{{ notificacion.mensaje }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="carga.tiene_silabo && !carga.tiene_competencias">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5>Sílabo por objetivos</h5>
                                </div>
                                <div class="col-md-4 text-right">
                                    <button class="btn btn-danger btn-circle btn-icon"
                                            @click="eliminarSilaboObjetivos(carga.silabo.id)">
                                        <i class="pli-trash icon-2x"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <object id="silabo-container"
                                            :data="'/res/silabos/' + carga.silabo.slug + '.pdf?v={{ random_int(1, 1000) }}'"
                                            type="application/pdf"
                                            width="100%"
                                            height="600px">
                                    </object>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="text-thin">Reemplazar sílabo subido: </h5>
                                    <form action="{{ route('trabajador.silabo.store', [$trabajador->Trabajador]) }}"
                                          id="silabo_dropzone" method="POST" enctype="multipart/form-data"
                                          class="dropzone dz-clickable">
                                        {{ csrf_field() }}
                                        <input type="hidden" :value="carga.curso_programado_id" name="curso_programado">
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
                                    <div class="row">
                                        <div class="col-md-12">
                                            <small>Puede reemplazar el sílabo subido volviendo a subir un nuevo archivo.
                                                <br>Peso máximo 1.5 Mb. Formatos permitidos: .pdf
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="!carga.tiene_silabo && !carga.tiene_competencias">
                        {{-- <div class="col-md-6 col-sm-6">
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
                                        <input type="hidden" :value="carga.curso_programado_id" name="curso_programado">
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
                        </div> --}}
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
                                    <a :href="'/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + carga.curso_programado_id + '/edit'"
                                       class="btn btn-primary btn-block">Registrar sílabo</a>
                                </div>
                            </div>
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <a :href="'/trabajador/{{$trabajador->Trabajador}}/rubrica/'+carga.curso_programado_id"
                                       class="btn btn-success btn-block">Registrar rúbrica</a>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <hr v-if="carga.alternativas.length > 0 && (!carga.tiene_silabo && !carga.tiene_competencias)">
                    <div class="row" v-if="carga.alternativas.length > 0 && (!carga.tiene_silabo && !carga.tiene_competencias)">
                        <div class="col-md-12">
                            <h4 class="text-primary"><i class="fa fa-copy"></i> Copiar sílabo</h4>
                        </div>
                    </div>
                    <div class="row" v-if="carga.alternativas.length > 0 && (!carga.tiene_silabo && !carga.tiene_competencias)">
                        <div class="col-md-8 col-xs-12">
                            <select name="alternativas" id="alternativas" class="form-control" v-model="alternativa">
                                <option v-for="alternativa in carga.alternativas" :value="alternativa.curso_programado_id">
                                    @{{ alternativa.semestre }} - Sección @{{ alternativa.seccion }} - @{{ alternativa.docente }} - @{{ alternativa.escuela }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4 col-xs-12">
                            <button class="btn btn-primary" :disabled="alternativa === 0" @click="copiarSilabo(alternativa)">Copiar sílabo</button>
                        </div>
                    </div>

                    <!--div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <h5>Recomendación</h5><h6>(opcional)</h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <h5 class="text-thin">¿Tuvo inconvenientes con la sumilla del curso?</h5>
                                                            <textarea v-model="carga.recomendacion.problema" id="" cols="35" rows="10"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <h5 class="text-thin">Puede registrar algunas posibles soluciones</h5>
                                                            <textarea v-model="carga.recomendacion.solucion" id="" cols="35" rows="10"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="button" @click="guardarRecomendacion"
                                                                class="btn btn-info">
                                                            Registrar recomendación
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div-->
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
    <link rel="stylesheet" href="{{ asset('css/plugins/dropzone.css') }}">
@endsection
@section('js')
    <script src="{{ asset('js/plugins/dropzone.js') }}"></script>
    <script>
        new Vue({
            el: "#container",
            data: {
                semestre: 0,
                cargas: [],
                carga: {
                    id: 0,
                    recomendacion: {
                        'problema': '',
                        'solucion': ''
                    },
                    alternativas: []
                },
                alternativa: 0
            },
            ready: function() {
                Dropzone.autoDiscover = false;
                this.semestre = $("#semestre").val();
            },
            methods: {
                obtenerSilabos: function() {
                    this.$http.get($("#ruta_index").val(), {
                        semestre: this.semestre
                    }).then(function(response) {
                        this.cargas = response.data.cargas;
                    }).catch(function(response) {
                        this.notify('danger', 'Error', 'No se pudo cargar');
                    });
                },
                guardarRecomendacion: function() {
                    this.$http.put('/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + this.carga.curso_programado_id +
                        '/recomendacion', {
                            problema: this.carga.recomendacion.problema,
                            solucion: this.carga.recomendacion.solucion
                        }).then(function(response) {
                        $("#app").niftyOverlay('hide');
                        this.notify('success', 'Se grabó la recomendación', '');
                    }).catch(function(response) {
                        this.notify('danger', 'No se guardó la recomendación', '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                seleccionar: function(carga) {
                    for (let i in this.cargas) {
                        this.cargas[i].seleccionado = false;
                    }
                    carga.seleccionado = true;
                    this.carga = carga;
                    if (!this.carga.tiene_competencias) {
                        Vue.nextTick(function() {
                            var myDropzone = new Dropzone("#silabo_dropzone");
                            myDropzone.on("success", function(file) {
                                swal('Agregado', 'Silabo registrado', 'success');
                                location.reload()
                            });
                            myDropzone.on("error", function(file) {
                                myDropzone.removeAllFiles();
                                swal('Error', 'No se pudo subir, asegurese que sea un archivo pdf y el peso sea menor a 1.5Mb',
                                    'error');
                            });
                        })
                    }
                },
                eliminarSilabo: function(cursoprogramado) {
                    var self = this;
                    swal({
                        title: "Eliminar silabo",
                        text: "¿Está seguro de que desea eliminar este silabo? Una vez que elimine el silabo por competencias," +
                            " no podrá recuperar los datos eliminados. TAMBIEN SE ELIMINARÁN LAS FÓRMULAS INGRESADAS.",
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Sí, eliminar',
                        showLoaderOnConfirm: true
                    }, function() {
                        self.$http.delete('/trabajador/{{ $trabajador->Trabajador }}/silabo_competencias/' + cursoprogramado, {}).then(
                            function(response) {
                                swal('Correcto', 'Silabo eliminado', 'success');
                                location.reload();
                            }).catch(function(response) {
                            swal('Error', response.data.message, 'error');
                        });
                    });
                },
                eliminarSilaboObjetivos: function(silabo_id) {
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
                    }, function() {
                        self.$http.delete('/api/trabajador/{{ $trabajador->Trabajador }}/silabo/' + silabo_id).then(function(response) {
                            swal('Correcto', 'Silabo eliminado', 'success');
                            //location.reload();
                        }).catch(function(response) {
                            swal('Error', response.data.message, 'error');
                        });
                    });
                },
                copiarSilabo: function() {
                    var self = this;
                    swal({
                        title: "Copiar silabo",
                        text: "¿Está seguro de que desea copiar este silabo? Los datos serán copiados del sílabo seleccionado, luego podrá editar lo registrado.",
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Sí, copiar',
                        showLoaderOnConfirm: true
                    }, function() {
                        self.$http.get('/api/trabajador/{{ $trabajador->Trabajador }}/silabo/' + self.alternativa + '/copiar', {
                            curso_programado_id: self.carga.curso_programado_id
                        }).then(function(response) {
                            swal('Correcto', response.data.msg || 'Silabo copiado', 'success');
                            location.reload();
                        }).catch(function(response) {
                            swal('Error', response.data.message, 'error');
                        });
                    });
                }
            },
            watch: {
                semestre: function() {
                    if (parseInt(this.semestre) !== 0)
                        this.obtenerSilabos();
                }
            }
        });
    </script>
@endsection
