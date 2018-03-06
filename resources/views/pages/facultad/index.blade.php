@extends('print.layout')

@section('title', 'Lista de estudiantes por facultad - ' . $semestre)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-10">
                <h2>Lista de estudiantes por facultad</h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()?user()->getId():'Invitado'}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Semestre
                    <small>{{$semestre}}</small>
                </h3>
            </div>
        </div>
        <hr>
        <div class="row" style="page-break-after: always">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-condensed" id="table_data"
                       style="font-size: 12px">
                    <thead>
                    <tr>
                        <th>Abreviación</th>
                        <th>Facultad</th>
                        <th>N° matriculados</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($facultades as $facultad)
                        <tr>
                            <td>{{$facultad->abreviatura}}</td>
                            <td>{{$facultad->nombre}}</td>
                            <td>{{$facultad->numero_alumnos($semestre)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
