@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Propuesta de precarga docente
        <small>Para el semestre {{$semestre}}</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos que fueron propuestos como precarga {{$semestre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-hover table-condensed" id="table_teoria"
                                   style="width: 100%; font-size: 11px">
                                <thead>
                                <tr class="bg-gray-dark">
                                    <th>Escuela</th>
                                    <th>Código</th>
                                    <th>Curr.</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>H.T.</th>
                                    <th>H.P.</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos as $curso)
                                    <tr>
                                        <td style="white-space: nowrap;">{{$curso->escuela?$curso->escuela->abreviatura:'--'}}</td>
                                        <td style="white-space: nowrap;">{{$curso->curso->Curso}}</td>
                                        <td>{{$curso->curso->Curricula}}</td>
                                        <td style="white-space: nowrap;"><b>{{utf8_encode($curso->curso->Nombre)}}</b>
                                        </td>
                                        <td>{{$curso->curso->Ciclo}}</td>
                                        <td class="text-right">
                                            {{$curso->horas_teoria}}
                                        </td>
                                        <td class="text-right">
                                            {{$curso->horas_practica}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right text-bold"></td>
                                    <td class="text-right text-bold">{{$cursos->sum('horas_teoria')}}</td>
                                    <td class="text-right text-bold">{{$cursos->sum('horas_practica')}}</td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-right text-bold">Total de horas:</td>
                                    <td colspan="2" class="text-right text-bold">
                                        {{$cursos->sum('horas_teoria') + $cursos->sum('horas_practica')}}
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <h3>Docente: {{$trabajador->NombreCompleto}}</h3>
                        <h4>Departamento
                            Académico: {{$trabajador->departamento?$trabajador->departamento->nombre:'- Sin registrar -'}}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 hidden-print">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Manejar propuesta</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <button onclick="window.print();"
                                        class="btn btn-default btn-hover-success btn-labeled fa fa-print">
                                    Imprimir
                                </button>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-12">
                                <form action="{{route('trabajador.precarga.destroy', [$trabajador,$semestre])}}"
                                      id="form_delete">
                                    <button @click.prevent="eliminar()"
                                            class="btn btn-default btn-hover-danger btn-labeled fa fa-remove">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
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
            data: {},
            ready: function () {
            },
            methods: {
                eliminar: function () {
                    var self = this;
                    swal({
                                title: "Eliminar propuesta",
                                text: "¿Está seguro de que desea eliminar la propuesta enviada? Esta operación no puede revertirse",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Eliminar',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.delete($("#form_delete").attr('action')).then(function () {
                                    swal({
                                        title: "Completado",
                                        text: "Su propuesta de precarga 2017-1 ha sido eliminada. Ahora puede registrar una nueva propuesta.",
                                        type: "success"
                                    }, function () {
                                        window.location = "./create?semestre=2017-1";
                                    });
                                }).catch(function () {
                                    swal('Error', 'No se pudo eliminar.', 'error');
                                });

                            }
                    );
                }
            }
        });
    </script>
@endsection

