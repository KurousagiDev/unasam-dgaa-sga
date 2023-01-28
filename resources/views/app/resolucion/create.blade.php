@extends('layout.principal')
@section('pagetitle', 'Registro de resoluciones')

{{--Content--}}
@section('content')
    <div class="panel pane-default panel-bordered-primary" id="app">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-8">
                    <h3 class="panel-title">
                        Registro de resoluciones
                    </h3>
                </div>
            </div>
        </div>
        <div class="panel-body" id="panel_resolucion" data-target="#panel_resolucion">
            @if(user()->administrador())
                <div class="row">
                    <div class="col-md-4">
                        <label class="control-label text-bold">Escuela:</label>

                        <form action="/resolucion/create" id="form_escuela">
                            <select v-model="escuela" id="escuela" class="form-control" v-on:change="obtenerAlumnos()">
                                @foreach(user()->escuelas as $escuela)
                                    <option value="{{$escuela->escuela_id}}">
                                        {{$escuela->nombre}}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <label class="control-label text-bold">Semestre:</label>
                        <select name="semestre" v-model="semestre" class="form-control">
                            @foreach($semestres as $s)
                                <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" id="semestre" value="{{$semestre}}">
                    </div>
                </div>
                <hr>
            @endif
                <div class="row">
                   <div class="col-md-4">
                       <h4>Datos</h4>
                   </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="motivo" class="control-label">Motivo</label>

                        <select v-model="motivo" name="motivo" id="motivo" class="form-control">
                            <option value="reincorporacion">Reincorporación</option>
                            <option value="reserva">Reserva</option>
                            <option value="retiro">Retiro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="numero_resolucion" class="control-label">Numero de resolucion</label>
                            <input type="text" class="form-control" id="numero_resolucion" name="numero_resolucion"
                                   v-model="numero_resolucion" placeholder="Numero de resolucion">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fecha_resolucion" class="control-label">Fecha resolucion</label>
                            <input type="date" style="line-height: 1;" class="form-control" id="fecha_resolucion"
                                   name="fecha_resolucion"
                                   v-model="fecha_resolucion" placeholder="Fecha resolucion">
                        </div>
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="alumnos" class="control-label">Alumnos</label>
                            <select v-selectmultiple="alumno" v-model="alumno" id="alumnos" class="form-control"
                                    multiple name="alumnos">
                                <option v-for="alumno in alumnos"
                                        :value="alumno.id">@{{ alumno.id }} | @{{ alumno.nombre_completo }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="descripcion" class="control-label">Descripcion</label>
                        <textarea name="descripcion" class="form-control" id="descripcion" cols="30" name="descripcion"
                                  rows="4" v-model="descripcion"></textarea>
                    </div>
                </div>
                <div class="row" v-show="false">
                    <div class="col-md-3">
                        <input type="checkbox" name="ejecutado" v-model="ejecutado" class="labelauty"
                               data-labelauty="Posponer ejecución|Ejecutar inmediatamente">
                    </div>
                    <div class="col-md-3" v-if="!ejecutado">
                        <div class="form-group">
                            <label for="fecha_ejecucion" class="control-label">Fecha ejecución</label>
                            <input type="date" style="line-height: 1;" class="form-control" id="fecha_ejecucion"
                                   name="fecha_ejecucion"
                                   v-model="fecha_ejecucion" placeholder="Fecha resolucion">
                        </div>
                    </div>
                </div>
        </div>
        <div class="panel-footer">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <button class="btn btn-info btn-labeled"
                                v-on:click="save()">
                            Guardar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/select2.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {
                motivo: 'reserva',
                alumnos: [],
                alumno: {},
                descripcion: '',
                fecha_resolucion: '',
                numero_resolucion: '',
                ejecutado: true,
                escuela: '01',
                semestre: ''
            },
            ready: function () {
                this.semestre = $("#semestre").val();

                $("#panel_resolucion").niftyOverlay();
                @if(!user()->administrador())
                    this.obtenerAlumnos();
                @endif

            },
            methods: {
                obtenerAlumnos: function () {
                    $("#panel_resolucion").niftyOverlay('show');
                    this.$http.get('/api/resolucion', {
                        @if(user()->administrador())
                        escuela: this.escuela
                        @endif

                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        $("#panel_resolucion").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#panel_resolucion").niftyOverlay('hide');
                    });
                },
                save: function () {
                    $("#panel_resolucion").niftyOverlay('show');
                    this.$http.post('/resolucion', {
                        resolucion: this.$data,
                        semestre: this.semestre
                    }).then(function (response) {
                        swal('Completado', 'Resolucion Guardada', 'success');
                        $("#panel_resolucion").niftyOverlay('hide');
                        // window.location = '/resolucion';
                    }).catch(function (response) {
                        $("#panel_resolucion").niftyOverlay('hide');
                        swal('Error', 'No se pudo guardar, compruebe su conexión a internet e inténtelo nuevamente', 'error');
                    });
                }
            }

        });
    </script>
@endsection