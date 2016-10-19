@extends('print.layout')

@section('title', 'Padrón electoral - ' . $nombre)

@section('content')
    @foreach($facultades as $facultad)
        <div class="container" style="page-break-after: always">
            <div class="row">
                <div class="col-xs-3">
                    <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                         style="float: left;"
                         width="250px" height="65px" alt="Unasam">
                </div>
                <div class="col-xs-6">
                    <h3 class="text-center">UNIVERSIDAD NACIONAL <br> SANTIAGO ANTÚNEZ DE MAYOLO</h3>
                </div>
                <div class="col-xs-3">
                    <h4 class="text-center">COMITÉ ELECTORAL <br>
                        <small>Elecciones estudiantiles 2016-II</small>
                    </h4>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-10">
                    <h3>Facultad:
                        <small>{{$facultad->nombre}}</small>
                    </h3>
                </div>
                <div class="col-xs-2 pull-right">
                    <div class="text-right">
                        {{Carbon::now()}}
                    </div>
                </div>
            </div>
            @foreach($facultad->escuelas as $escuela)
                <div style="page-break-after: always">
                    <div class="row">
                        <div class="col-xs-8">
                            <h4>Escuela:
                                <small>{{$escuela->nombre}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($escuela->alumnos()->ordenado()->get()->chunk() as $alumno)
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
@endsection
@section('css')
    <style>
        .pad-no {
            padding: 2px 2px 2px 2px !important;
            vertical-align: middle !important;
        }
    </style>
@endsection

