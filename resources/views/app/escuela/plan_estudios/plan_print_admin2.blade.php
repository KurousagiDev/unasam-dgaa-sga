@extends('print.layout')
@section('content')
    <div class="container identificador"><br>
        @include('app.escuela.plan_estudios.print.caratula')
        <br><br>
        @include('app.escuela.plan_estudios.print.datos_generales')
        @include('app.escuela.plan_estudios.print.datos_plan')
        <br><br>
        <div class="row mar-lft break-before">
            @include('app.escuela.plan_estudios.print.1_descripcion')
        </div>
        <br><br>
        <div class="row mar-lft break-before">
            @include('app.escuela.plan_estudios.print.2_diagnostico')
        </div>
        <br>
        @include('app.escuela.plan_estudios.print.3_modelo')
        <br>
        <div class="row mar-lft break-before">
            @include('app.escuela.plan_estudios.print.4_perfil')
        </div>
        <br>
        <div class="row mar-lft break-before">
            <div class="col-xs-12">
                <p><b>5. Área de formación general</b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p>Mapa de competencias genéricas</p>
                    </div>
                </div>
            </div>
        </div>
        @foreach($plan->modelo_educativo->competenciasgenericas as $num=>$generica)
            @if($generica->unidadescompetenciasgenericas()->where('escuela_id', sprintf('%02d',$plan->escuela_id))->count() > 0)
                <div class="row mar-lft break-after">
                    <div class="col-xs-12">
                        <table class="table table-bordered table-condensed"
                               style="font-size: 28px !important;">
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
                                @if($key==0)
                                    <tr>
                                        <td rowspan="{{count($generica->unidadescompetenciasgenericas)}}">
                                            <b>CG{{$num+1}}. </b>{{utf8_encode($generica->descripcion)}}</td>
                                        @if($plan->escuela_id==(int)($unigenerica->escuela_id))
                                            <td><b>{{$unigenerica->codigo}}
                                                    .</b> {{utf8_encode($unigenerica->descripcion)}}</td>
                                            <td>@foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                    {{$curso->Nombre}}
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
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
                                            <td>@foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                    {{$curso->Nombre}}
                                                @endforeach</td>
                                            <td>
                                                @foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                                    @foreach($curso->capacidades as $cap=>$capacidad)
                                                        <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br>
                                                        </p>
                                                    @endforeach
                                                @endforeach
                                            </td>
                                        @endif
                                    </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endforeach
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>6. Área de formación específica y especializada</b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p>Mapa de competencias específicas</p>
                    </div>
                </div>
            </div>
        </div>
        @foreach($plan->areasdesempenio as $area)
            <div class="row mar-lft page break-after">
                <div class="col-xs-12" style="padding-top: 10px; page-break-before: always !important">
                    <p align="center"><b>{{utf8_encode($area->descripcion)}}</b></p>
                </div>
                <div class="col-xs-12"><br>
                    <table class="table table-responsive table-bordered table-condensed"
                           style="font-size: 28px; width: 100% !important;">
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
                                        <td>@foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                {{$curso->Nombre}}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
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
                                        <td>@foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                {{$curso->Nombre}}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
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


        <br><br>
        <div class="row mar-lft break-after">
            <div class="col-xs-12">
                <p><b>7. Plan de estudios</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>7.1. Distribución de asignaturas según áreas formativas</b></p><br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.1. Asignaturas de formación general</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="10%">Ciclo</th>
                                        <th width="10%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','1') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->codigo}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->Ciclo}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                                        <td align="center">
                                            {{$plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','1')->sum('NumeroCreditos')}}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.2. Asignaturas de formación específicos</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="10%">Ciclo</th>
                                        <th width="10%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','2') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->codigo}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->Ciclo}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                                        <td align="center">
                                            {{$plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','2')->sum('NumeroCreditos')}}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.3. Asignaturas de formación especializada</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="10%">Ciclo</th>
                                        <th width="10%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','3') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->codigo}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->Ciclo}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                                        <td align="center">
                                            {{$plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','3')->sum('NumeroCreditos')}}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.4. Asignaturas electivas de formación especifica</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="10%">Ciclo</th>
                                        <th width="10%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','E')->whereLoose('curso_area_formativa_id','2') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->codigo}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->Ciclo}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                                        <td align="center">
                                            {{$plan->cursos->whereLoose('TipoCurso','E')->whereLoose('curso_area_formativa_id','2')->sum('NumeroCreditos')}}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.5. Asignaturas electivas de formación especializada</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="10%">Ciclo</th>
                                        <th width="10%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','E')->whereLoose('curso_area_formativa_id','3') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->codigo}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->Ciclo}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                                        <td align="center">
                                            {{$plan->cursos->whereLoose('TipoCurso','E')->whereLoose('curso_area_formativa_id','3')->sum('NumeroCreditos')}}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <br><br>

            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>7.2. Organización del Plan de Estudios por áreas formativas</b></p>
            </div>
        </div>
        <div class="row break-after">
            <div class="col-xs-12 text-center">
                <table class="table table-bordered table-condensed" style="font-size: 20px">
                    <tbody>
                    <tr class="bg-gray">
                        <th width="10%" rowspan="2" class="rotate reducir"
                            style="vertical-align: middle!important;" class="">
                            <div>Código</div>
                        </th>
                        <th width="30%" rowspan="2" class="text-center"
                            style="vertical-align: middle!important;">
                            Asignatura
                        </th>
                        <th width="2%" rowspan="2" class="rotate reducir"
                            style="vertical-align: middle!important;">
                            <div style="position: relative; width: 50px !important;">Créditos</div>
                        </th>
                        <th rowspan="2" width="2%"
                            style="height: 150px; vertical-align: middle!important;" class="rotate reducir">
                            <div>Tipo</div>
                        </th>
                        <th colspan="4" class="reducir text-center">Horas</th>
                        <th colspan="3" class="reducir text-center">Áreas de formación</th>
                        <th colspan="4" class="reducir text-center">Componente</th>
                        <th rowspan="2"
                            style="vertical-align: middle!important;" class="reducir">
                            <div class="rotate" style="position: relative;">Requisito</div>
                        </th>
                    </tr>
                    <tr class="bg-gray">
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div style="vertical-align: middle; !important;">
                                Teoría
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div style="vertical-align: middle; !important;">
                                Práctica
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div style="vertical-align: middle; !important;">
                                Virtual
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div>
                                Total Horas
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div>General</div>
                        </th>
                        <th style="vertical-align: middle!important;" class="reducir rotate">
                            <div><span>Específico</span></div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div>Especialidad</div>
                        </th>
                        <th style="vertical-align: middle !important;" class="rotate reducir">
                            <div>Investigación</div>
                        </th>
                        <th style="vertical-align: middle !important;" class="rotate reducir">
                            <div>Ciudadanía</div>
                        </th>
                        <th style="height: 150px; vertical-align: middle !important;" class="rotate reducir">
                            <div>Responsabilidad social</div>
                        </th>
                        <th style="vertical-align: middle !important;" class="rotate reducir">
                            <div>Experiencia preprofesional</div>
                        </th>
                    </tr>
                    </tbody>
                    <tbody>
                    @foreach($ciclo as $key=>$c)
                        @if(($key+1)<= (int)($escuela->duracion_semestres))
                            <tr align="center">
                                <td colspan="16"><b>{{$c->Ciclo}} Ciclo</b></td>
                            </tr>
                        @endif
                        @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O') as $num=>$curso)
                            <tr>
                                <td>{{$curso->codigo}}</td>
                                <td class="text-left">{{$curso->Nombre}}</td>
                                <td>{{$curso->NumeroCreditos}}</td>
                                <td>{{$curso->TipoCurso}}</td>
                                <td>{{$curso->HorasTeoria}}</td>
                                <td>{{$curso->HorasPractica}}</td>
                                <td>0</td>
                                <td>{{$curso->HorasReales}}</td>
                                @if($curso->curso_area_formativa_id)
                                    @if($curso->area_formativa->id=='1')
                                        <td>X</td>
                                        <td></td>
                                        <td></td>
                                    @endif
                                    @if($curso->area_formativa->id=='2')
                                        <td></td>
                                        <td>X</td>
                                        <td></td>
                                    @endif
                                    @if($curso->area_formativa->id=='3')
                                        <td></td>
                                        <td></td>
                                        <td>X</td>
                                    @endif
                                @else
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                @endif
                                <td>{{$curso->investigacion?'X':''}}</td>
                                <td>{{$curso->ciudadania?'X':''}}</td>
                                <td>{{$curso->responsabilidad?'X':''}}</td>
                                <td>{{$curso->experienciapre?'X':''}}</td>
                                <td>
                                    @foreach($curso->prerequisitos as $requi)
                                        {{$requi->curso_pre?$requi->curso_pre->codigo:''}}<br>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                        @foreach($plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo) as $key=>$curso_electivo)
                            @for($i = 0; $i < $curso_electivo->cantidad; $i++)
                                <tr>
                                    <td></td>
                                    <td class="text-left">
                                        @if(!$curso_electivo->numerar)
                                            {{$curso_electivo->denominacion}}
                                        @else
                                            ELECTIVO {{$curso_electivo->numero + $i}}
                                            {{$curso_electivo->denominacion?'('.$curso_electivo->denominacion.')':''}}
                                        @endif
                                    </td>
                                    <td>{{$curso_electivo->numero_creditos}}</td>
                                    <td>{{$curso_electivo->tipo_curso}}</td>
                                    <td>{{$curso_electivo->horas_teoria}}</td>
                                    <td>{{$curso_electivo->horas_practica}}</td>
                                    <td>{{$curso_electivo->horas_virtuales}}</td>
                                    <td>{{($curso_electivo->horas_teoria + $curso_electivo->horas_practica + $curso_electivo->horas_virtuales)}}</td>
                                    <td></td>
                                    <td>{{$curso_electivo->especialidad?'':'X'}}</td>
                                    <td>{{$curso_electivo->especialidad?'X':''}}</td>
                                    <td>{{$curso_electivo->componente === 'investigacion'?'X':''}}</td>
                                    <td>{{$curso_electivo->componente === 'ciudadania'?'X':''}}</td>
                                    <td>{{$curso_electivo->componente === 'responsabilidad'?'X':''}}</td>
                                    <td>{{$curso_electivo->componente === 'experiencia'?'X':''}}</td>
                                    <td>{{$curso_electivo->requisitos}}</td>
                                </tr>
                            @endfor
                        @endforeach
                        @if(($key+1)<= (int)($escuela->duracion_semestres))
                            <tr>
                                <td colspan="2">Total de créditos</td>
                                <td>{{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos') + $plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}}</td>
                                <td colspan="13">
                                    {{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}} Obligatorios,
                                    {{$plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}} Electivos
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>7.2.1 Cursos Electivos</b></p>
            </div>
        </div>
        <div class="row break-after">
            <div class="col-xs-12 text-center">
                <table class="table table-bordered table-condensed" style="font-size: 20px">
                    <tbody>
                    <tr class="bg-gray">
                        <th width="10%" rowspan="2" class="rotate reducir"
                            style="vertical-align: middle!important;" class="">
                            <div>Código</div>
                        </th>
                        <th width="30%" rowspan="2" class="text-center"
                            style="vertical-align: middle!important;">
                            Asignatura
                        </th>
                        <th width="2%" rowspan="2" class="rotate reducir"
                            style="vertical-align: middle!important;">
                            <div style="position: relative; width: 50px !important;">Créditos</div>
                        </th>
                        <th rowspan="2" width="2%"
                            style="height: 150px; vertical-align: middle!important;" class="rotate reducir">
                            <div>Tipo</div>
                        </th>
                        <th colspan="4" class="reducir text-center">Horas</th>
                        <th colspan="3" class="reducir text-center">Áreas de formación</th>
                        <th colspan="4" class="reducir text-center">Componente</th>
                        <th rowspan="2"
                            style="vertical-align: middle!important;" class="reducir">
                            <div class="rotate" style="position: relative;">Requisito</div>
                        </th>
                    </tr>
                    <tr class="bg-gray">
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div style="vertical-align: middle; !important;">
                                Teoría
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div style="vertical-align: middle; !important;">
                                Práctica
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div style="vertical-align: middle; !important;">
                                Virtual
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div>
                                Total Horas
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div>General</div>
                        </th>
                        <th style="vertical-align: middle!important;" class="reducir rotate">
                            <div><span>Específico</span></div>
                        </th>
                        <th style="vertical-align: middle!important;" class="rotate reducir">
                            <div>Especialidad</div>
                        </th>
                        <th style="vertical-align: middle !important;" class="rotate reducir">
                            <div>Investigación</div>
                        </th>
                        <th style="vertical-align: middle !important;" class="rotate reducir">
                            <div>Ciudadanía</div>
                        </th>
                        <th style="height: 150px; vertical-align: middle !important;" class="rotate reducir">
                            <div>Responsabilidad social</div>
                        </th>
                        <th style="vertical-align: middle !important;" class="rotate reducir">
                            <div>Experiencia preprofesional</div>
                        </th>
                    </tr>
                    </tbody>
                    <tbody>
                    @foreach($ciclo as $key=>$c)
                        @if($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E')->count()>0)
                        @if(($key+1)<= (int)($escuela->duracion_semestres))
                            <tr align="center">
                                <td colspan="16"><b>{{$c->Ciclo}} Ciclo</b></td>
                            </tr>
                        @endif
                        @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E') as $num=>$curso)
                            <tr>
                                <td>{{$curso->codigo}}</td>
                                <td class="text-left">{{$curso->Nombre}}</td>
                                <td>{{$curso->NumeroCreditos}}</td>
                                <td>{{$curso->TipoCurso}}</td>
                                <td>{{$curso->HorasTeoria}}</td>
                                <td>{{$curso->HorasPractica}}</td>
                                <td>0</td>
                                <td>{{$curso->HorasReales}}</td>
                                @if($curso->curso_area_formativa_id)
                                    @if($curso->area_formativa->id=='1')
                                        <td>X</td>
                                        <td></td>
                                        <td></td>
                                    @endif
                                    @if($curso->area_formativa->id=='2')
                                        <td></td>
                                        <td>X</td>
                                        <td></td>
                                    @endif
                                    @if($curso->area_formativa->id=='3')
                                        <td></td>
                                        <td></td>
                                        <td>X</td>
                                    @endif
                                @else
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                @endif
                                <td>{{$curso->investigacion?'X':''}}</td>
                                <td>{{$curso->ciudadania?'X':''}}</td>
                                <td>{{$curso->responsabilidad?'X':''}}</td>
                                <td>{{$curso->experienciapre?'X':''}}</td>
                                <td>
                                    @foreach($curso->prerequisitos as $requi)
                                        {{$requi->curso_pre?$requi->curso_pre->codigo:''}}<br>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                        @if(($key+1)<= (int)($escuela->duracion_semestres))
                            <tr>
                                <td colspan="2">Total de créditos</td>
                                <td>{{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E')->sum('NumeroCreditos') + $plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}}</td>
                                <td colspan="13">
                                </td>
                            </tr>
                        @endif
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>7.3. Organización del Plan de Estudios por horas semestrales</b></p>
            </div>
        </div>
        <div class="row break-after">
            <div class="col-xs-12 text-center">
                <table class="table table-bordered table-condensed" style="font-size: 20px">
                    <tbody>
                    <tr class="bg-gray">
                        <th width="10%" rowspan="2" class="text-center"
                            style="vertical-align: middle!important;">
                            <div>Código</div>
                        </th>
                        <th width="30%" rowspan="2" class="text-center"
                            style="vertical-align: middle!important;">
                            Asignatura
                        </th>
                        <th rowspan="2" class="text-center"
                            style="vertical-align: middle!important;">
                            <div>Créditos</div>
                        </th>
                        <th rowspan="2" class="text-center"
                            style="height: 150px; vertical-align: middle!important;">
                            <div>Tipo</div>
                        </th>
                        <th colspan="4" class="text-center">Horas</th>
                        <th rowspan="2" class="text-center"
                            style="vertical-align: middle!important;">
                            <div style="position: relative;">Requisito</div>
                        </th>
                    </tr>
                    <tr class="bg-gray">
                        <th style="vertical-align: middle!important;" class="text-center">
                            <div style="vertical-align: middle; !important;">
                                Teoría
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="text-center">
                            <div style="vertical-align: middle; !important;">
                                Práctica
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="text-center">
                            <div style="vertical-align: middle; !important;">
                                Virtual
                            </div>
                        </th>
                        <th style="vertical-align: middle!important;" class="text-center">
                            <div>
                                Total
                            </div>
                        </th>
                    </tr>
                    </tbody>
                    <tbody>
                    @foreach($ciclo as $key=>$c)
                        @if(($key+1)<= (int)($escuela->duracion_semestres))
                            <tr align="center">
                                <td colspan="16"><b>{{$c->Ciclo}} Ciclo</b></td>
                            </tr>
                        @endif
                        @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O') as $num=>$curso)
                            <tr>
                                <td>{{$curso->codigo}}</td>
                                <td class="text-left">{{$curso->Nombre}}</td>
                                <td>{{$curso->NumeroCreditos}}</td>
                                <td>{{$curso->TipoCurso}}</td>
                                <td>{{$curso->HorasTeoria*16}}</td>
                                <td>{{$curso->HorasPractica*16}}</td>
                                <td>0</td>
                                <td>{{$curso->HorasReales*16}}</td>
                                <td>
                                    @foreach($curso->prerequisitos as $requi)
                                        {{$requi->curso_pre?$requi->curso_pre->codigo:''}}<br>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                        @foreach($plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo) as $key=>$curso_electivo)
                            @for($i = 0; $i < $curso_electivo->cantidad; $i++)
                                <tr>
                                    <td></td>
                                    <td class="text-left">
                                        @if(!$curso_electivo->numerar)
                                            {{$curso_electivo->denominacion}}
                                        @else
                                            ELECTIVO {{$curso_electivo->numero + $i}}
                                            {{$curso_electivo->denominacion?'('.$curso_electivo->denominacion.')':''}}
                                        @endif
                                    </td>
                                    <td>{{$curso_electivo->numero_creditos}}</td>
                                    <td>{{$curso_electivo->tipo_curso}}</td>
                                    <td>{{$curso_electivo->horas_teoria*16}}</td>
                                    <td>{{$curso_electivo->horas_practica*16}}</td>
                                    <td>{{$curso_electivo->horas_virtuales*16}}</td>
                                    <td>{{($curso_electivo->horas_teoria + $curso_electivo->horas_practica + $curso_electivo->horas_virtuales)*16}}</td>
                                    <td>{{$curso_electivo->requisitos}}</td>
                                </tr>
                            @endfor
                        @endforeach
                        @if(($key+1)<= (int)($escuela->duracion_semestres))
                            <tr>
                                <td colspan="2">Total de créditos</td>
                                <td>{{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos') + $plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}}</td>
                                <td colspan="6">
                                    {{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}} Obligatorios,
                                    {{$plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}} Electivos
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-lft break-after">
            <div class="col-xs-12">
                <p><b>7.4. Resumen de créditos por área formativa</b></p><br>
                <div class="row">
                    <table class="table table-bordered table-condensed"
                           style="font-size: 30px; width: 100%">
                        <thead>
                        <tr>
                            <th style="vertical-align: middle !important;"
                                rowspan="6">

                            </th>
                            <th style="vertical-align: middle !important; height: 300px">
                                <div class="rotate">Ciclo</div>
                            </th>
                            <th style="vertical-align: middle !important;" class="reducir">
                                <div class="rotate2">Formación General</div>
                            </th>
                            <th style="vertical-align: middle !important;" class="reducir">
                                <div class="rotate2">Formación Específica</div>
                            </th>
                            <th style="vertical-align: middle !important;" class="reducir">
                                <div class="rotate2">Formación Especializada</div>
                            </th>
                            <th style="vertical-align: middle!important;" class="reducir">
                                <div class="rotate2">Electivo Específico</div>
                            </th>
                            <th style="vertical-align: middle!important;" class="reducir">
                                <div class="rotate2">Electivo Especialidad</div>
                            </th>
                            <th style="vertical-align: middle!important;" class="reducir">
                                <div class="rotate2">Total</div>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($ciclo as $key=>$ci)
                            @if($plan->cursos_electivos->whereLoose('ciclo.Ciclo',$ci->Ciclo)->sum('total_creditos') + $plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos') > 0)
                                <tr align="center">
                                    @if($key == 0)
                                        <th rowspan="15"
                                            style="vertical-align: middle!important; width: 150px !important;">
                                            <div class="rotate2 reducir">Asignaturas por ciclo</div>
                                        </th>
                                    @endif
                                    <td>{{$ci->Ciclo}}</td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','1')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{--$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')--}}
                                        {{$plan->cursos_electivos->whereLoose('especialidad', false)->whereLoose('ciclo.Ciclo',$ci->Ciclo)->sum('total_creditos')}}
                                    </td>
                                    <td>
                                        {{--$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')--}}
                                        {{$plan->cursos_electivos->whereLoose('especialidad', true)->whereLoose('ciclo.Ciclo',$ci->Ciclo)->sum('total_creditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos_electivos->whereLoose('ciclo.Ciclo',$ci->Ciclo)->sum('total_creditos') + $plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        <tr align="center">
                            <td>Total</td>
                            <td>
                                {{$plan->cursos->whereLoose('curso_area_formativa_id','1')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                            </td>
                            <td>
                                {{$plan->cursos->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                            </td>
                            <td>
                                {{$plan->cursos->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                            </td>
                            <td>
                                {{$plan->cursos_electivos->whereLoose('especialidad', false)->sum('total_creditos')}}
                            </td>
                            <td>
                                {{--$plan->cursos->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')--}}
                                {{$plan->cursos_electivos->whereLoose('especialidad', true)->sum('total_creditos')}}
                            </td>
                            <td>
                                {{$plan->cursos_electivos->sum('total_creditos') + $plan->cursos->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    Para egresar de la carrera profesional de {{$escuela->nombre}}
                    se requiere que los estudiantes aprueben
                    {{$curricula->CreditosMinimosObligatorios + $curricula->CreditosMinimosElectivos}}
                    créditos como mínimo entre asignaturas obligatorias y electivas.
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft break-after">
            <p><b>7.5. Tabla de equivalencias</b></p>
            <div class="row"><br>
                <table class="table table-bordered table-condensed" style="font-size: 20px; width: 100%">
                    @if($cursos->count()>0)
                        <thead>
                        <tr class="bg-gray">
                            <th colspan="3" class="text-center">Currículo actual (Actualizado)</th>
                            <th></th>
                            <th colspan="3">Currículo anterior (Adecuado)</th>
                        </tr>
                        <tr class="bg-gray">
                            <th class="leftText" style='width:60px'>Código</th>
                            <th class='leftText'>Curso</th>
                            <th style='width:30px'>Cred</th>
                            <th style='width:10px'>></th>
                            <th class="leftText" style='width:70px'>Código</th>
                            <th class='leftText'>Curso</th>
                            <th style='width:30px'>Cred</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($cursos as $k=>$curso)
                            <tr>
                                <td style="white-space: nowrap">{{$curso->curricula.' '.$curso->codigo_equivalente}}</td>
                                <td>{{$curso->nombre}}</td>
                                <td class="text-right">{{$curso->numerocreditos}}</td>
                                <td class="centerText"> ></td>
                                <td style="white-space: nowrap">{{$curso->curriculaequivalente.' '.$curso->codigo}}</td>
                                <td>{{$curso->nombrecurso}}</td>
                                <td class="text-center">{{$curso->numerocreditosequivalentes}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    @else
                        <div class="alert alert-info">
                            No hay cursos en esta currícula que sean equivalencias
                        </div>
                    @endif

                </table>
            </div>
        </div>
        <br>
        {{-- MALLA CURRICULAR --}}
        <div class="row page break-after">
            <div class="col-xs-12">
                <p><b>7.6. Malla curricular</b></p><br>
                <div class="row">
                    <div class="col-xs-12 text-center">
                        <img src="{{ public_path() .'/res/mallas/' .$escuela->id. '.png'}}" alt=""
                             style="height: 1650px">
                    </div>
                </div>
            </div>
        </div>
        {{--FIN MALLA CURRICULAR--}}
        <br>
        <div class="row">
            <div class="col-xs-12">
                <p><b>7.7. Sumillas de las asignaturas</b></p>
            </div>
        </div>
        @foreach($ciclo as $c)
            @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo) as $curso)
                <div class="row">
                    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                        <h3 style="font-weight: 300; font-size: 35px !important;">
                            <b>SUMILLA DE {{$curso->Nombre}}</b>
                        </h3>
                    </div>
                </div><br>
                <div class="row no-break mar-lft">
                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <p><b>I. DATOS GENERALES</b></p>
                        </div>
                    </div>
                    <br>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>NOMBRE DEL CURSO:</p>
                        </div>
                        <div class="col-xs-6">
                            <p>{{$curso->Nombre}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>CÓDIGO:</p>
                        </div>
                        <div class="col-xs-6">
                            <p>{{$curso->codigo}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>N° DE CRÉDITOS:</p>
                        </div>
                        <div class="col-xs-6">
                            <p>{{$curso->NumeroCreditos}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>N° DE HORAS:</p>
                        </div>
                        <div class="col-xs-6">
                            <p>Teóricas: {{$curso->HorasTeoria}} /
                                Prácticas: {{$curso->HorasPractica}},
                                Total: {{$curso->HorasReales}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>ÁREA CURRICULAR:</p>
                        </div>
                        <div class="col-xs-6">
                            <p>{{$curso->area_formativa?utf8_encode($curso->area_formativa->nombre):''}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>CICLO:</p>
                        </div>
                        <div class="col-xs-6">
                            <p>{{$curso->Ciclo}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-4">
                            <p>REQUISITO(S):</p>
                        </div>
                        <div class="col-xs-6">
                            <p> {{implode($curso->prerequisitos->pluck('curso_pre.codigo')->toArray(), ', ')}}</p>
                        </div>
                    </div>
                </div>
                <div class="row no-break mar-lft">
                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <p><b>II. RESUMEN</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="row" style="margin-top: 20px">
                            <div class="col-xs-12">
                                <p>{{$curso->resumen?utf8_encode($curso->resumen):''}}</p>
                            </div>
                        </div>
                    </div>
                </div><br>
                <div class="row no-break mar-lft">
                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <p><b>III. RELACIÓN CON EL PERFIL DEL EGRESADO</b></p>
                        </div>
                    </div>
                    <br>
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            <p><b>3.1.
                                    Competencia {{$curso->unidadescompetencias?($curso->unidadescompetencias->competencia_type=='App\Models\Sga\CompetenciaGenerica'?'Genérica':'Específica'):''}}</b>
                            </p>
                        </div>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>{{$curso->competencia?utf8_encode($curso->competencia->descripcion):''}} </p>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            <p><b>3.2. Unidad de Competencia</b></p>
                        </div>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>
                                    <b>{{$curso->unidadescompetencias?$curso->unidadescompetencias->codigo:''}}
                                        .</b> {{$curso->unidadescompetencias?utf8_encode($curso->unidadescompetencias->descripcion):''}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div><br>
                <div class="row no-break mar-lft">
                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <p><b>IV. CAPACIDADES</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            @foreach($curso->capacidades as $capacidad)
                                <p><b>-</b> {{utf8_encode($capacidad->nombre)}} <br></p>
                            @endforeach
                        </div>
                    </div>
                </div><br>
                <div class="row no-break mar-lft break-after">
                    <div class="row" style="margin-top: 20px">
                        <div class="col-xs-12">
                            <p><b>V. PROBLEMAS QUE RESUELVEN</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            @foreach($curso->problemas as $problema)
                                <p><b>-</b> {{utf8_encode($problema->descripcion)}} <br></p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>8. Perfil docente</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <div class="row mar-lft">
                            @foreach($plan->perfildocente as $perfil)
                                <p><b>- </b> {{utf8_encode($perfil->descripcion)}}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>9. Diseño del silabo</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <div class="row mar-lft">
                            <div class="row">
                                <div class="col-xs-12 text-center">
                                    <p><b>SÍLABO DE </b></p>
                                </div>
                            </div>
                            {{--I. Identificación--}}
                            <div class="row" style="margin-top: 20px">
                                <div class="col-xs-12">
                                    <p><b>I. IDENTIFICACIÓN</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-3">
                                    <p><b>1.1. Facultad:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.2. Escuela Profesional:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.3. Carrera Profesional:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-5">
                                    <p><b>1.4. Semestre Académico:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.5. Ciclo Académico:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.6. Código del curso:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.7. Créditos:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.8. Requisitos:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.9. Extensión horaria:</b></p>
                                </div>
                                <div class="col-xs-6">
                                    <p><b>Teoría:</b></p>
                                    <p><b>Practica:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.10. Duración:</b></p>
                                </div>
                                <div class="col-xs-8">
                                    <p><b>Fecha de inicio:</b></p>
                                    <p><b>Fecha de término:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.11. Docente:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-3">
                                    <p><b>1.12. Condición:</b></p>
                                </div>
                                <div class="col-xs-9">
                                    <p><b>Categoría:</b></p>
                                    <p><b>Dedicación:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-3">
                                    <p><b>1.13. Email:</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>II. SUMILLA</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.1. Resumen</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.2. Relación con el perfil del egresado</b></p>
                                </div>
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="col-xs-12 mar-lft">
                                            <p><b>2.2.1. Competencia genérica o específica</b></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="col-xs-12 mar-lft">
                                            <p><b>2.2.2. Unidad de competencia</b></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.3. Capacidades</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.4. Problemas</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>3.1. Programación de contenidos y actividades</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 100% !important;">
                                        <thead>
                                        <tr>
                                            <th colspan="6" class="text-center"><b>Unidad Didáctica
                                                    1:</b>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th rowspan="2" class="text-center">Semana</th>
                                            <th colspan="3" class="text-center">Contenidos</th>
                                            <th rowspan="2" class="text-center">Actividades</th>
                                            <th rowspan="2" class="text-center">Recurso(s)</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Saber</th>
                                            <th class="text-center">Saber hacer</th>
                                            <th class="text-center">Saber ser</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @for($i=0;$i<4;$i++)
                                            <tr align="center">
                                                <td>{{$i+1}}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 100% !important;">
                                        <thead>
                                        <tr>
                                            <th colspan="6" class="text-center"><b>Unidad Didáctica
                                                    2:</b>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th rowspan="2" class="text-center">Semana</th>
                                            <th colspan="3" class="text-center">Contenidos</th>
                                            <th rowspan="2" class="text-center">Actividades</th>
                                            <th rowspan="2" class="text-center">Recurso(s)</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Saber</th>
                                            <th class="text-center">Saber hacer</th>
                                            <th class="text-center">Saber ser</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @for($i=0;$i<4;$i++)
                                            <tr align="center">
                                                <td>{{$i+1}}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>3.2. Procedimientos de evaluación</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 85% !important;">
                                        <thead>
                                        <tr>
                                            <th>Unidad didáctica</th>
                                            <th>Indicadores de evaluación</th>
                                            <th>Instrumentos</th>
                                            <th>Procedimientos</th>
                                            <th>Evidencia o producto</th>
                                            <th>Peso</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>3.3. Sistema de evaluación</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>10. Implementación del currículo</b></p><br>
                <div class="row mar-lft break-after">
                    <div class="col-xs-12">
                        <p><b>10.1. Lineamientos metodológicos de enseñanza y aprendizaje</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            <p>{!! nl2br($plan->lineamientos_metodologicos)!!}</p><br>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>10.2. Sistema de Investigación Formativa</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>10.2.1. Áreas OCDE</b></p><br>
                            </div>
                            @foreach($plan->lineasinvestigacion as $linea)
                                <div class="no-break">
                                    <br>
                                    <div class="row mar-lft">
                                        <div class="col-xs-12">
                                            <p><b>{{utf8_encode($linea->linea)}}</b></p>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row mar-lft">
                                        <div class="col-xs-12">
                                            <p><b>A. Líneas de investigación</b></p>
                                        </div>
                                        <div class="col-xs-12">
                                            <p>{{utf8_encode($linea->definicion)}}</p>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row mar-lft">
                                        <div class="col-xs-12">
                                            <p><b>B. Sublíneas de Investigación</b></p>
                                        </div>
                                        <div class="col-xs-12">
                                            <p>{!! utf8_encode(nl2br($linea->objetivos))!!}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
                <br>
                <div class="row mar-lft no-break">
                    <div class="col-xs-12">
                        <p><b>10.2.2. Vínculo del proceso de enseñanza-aprendizaje con la
                                investigación formativa</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12  mar-2-lft">
                            <p>{!! nl2br($plan->vinculo_ense_apren)!!}</p>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>10.3. Prácticas preprofesionales</b></p><br>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12  mar-2-lft">
                        <p>{!! nl2br($plan->practicas_pre)!!}</p>
                    </div>
                </div>
            </div>
            <br>
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>10.4. Vínculo del proceso formativo con la responsabilidad social</b>
                    </p><br>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12  mar-2-lft">
                        <p>{!! nl2br($plan->vinculo_formativo)!!}</p>
                    </div>
                </div>
            </div>
            <br>
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>10.5. Sistema de evaluación</b></p><br>
                </div>
                <div class="row mar-lft break-after">
                    <div class="col-xs-12">
                        <div class="mar-2-lft">
                            <p>La implementación del sistema de valuación por
                                competencias implica adoptar las bases teóricas y
                                metodológicas de la evaluación auténtica, basada en los
                                siguientes aspectos:</p>
                            <p><b>• Evaluación auténtica.</b></p>
                            <div class="row mar-lft">
                                <p>
                                    La evaluación auténtica o
                                    alternativa, es una respuesta al cambio de paradigma
                                    del
                                    tradicional, cognoscitivista hacia uno centrado en
                                    desempeños contextualizados y el desarrollo de
                                    competencias; al centrarse en un estudiante real,
                                    tomando en cuenta sus diferencias, su contexto y las
                                    diferentes situaciones de aprendizaje significativas
                                    y
                                    complejas que enfrenta, tanto a nivel individual
                                    como
                                    grupal. </p>
                                <p>Díaz Barriga (2010) añade que la evaluación auténtica
                                    se caracteriza por demandar que los aprendices
                                    resuelvan activamente tareas complejas y auténticas
                                    mientras usan sus conocimientos previos, el
                                    aprendizaje reciente y las habilidades relevantes
                                    para la solución de problemas reales.</p>
                            </div>
                            <p><b>• Indicadores de desempeños.</b></p>
                            <div class="row mar-lft">
                                <p>
                                    Son criterios que dan cuenta de la idoneidad con la
                                    cual se llevar a cabo la unidad de competencia y de
                                    manera específica cada elemento de competencia. Se
                                    sugiere que cada indicador se acompañe de niveles de
                                    logro para orientar la formación y evaluación del
                                    desempeño de manera progresiva. </p>
                            </div>
                            <p><b>• Niveles de logro de aprendizaje</b></p>
                            <div class="row mar-lft">
                                <p>
                                    Criterio de clasificación de los resultados de
                                    aprendizaje; sirve para ubicar las unidades de
                                    competencia de cada uno de los componentes
                                    formativos en cada uno de los ciclos académicos. En
                                    esta matriz de niveles de logro se pude discriminar
                                    para los elementos de competencia o capacidades para
                                    cada unidad didáctica de cada asignatura, esta tarea
                                    puede ser realizar guía se sugieren tres niveles, en
                                    función de su complejidad y de su relación
                                    jerárquica: básico, intermedio y avanzado. </p>

                                <div class="row mar-lft">
                                    <p><b>- Nivel básico.</b>
                                        Cimiento sobre el cual se
                                        construirán los demás conocimientos, habilidades
                                        y actitudes. En este nivel se espera que los
                                        alumnos se familiaricen con los aprendizajes,
                                        aunque todavía no se apliquen sistemáticamente o
                                        se apliquen en entornos diseñados para logros
                                        sencillos. </p>
                                </div>
                                <div class="row mar-lft">
                                    <p><b>- Nivel intermedio.</b>
                                        Estadio en el que se
                                        consolidan los aprendizajes del nivel básico,
                                        aplicándolos sistemáticamente en contextos más
                                        complejos, menos controlados, pero aún con
                                        asistencia del profesor. </p>
                                </div>
                                <div class="row mar-lft">
                                    <p><b>- Nivel avanzado</b>
                                        Grado de la formación en el
                                        cual los alumnos actúan autónomamente y
                                        evidencian sus aprendizajes empleándolos en
                                        escenarios muy similares a las situaciones
                                        profesionales o académicas reales; se produce
                                        transferencia de saberes, de situaciones tipo a
                                        situaciones desconocidas. </p>
                                </div>
                            </div>
                            <p><b> • Instrumentos de evaluación.</b></p>
                            <div class="row mar-lft">
                                <p>
                                    Son las técnicas e instrumentos
                                    orientados a la evaluación de desempeños que pueden organizarse por
                                    tipo de procedimiento o tipos de saberes. Los principales
                                    instrumentos son: </p>
                            </div>
                            <br>
                            <div class="row no-break">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 100% !important;">
                                        <thead>
                                        <tr class="bg-gray">
                                            <th class="text-center"><b>SABER</b></th>
                                            <th class="text-center"><b>HACER</b></th>
                                            <th class="text-center"><b>SER</b></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr align="center">
                                            <td>
                                                <p>- Organizadores de la información</p>
                                                <p>- Práctica calificada</p>
                                                <p>- Mapas conceptuales</p>
                                                <p>- Escala de actitud</p>
                                                <p>- Prueba mixta</p>
                                                <p>- Prueba tipo ensayo</p>
                                                <p>- Prueba objetiva</p>
                                                <p>- Cuestionario</p>
                                                <p>- Exposiciones orales</p>
                                            </td>
                                            <td>
                                                <p>- Guía der observación de la práctica</p>
                                                <p>- Guía de calificación de exposiciones</p>
                                                <p>- Fichas grupales</p>
                                                <p>- Apreciación de resultados</p>
                                                <p>- Plan de seguimiento</p>
                                                <p>- Rúbrica de evaluación</p>
                                                <p>- Diario de aprendizaje</p>
                                                <p>- Guía de evaluación de proyectos</p>
                                                <p>- Guía de observación</p>
                                                <p>- Plan de desarrollo</p>
                                            </td>
                                            <td>
                                                <p>- Registro anecdótico</p>
                                                <p>- Registro descriptico</p>
                                                <p>- Lista de control</p>
                                                <p>- Lista de cotejo</p>
                                                <p>- Escala de estimación</p>
                                                <p>- Coevaluación</p>
                                                <p>- Autoevaluación</p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <p><b>• Evidencias o productos.</b></p>
                            <div class="row mar-lft">
                                <p>
                                    Son las pruebas más importantes que debe
                                    presentar el estudiante para demostrar el dominio de la unidad de
                                    competencia y cada uno de sus elementos. Las evidencias son de
                                    cuatro tipos: evidencias de conocimiento, evidencias de actitud,
                                    evidencia de hacer y evidencias de productos (se indican productos
                                    concretos a presentar). </p>
                            </div>
                            <br>
                            <div class="row break-after">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 32px; width: 100% !important;">
                                        <thead>
                                        <tr class="bg-gray">
                                            <th class="text-center"><b>Evidencias de saber</b></th>
                                            <th class="text-center"><b>Evidencias del hacer</b></th>
                                            <th class="text-center"><b>Evidencias de Actitud</b></th>
                                            <th class="text-center"><b>Evidencias de producto</b></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><p>Son pruebas que buscan determinar dos aspectos, por
                                                    un
                                                    lado, la forma cómo interpreta, argumenta y propone
                                                    el
                                                    estudiante frente a determinados problemas o
                                                    actividades, y por otro el conocimiento y
                                                    comprensión de
                                                    conceptos, teorías, procedimientos y técnicas.</p>
                                            </td>
                                            <td>
                                                <p>
                                                    Son pruebas de la manera de ejecutar determinados
                                                    procedimientos y técnicas para realizar una
                                                    actividad o tarea. Se evalúan generalmente mediante
                                                    la observación sistemática, la entrevista y videos.
                                                    En general, todo registro riguroso de la forma como
                                                    una persona lleva a cabo una actividad es una
                                                    evidencia del hacer.
                                                </p>
                                            </td>
                                            <td>
                                                <p>
                                                    Son comportamientos o manifestaciones que evidencian
                                                    la presencia o el grado de interiorización de
                                                    valores, normas. Estas pruebas pueden ser
                                                    indirectas, con frecuencia las evidencias de
                                                    producto o del hacer dan cuenta de forma implícita
                                                    de las actitudes de base.
                                                </p>
                                            </td>
                                            <td>
                                                <p>
                                                    Son pruebas en las cuales se presentan productos de
                                                    proceso o uno final, dan cuenta de los avances de
                                                    los estudiantes en el logro de sus aprendizajes,
                                                    vinculados a los criterios de desempeño, dentro de
                                                    un marco de significación profesional. Este tipo de
                                                    evidencias requiere conocer muy bien los
                                                    requerimientos de calidad establecidos para los
                                                    productos.
                                                </p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <p><b>Ejemplos de evidencias</b></p>
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px; width: 100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>Evidencias de saber</b></th>
                                <th class="text-center"><b>Evidencias del hacer</b></th>
                                <th class="text-center"><b>Evidencias de Actitud</b></th>
                                <th class="text-center"><b>Evidencias de producto</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><p>Textos escritos: ensayo, cuestionarios resueltos,
                                        análisis de casos, Informes,
                                        Organizadores de conocimiento: mapas conceptuales,
                                        mapas mentales, heurísticos V, cuadros de doble
                                        entrada.
                                    </p>
                                </td>
                                <td>
                                    <p>
                                        Manipular instrumental, herramientas, aparatos o
                                        materiales de laboratorio o taller.
                                        Tocar instrumentos musicales.
                                        Practicar técnicas deportivas, recreativas o
                                        competitivas.
                                        Elaborar trabajos manuales o plásticos.
                                        Exponer ideas o temas en forma oral.
                                        Resolver problemas.
                                        Dar masajes.
                                    </p>
                                </td>
                                <td>
                                    <p>
                                        Registro de participación en clase con preguntas y
                                        comentarios.
                                        Documentos escritos sobre las reflexiones cotidianas
                                        en torno a la motivación por el aprendizaje.
                                        Documentos escritos con el análisis en el cambio
                                        actitudinal.
                                        Diario de clase.
                                        Fichas de meta cognición
                                    </p>
                                </td>
                                <td>
                                    <p>
                                        Portafolios.
                                        Reporte de experimentos.
                                        Proyectos.
                                        Resolución de casos.
                                        Creaciones artísticas, plásticas, musicales,
                                        literarias.
                                        Elaboración de perfiles.
                                        Diseño de sesiones de aprendizaje.
                                        Maquetas.
                                    </p>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <p><b>• Proceso de evaluación.</b></p>
                <div class="row mar-lft">
                    <p>
                        Es la descripción de los recursos y las tareas y actividades que
                        debe desarrollar el participante para lograr culminar con éxito el
                        desarrollo de la evidencia del saber hacer o actitud o la evidencia
                        de producto.
                        Los procesos de evaluación deben considerar como mínimo: los
                        indicadores de evaluación, los instrumentos, los procedimientos y
                        las evidencias.
                    </p>
                </div>
                <br>
                <div class="row break-after">
                    <div class="col-xs-12">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px; width: 100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>Indicadores de evaluación</b>
                                </th>
                                <th class="text-center"><b>Instrumentos</b></th>
                                <th class="text-center"><b>Procedimientos</b></th>
                                <th class="text-center"><b>Evidencia o producto</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><p>
                                        Son criterios que dan cuenta de la idoneidad con la
                                        cual se llevar a cabo la unidad de competencia y de
                                        manera específica cada elemento de competencia. Se
                                        sugiere que cada indicador se acompañe de niveles de
                                        logro para orientar la formación y evaluación del
                                        desempeño de manera progresiva.
                                        Son criterios que dan cuenta de la idoneidad con la
                                        cual se llevan a cabo la unidad de competencia y de
                                        manera específica cada elemento de competencia.

                                    </p></td>
                                <td>
                                    <p>Guía de observación
                                        Mapas conceptuales
                                        Escala de actitud
                                        Prueba mixta
                                        Prueba tipo ensayo
                                        Prueba objetiva
                                        Cuestionario
                                        Rúbrica de evaluación
                                        Registro anecdótico
                                        Lista de cotejo
                                        Guía de evaluación de proyectos
                                        Guía de observación
                                        Exposiciones orales
                                        Escala de estimación
                                        Coevaluación
                                        Autoevaluación
                                    </p>
                                </td>
                                <td>
                                    <p>Es la descripción de los recursos y las tareas y
                                        actividades que debe desarrollar el participante
                                        para lograr culminar con éxito el desarrollo de la
                                        evidencia del saber hacer o actitud o la evidencia
                                        de producto.</p>
                                </td>
                                <td><p>
                                        Son las pruebas más importantes que debe presentar
                                        el estudiante para demostrar el dominio de la unidad
                                        de competencia y cada uno de sus elementos. Las
                                        evidencias son de cuatro tipos:
                                        Evidencias del saber
                                        Evidencias del ser
                                        Evidencias del hacer
                                        Evidencias de productos
                                    </p></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="row no-break">
                    <div class="col-xs-12">
                        <p><b>Ejemplo de procedimientos de evaluación:</b></p>
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 35px; width: 100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>Indicadores de evaluación</b>
                                </th>
                                <th class="text-center"><b>Instrumentos</b></th>
                                <th class="text-center"><b>Procedimientos</b></th>
                                <th class="text-center"><b>Evidencia o producto</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><p>
                                        Identifica los criterios para delimitar la realidad
                                        problemática
                                        Formula el problema de investigación.
                                    </p></td>
                                <td>
                                    <p>Rúbrica</p>
                                </td>
                                <td>
                                    <p>Leer en forma comprensiva (Hernández et al. 2014 Pp.
                                        34-42)
                                        Elabora un glosario (mínimo 10 conceptos).
                                        Elabora un mapa conceptual.
                                        Plantean el problema de investigación (2 páginas).
                                        Formulan los problemas en términos de pregunta.
                                        Presentar en documento y sustentarlo.
                                    </p>
                                </td>
                                <td><p>Problema de investigación formulado.</p></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft break-after">
            <div class="col-xs-12">
                <p><b>11. Graduación y titulación</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.1. Evaluación de fin de carrera</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12 mar-2-lft">
                            <p>{!! nl2br($plan->eval_fin_carrera) !!}</p><br>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.2. Requisitos de egreso</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12 mar-2-lft">
                            <p>{!! nl2br($plan->requisitos_egreso) !!}</p><br>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.3. Requisitos para obtener el grado de bachiller</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12 mar-2-lft">
                            <p>{!! nl2br($plan->requisitos_bachiller) !!}</p><br>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.4. Requisitos para la titulación</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12 mar-2-lft">
                            <p>{!! nl2br($plan->requisitos_titulo) !!}</p><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>12. Recursos</b></p><br>
            </div>
        </div>
        <div class="row mar-2-lft">
            <div class="col-xs-12">
                <p><b>12.1. Recursos humanos</b></p><br>
            </div>
        </div>
        <div class="row mar-2-lft">
            <div class="col-xs-12">
                <p><b>12.1.1. Personal directivo</b></p><br>
            </div>
        </div>
        <div class="row mar-2-lft">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px; width: 100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th class="text-center"><b>Cargo</b>
                        </th>
                        <th class="text-center"><b>Nombres y Apellidos</b></th>
                        <th class="text-center"><b>Último Grado</b></th>
                        <th class="text-center"><b>Condición en el cargo</b></th>
                        <th width="25%" class="text-center"><b>Período de vigencia</b></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->personaldirectivo as $personal)
                        <tr>
                            <td>{{utf8_encode($personal->cargo)}}</td>
                            <td>{{utf8_encode($personal->nombre_completo)}}</td>
                            <td>{{$personal->ultimo_grado}}</td>
                            <td>{{$personal->condicion_cargo}}</td>
                            <td>F.I.: {{$personal->fecha_inicio}}<br>
                                F.T.: {{$personal->fecha_termino}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-2-lft">
            <div class="col-xs-12">
                <p><b>12.1.2. Plana docente</b></p><br>
            </div>
        </div>
        <br>
        <div class="row mar-2-lft">
            <p><b>Docentes nombrados</b></p>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 30px; width: 100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th class="text-center"><b>N°</b></th>
                        <th class="text-center"><b>Nombres y Apellidos</b></th>
                        <th class="text-center"><b>Grado Académico</b></th>
                        <th class="text-center"><b>Título profesional</b></th>
                        <th width="25%" class="text-center"><b>Especialidad</b></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->nombrados as $key=>$nombrado)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{utf8_encode($nombrado->NombreCompleto)}}</td>
                            <td>{{$nombrado->grado->Descripcion}}</td>
                            <td>{{utf8_encode($nombrado->pivot->titulo)}}</td>
                            <td>{{utf8_encode($nombrado->pivot->especialidad)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-2-lft">
            <p><b>Docentes contratados</b></p>
        </div>
        <div class="row break-after">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 30px; width: 100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th class="text-center"><b>N°</b></th>
                        <th class="text-center"><b>Nombres y Apellidos</b></th>
                        <th class="text-center"><b>Grado Académico</b></th>
                        <th class="text-center"><b>Título profesional</b></th>
                        <th width="25%" class="text-center"><b>Especialidad</b></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->contratados as $key=>$contratados)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{utf8_encode($contratados->NombreCompleto)}}</td>
                            <td>{{$contratados->grado->Descripcion}}</td>
                            <td>{{utf8_encode($contratados->pivot->titulo)}}</td>
                            <td>{{utf8_encode($contratados->pivot->especialidad)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>12.2. Infraestructura y equipamiento</b></p><br>
            </div>
        </div>
        @foreach($plan->tipo_ambiente as $key=>$ambiente)
            <div class="row mar-lft no-break" style="page-break-inside: avoid !important;">
                <div class="col-xs-12">
                    <p><b>12.2.{{$key+1}}. {{utf8_encode($ambiente->descripcion)}}</b></p><br>
                </div>
                <div class="col-xs-12">
                    <table class="table table-bordered table-condensed"
                           style="font-size: 30px;">
                        <tbody>
                        <tr class="bg-gray">
                            <th class="text-center"><b>Cant.</b></th>
                            <th class="text-center"><b>Cap.</b></th>
                            <th class="text-center"><b>Mobiliario</b></th>
                            <th class="text-center"><b>Equipamiento</b></th>
                        </tr>
                        @foreach($ambiente->infraestructura as $infra)
                            <tr>
                                <td class="text-center">{{$infra->cantidad}}</td>
                                <td class="text-center">{{$infra->capacidad}}</td>
                                <td>
                                    <ul>
                                        @foreach($infra->mobiliario as $mobi)
                                            <li>{{utf8_encode($mobi->descripcion)}}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        @foreach($infra->equipamiento as $equi)
                                            <li>{{utf8_encode($equi->descripcion)}}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>12.2.{{count($plan->tipo_ambiente)+1}}. Medios y recursos didácticos</b></p><br>
            </div>
        </div>
        <div class="row mar-lft break-after">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed"
                       style="font-size: 35px">
                    <thead>
                    <tr class="bg-gray">
                        <th class="text-center"><b>Cantidad</b></th>
                        <th class="text-center"><b>Descripción</b></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->recursosdidacticos as $recurso)
                        <tr align="center">
                            <td>{{$recurso->cantidad}}</td>
                            <td>{{utf8_encode($recurso->descripcion)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-lft break-after">
            <div class="col-xs-12">
                <p><b>13. Plan de implementación.</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>13.1. Implementación de la Certificación progresiva</b></p><br>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 35px; width:100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>N°</b></th>
                                <th class="text-center"><b>Requisitos mínimos</b></th>
                                <th class="text-center"><b>Denominación de la certificación</b></th>
                                <th class="text-center"><b>Período de evaluación</b></th>
                                <th class="text-center"><b>Unidad académica responsable</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($plan->certificacionprogresiva as $key=>$certificacion)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$certificacion->requisitos}}</td>
                                    <td>{{$certificacion->denominacioncertificado}}</td>
                                    <td>{{$certificacion->periodoevaluacion}}</td>
                                    <td>{{$certificacion->unidadresponsable}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>14. Evaluación del currículo</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>14.1. Evaluación de la coherencia de las competencias genéricas y especificas con el plan
                                de estudios </b></p><br>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mar-lft break-after">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 22px; width:100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th rowspan="3">Ciclo</th>
                        <th rowspan="3">Asignatura</th>
                        <th rowspan="2" colspan="6">Competencias genéricas</th>
                        <th colspan="{{$numespec}}" align="center">
                            Competencias específicas
                        </th>
                    </tr>
                    <tr class="bg-gray">
                        @foreach($plan->areasdesempenio as $area)
                            <th style="font-size:16px" colspan="{{count($area->competenciasespecificas)}}">
                                {{ utf8_encode($area->descripcion) }}
                            </th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach($plan->competenciasgenericas as $index=>$generica)
                            <th>
                                {{ $index+1 }}
                            </th>
                        @endforeach
                        <?php  $cont = 1; ?>
                        @foreach($plan->areasdesempenio as $numarea=>$area)
                            @foreach($area->competenciasespecificas as $numcompetencia=>$especifica)
                                <th>
                                    {{$cont++}}
                                </th>
                            @endforeach
                        @endforeach
                    </tr>

                    </thead>
                    <tbody>
                    @foreach($ciclo as $c)
                        @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo) as $curso)
                            <tr>
                                <td>{{$curso->Ciclo}}</td>
                                <td>{{$curso->Nombre}}</td>
                                @foreach($plan->competenciasgenericas as $generica)
                                    <td>{{$plan->evaluacionescoherenciagenericas[$curso->id][$generica->id]['calificacion']}}</td>
                                @endforeach
                                @foreach($plan->areasdesempenio as $area)
                                    @foreach($area->competenciasespecificas as $especifica)
                                        <td>{{$plan->evaluacionescoherenciaespecificas[$curso->id][$especifica->id]['calificacion']}}</td>
                                    @endforeach
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>14.2. Evaluación del plan de estudios: Rúbrica para evaluar el plan de estudios </b></p><br>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 35px; width:100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th>CATEGORÍA</th>
                        <th>4 Muy Bueno</th>
                        <th>3 Bueno</th>
                        <th>2 Regular</th>
                        <th>1 Deficiente</th>
                        <th>Puntaje</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><b>Los ejes curriculares</b></td>
                        <td>Todos los ejes curriculares están muy bien organizados siguiendo las necesidades formativas
                            de cada desempeño en forma lógica.
                        </td>
                        <td>
                            La mayoría de los ejes curriculares están bien organizados siguiendo las necesidades
                            formativas de cada desempeño en forma lógica.
                        </td>
                        <td>
                            Muy pocos ejes curriculares están organizados siguiendo las necesidades formativas de cada
                            desempeño en forma lógica.
                        </td>
                        <td>
                            Los ejes curriculares están mal organizados y no atienden a las necesidades formativas de
                            cada desempeño.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><b>Las áreas curriculares</b></td>
                        <td>Todas las áreas curriculares están muy bien organizadas siguiendo las necesidades formativas
                            de cada carrera en forma lógica.
                        </td>
                        <td>La mayoría de las áreas curriculares están organizadas siguiendo las necesidades formativas
                            de cada carrera en forma lógica.
                        </td>
                        <td>
                            Muy pocas áreas curriculares están organizadas siguiendo las necesidades formativas de cada
                            carrera en forma lógica.
                        </td>
                        <td>
                            Las áreas curriculares están mal organizadas y no atienden a las necesidades formativas de
                            cada carrera.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><b>Organización del Plan de estudios</b></td>
                        <td>El plan de estudios presenta todos los elementos como: ciclos, códigos de asignatura,
                            nombres, horas teóricas y prácticas, créditos en forma lógica, clara y precisa.
                        </td>
                        <td>El plan de estudios presenta la mayoría de los elementos como ciclos, códigos de asignatura,
                            nombres, horas, créditos en forma lógica, clara y precisa.
                        </td>
                        <td>El plan de estudios presenta elementos incompletos sobre los ciclos, códigos de asignatura,
                            nombres, horas, créditos.
                        </td>
                        <td>El plan de estudios está mal organizado no muestra orden ni precisión</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><b>Organización de la malla curricular</b></td>
                        <td>
                            La secuencia de cursos está muy bien organizada, establecido los requisitos y pesos
                            académicos de manera lógica.
                        </td>
                        <td>
                            La secuencia de cursos está bien organizada, establecido los requisitos y pesos académicos
                            de manera lógica.
                        </td>
                        <td>
                            La secuencia de cursos está mal organizada y no se estable los requisitos de manera lógica.
                        </td>
                        <td>
                            No presente malla curricular ni precisa los requisitos.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-5">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 35px; !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th colspan="2">Escala de valoración</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>APROBADO</td>
                        <td>13 a 16 Puntos</td>
                    </tr>
                    <tr>
                        <td>CORREGIR</td>
                        <td>de 9 a 12 Puntos</td>
                    </tr>
                    <tr>
                        <td>REHACER</td>
                        <td>de 4 a 8 Puntos</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-xs-5">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px; width: 60% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th colspan="2">Calificación</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>APROBADO</td>
                        <td width="20%"></td>
                    </tr>
                    <tr>
                        <td>CORREGIR</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>REHACER</td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>14.3. Evaluación de las sumillas: Rúbrica para evaluar las sumillas </b></p><br>
                </div>
                <div class="row mar-lft">
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>Evaluación de las Sumillas</b></p><br>
                                    <p>Es parte de la evaluación curricular, que consiste en evaluar la coherencia con
                                        los
                                        logros de
                                        aprendizajes y el vínculo con el perfil del egresado, en concordancia con los
                                        avances
                                        científicos, tecnológicos y los cambios sociales. Para ello se contará con el
                                        instrumento
                                        consistente en una rúbrica. </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px; width:100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th>CATEGORÍA</th>
                        <th>4 Muy Bueno</th>
                        <th>3 Bueno</th>
                        <th>2 Regular</th>
                        <th>1 Deficiente</th>
                        <th>Puntaje</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><b>Actualidad de los contenidos</b></td>
                        <td>Toda la información presentada en la sumilla es actualizada, clara, precisa y minuciosa.
                        </td>
                        <td>
                            La mayor parte de la información presentada en la sumilla es actualizada, clara, precisa y
                            minuciosa.
                        </td>
                        <td>
                            La mayor parte de la información presentada en la sumilla es poco actualizada, clara,
                            precisa y no es minuciosa.
                        </td>
                        <td>
                            La información presentada en la sumilla es muy desactualizada y no es clara ni precisa.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <b>Descripción de los logros de aprendizajes</b>
                        </td>
                        <td>
                            Todos los logros de aprendizaje están muy bien organizados como unidades didácticas y
                            responden a la sumilla en forma lógica.
                        </td>
                        <td>
                            La mayoría de los logros de aprendizaje están organizados como unidades didácticas y
                            responden a la sumilla en forma lógica.
                        </td>
                        <td>
                            Pocos logros de aprendizaje están organizados como unidades didácticas y responden
                            parcialmente a la sumilla.
                        </td>
                        <td>
                            Los logros de aprendizaje no están organizados como unidades didácticas y no responden a la
                            sumilla.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <b>Coherencia con las competencias</b>
                        </td>
                        <td>
                            La sumilla de la asignatura responde de manera muy coherente a varias competencias y poseen
                            alto nivel de coherencia con el proceso formativo de la carrera.
                        </td>
                        <td>
                            La sumilla de la asignatura responde de manera coherente con las competencias y poseen
                            adecuada coherencia con el proceso formativo de la carrera
                        </td>
                        <td>
                            La sumilla de la asignatura responde de manera poco coherente con las competencias y poseen
                            una baja coherencia con el proceso formativo de la carrera.
                        </td>
                        <td>
                            La sumilla de la asignatura no tiene vinculación con las competencias y no posee coherencia
                            con el proceso formativo de la carrera.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="row mar-lft">
                <div class="row mar-lft">
                    <div class="col-xs-5">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th colspan="2">Escala de valoración</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>APROBADO</td>
                                <td>9 a 12 Puntos</td>
                            </tr>
                            <tr>
                                <td>CORREGIR</td>
                                <td>de 6 a 8 Puntos</td>
                            </tr>
                            <tr>
                                <td>REHACER</td>
                                <td>de 3 a 5 Puntos</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-xs-5">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px; width: 60% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th colspan="2">Calificación</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>APROBADO</td>
                                <td width="20%"></td>
                            </tr>
                            <tr>
                                <td>CORREGIR</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>REHACER</td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>14.4. Rúbrica para evaluar el silabo </b></p><br>
                </div>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px; width:100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th rowspan="2">CRITERIO</th>
                        <th colspan="3">ÍNDICE</th>
                        <th rowspan="2">Puntaje</th>
                    </tr>
                    <tr>
                        <th>Destacado (3)</th>
                        <th>Aceptable (2)</th>
                        <th>Deficiente (1)</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>
                            Estructura general del sílabo
                        </td>
                        <td>
                            Todos los elementos del sílabo corresponden al esquema propuesto en el diseño silabar.
                        </td>
                        <td>
                            Algunos elementos del sílabo no corresponden al esquema propuesto en el diseño silabar.
                        </td>
                        <td>
                            La mayoría de elementos del sílabo no corresponden al esquema propuesto en el diseño
                            silabar.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            I. Información general
                        </td>
                        <td>
                            Tiene toda la información general solicitada en el esquema propuesto en el diseño
                            curricular.
                        </td>
                        <td>
                            Contiene información general de la asignatura, pero algunas de ellas no son coherentes con
                            el plan de estudio o la programación semestral.
                        </td>
                        <td>
                            Carece de información general de la asignatura o la mayoría de la información no es
                            coherente con el plan de estudios y la programación semestral.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            II. Sumilla
                        </td>
                        <td>
                            La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la
                            asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los
                            problemas que resuelve en forma muy coherente.
                        </td>
                        <td>
                            La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la
                            asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los
                            problemas que resuelve tiene algunas deficiencias e incoherencias.
                        </td>
                        <td>
                            La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la
                            asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los
                            problemas que resuelve son muy deficientes y no son coherentes.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            III. Programación de contenidos, actividades y recursos
                        </td>
                        <td>
                            Las unidades didácticas programadas guardan relación con las capacidades, estas con los
                            contenidos declarativos procedimentales y actitudinales, los cuales se traducen en
                            actividades de aprendizaje y recursos en forma muy pertinente.
                        </td>
                        <td>
                            Las unidades didácticas programadas guardan relación con las capacidades, estas con los
                            contenidos declarativos procedimentales y actitudinales, los cuales se traducen en
                            actividades de aprendizaje y recursos en forma poco adecuada.
                        </td>
                        <td>
                            Las unidades didácticas programadas guardan relación con las capacidades, estas con los
                            contenidos declarativos procedimentales y actitudinales, los cuales se traducen en
                            actividades de aprendizaje y recursos en forma muy inadecuada.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            IV. Estrategias de Evaluación
                        </td>
                        <td>
                            Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad
                            didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al
                            sistema de evaluación de modo coherente y adecuado a la asignatura.
                        </td>
                        <td>
                            Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad
                            didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al
                            sistema de evaluación de modo poco coherente e inadecuado a la asignatura.
                        </td>
                        <td>
                            Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad
                            didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al
                            sistema de evaluación de modo incoherente e inadecuado a la asignatura.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            V. Actividades complementarias
                        </td>
                        <td>
                            Las actividades de investigación formativa y responsabilidad social propuestas son
                            pertinentes y guardan relación con las capacidades y competencias de la asignatura.
                        </td>
                        <td>
                            Las actividades de investigación formativa y responsabilidad social propuestas son
                            pertinentes y guardan escasa relación con las capacidades y competencias de la asignatura.
                        </td>
                        <td>
                            Las actividades de investigación formativa y responsabilidad social propuestas son
                            pertinentes y no guardan ninguna relación con las capacidades y competencias de la
                            asignatura.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            VI. Tutoría y Consejería
                        </td>
                        <td>
                            Considera actividades de tutoría y consejería presencial y virtual, explicando claramente su
                            finalidad y proponiendo el horario y lugar para su ejecución.
                        </td>
                        <td>
                            Considera actividades de tutoría y consejería presencial, explicando medianamente su
                            finalidad y proponiendo el horario y lugar para su ejecución.
                        </td>
                        <td>
                            Considera actividades de tutoría y consejería presencial, no explica con claridad su
                            finalidad, el horario y lugar propuesto para su ejecución no es pertinente.
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            VII. Referencias Bibliográficas
                        </td>
                        <td>
                            Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base
                            de Datos claramente identificadas
                        </td>
                        <td>
                            Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base
                            de Datos con algunas deficiencias e imprecisiones.
                        </td>
                        <td>
                            Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base
                            de Datos con muchas deficiencias e imprecisiones.
                        </td>
                    </tr>
                    <tr>
                        <td><b>TOTAL</b></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="row mar-lft">
                <div class="row mar-lft">
                    <div class="col-xs-5">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th colspan="2">Escala de valoración</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>APROBADO</td>
                                <td>20 a 24 Puntos</td>
                            </tr>
                            <tr>
                                <td>CORREGIR</td>
                                <td>de 14 a 19 Puntos</td>
                            </tr>
                            <tr>
                                <td>REHACER</td>
                                <td>de 8 a 13 Puntos</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-xs-5">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px; width: 60% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th colspan="2">Calificación</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>APROBADO</td>
                                <td width="20%"></td>
                            </tr>
                            <tr>
                                <td>CORREGIR</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>REHACER</td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>


@endsection
@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
@endsection
@section('css')
    <style>
        p {
            text-align: justify !important;
        }

        body {
            font-size: 30px;
        }

        .rotate2 {
            /* Safari */
            -webkit-transform: rotate(-90deg);

            /* Firefox */
            -moz-transform: rotate(-90deg);

            /* IE */
            -ms-transform: rotate(-90deg);

            /* Opera */
            -o-transform: rotate(-90deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
        }

        .page {
            page-break-after: always !important;
            page-break-inside: avoid !important;
        }

        .identificador {
            /* padding-left: 60px;
             margin-right: 60px;*/
            width: 85%;
            margin-right: auto;
        }

        .reducir {
            padding-right: 0px !important;
            padding-left: 0px !important;;
        }

        .break-before {
            page-break-before: always !important;
        }

        .break-after {
            page-break-after: always !important;
        }

        .no-break {
            page-break-inside: avoid !important;
        }

        th.rotate {
            /* Something you can count on */
            height: 240px;

        }

        th.rotate > div {
            transform: /* Magic Numbers */ translate(0, 50px) /* 45 is really 360 - 45 */ rotate(-90deg);
            /* Safari */
            -webkit-transform: translate(0, 50px) rotate(-90deg);

            /* Firefox */
            -moz-transform: translate(0, 50px) rotate(-90deg);

            /* IE */
            -ms-transform: translate(0, 50px) rotate(-90deg);

            /* Opera */
            -o-transform: translate(0, 50px) rotate(-90deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
            width: 45px;
        }

        th.rotate > div > span {
            /* border-bottom: 1px solid #ccc;*/
            /*padding: 5px 10px;*/
        }
    </style>
@endsection