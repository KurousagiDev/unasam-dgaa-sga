@extends('layout.principal')
@section('pagetitle', 'Lista de Solicitudes')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Solicitudes de certificados</h1>
    <p>{{$alumno->NombreCompleto}}</p>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de solicitudes de certificados realizadas</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center pad-all bord-all">
                                <div class="pad-ver">
                                    <img src="/res/fotos/{{$alumno->alumno}}.jpg"
                                         alt="Foto de perfil" class="img-lg img-border"
                                         onerror="{{'this.src="'.asset("images/av".(!$alumno->Varon?'6':'1').".png".'"')}}">
                                </div>
                                <h4 class="text-lg  mar-no">{{$alumno->NombreCompleto}}</h4>

                                <p class="text-sm text-muted">{{$alumno->escuela->nombre}}</p>

                                <!--div class="pad-ver btn-group">
                                    <a title="" href="#" class="btn btn-icon btn-hover-primary fa fa-facebook icon-lg add-tooltip"
                                       data-original-title="Facebook" data-container="body"></a>
                                    <a title="" href="#" class="btn btn-icon btn-hover-info fa fa-twitter icon-lg add-tooltip"
                                       data-original-title="Twitter" data-container="body"></a>
                                    <a title="" href="#" class="btn btn-icon btn-hover-danger fa fa-google-plus icon-lg add-tooltip"
                                       data-original-title="Google+" data-container="body"></a>
                                    <a title="" href="#" class="btn btn-icon btn-hover-mint fa fa-envelope icon-lg add-tooltip"
                                       data-original-title="Email" data-container="body"></a>
                                </div-->
                                @unless(user()->esConsultas())
                                    <a class="btn btn-block btn-success"
                                       href="{{route('alumno.foto.create', [$alumno->getId()])}}">
                                        Subir o modificar foto</a>
                                @endunless
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <h4>Nueva solicitud</h4>
                            </div>
                            <div class="row">
                                <a href="{{route('certificaciones.alumno.solicitudes.create', $alumno->getId())}}"
                                   class="btn btn-default btn-hover-primary btn-labeled fa fa-plus">Registrar una nueva
                                    solicitud</a>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Mis solicitudes</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table id="solicitud" class="table table-hover dataTable table-bordered" width="100%">
                                <thead>
                                <tr>
                                    <th width="5%">Estado</th>
                                    <th>Semestre</th>
                                    <th>N°</th>
                                    <th>Tipo</th>
                                    <th>Excepcionalidad</th>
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
                                                <span class="label label-purple" data-toggle="tooltip"
                                                      title="En Secretaria">
                                            En Firmas
                                        </span>
                                            @endif
                                            @if ($solicitud->estado == 2)
                                                <span class="label label-info" data-toggle="tooltip"
                                                      title="Por ser recogido">
                                             Por Recoger
                                        </span>
                                            @endif
                                            @if ($solicitud->estado == 4)
                                                <span class="label label-success" data-toggle="tooltip"
                                                      title="Entregado">
                                              Recogido
                                        </span>
                                            @endif
                                        </td>
                                        <td>{{$solicitud->semestre}}</td>
                                        <td>{{$solicitud->numeroSolicitud()}}</td>
                                        <td>{{utf8_encode($solicitud->tipo?$solicitud->tipo->descripcion:'--')}}</td>
                                        <td>{{utf8_encode($solicitud->excepcionalidad?$solicitud->excepcionalidad->descripcion:'--')}}</td>
                                        <td class="text-right text-bold">S/ {{number_format($solicitud->monto,2)}}</td>
                                        <td class="text-right">{{$solicitud->cantidad}}</td>
                                        <td>
                                            {{Carbon::parse($solicitud->fecha)->format('d/m/Y H:i')}}
                                        </td>
                                        <td>
                                            @if ($solicitud->estado == 0)
                                                <form action="{{route('certificaciones.alumno.solicitudes.destroy', [$alumno->getId(), $solicitud->id])}}"
                                                      method="POST">
                                                    {{csrf_field()}}
                                                    {{method_field('DELETE')}}
                                                    <div class="btn-group">
                                                        @if(guard()!='alumno')
                                                            <a href="/certificaciones/alumno/{{$alumno->getId()}}/solicitudes/{{$solicitud->id}}/edit"
                                                               data-toggle="tooltip"
                                                               data-original-title="Modificar detalles"
                                                               class="add-tooltip btn btn-sm btn-icon btn-default btn-hover-mint pli-pen"></a>
                                                        @endif
                                                        <button type="submit"
                                                                data-toggle="tooltip"
                                                                data-original-title="Cancelar solicitud"
                                                                class="add-tooltip btn btn-sm btn-icon btn-default btn-hover-danger icon-2x pli-file-trash">
                                                        </button>
                                                    </div>
                                                </form>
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
    <style>
        td, th {
            vertical-align: middle !important;
        }
    </style>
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