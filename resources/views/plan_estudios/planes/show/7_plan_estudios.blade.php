<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>7. Plan de estudios</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.1. Distribución de asignaturas según áreas formativas</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>7.1.1. Asignaturas de formación general</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr>
                <th width="20%">Código</th>
                <th width="60%">Asignatura</th>
                <th width="10%">Ciclo</th>
                <th width="10%">Créditos</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id', 1) as $curso)
                <tr>
                    <td>{{$curso->codigo?:$curso->Curso}}</td>
                    <td>{{$curso->Nombre}}</td>
                    <td class="text-center">{{$curso->Ciclo}}</td>
                    <td class="text-center">{{$curso->NumeroCreditos}}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                <td align="center">
                    {{$plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id', 1)->sum('NumeroCreditos')}}
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>7.1.2. Asignaturas de formación específica</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr>
                <th width="20%">Código</th>
                <th width="60%">Asignatura</th>
                <th width="10%">Ciclo</th>
                <th width="10%">Créditos</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id', 2) as $curso)
                <tr>
                    <td>{{$curso->codigo?:$curso->Curso}}</td>
                    <td>{{$curso->Nombre}}</td>
                    <td class="text-center">{{$curso->Ciclo}}</td>
                    <td class="text-center">{{$curso->NumeroCreditos}}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                <td align="center">
                    {{$plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id', 2)->sum('NumeroCreditos')}}
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>7.1.3. Asignaturas de formación especializada</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr>
                <th width="20%">Código</th>
                <th width="60%">Asignatura</th>
                <th width="10%">Ciclo</th>
                <th width="10%">Créditos</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id', 3) as $curso)
                <tr>
                    <td>{{$curso->codigo?:$curso->Curso}}</td>
                    <td>{{$curso->Nombre}}</td>
                    <td class="text-center">{{$curso->Ciclo}}</td>
                    <td class="text-center">{{$curso->NumeroCreditos}}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                <td align="center">
                    {{$plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id', 3)->sum('NumeroCreditos')}}
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>7.1.4. Asignaturas electivas de formación especifica</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr>
                <th width="20%">Código</th>
                <th width="60%">Asignatura</th>
                <th width="10%">Ciclo</th>
                <th width="10%">Créditos</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->cursos->whereLoose('TipoCurso', 'E')->whereLoose('curso_area_formativa_id', 2) as $curso)
                <tr>
                    <td>{{$curso->codigo?:$curso->Curso}}</td>
                    <td>{{$curso->Nombre}}</td>
                    <td class="text-center">{{$curso->Ciclo}}</td>
                    <td class="text-center">{{$curso->NumeroCreditos}}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                <td align="center">
                    {{$plan->cursos->whereLoose('TipoCurso', 'E')->whereLoose('curso_area_formativa_id', 2)->sum('NumeroCreditos')}}
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>7.1.5. Asignaturas electivas de formación especializada</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr>
                <th width="20%">Código</th>
                <th width="60%">Asignatura</th>
                <th width="10%">Ciclo</th>
                <th width="10%">Créditos</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->cursos->whereLoose('TipoCurso', 'E')->whereLoose('curso_area_formativa_id', 3) as $curso)
                <tr>
                    <td>{{$curso->codigo?:$curso->Curso}}</td>
                    <td>{{$curso->Nombre}}</td>
                    <td class="text-center">{{$curso->Ciclo}}</td>
                    <td class="text-center">{{$curso->NumeroCreditos}}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" align="center"><b>TOTAL DE CRÉDITOS</b></td>
                <td align="center">
                    {{$plan->cursos->whereLoose('TipoCurso', 'E')->whereLoose('curso_area_formativa_id', 3)->sum('NumeroCreditos')}}
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.2. Organización del Plan de Estudios por áreas formativas</b>
    </div>
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed">
            <tbody>
            <tr class="bg-gray">
                <th width="7%" rowspan="2" class="rotate reducir"
                    style="vertical-align: middle!important;" class="">
                    <div>Código</div>
                </th>
                <th rowspan="2" class="text-center"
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

            @foreach($ciclos as $key=>$c)
                <tbody class="no-break">
                @if(($key+1)<= (int)($plan->escuela->duracion_semestres))
                    <tr>
                        <td colspan="16"><b>{{$c->Ciclo}} Ciclo</b></td>
                    </tr>
                @endif
                @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O') as $num=>$curso)
                    <tr>
                        <td>{{$curso->codigo?:$curso->Curso}}</td>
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
                                {{$requi->curso_pre?($requi->curso_pre->codigo?:$requi->curso_pre->Curso):''}}<br>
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
                @if(($key+1)<= (int)($plan->escuela->duracion_semestres))
                    <tr>
                        <td colspan="2">Total de créditos</td>
                        <td>{{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos') + $plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}}</td>
                        <td colspan="13">
                            {{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}} Obligatorios,
                            {{$plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}} Electivos
                        </td>
                    </tr>
                @endif
                </tbody>
            @endforeach

        </table>
    </div>
</div>

<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.2.1. Cursos electivos</b>
    </div>
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed">
            <tbody>
            <tr class="bg-gray">
                <th width="7%" rowspan="2" class="rotate reducir"
                    style="vertical-align: middle!important;" class="">
                    <div>Código</div>
                </th>
                <th rowspan="2" class="text-center"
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

            @foreach($ciclos as $key=>$c)
                @if($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E')->count()>0)
                <tbody class="no-break">
                @if(($key+1)<= (int)($plan->escuela->duracion_semestres))
                    <tr>
                        <td colspan="16"><b>{{$c->Ciclo}} Ciclo</b></td>
                    </tr>
                @endif
                @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E') as $num=>$curso)
                    <tr>
                        <td>{{$curso->codigo?:$curso->Curso}}</td>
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
                                {{$requi->curso_pre?($requi->curso_pre->codigo?:$requi->curso_pre->Curso):''}}<br>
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
                @if(($key+1)<= (int)($plan->escuela->duracion_semestres))
                    <tr>
                        <td colspan="2">Total de créditos</td>
                        <td>{{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E')->sum('NumeroCreditos') + $plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}}</td>
                        <td colspan="13">
                            {{$plan->cursos->whereLoose('Ciclo',$c->Ciclo)->whereLoose('TipoCurso','E')->sum('NumeroCreditos')}} Obligatorios,
                            {{$plan->cursos_electivos->whereLoose('ciclo.Ciclo',$c->Ciclo)->sum('total_creditos')}} Electivos
                        </td>
                    </tr>
                @endif
                </tbody>
                @endif
            @endforeach

        </table>
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.3.	Resumen de créditos por área formativa</b>
    </div>
    <div class="col-xs-12  mar-top pad-lft-2">
        <table class="table table-bordered table-condensed">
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
            @foreach($ciclos as $key=>$ci)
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
    <div class="col-xs-12  mar-top pad-lft-2">
        Para egresar de la carrera profesional de {{$plan->escuela->nombre}} se requiere que los estudiantes aprueben {{$curricula->CreditosMinimosObligatorios + $curricula->CreditosMinimosElectivos}} créditos como mínimo entre asignaturas obligatorias y electivas.
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.4.	Tabla de equivalencias</b>
    </div>
    <div class="col-xs-12">
        <table class="table table-bordered table-condensed">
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
                        <td style="white-space: nowrap">{{$curso->curricula.' '.$curso->cursito}}</td>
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
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.5.	Malla curricular</b>
    </div>
    <div class="col-xs-12">
        @if($plan->escuela_id == 24)
        <img src="{{ public_path() .'/res/mallas/' .$plan->escuela_id.$plan->curricula. '.png'}}" alt=""
             style="height: 1350px">
            @endif
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>7.6.	Sumillas de las asignaturas</b>
    </div>
</div>
@foreach($ciclos as $c)
    @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo) as $curso)
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h3 style="font-weight: 300; font-size: 25px !important;">
                    <b>SUMILLA DE {{$curso->Nombre}}</b>
                </h3>
            </div>
        </div><br>
        <div class="row no-break pad-lft">
            <div class="row" style="margin-top: 20px">
                <div class="col-xs-12">
                    <p><b>I. DATOS GENERALES</b></p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>NOMBRE DEL CURSO:</p>
                </div>
                <div class="col-xs-6">
                    <p>{{$curso->Nombre}}</p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>CÓDIGO:</p>
                </div>
                <div class="col-xs-6">
                    <p>{{$curso->codigo?:$curso->Curso}}</p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>N° DE CRÉDITOS:</p>
                </div>
                <div class="col-xs-6">
                    <p>{{$curso->NumeroCreditos}}</p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>N° DE HORAS:</p>
                </div>
                <div class="col-xs-6">
                    <p>Teóricas: {{$curso->HorasTeoria}} /
                        Prácticas: {{$curso->HorasPractica}},
                        Total: {{$curso->HorasReales}}</p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>ÁREA CURRICULAR:</p>
                </div>
                <div class="col-xs-6">
                    <p>{{$curso->area_formativa?utf8_encode($curso->area_formativa->nombre):''}}</p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>CICLO:</p>
                </div>
                <div class="col-xs-6">
                    <p>{{$curso->Ciclo}}</p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p>REQUISITO(S):</p>
                </div>
                <div class="col-xs-6">
                    <p> {{implode($curso->prerequisitos->pluck('curso_pre.codigo')->toArray(), ', ')}}</p>
                </div>
            </div>
        </div>
        <div class="row no-break pad-lft">
            <div class="row" style="margin-top: 20px">
                <div class="col-xs-12">
                    <p><b>II. RESUMEN</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="row" style="margin-top: 20px">
                    <div class="col-xs-12">
                        <p>{{$curso->resumen?utf8_encode($curso->resumen):''}}</p>
                    </div>
                </div>
            </div>
        </div><br>
        <div class="row no-break pad-lft">
            <div class="row" style="margin-top: 20px">
                <div class="col-xs-12">
                    <p><b>III. RELACIÓN CON EL PERFIL DEL EGRESADO</b></p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>3.1. Competencia {{$curso->unidadescompetencias?($curso->unidadescompetencias->competencia_type=='App\Models\Sga\CompetenciaGenerica'?'Genérica':'Específica'):''}}</b>
                    </p>
                </div>
                <div class="row pad-lft">
                    <div class="col-xs-12">
                        <p>{{$curso->unidadescompetencias?utf8_encode($curso->unidadescompetencias->competencia->descripcion):''}} </p>
                    </div>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>3.2. Unidad de Competencia</b></p>
                </div>
                <div class="row pad-lft">
                    <div class="col-xs-12">
                        <p>
                            <b>{{$curso->unidadescompetencias?$curso->unidadescompetencias->codigo:''}}
                                .</b> {{$curso->unidadescompetencias?utf8_encode($curso->unidadescompetencias->descripcion):''}}
                        </p>
                    </div>
                </div>
            </div>
        </div><br>
        <div class="row no-break pad-lft">
            <div class="row" style="margin-top: 20px">
                <div class="col-xs-12">
                    <p><b>IV. CAPACIDADES</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    @foreach($curso->capacidades as $capacidad)
                        <p><b>-</b> {{utf8_encode($capacidad->nombre)}} <br></p>
                    @endforeach
                </div>
            </div>
        </div><br>
        <div class="row no-break pad-lft break-after">
            <div class="row" style="margin-top: 20px">
                <div class="col-xs-12">
                    <p><b>V. PROBLEMAS QUE RESUELVEN</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    @foreach($curso->problemas as $problema)
                        <p><b>-</b> {{utf8_encode($problema->descripcion)}} <br></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
@endforeach

