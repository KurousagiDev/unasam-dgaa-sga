@extends('layout.principal')
@section('pagetitle', 'Registro de resoluciones')

{{--Content--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Resoluciones registradas
                        <small>Semestre: {{$semestre}}</small>
                    </h3>
                </div>
                <div class="panel-body" id="panel_resolucion" data-target="#panel_resolucion">
                    <input type="hidden" id="semestre" value="{{$semestre}}">
                    <input type="hidden" id="ver_todo" value="{{$ver_todo?1:0}}">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{route('resolucion.create')}}"
                               class="btn btn-primary btn-block btn-labeled fa fa-plus">
                                Registrar nueva resolución
                            </a>
                        </div>
                        <div class="col-md-3 text-right">
                            <div class="checkbox">
                                <input id="ver_todo_checkbox" class="magic-checkbox" type="checkbox"
                                       v-model="ver_todo">
                                <label for="ver_todo_checkbox">Ver todas</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="semestre" v-model="semestre" class="form-control">
                                @foreach($semestres as $s)
                                    <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a :href="'/resolucion?semestre='+semestre+'&ver_todo='+ver_todo" class="btn btn-primary">
                                Seleccionar
                            </a>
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
                                    @if(user()->administrador())
                                        <th>Usuario</th>
                                    @endif
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($resoluciones as $resolucion)
                                    <tr>
                                        <td>{{ucfirst($resolucion->motivo)}}</td>
                                        <td>{{$resolucion->fecha_resolucion->format('d/m/Y')}}</td>
                                        <td>{{$resolucion->created_at->format('d/m/Y')}}</td>
                                        <td style="white-space: nowrap">{{$resolucion->numero_resolucion}}</td>
                                        <td>{{$resolucion->alumnos->count()}}</td>
                                        <td>{{$resolucion->ejecutado?'Sí':'No'}}</td>
                                        @if(user()->administrador())
                                            <td style="white-space: nowrap">{{$resolucion->user->username}}
                                                ({{$resolucion->user_id }})
                                            </td>
                                        @endif
                                        <td class="text-center">
                                            <form action="{{route('resolucion.destroy', $resolucion)}}"
                                                  method="POST">
                                                <div class="btn-group">
                                                    <a href="{{route('resolucion.show', $resolucion)}}" data-original-title="Ver"
                                                       class="btn btn-icon btn-xs btn-mint add-tooltip">
                                                        <i class="pli-eye-visible icon-lg"></i>
                                                    </a>
                                                    @if(!$resolucion->ejecutado)
                                                        {{--}} <a href="{{route('resolucion.edit', $resolucion)}}"
                                                            class="btn btn-xs btn-primary">Editar</a>

                                                        {{csrf_field()}}
                                                        {{method_field('DELETE')}}
                                                        <button class="add-tooltip btn btn-xs btn-icon btn-danger"
                                                                data-original-title="Eliminar">
                                                            <i class="pli-trash icon-lg"></i>
                                                        </button>
--}}
                                                    @endif
                                                </div>
                                            </form>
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
        new Vue({
            el: "#app",
            data: {
                semestre: '',
                ver_todo: ''
            },
            ready: function () {
                this.semestre = $("#semestre").val();
                this.ver_todo = $("#ver_todo").val() === '1';

                $("#tabla_resoluciones").DataTable();
            }
        });

    </script>
@endsection