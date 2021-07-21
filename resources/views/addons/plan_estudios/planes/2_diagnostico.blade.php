@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.show', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Diagnótico y competencias</li>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary"
                   @click="guardar">Guardar
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <!--div class="pad-hor">
        <ui-textbox floating-label label="Filtrar" v-model="filtro"></ui-textbox>
    </div-->
    <div class="list-group-item list-item-sm">
        <a href="#" class="text-uppercase text-bold">
            <div class="badge badge-success badge-icon badge-fw pull-left">1</div>
            Datos y aspectos generales
        </a>
    </div>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">2</div>
                Diagnóstico y competencias
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#diagnostico_carrera" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                2.1 Diagnóstico de la carrera
            </a>
            <a href="#competencias_academicas" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                3.5.1 Competencias Académicas
            </a>
            <a href="#requisitos_ingreso" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                3.5.2 Requisitos de postulación
            </a>
            <a href="#areas_desempenio" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                6 Áreas de formación
            </a>
        </div>

    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="anchor" id="diagnostico_carrera"></div>
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-primary" @click="expandir_todo">Expandir todo</button>
                    </div>
                    <h3 class="panel-title">
                        2.1 Diagnóstico de la carrera profesional
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('diagnosticos_carrera')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <template v-for="(diagnostico, index) in plan.diagnosticos_carrera">
                        <div class="row" style="margin-top: 5px; background-color: #DDD; vertical-align: middle;  padding: 5px 0 5px 0">
                            <div class="col-md-7">
                                <input type="text" id="titulo" class="form-control square"
                                       style="font-size: 1.2rem !important; font-weight: 500" v-model="diagnostico.titulo" required>
                            </div>
                            <div class="col-md-3">
                                <ui-button :type="diagnostico.expandido?'primary':'secondary'" color="primary"
                                           @click="diagnostico.expandido = !diagnostico.expandido">
                                    @{{ diagnostico.expandido?'Ocultar detalles':'Mostrar detalles' }}
                                </ui-button>
                            </div>
                            <div class="col-md-2">
                                <ui-button color="red" type="secondary" icon="remove"
                                           @click="quitar('diagnosticos_carrera', index)">
                                    Eliminar
                                </ui-button>
                            </div>
                        </div>
                        <div class="row" v-if="diagnostico.expandido">
                            <div class="col-md-12">
                                <table class="table table-condensed table-bordered">
                                    <thead>
                                    <tr>
                                        <th width="50%">Fortalezas</th>
                                        <th width="50%">Debilidades</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="pad-no">
                                        <textarea v-model="diagnostico.fortalezas" required rows="7"
                                                  class="form-control table-control"></textarea>
                                        </td>
                                        <td class="pad-no">
                                        <textarea v-model="diagnostico.debilidades" required rows="7"
                                                  class="form-control table-control"></textarea>
                                        </td>
                                    </tr>
                                    </tbody>
                                    <thead>
                                    <tr>
                                        <th width="50%">Oportunidades</th>
                                        <th width="50%">Amenazas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="pad-no">
                                        <textarea v-model="diagnostico.oportunidades" required rows="7"
                                                  class="form-control table-control"></textarea>
                                        </td>
                                        <td class="pad-no">
                                        <textarea v-model="diagnostico.amenazas" required rows="7"
                                                  class="form-control table-control"></textarea>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row" v-if="diagnostico.expandido">
                            <div class="col-md-12">
                                <label for="info_complementaria">Información complementaria</label>
                                <textarea v-model="diagnostico.info_complementaria" id="info_complementaria" required
                                          rows="5" class="form-control square"></textarea>
                            </div>
                        </div>
                    </template>

                </div>

                <div class="anchor" id="competencias_academicas"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.5.1 Competencias Académicas
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('competencias_academicas')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(competencia, index) in plan.competencias_academicas">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="competencia.descripcion"
                                       placeholder="Competencia académica">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('competencias_academicas', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="anchor" id="requisitos_ingreso"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.5.2 Requisitos de postulación e ingreso</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-textbox v-model="plan.requisitos_ingreso" multi-line rows="5"></ui-textbox>
                        </div>
                    </div>
                </div>

                <div class="anchor" id="areas_desempenio"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">6 Áreas de formación</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                           <table class="table table-condensed table-bordered">
                               <thead>
                               <tr>
                                   <th rowspan="2" class="text-center">
                                       Área de formación
                                       <ui-button color="primary" type="primary" @click="agregar('areas_desempenio', { competenciasespecificas: [{ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">
                                           Agregar
                                           <ui-tooltip>Agregar área de formación</ui-tooltip>
                                       </ui-button>
                                   </th>
                                   <th rowspan="2" width="35%" class="text-center">Competencias específicas</th>
                                   <th colspan="2" width="50%" class="text-center">Unidades de competencia</th>
                               </tr>
                               <tr>
                                   <th width="5%" class="text-center">Código</th>
                                   <th class="text-center">Descripción</th>
                               </tr>
                               </thead>
                               <tbody>
                               <template v-for="(area, index) in plan.areas_desempenio">
                                   <template v-for="(competencia, index2) in area.competenciasespecificas">
                                       <tr v-for="(unidad, index3) in competencia.unidadescompetenciasespecificas">
                                           <td class="pad-no" :rowspan="obtenerLongitudArea(area)" v-if="index2 === 0 && index3 === 0">
                                               <textarea class="form-control square" v-model="area.descripcion" rows="5"
                                                         :class="{'text-deleted': area.eliminar}"></textarea>
                                               @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion',
                                                ['arreglo' => 'plan.areas_desempenio', 'indice' => 'index', 'condicion' => 'area'])
                                                <ui-button color="primary" @click="area.competenciasespecificas.push({ unidadescompetenciasespecificas: [{ descripcion: '', eliminar: false, nuevo: true,}], descripcion: '', eliminar: false, nuevo: true})">Agregar competencia</ui-button>
                                           </td>
                                           <td class="pad-no" :rowspan="competencia.unidadescompetenciasespecificas.length" v-if="index3 === 0">
                                               <textarea class="form-control square" v-model="competencia.descripcion" rows="15"
                                                         :class="{'text-deleted': competencia.eliminar || area.eliminar}"></textarea>
                                               @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion',
                                               ['arreglo' => 'area.competenciasespecificas', 'indice' => 'index2', 'condicion' => 'competencia'])
                                               <br>
                                               <ui-button color="primary" @click="competencia.unidadescompetenciasespecificas.push({ descripcion: '', eliminar: false, nuevo: true,})">Agregar unidad</ui-button>
                                           </td>
                                           <td class="pad-no" >
                                               <ui-textbox v-model="unidad.codigo" class="p-y-5 mar-no"
                                                           :class="{'text-deleted': unidad.eliminar || competencia.eliminar || area.eliminar}"></ui-textbox>
                                               @include('addons.plan_estudios.planes.edit._boton_marcar_eliminacion',
                                               ['arreglo' => 'competencia.unidadescompetenciasespecificas', 'indice' => 'index3', 'condicion' => 'unidad'])
                                           </td>
                                           <td class="pad-no" :class="{'text-deleted': unidad.eliminar || competencia.eliminar || area.eliminar}">
                                               <textarea class="form-control square" v-model="unidad.descripcion" rows="3"></textarea>
                                           </td>
                                       </tr>
                                   </template>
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
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    diagnosticos_carrera: [],
                    competencias_academicas: [],
                    requisitos_ingreso: '',
                    areas_desempenio: [],
                },
                loading: false,
                filtro: '',
            },
            created: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/diagnostico').then(function (response) {
                        this.plan = response.data.plan;
                    });
                },
                obtenerLongitudArea: function(area){
                    let c = 0;
                    for (let i in area.competenciasespecificas){
                        let competencia = area.competenciasespecificas[i];
                        for (let j in competencia.unidadescompetenciasespecificas){
                            c++;
                        }
                    }
                    return c;
                },
                agregar: function (arreglo, elementos) {
                    let e = elementos || {};
                    this.plan[arreglo].push(e);
                },
                quitar: function (arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                marcarEliminacion: function (arreglo, index, state) {
                    //arreglo.splice(index, 1);
                    arreglo[index].eliminar = state;
                },
                guardar: function () {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/diagnostico', this.plan)
                        .then(function (response) {
                            this.loading = false;
                            $.niftyNoty({
                                type: 'success',
                                container: "floating",
                                title: 'Completado',
                                message: 'Datos guardados',
                                closeBtn: true,
                                timer: 500
                            });
                        });
                },
                expandir_todo: function () {
                    this.plan.diagnosticos_carrera.forEach(function (diagnostico) {
                        diagnostico.expandido = true;
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plan_estudios/extras.css')}}">
@endsection