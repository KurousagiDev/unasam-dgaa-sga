@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.show', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Áreas de formación</li>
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
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th width="25%" class="text-center">Unidad de competencia</th>
                        <th class="text-center">Asignatura</th>
                        <th class="text-center">Ciclo</th>
                        <th class="text-center" width="40%">Capacidades</th>
                    </tr>
                    </thead>
                    <tbody>
                    <template v-for="(curso, index) in plan.cursos">
                        <tr v-for="(capacidad, index2) in curso.capacidades">
                            <td class="text-justify" v-if="index2 == 0" :rowspan="curso.capacidades.length">
                                <select class="form-control" v-model="curso.unidad_competencia_id">
                                    <option :value="comp.unidad.id" v-for="comp in competencias">@{{ comp.abreviacion }} - @{{ comp.unidad.codigo }}</option>
                                </select>
                               <h5>Tipo: </h5> @{{ obtenerUnidad(curso.unidad_competencia_id).tipo }}
                               <h6>Competencia: </h6> @{{ obtenerUnidad(curso.unidad_competencia_id).unidad.descripcion }}
                            </td>
                            <td v-if="index2 == 0" :rowspan="curso.capacidades.length">
                                @{{ curso.nombre }} <br><small class="text-muted">@{{ curso.codigo }}</small>
                                <br>
                                <b>Capacidades:</b> @{{curso.capacidades.length}}
                                <br>
                                <ui-button color="primary" class="mar-top" icon="add">Agregar capacidad</ui-button>
                            </td>
                            <td class="text-center" v-if="index2 == 0" :rowspan="curso.capacidades.length">@{{ curso.ciclo.Ciclo }}</td>
                            <td class="pad-no">
                                <div class="input-group">
                                    <span class="input-group-addon table-control" style="padding: 3px; min-width: 20px">
                                       <b>@{{ index2 + 1 }}</b> <br>
                                        <button class=" btn btn-flat-danger btn-hover-danger btn-xs square">
                                                <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                    <textarea v-model="capacidad.nombre" class="form-control table-control" rows="3"></textarea>
                                </div>
                            </td>
                        </tr>
                    </template>
                    </tbody>
                </table>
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
                    cursos: []
                },
                competencias: [],
                competencia: {},
                loading: false,
                filtro: '',
            },
            created: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/areas_formacion').then(function (response) {
                        this.plan = response.data.plan;
                        this.competencias = response.data.competencias;
                    });
                },
                obtenerUnidad: function(u){
                    if(!u){
                        return '';
                    }
                    let competencia = this.competencias.find(function(c){
                        return c.unidad.id == u;
                    });

                    return competencia;
                },
                agregar: function (arreglo, elementos) {
                    let e = elementos || {};
                    arreglo.push(e);
                },
                quitar: function (arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                guardar: function () {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/datos_generales', this.plan)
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
                }
            }
        });
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plan_estudios/extras.css')}}">
@endsection