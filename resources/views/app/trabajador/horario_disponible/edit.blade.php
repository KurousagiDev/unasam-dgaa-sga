@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Disponibilidad de horarios</h1>
    <p class="text-light">{{utf8_encode($trabajador->NombreCompleto)}}</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Semestre {{$semestre->Semestre}}</h3>
                </div>
                <div class="panel-body" id="panel_horarios" data-target="#panel_horarios">
                    <input type="hidden" id="ruta_api_edit"
                           value="{{route('api.trabajador.horario_disponible.edit', [$trabajador->Trabajador, $semestre->Semestre])}}">
                    <input type="hidden" id="ruta_api_store"
                           value="{{route('api.trabajador.horario_disponible.store', [$trabajador->Trabajador])}}">
                    <input type="hidden" id="semestre" value="{{$semestre->Semestre}}">
                    <div class="row">
                        <div class="col-md-12" v-if="horarios">
                            <table class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th class="text-center">Hora</th>
                                    <th class="text-center">Lunes</th>
                                    <th class="text-center">Martes</th>
                                    <th class="text-center">Miércoles</th>
                                    <th class="text-center">Jueves</th>
                                    <th class="text-center">Viernes</th>
                                    <th class="text-center">Sábado</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="i in 6">
                                    <td class="text-center">
                                        <span class="label label-success">@{{ i+7 }}:00 - @{{ i+8 }}:00</span>
                                    </td>
                                    <td v-for="j in 6" class="text-center pad-no">
                                        @include('app.trabajador.horario_disponible.edit.botones')

                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold text-center" colspan="7">Cambio de turno</td>
                                </tr>
                                <tr v-for="i in 15" v-if="i>=6">
                                    <td class="text-center">
                                        <span class="label label-success">@{{ i+7 }}:00 - @{{ i+8 }}:00</span>
                                    </td>
                                    <td v-for="j in 6" class="text-center pad-no">
                                        @include('app.trabajador.horario_disponible.edit.botones')
                                    </td>
                                </tr>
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
            el: "#app",
            data: {
                horarios: false,
                ruta_api_store: '',
                ruta_api_edit: '',
                semestre: ''
            },
            created: function () {
                $("#panel_horarios").niftyOverlay();
                this.ruta_api_store = $("#ruta_api_store").val();
                this.ruta_api_edit = $("#ruta_api_edit").val();
                this.semestre = $("#semestre").val();
            },
            ready: function () {
                this.obtenerHorarios();
            },
            methods: {
                obtenerHorarios: function () {
                    $("#panel_horarios").niftyOverlay('show');
                    this.$http.get(this.ruta_api_edit).then(function (response) {
                        this.horarios = response.data.horarios;
                        $("#panel_horarios").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', 'No se pudo cargar', 'error');
                        $("#panel_horarios").niftyOverlay('hide');
                    });
                },
                prohibirHora: function (hora) {
                    hora.cargando = true;
                    this.$http.post(this.ruta_api_store, {
                        semestre: this.semestre,
                        hora: hora.hora
                    }).then(function (response) {
                        hora.cargando = false;
                        hora.disponible = response.data.hora.disponible;
                        hora.programable = response.data.hora.programable;
                        hora.id = response.data.hora.id;
                    }).catch(function (response) {
                        hora.cargando = false;
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                permitirHora: function (hora) {
                    hora.cargando = true;
                    this.$http.delete(this.ruta_api_store + '/' + hora.id).then(function (response) {
                        hora.cargando = false;
                        hora.disponible = response.data.hora.disponible;
                        hora.programable = response.data.hora.programable;
                        hora.id = response.data.hora.id;
                    }).catch(function (response) {
                        hora.cargando = false;
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            }
        });
    </script>
@endsection
