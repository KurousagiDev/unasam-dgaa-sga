@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Consulta del estado de los alumnos</h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Búsqueda de alumnos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="consulta" class="control-label">Alumno: </label>
                                <input type="text" class="form-control" id="consulta" name="consulta"
                                       v-model="consulta" @keyup.enter="buscarAlumnos"
                                       placeholder="Código, Dni, Nombres o Apellidos del alumno">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="buscar" class="control-label">&nbsp;</label><br>
                                <button type="button" class="btn btn-primary" id="buscar"
                                        name="buscar" @click="buscarAlumnos">
                                    <i class="ti ti-search"></i> Buscar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="checkbox" v-model="solo_activos"
                                   data-labelauty="Todos los alumnos|Solo alumnos activos"
                                   class="labelauty">
                        </div>
                    </div>
                </div>
                <div class="panel-body" :class="{ 'pad-no': alumnos.length > 0 }" id="panel_alumnos"
                     data-target="#panel_alumnos">
                    <div class="nano" style="min-height:250px; max-height:400px" v-if="alumnos.length > 0">
                        <div class="nano-content">
                            <table class="table" id="tabla_alumnos" style="font-size: 11px">
                                <thead>
                                    <tr>
                                        <th width="3%">N°</th>
                                        <th>Código</th>
                                        <th>Alumno</th>
                                        <th>Cur.</th>
                                        <th width="3%">Act.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(index, alumno) in alumnos" v-if="alumno.activo >= solo_activos">
                                        <td>@{{ index + 1 }}</td>
                                        <td>
                                            @{{ alumno.codigo }}
                                        </td>
                                        <td>
                                            <a href="#" @click="seleccionarAlumno(alumno)">
                                                @{{ alumno.nombres }}
                                            </a>
                                        </td>
                                        <td>@{{ alumno.curricula }}</td>
                                        <td>
                                            <span class="label label-success" v-if="alumno.activo">Sí</span>
                                            <span class="label label-danger" v-if="!alumno.activo">No</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe introducir el nombre o código de un alumno y hacer click en
                                <strong>Seleccionar.</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Estado del alumno</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p><b>Código: </b><br> @{{ alumno.id }}</p>
                        </div>
                        <div class="col-md-5">
                            <p><b>Nombres y apellidos: </b><br> @{{ alumno.NombreCompleto }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><b>Escuela: </b><br> @{{ alumno.escuela.nombre }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Detalles del estado del alumno</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="checkbox" v-model="ver_solo_semestre_activo"
                                   data-labelauty="Todos los semestres|Solo el semestre activo"
                                   class="labelauty">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed">
                                <thead>
                                    <tr>
                                        <th>Semestre</th>
                                        <th>Puede matricularse</th>
                                        <th>Estado</th>
                                        <th>Tipo de matrícula</th>
                                        <th>Condición</th>
                                        <th>Vigente</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="estado in alumno.estados"
                                        v-if="(ver_solo_semestre_activo && estado.vigente) || !ver_solo_semestre_activo">
                                        <td>@{{ estado.semestre }}</td>
                                        <td>
                                            <div class="label label-success" v-if="estado.puede_matricularse">Sí</div>
                                            <div class="label label-danger" v-else>No</div>
                                        </td>
                                        <td>@{{ capitalizeFirstLetter(estado.detalle_estado.descripcion) }}</td>
                                        <td>@{{ capitalizeFirstLetter(estado.tipo_matricula) }}</td>
                                        <td>@{{ capitalizeFirstLetter(estado.condicion) }}</td>
                                        <td>
                                            <div class="label label-success" v-if="estado.vigente">Sí</div>
                                            <div class="label label-danger" v-else>No</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Sanciones</h4>
                        </div>
                    </div>
                    <div class="row" v-if="alumno.suspensiones">
                        <ol>
                            <li v-if="suspension.suspendido"  v-for="(index, suspension) in alumno.suspensiones">
                                <h4 class="text-thin">
                                    <span class="text-warning text-bold">Suspendido temporalmente. </span>
                                    Desde el <span class="text-bold text-primary">@{{ suspension.semestre_suspension }}</span>, hasta el <span class="text-bold text-primary">@{{ suspension.semestre_reincorporacion }}</span>.

                                </h4>
                                <ul>
                                    <li v-if="suspension.documento_suspension">
                                        <h5>Fue suspendido con el documento:
                                            <a class="btn-link" target="_blank" :href="'/res/resoluciones/' + suspension.documento_suspension + '.pdf'">@{{ suspension.documento_suspension }} </a>
                                        </h5>
                                    </li>
                                    <li v-if="suspension.reconsiderado">
                                        <h4>Fue reconsiderado, en el semestre @{{ suspension.semestre_reconsideracion }}, con el documento <a href="">@{{ suspension.documento_reconsideracion }}</a> </h4>
                                    </li>
                                </ul>
                            </li>
                            <li v-if="suspension.separado"  v-for="(index, suspension) in alumno.suspensiones">
                                <h4 class="text-thin">
                                    <span class="text-danger text-bold">Separado permanentemente. </span>
                                    Desde el <span class="text-bold text-primary">@{{ suspension.semestre_suspension }}</span>.
                                </h4>
                                <ul>
                                    <li v-if="suspension.documento_suspension">
                                        <h5>Fue separado con el documento:
                                            <a class="btn-link" target="_blank" :href="'/res/resoluciones/' + suspension.documento_suspension + '.pdf'">@{{ suspension.documento_suspension }} </a>
                                        </h5>
                                    </li>
                                    <li v-if="suspension.reconsiderado">
                                        <h4>Fue reconsiderado, en el semestre @{{ suspension.semestre_reconsideracion }}, con el documento <a href="">@{{ suspension.documento_reconsideracion }}</a> </h4>
                                    </li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                    <div class="row" v-if="!alumno.suspension">
                        <div class="alert alert-info">
                            El alumno no presenta sanciones debido al artículo 102 de la ley 30220.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                consulta: '171.0706.087',
                alumno: {
                    escuela: {},
                    estados: [],
                    suspension: {}
                },
                alumnos: [],
                solo_activos: false,
                ver_solo_semestre_activo: true
            },
            ready: function() {
                $("#panel_alumnos").niftyOverlay();
                this.buscarAlumnos();
            },
            methods: {
                buscarAlumnos: function() {
                    $("#panel_alumnos").niftyOverlay('show');
                    this.$http.get('/api/alumnos', {
                        q: this.consulta
                    }).then(function(response) {
                        this.alumnos = response.data.alumnos;
                        $("#panel_alumnos").niftyOverlay('hide');
                        Vue.nextTick(function() {
                            $(".nano").nanoScroller();
                        });
                    }).catch(function(response) {
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                        $("#panel_alumnos").niftyOverlay('hide');
                    });
                },
                seleccionarAlumno: function(alumno) {
                    $("#panel_convalidacion").niftyOverlay('show');
                    $("#panel_alumnos").niftyOverlay('show');
                    this.$http.get('/estado_alumno/' + alumno.codigo).then(function(response) {
                        this.alumno = response.data.alumno;
                        $("#panel_convalidacion").niftyOverlay('hide');
                        $("#panel_alumnos").niftyOverlay('hide');
                    }).catch(function(response) {
                        swal('Error', '', 'error');
                        $("#panel_convalidacion").niftyOverlay('hide');
                        $("#panel_alumnos").niftyOverlay('hide');
                    })
                },
                capitalizeFirstLetter: function(string) {
                    return string.charAt(0).toUpperCase() + string.slice(1);
                }
            }
        })
    </script>
@endsection
