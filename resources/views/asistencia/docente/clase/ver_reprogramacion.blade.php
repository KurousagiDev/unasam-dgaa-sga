@extends('layout.principal')
@section('content')
    <div id="app" class="panel panel-bordered-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Datos de la clase programada inicialmente</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-4">
                    <p><b>Escuela: </b>{{$curso->escuela->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Facultad: </b>{{$curso->escuela->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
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
                    <p><b>Fecha y hora de
                            inicio: </b>{{Carbon::parse($clase->reprogramacion->fecha_inicio_original)->format('d/m/Y h:i A')}}
                    </p>
                </div>
                <div class="col-md-4">
                    <p><b>Fecha y hora de
                            fin: </b>{{Carbon::parse($clase->reprogramacion->fecha_fin_original)->format('d/m/Y h:i A')}}
                    </p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <h4>Solicitud de Reprogramación:
                        <a class="btn {{$clase->reprogramacion->estado=='PENDIENTE'?'btn-info':($clase->reprogramacion->estado=='REPROGRAMADO'?'btn-success':'btn-danger')}} btn-xs"
                           target="_blank">
                            <i class="{{$clase->reprogramacion->estado=='PENDIENTE'?'fa fa-spinner':($clase->reprogramacion->estado=='REPROGRAMADO'?'fa fa-check-square':'fa fa-times-rectangle')}}"></i> {{$clase->reprogramacion->estado}}
                        </a>
                    </h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <p><b>Fecha solicitada para la recuperación de la clase: </b>
                        {{Carbon::parse($clase->reprogramacion->fecha_inicio)->format('d/m/Y h:i A')}}
                        - {{Carbon::parse($clase->reprogramacion->fecha_fin)->format('h:i A')}}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <p><b>Ambiente solicitado para la recuperación de la clase: </b>
                            {{$clase->reprogramacion->ambiente}}</p>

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