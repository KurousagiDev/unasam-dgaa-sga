@extends('layout.principal')
@section('pagetitle', 'Lista de Solicitudes')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Mis solicitudes de certificados</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de solicitudes de certificados</h3>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <a href="{{route('certificados.alumno.solicitudes.create', $alumno->getId())}}" class="btn btn-default btn-hover-primary btn-labeled fa fa-plus">Agregar</a>
                    </div>
                    <hr>
                    <div class="col-md-12">
                        <table id="solicitud" class="table table-hover dataTable table-bordered" width="100%">
                            <thead>
                            <tr>
                                <th width="5%">Estado</th>
                                <th>Semestre</th>
                                <th>N°</th>
                                <th>Tipo</th>
                                <th>Monto</th>
                                <th>Cantidad</th>
                                <th>Fecha</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($alumno->solicitudes as $solicitud)
                                <tr>
                                    <td class="text-center">
                                        @if ($solicitud->estado == 0)
                                            <span class="label label-mint" data-toggle="tooltip">
                                           Por Aceptar
                                       </span>
                                        @endif
                                        @if ($solicitud->estado == 1)
                                            <span class="label label-purple" data-toggle="tooltip" title="En Secretaria">
                                            En Firmas
                                        </span>
                                        @endif
                                        @if ($solicitud->estado == 2)
                                            <span class="label label-info" data-toggle="tooltip" title="Por ser recogido">
                                             Por Recoger
                                        </span>
                                        @endif
                                        @if ($solicitud->estado == 4)
                                            <span class="label label-success" data-toggle="tooltip" title="Entregado">
                                              Recogido
                                        </span>
                                        @endif
                                    </td>
                                    <td>{{$solicitud->semestre}}</td>
                                    <td>{{$solicitud->numeroSolicitud()}}</td>
                                    <td>Bachillerato</td>
                                    <td class="text-right">{{number_format($solicitud->monto,2)}}</td>
                                    <td class="text-right">{{$solicitud->cantidad}}</td>
                                    <td>{{$solicitud->fecha}}</td>
                                    <td>
                                        <a href="solicitudes/{{$solicitud->id}}/edit" class="btn btn-xs btn-labeled btn-default btn-hover-mint fa fa-edit">Detalles</a>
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
@endsection

{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        $('solicitud').DataTable({
            "responsive": true,
            "stateSave": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
            }
        });

        $('#solicitud_index').addClass('active');
    </script>
@endsection