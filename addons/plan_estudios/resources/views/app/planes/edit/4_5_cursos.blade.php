@extends('plan_estudios::layouts.app')
@section('title')
    <div class="row">
        <div class="col-xs-10">
            <h1 class="page-header text-overflow">Plan de estudios</h1>
        </div>
        <div class="col-xs-2">
             <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small"
                       href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                       type="primary" color="default" raised>Atrás
            </ui-button>
        </div>
    </div>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Listado de cursos</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="areas_desempenio"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Cursos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="codigo" class="control-label">Número</label>
                                <select class="form-control" id="codigo" name="codigo" v-model="curso.codigo">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nombre" class="control-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                       v-model="curso.nombre">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="ciclo" class="control-label">Ciclo</label>
                                <select class="form-control" id="ciclo" name="ciclo" v-model="curso.ciclo">
                                    @foreach ($ciclos as $ciclo)
                                        <option value="{{ $ciclo->Ciclo }}">{{ encode($ciclo->Descripcion) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tipo" class="control-label">Tipo</label>
                                <select class="form-control" id="tipo" name="tipo" v-model="curso.tipo">
                                    <option value="O">OBLIGATORIO</option>
                                    <option value="E">ELECTIVO</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="horas_teoria" class="control-label">HT</label>
                                <input type="number" step="1" class="form-control" id="horas_teoria" name="horas_teoria"
                                       v-model="curso.horas_teoria">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="horas_practica" class="control-label">HP</label>
                                <input type="number" step="2" class="form-control" id="horas_practica"
                                       name="horas_practica"
                                       v-model="curso.horas_practica">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="departamento_academico" class="control-label">Departamento
                                        academico</label>
                                    <select class="form-control" id="departamento_academico"
                                            name="departamento_academico" v-model="curso.departamento_academico">
                                        @foreach ($departamentos as $departamento)
                                            <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="requisitos" class="control-label">Requisitos</label>
                                    <v-select multiple :options="plan.cursos" label="nombre" v-model="curso.requisitos"
                                              :reduce="function(v) { return v.id; }"></v-select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="requisitos" class="control-label">Creditos aprobados</label>
                                    <input type="number" step="1" class="form-control" id="creditos_aprobados"
                                       name="creditos_aprobados"
                                       v-model="curso.creditos_aprobados">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-info btn-labeled fa fa-plus" @click="agregarCurso">Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered table-small">
                                <thead>
                                    <tr>
                                        <td>N°</td>
                                        <td>Código</td>
                                        <td>Curso</td>
                                        <td>Tipo</td>
                                        <td>Ciclo</td>
                                        <td>Departamento</td>
                                        <td>Créditos</td>
                                        <td width="5%">HT</td>
                                        <td width="5%">HP</td>
                                        <!--td>HL</td-->
                                        <td width="20%">Requisitos</td>
                                        <td>Cred. <br> Aprob.</td>
                                        <td width="10%"></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(c, index) in plan.cursos">
                                        <tr v-if="!c.editando">
                                            <td>@{{ index + 1 }}</td>
                                            <td>@{{ c.codigo_original }}</td>
                                            <td>@{{ c.nombre }}</td>
                                            <td class="text-center">@{{ c.tipo }}</td>
                                            <td class="text-center">@{{ c.ciclo }}</td>
                                            <td width="5%" class="text-center">@{{ c.departamento_academico_nombre }}</td>
                                            <td width="5%" class="text-center">@{{ c.numero_creditos }}</td>
                                            <td class="text-center">@{{ c.horas_teoria }}</td>
                                            <td class="text-center">@{{ c.horas_practica }}</td>
                                            <!--td class="text-center">@{{ c.horas_laboratorio }}</td-->
                                            <td class="text-center">@{{ c.requisitos_codigos }}</td>
                                            <td class="text-center">@{{ c.creditos_aprobados }}</td>
                                            <td>
                                                <ui-icon-button color="primary" type="secondary" icon="edit" size="small" :disabled="c.loading"
                                                                @click="c.editando = true" tooltip="Editar">
                                                </ui-icon-button>
                                                <ui-icon-button color="red" type="secondary" icon="delete" size="small" :loading="c.loading"
                                                                @click="eliminarCurso(c)" tooltip="Eliminar">
                                                </ui-icon-button>
                                            </td>
                                        </tr>
                                        <tr v-else>
                                            <td>@{{ index + 1 }}</td>
                                            <td>@{{ c.codigo_original }}</td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="c.nombre">
                                            </td>
                                            <td class="text-center pad-no">
                                                <select class="form-control table-control" id="tipo" name="tipo" v-model="c.tipo">
                                                    <option value="O">O</option>
                                                    <option value="E">E</option>
                                                </select>
                                            </td>
                                            <td class="text-center pad-no">
                                                <select class="form-control table-control" id="ciclo" name="ciclo" v-model="c.ciclo">
                                                    @foreach ($ciclos as $ciclo)
                                                        <option value="{{ $ciclo->Ciclo }}">{{ encode($ciclo->Ciclo) }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="text-center pad-no" width="15%">
                                                <select class="form-control table-control" id="departamento_academico"
                                                        name="departamento_academico" v-model="c.departamento_academico">
                                                    @foreach ($departamentos as $departamento)
                                                        <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td></td>
                                            <td class="text-center pad-no">
                                                <input type="number" class="form-control table-control" v-model.number="c.horas_teoria">
                                            </td>
                                            <td class="text-center pad-no">
                                                <input type="number" step="2" class="form-control table-control" v-model.number="c.horas_practica">
                                            </td>
                                            <td class="text-center pad-no">
                                                <v-select multiple :options="plan.cursos" label="nombre"
                                                          v-model="c.requisitos" :reduce="function(v) { return v.id; }"
                                                          class="table-control"></v-select>
                                            </td>
                                            <td class="text-center pad-no">
                                                <input type="number" class="form-control table-control" v-model.number="c.creditos_aprobados">
                                            </td>
                                            <td>
                                                <ui-icon-button color="primary" type="secondary" icon="check" size="small" :disabled="c.loading"
                                                                @click="editarCurso(c)" tooltip="Editar">
                                                </ui-icon-button>
                                                <ui-icon-button color="red" type="secondary" icon="close_alt" size="small" :disabled="c.loading"
                                                                @click="c.editando = false" tooltip="Cancelar">
                                                </ui-icon-button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        Vue.component('v-select', VueSelect.VueSelect);
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    cursos: []
                },
                curso: {
                    codigo: '',
                    nombre: '',
                    ciclo: 'I',
                    tipo: 'O',
                    horas_teoria: 0,
                    horas_practica: 0,
                    horas_laboratorio: 0,
                    departamento_academico: 0,
                    creditos_aprobados: 0,
                    requisitos: []
                },
                loading: false,
                filtro: '',
            },
            mounted: function() {
                //$("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    //$("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/cursos').then(function(response) {
                        this.plan = response.data.plan;
                        //$("#panel").niftyOverlay('hide');
                    });
                },
                eliminarCurso: function(curso) {
                    curso.loading = true;
                    this.$http.delete('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/cursos/' + curso.id).then(function(response) {
                        curso.loading = false;
                        this.obtenerDatos();
                    }).catch(function(response) {
                        curso.loading = false;
                        this.obtenerDatos();
                     /*   $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No eliminado, revise que no sea prerequisito de otro curso',
                            closeBtn: true,
                            timer: 500
                        });*/
                    });
                },
                editarCurso: function(curso) {
                    curso.editando = true;
                    curso.loading = true;
                    this.$http.patch('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/cursos/' + curso.id, curso).then(function(response) {
                        curso.editando = false;
                        curso.loading = false;
                        this.obtenerDatos();
                    }).catch(function(response) {
                        curso.editando = false;
                        curso.loading = false;
                        this.obtenerDatos();
                      /*  $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No eliminado, revise que no sea prerequisito de otro curso',
                            closeBtn: true,
                            timer: 500
                        });*/
                    });
                },
                obtenerLongitudArea: function(area) {
                    let c = 0;
                    for (let i in area.competenciasespecificas) {
                        let competencia = area.competenciasespecificas[i];
                        for (let j in competencia.unidadescompetenciasespecificas) {
                            c++;
                        }
                    }
                    return c === 0 ? 1 : c;
                },
                agregarCurso: function() {
                    this.loading = true;
                    //$("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/cursos', this.curso).then(function(response) {
                        this.loading = false;
                        //$("#panel").niftyOverlay('hide');
                        this.obtenerDatos();
                      /*  $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });*/
                    }).catch(function(response) {
                        this.loading = false;
                        //$("#panel").niftyOverlay('hide');
                        /*$.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No guardado',
                            closeBtn: true,
                            timer: 500
                        });*/
                    });
                },
                quitar: function(arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                marcarEliminacion: function(arreglo, index, state) {
                    arreglo[index].eliminar = state;
                },
                guardar: function() {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/perfil_egreso', this.plan).then(function(response) {
                        this.loading = false;
                        //$("#panel").niftyOverlay('hide');
                        //    this.obtenerDatos();
                       /* $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });*/
                    }).catch(function(response) {
                        this.loading = false;
                        //$("#panel").niftyOverlay('hide');
                        /*$.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No guardado',
                            closeBtn: true,
                            timer: 500
                        });*/
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
