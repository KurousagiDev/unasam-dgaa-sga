@extends('layout.principal')
@section('content')
    <div id="app" class="panel panel-bordered-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Reprogramar clase</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <p><b>Escuela: </b>{{$curso->escuela->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Facultad: </b>{{$curso->escuela->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><b>Departamento académico: </b>{{$curso->datoscurso->departamento->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Semestre: </b>{{$curso->Semestre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <p><b>Docente: </b>{{utf8_encode($trabajador->NombreCompleto)}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Asignatura: </b>{{utf8_encode($curso->datoscurso->Nombre)}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Créditos: </b>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <p><b>Semana: </b>{{$clase->numero_semana}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Fecha y hora de inicio: </b>{{Carbon::parse($clase->fecha_inicio)->format('d/m/Y h:i A')}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Fecha y hora de fin: </b>{{Carbon::parse($clase->fecha_fin)->format('d/m/Y h:i A')}}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <h4>Reprogramar</h4>
                </div>
            </div>
            <form action="{{route('asistencia.curso.reprogramacion.store', [$clase->id])}}" method="POST">
                {{csrf_field()}}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fecha_inicio" class="control-label">Fecha en la que se recuperará la
                                clase</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required
                                   v-model="fecha_inicio"
                                   min="{{\Carbon\Carbon::parse($clase->fecha_fin)->toDateString()}}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="hora_inicio" class="control-label">Hora en la que se recuperará la clase</label>
                            <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" required
                                   v-model="hora_inicio">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-primary btn-labeled fa fa-save" type="button" @click="obtenerAmbiente">
                            Buscar ambientes disponibles
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="ambiente" class="control-label">Ambientes disponibles</label>
                        <select name="ambiente" id="ambiente" class="form-control" v-model="ambiente">
                            <option v-for="a in ambientes" :value="a.Ambiente">@{{ a.Ambiente }}</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                fecha_inicio: '',
                hora_inicio: '',
                ambientes: [],
                ambiente: ''
            }, ready: function () {
                $("#hora_inicio").min = '07:00',
                    $("#hora_inicio").max = '22:00'
            },
            methods: {
                obtenerAmbiente: function () {
                    this.$http.get('/asistencia/curso/{{$clase->sesion->id}}/reprogramacion/{{$clase->id}}', {
                        fecha_inicio: this.fecha_inicio,
                        hora_inicio: this.hora_inicio,
                        ambiente: this.ambiente
                    }).then(function (response) {
                        this.ambientes = response.data;
                    }).catch(function (response) {
                        swal('Mensaje', response.data.message, 'error');
                    })
                }
            }
        });

        @if(Session::has('guardado'))
$.niftyNoty({
            'message': '{{Session::get('guardado')}}',
            'container': 'floating',
            'type': 'success',
            'timer': 2500
        });
        @endif
        @if(Session::has('noguardado'))
$.niftyNoty({
            'message': '{{Session::get('noguardado')}}',
            'container': 'floating',
            'type': 'danger',
            'timer': 2500
        });
        @endif
        @if(Session::has('error'))
$.niftyNoty({
            'message': '{{Session::get('error')}}',
            'container': 'floating',
            'type': 'danger',
            'timer': 2500
        });
        @endif

    </script>
@endsection