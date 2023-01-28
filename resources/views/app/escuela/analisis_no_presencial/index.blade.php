@extends('layout.principal')
@section('pagetitle', 'Condiciones de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula->Curricula)
@section('title')
    <h1 class="page-header text-overflow">Condiciones de la adaptación de la educación NO presencial con carácter
        excepcional de las asignaturas</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$curricula->Curricula}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Lista de cursos</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="text-thin">Escuela</h5>
                        <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                            @foreach($escuelas as $e)
                                <option value="{{$e->id}}">{{$e->nombre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5 class="text-thin">Currícula</h5>
                        <select class="form-control" name="curricula" id="curricula"
                                v-model="curricula_id">
                            @foreach($curriculas as $c)
                                <option value="{{$c->Curricula}}">{{$c->Curricula}}{{$c->Vigente?' - Vigente':''}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 bord-rgt">
                        <h5>&nbsp;</h5>
                        <a :href="'/escuela/'+escuela_id+'/analisis_no_presencial?curricula='+curricula_id"
                           class="btn btn-default">Seleccionar
                        </a>
                    </div>
                    <div class="col-md-4 text-center">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-primary btn-lg btn-labeled fa fa-save" @click="guardar">Guardar cambios
                        </button>
                        <a :href="'/escuela/'+escuela_id+'/constancia_no_presencial?curricula='+curricula_id"
                           class="btn btn-info">Subir constancia de análisis
                        </a>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Sílabos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <a class="btn btn-default btn-labeled fa fa-print" :href="'/escuela/'+escuela_id+'/analisis_no_presencial/'+curricula_id" target="_blank">Imprimir</a>
                        <a class="btn btn-default btn-labeled fa fa-file-excel-o" :href="'/escuela/'+escuela_id+'/analisis_no_presencial/'+curricula_id+'?excel=1'" target="_blank">Excel</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center">N°</th>
                                <th class="text-center">Asignatura</th>
                                <th class="text-center">Departamento</th>
                                <th class="text-center">
                                    Ciclo <br> Créd. <br> Tipo
                                </th>
                                <th width="10%" class="text-center">Accesibilidad</th>
                                <th width="10%" class="text-center">Adaptabilidad</th>
                                <th width="10%" class="text-center">Calidad</th>
                                <th width="10%" class="text-center">Disponibilidad</th>
                                <th width="10%" class="text-center">Seguimiento</th>
                                <th width="10%" class="text-center">Pertinencia y coherencia</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{ curso.n}}</td>
                                <td>@{{ curso.nombre}} <small class="text-muted">@{{ curso.codigo}}</small></td>
                                <td>@{{ curso.departamento.nombre }}</td>
                                <td class="text-center"><span class="label label-info">@{{ curso.ciclo.romano}} - @{{ curso.numero_creditos}} - @{{ curso.tipo}}</span>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" class="labelauty2" v-model="curso.accesibilidad"
                                           name="accesibilidad" value="1" style="text-align: center"
                                           data-labelauty="No|Sí">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" class="labelauty2" v-model="curso.adaptabilidad"
                                           name="adaptabilidad" value="1" style="text-align: center"
                                           data-labelauty="No|Sí">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" class="labelauty2" v-model="curso.calidad"
                                           name="calidad" value="1" style="text-align: center" data-labelauty="No|Sí">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" class="labelauty2" v-model="curso.disponibilidad"
                                           name="disponibilidad" value="1" style="text-align: center"
                                           data-labelauty="No|Sí">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" class="labelauty2" v-model="curso.seguimiento"
                                           name="seguimiento" value="1" style="text-align: center"
                                           data-labelauty="No|Sí">
                                </td>
                                <td class="text-center">
                                    @if($constancia)
                                        <input type="checkbox" class="labelauty2" v-model="curso.pertinencia"
                                               name="pertinencia" value="1" style="text-align: center"
                                               data-labelauty="No|Sí">
                                    @else
                                        Ingrese la constancia de análisis del departamento
                                    @endif
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }

        input.labelauty + label {
            display: inline-block !important;
            margin-bottom: 0 !important;
            padding: 5px !important;
        }

    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{$escuela->id}}',
                curricula_id: '{{$curricula->Curricula}}',
                cursos: []
            },
            ready: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos() {
                    this.$http.get('/api/escuela/' + this.escuela_id + '/analisis_no_presencial/' + this.curricula_id).then(function (response) {
                        this.cursos = response.data.cursos;
                        setTimeout(function () {
                            $(".labelauty2").labelauty();
                        }, 100);
                    });
                },
                guardar() {
                    let self = this;
                    this.$http.post('/api/escuela/' + this.escuela_id + '/analisis_no_presencial', {
                        cursos: self.cursos
                    }).then(function (response) {
                        this.obtenerDatos();
                        swal('Guardado', 'Cambios registrados', 'success');
                    }).catch(function (response) {
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                iniciarTabla() {
                    $("#tabla_silabos").DataTable();
                }
            }
        });
    </script>
@endsection