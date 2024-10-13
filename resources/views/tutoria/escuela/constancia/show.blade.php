@extends('print.layout')

@section('title', 'Constancia')

@section('content')
    <div class="container">
        @include('layouts.tutoria.reportes._header')
        <div class="row" style="margin-top: 150px">
            <div class="col-xs-12 text-center">
                <h1>CONSTANCIA</h1>
            </div>
        </div>
        <div class="row" style="margin-top: 150px">
            <div class="col-xs-10 col-xs-offset-1">
                <p> La (el) Docente de la Escuela Profesional de <b>{{$escuela->nombre}}</b> de la Facultad
                    de <b>{{$escuela->facultad->nombre}}</b> que suscribe.</p>
                <p><b>HACE CONSTAR:</b></p>
                <p>Que, la (el) estudiante <b>{{$tutorado->alumno->NombreCompleto}}</b>, con
                    código <b>{{$tutorado->alumno->codigo}}</b>; ha recibido
                    <b>{{$tutorado->seguimientos()->count()}}</b>
                    sesiones de tutoría universtaria en el semestre <b>{{$tutorado->tutor->semestre}}</b>.</p>
                <p>Se expide la presente a solicitud de la interesada(o).</p>
            </div>
        </div>
        <div class="row" style="margin-top: 150px">
            <div class="col-xs-11">
                <p class=" text-right">Huaraz, {{\Carbon\Carbon::now()->format('d/m/Y')}}</p>
            </div>
        </div>
        <div class="row" style="margin-top: 200px">
            <div class="col-xs-10 col-xs-offset-1">
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th width="50%">Apellidos y Nombres del docente</th>
                        <td width="50%">{{encode($tutorado->tutor->trabajador->NombreCompleto)}}</td>
                    </tr>
                    <tr>
                        <th>DNI del docente</th>
                        <td>{{$tutorado->tutor->trabajador->Dni}}</td>
                    </tr>
                    <tr>
                        <th>Firma del docente</th>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        p {
            font-size: 22px;
            font-weight: 300 !important;
            text-align: justify;
        }

        td, th {
            vertical-align: middle !important;
            font-size: 20px;
            height: 50px;
        }
    </style>
@endsection