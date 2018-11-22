@extends('print.layout')
@section('title', 'Reporte uso del sistema virtual de aprendizaje -'.$departamento->nombre)

{{--Content--}}
@section('content')
    <div class="col-md-12">
        <div class="row">
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
               </div>
            <div class="col-xs-6">
                <img src="{{ public_path() .'/images/logo_ogevl_md.png'}}"
                     style="float: right;"
                     width="280px" height="90px" >
            </div>
        </div>

                <h3 class="panel-title text-center text-bold text-3x">Uso del Sistema Virtual de Aprendizaje por
                    docente <br> {{$departamento->nombre}}</h3>
            </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-condensed table-hover" id="tab">
                            <thead>
                            <tr>
                                <th class="text-center" width="%5">N°</th>
                                <th class="text-center">Código</th>
                                <th class="text-center">Dni</th>
                                <th class="text-center">Nombres y Apellidos</th>
                                <th class="text-center">Usa el SVA</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($sva as $k=>$svad)
                                <tr>
                                    <td class="text-center">{{$k+1}}</td>
                                    <td class="text-center">{{$svad->Trabajador}}</td>
                                    <td class="text-center">{{$svad->Dni}}</td>
                                    <td>{{$svad->NombreCompleto}}</td>
                                    <td class="text-center">{{$svad->usa}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row" v-else>
                    <div class="col-md-12">

                    </div>



    </div>
@endsection