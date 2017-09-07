@extends('layout.principal')
@section('pagetitle', 'Registro de resoluciones')

{{--Content--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Resoluciones registradas
                        <small>Semestre: {{$semestre}}</small>
                    </h3>
                </div>
                <div class="panel-body" id="panel_resolucion" data-target="#panel_resolucion">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{route('resolucion.create')}}"
                               class="btn btn-primary btn-block btn-labeled fa fa-plus">
                                Registrar nueva resolución
                            </a>
                        </div>
                        <div class="col-md-3">

                        </div>
                        <div class="col-md-3">
                            <select name="semestre" id="semestre" class="form-control">
                                @foreach($semestres as $s)
                                    <option value="{{ $s->Semestre }}" {{$s->Semestre == $semestre?'selected':''}}>{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">

                            <button class="btn btn-primary">
                                Seleccionar
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th>Motivo</th>
                                    <th>Fecha</th>
                                    <th>Numero</th>
                                    <th>Alumnos</th>
                                    <th>Ejecutado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($resoluciones as $resolucion)
                                    <tr>
                                        <td>{{ucfirst($resolucion->motivo)}}</td>
                                        <td>{{$resolucion->fecha_resolucion->format('d/m/Y')}}</td>
                                        <td>{{$resolucion->numero_resolucion}}</td>
                                        <td>{{$resolucion->alumnos}}</td>
                                        <td>{{$resolucion->ejectudo?'Sí':'No'}}</td>
                                        <td>
                                            @if(!$resolucion->ejecutado)
                                                <button class="btn btn-xs btn-primary">Editar</button>
                                                <button class="btn btn-xs btn-danger">
                                                    <i class="fa fa-remove"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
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
                numero_resoulcion: '',

            },
            ready: function () {
                $("#panel_resolucion").niftyOverlay();

                this.obtenerAlumnos();
            },
            methods: {
                obtenerAlumnos: function () {
                    $("#panel_resolucion").niftyOverlay('show');
                    this.$http.get('/api/resolucion').then(function (response) {
                        this.alumnos = response.data.alumnos;
                        $("#panel_resolucion").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#panel_resolucion").niftyOverlay('hide');
                    });
                },
                save: function () {
                    swal('Completado', 'Resolucion Guardada', 'success');
                }
            }

        });
    </script>
@endsection