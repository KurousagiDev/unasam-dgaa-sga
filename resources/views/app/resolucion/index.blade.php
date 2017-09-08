@extends('layout.principal')
@section('pagetitle', 'Registro de resoluciones')

{{--Content--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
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
                            <table class="table table-condensed table-bordered" style="font-size: 12px;"
                                   id="tabla_resoluciones">
                                <thead>
                                <tr>
                                    <th>Motivo</th>
                                    <th>Fecha resolución</th>
                                    <th>Fecha registro</th>
                                    <th>Numero</th>
                                    <th>Alumnos afectados</th>
                                    <th>Ejecutado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($resoluciones as $resolucion)
                                    <tr>
                                        <td>{{ucfirst($resolucion->motivo)}}</td>
                                        <td>{{$resolucion->fecha_resolucion->format('d/m/Y')}}</td>
                                        <td>{{$resolucion->created_at->format('d/m/Y')}}</td>
                                        <td>{{$resolucion->numero_resolucion}}</td>
                                        <td>{{$resolucion->alumnos->count()}}</td>
                                        <td>{{$resolucion->ejecutado?'Sí':'No'}}</td>
                                        <td>
                                            @if(!$resolucion->ejecutado)
                                                <div class="btn-group">
                                                   {{--}} <a href="{{route('resolucion.edit', $resolucion)}}"
                                                       class="btn btn-xs btn-primary">Editar</a>--}}
                                                    <form action="{{route('resolucion.eliminar', $resolucion)}}" method="POST">
                                                        {{csrf_field()}}
                                                        {{method_field('DELETE')}}
                                                    <button class="add-tooltip btn btn-xs btn-hover-danger"
                                                            data-original-title="Eliminar">
                                                        <i class="fa fa-remove"></i>
                                                    </button>
                                                    </form>
                                                </div>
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
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla_resoluciones").DataTable();
        });
    </script>
@endsection