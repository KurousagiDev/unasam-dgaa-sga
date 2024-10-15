@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitud registrada')

@section('title')
    <h1 class="page-header text-overflow">Solicitud registrada</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $solicitud->alumno->NombreCompleto }}</li>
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
                            <h3>FORMULARIO ÚNICO DE TRÁMITE DIGITAL </h3>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            <label><b>Dirigido a:</b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->dirigido_a }}">
                        </div>
                        <div class="col-xs-8 mar-top">
                            <label><b>Alumno: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->alumno->NombreCompleto }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>DNI: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->alumno->Dni }}">
                        </div>

                        <div class="col-xs-8 mar-top">
                            <label><b>Escuela: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->alumno->escuela->nombre }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>Código: </b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->alumno->alumno }}">
                        </div>

                        <div class="col-xs-4 mar-top">
                            <label><b>Correo personal:</b> </label>
                            <input type="email" readonly class="form-control" value="{{ $solicitud->alumno->Email }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>Correo institucional:</b> </label>
                            <input type="email" readonly class="form-control" value="{{ $solicitud->alumno->correo_institucional }}">
                        </div>
                        <div class="col-xs-4 mar-top">
                            <label><b>Celular:</b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->alumno->Celular }}">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            <label><b>Motivo o asunto:</b> </label>
                            <input type="text" readonly class="form-control" value="{{ $solicitud->motivo }}">
                        </div>
                        <div class="col-xs-12 mar-top">
                            <label><b>Descripción:</b> </label>
                            <textarea type="text" readonly class="form-control" rows="8">{{ $solicitud->descripcion }}
                                    </textarea>
                        </div>
                    </div>
                    <div class="row mar-top">
                        @if ($solicitud->revisado)
                            <div class="col-xs-6 text-center">
                                <div class="label label-success">Revisado</div>
                            </div>
                            @if ($solicitud->aprobado)
                                <div class="col-xs-6 text-center">
                                    <div class="label label-success">Aprobado</div>
                                </div>
                            @else
                                <div class="col-xs-6 text-center">
                                    <div class="label label-warning">Denegado</div>
                                </div>
                            @endif
                        @else
                            <div class="col-xs-6 text-center">
                                <div class="label label-warning">Pendiente de revisión</div>
                            </div>
                        @endif
                    </div>
                    @if(user()->can('puede_revisar_solicitudes', $solicitud))
                    <hr>
                    <div class="row">
                        <div class="col-xs-6 text-center">
                            <button class="btn btn-danger btn-bordered-danger btn-labeled">
                                <i class="btn-label pli-close"></i> Denegar solicitud</button>
                        </div>
                        <div class="col-xs-6 text-center">
                            <button class="btn btn-mint btn-labeled">
                                <i class="btn-label pli-yes"></i> Aprobar solicitud</button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

    </style>
@endsection
@section('js')
    <script>
        $('#tramites_alumno_solicitudes').attr('class', 'active');
    </script>
@endsection
