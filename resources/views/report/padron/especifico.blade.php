@extends('print.layout')

@section('title', 'Padrón electoral - ' . $nombre)

@section('content')
    @foreach($facultades as $key2=>$facultad)
        @foreach($facultad->escuelas as $escuela)
            @foreach($escuela->alumnos()->ordenado()->get()->chunk($intervalo) as $key3=>$chunk)
                <div class="container" style="page-break-after: always; width: 100%">
                    <div class="row">
                        <div class="col-xs-3">
                            <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                                 style="float: left;"
                                 width="250px" height="65px" alt="Unasam">
                        </div>
                        <div class="col-xs-6">
                            <h4 class="text-center">UNIVERSIDAD NACIONAL <br> SANTIAGO ANTÚNEZ DE MAYOLO</h4>
                        </div>
                        <div class="col-xs-3">
                            <h4 class="text-center">COMITÉ ELECTORAL <br> FE-UNASAM <br>
                                <small>Elecciones estudiantiles {{$semestre}}</small>
                            </h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-10">
                            <h3 class="pad-no mar-no">Facultad:
                                <small>{{$facultad->nombre}}</small>
                            </h3>
                        </div>
                        <div class="col-xs-2 pull-right">
                            <div class="text-right">
                                Fecha: {{\Carbon\Carbon::now()->format('d/m/Y')}}
                            </div>
                        </div>
                    </div>
                    <div style="page-break-after: always">
                        <div class="row">
                            <div class="col-xs-8">
                                <h4>Escuela:
                                    <small>{{$escuela->nombre}}</small>
                                </h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-8">
                                <h4> Mesa N° {{$key3+1}}</h4>
                            </div>
                        </div>

                        <div class="row" style="page-break-after: always">
                            <table class="table table-bordered table-condensed" width="100%">
                                <thead>
                                <tr style="page-break-inside: avoid">
                                    <th class="text-center">N°</th>
                                    <th class="text-center">Escuela (Mesa N° {{$key3+1}})</th>
                                    <th class="text-center">Código</th>
                                    <th class="text-center">Alumno</th>
                                    <th width="20%" class="text-center">Firma</th>
                                    <th width="20%" class="text-center">Huella</th>
                                </tr>
                                </thead>
                                <tbody style="font-size: 10px">
                                @foreach($chunk as $key=>$alumno)
                                    <tr style="page-break-inside: avoid; height: 70px">
                                        <td class="pad-no text-center">{{$key+1}}</td>
                                        <td class="pad-no" style="font-size: 9px">{{utf8_encode($alumno->escuela)}}</td>
                                        <td class="pad-no">{{$alumno->codigo}}</td>
                                        <td class="pad-no">{{utf8_encode($alumno->alumno)}}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{----}}
            @endforeach
        @endforeach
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

