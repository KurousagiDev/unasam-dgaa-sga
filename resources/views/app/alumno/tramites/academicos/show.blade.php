@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitud de administración académica')

@section('title')
    <h1 class="page-header text-overflow">Solicitud de administración académica</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $academico->alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-2"></div>
        <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="card card-bordered-primary">
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-xs-12 text-center col">
                            <h3>Solicitudes por conceptos de servicios de administración académica</h3>
                        </div>
                    </div>
                    <hr>
                    @if ($academico->revisado)
                        <div class="row">
                            <div class="col-xs-12">
                                @if ($academico->aprobado)
                                    <div class="alert alert-success">
                                        La solicitud ha sido aprobada
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        La solicitud ha sido denegada
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12">
                                <h5>Observación</h5>
                                {{ $academico->observacion }}
                            </div>
                        </div>
                        <hr>
                    @else
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="alert alert-warning">
                                    La solicitud está pendiente de revisión
                                </div>
                            </div>
                        </div>
                        <hr>
                    @endif
                    <div class="row">
                        <div class="col-xs-8 mar-top">
                            <label><b>Alumno: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $academico->alumno->NombreCompleto }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>DNI: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $academico->alumno->Dni }}">
                        </div>

                        <div class="col-xs-8 mar-top">
                            <label><b>Escuela: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $academico->alumno->escuela->nombre }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>Código: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $academico->alumno->alumno }}">
                        </div>

                        <div class="col-xs-4 mar-top">
                            <label><b>Correo personal:</b> </label>
                            <input type="email" readonly class="form-control" value="{{ $academico->alumno->Email }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>Correo institucional:</b> </label>
                            <input type="email" readonly class="form-control" value="{{ $academico->alumno->correo_institucional }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>Celular:</b> </label>
                            <input type="text" readonly class="form-control" value="{{ $academico->alumno->Celular }}">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            <label><b>Tipo de documento a solicitar:</b> </label>
                            <input type="text" name="motivo" readonly class="form-control" value="{{ $academico->tipo }}">
                        </div>
                        <div class="col-xs-12 mar-top">
                            <label><b>Motivo o asunto:</b> </label>
                            <input type="text" name="motivo" readonly class="form-control" value="{{ $academico->motivo }}">
                        </div>
                        <div class="col-xs-12 mar-top">
                            <label><b>Descripción:</b> </label>
                            <textarea type="text" name="descripcion" readonly class="form-control" rows="8">{{ $academico->descripcion }}</textarea>
                        </div>
                        <div class="col-xs-12 mar-top">
                            <label><b>Anexo:</b> </label>
                            <input type="file" class="form-control">
                        </div>
                        <div class="col-xs-12 mar-top">
                            <label><b>Voucher de pago:</b> </label>
                            <input type="file" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#tramites_alumno_academicos').attr('class', 'active');
    </script>
@endsection
