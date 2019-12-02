@extends('layouts.plan_estudios.app')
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
                <div class="anchor" id="diagnostico_carrera"></div>
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-primary">Expandir todo</button>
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
                    <div class="row">
                        <div class="col-md-12">
                        @{{plan.cursos}}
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
                    cursos: []
                },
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
                    });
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