<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>5. Área de formación general</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>5.1. Mapa de competencias genéricas</b>
    </div>
</div>
@foreach($plan->modelo_educativo->competenciasgenericas as $num=>$generica)
    <div class="row mar-top pad-lft break-after">
        <div class="col-xs-12">
            {{$generica}}
            <table class="table table-bordered table-condensed">
                <thead>
                <tr>
                    <th>Competencias genéricas</th>
                    <th>Unidades de competencia</th>
                    <th>Asignaturas</th>
                    <th width="38%">Capacidades</th>
                </tr>
                </thead>
                <tbody class="no-break">
                @foreach($generica->unidadescompetenciasgenericas as $key=>$unigenerica)
                    @if($generica->unidadescompetenciasgenericas()->where('escuela_id', sprintf('%02d',$plan->escuela_id))->count() > 0)
                        @if($key==0)
                            <tr>
                                <td rowspan="{{count($generica->unidadescompetenciasgenericas)}}">
                                    <b>CG{{$num+1}}. </b>{{utf8_encode($generica->descripcion)}}</td>
                                @if($plan->escuela_id==(int)($unigenerica->escuela_id))
                                    <td><b>{{$unigenerica->codigo}}
                                            .</b> {{utf8_encode($unigenerica->descripcion)}}</td>
                                    <td>@foreach($unigenerica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                            {{$curso->Nombre}}
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach($unigenerica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                            @foreach($curso->capacidades as $cap=>$capacidad)
                                                <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}}</p>
                                                <br>
                                            @endforeach
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                        @else
                            <tr>
                                @if($plan->escuela_id==(int)($unigenerica->escuela_id))
                                    <td><b>{{$unigenerica->codigo}}
                                            .</b> {{utf8_encode($unigenerica->descripcion)}}</td>
                                    <td>@foreach($unigenerica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                            {{$curso->Nombre}}
                                        @endforeach</td>
                                    <td>
                                        @foreach($unigenerica->curso->whereLoose('Escuela',$plan->escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                            @foreach($curso->capacidades as $cap=>$capacidad)
                                                <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br>
                                                </p>
                                            @endforeach
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                        @endif
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach