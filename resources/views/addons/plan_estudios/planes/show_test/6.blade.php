<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>6. Área de formación específica y especializada</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>6.1. Mapa de competencias específicas</b>
    </div>
</div>

@foreach($plan->areasdesempenio as $area)
    <div class="row pad-lft page break-after">
        <div class="col-xs-12" style="padding-top: 10px; page-break-before: always !important">
            <p align="center"><b>{{utf8_encode($area->descripcion)}}</b></p>
        </div>
        <div class="col-xs-12"><br>
            <table class="table table-responsive table-bordered table-condensed">
                <tbody>
                <tr>
                    <th>Competencias específicas</th>
                    <th>Unidades de competencia</th>
                    <th>Asignaturas</th>
                    <th width="38%">Capacidades</th>
                </tr>
                @foreach($area->competenciasespecificas as $especifica)
                    @foreach($especifica->unidadescompetenciasespecificas as $key=>$uniespecifica)
                        @if($key==0)
                            <tr>
                                <td rowspan="{{count($especifica->unidadescompetenciasespecificas)}}">{{utf8_encode($especifica->descripcion)}}</td>
                                <td><b>{{$uniespecifica->codigo}}
                                        .</b> {{utf8_encode($uniespecifica->descripcion)}}</td>
                                <td>@foreach($uniespecifica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$plan->curricula) as $numc=>$curso)
                                        {{$curso->Nombre}}
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($uniespecifica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$plan->curricula) as $curso)
                                        @foreach($curso->capacidades as $cap=>$capacidad)
                                            <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br></p>
                                        @endforeach
                                    @endforeach
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td><b>{{$uniespecifica->codigo}}
                                        .</b> {{utf8_encode($uniespecifica->descripcion)}}</td>
                                <td>@foreach($uniespecifica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$plan->curricula) as $numc=>$curso)
                                        {{$curso->Nombre}}
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($uniespecifica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$plan->curricula) as $curso)
                                        @foreach($curso->capacidades as $cap=>$capacidad)
                                            <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br></p>
                                        @endforeach
                                    @endforeach
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach

