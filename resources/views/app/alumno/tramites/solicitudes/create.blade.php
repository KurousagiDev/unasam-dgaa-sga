@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de solicitudes')

@section('title')
    <h1 class="page-header text-overflow">Registro de solicitudes</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <form action="{{ route('tramites.alumnos.solicitudes.store', $alumno->getId()) }}" method="POST">
        {{ csrf_field() }}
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
                                <select class="form-control" name="dirigido_a">
                                    <option value="Director de escuela" selected>Director de escuela</option>
                                    <option value="Decano">Decano</option>
                                </select>
                            </div>
                            <div class="col-xs-8 mar-top">
                                <label><b>Alumno: </b> </label>
                                <input type="text" readonly class="form-control" value="{{ $alumno->NombreCompleto }}">
                            </div>
                            <div class="col-xs-4 mar-top">
                                <label><b>DNI: </b> </label>
                                <input type="text" readonly class="form-control" value="{{ $alumno->Dni }}">
                            </div>

                            <div class="col-xs-8 mar-top">
                                <label><b>Escuela: </b> </label>
                                <input type="text" readonly class="form-control" value="{{ $alumno->escuela->nombre }}">
                            </div>
                            <div class="col-xs-4 mar-top">
                                <label><b>Código: </b> </label>
                                <input type="text" readonly class="form-control" value="{{ $alumno->alumno }}">
                            </div>

                            <div class="col-xs-4 mar-top">
                                <label><b>Correo personal:</b> </label>
                                <input type="email" readonly class="form-control" value="{{ $alumno->Email }}">
                            </div>
                            <div class="col-xs-4 mar-top">
                                <label><b>Correo institucional:</b> </label>
                                <input type="email" readonly class="form-control" value="{{ $alumno->correo_institucional }}">
                            </div>
                            <div class="col-xs-4 mar-top">
                                <label><b>Celular:</b> </label>
                                <input type="text" readonly class="form-control" value="{{ $alumno->Celular }}">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-12">
                                <label><b>Motivo o asunto:</b> </label>
                                <input type="text" name="motivo" required class="form-control">
                            </div>
                            <div class="col-xs-12 mar-top">
                                <label><b>Descripción:</b> </label>
                                <textarea type="text" name="descripcion" required class="form-control" rows="8"></textarea>
                            </div>
                            <div class="col-xs-12 mar-top">
                                <label><b>Anexo:</b> </label>
                                <input type="file" class="form-control">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <button class="btn btn-primary">Enviar solicitud</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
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
