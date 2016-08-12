@extends('print.layout')

@section('title',$alumno->id)

@section('content')
    <div class="container" style="font-size: 9px">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}"
                     style="float: left;"
                     width="50px" height="50px" alt="Unasam">

                <h3 class="text-center">Universidad Nacional Santiago Antúnez de Mayolo <br>
                <small>"Una nueva universidad para el desarrollo"</small></h3>
            </div>
        </div>
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Boleta de notas</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="form-group">
                        <div class="col-xs-4">
                            <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
                        </div>
                        <div class="col-xs-4">
                            <p class="text-center">
                                <strong>Usuario: </strong>{{Auth::guard(Session::get('guard'))->user()->id}}
                            </p>
                        </div>
                        <div class="col-xs-4">
                            <p class="text-center"><strong>Semestre: </strong>{{$semestre->Semestre}}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <div class="col-xs-4">
                            <p class="text-center"><strong>Alumno: </strong>{{$alumno->NombreCompleto}}</p>
                        </div>
                        <div class="col-xs-4">
                            <p class="text-center"><strong>Código: </strong>{{$alumno->id}}</p>
                        </div>
                        <div class="col-xs-4">
                            <p class="text-center">
                                <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                            </p>
                        </div>
                    </div>
                </div>
                @foreach($cursos as $curso)
                <div class="col-xs-6">
                    <h4>{{$curso->datoscurso->Nombre}}</h4>

                    @if($curso->formulas)
                        <div class="row">
                            <table class="table table-bordered" width="100%">
                                <thead>
                                <tr>
                                    <th width="5%">N°</th>
                                    <th width="10%">Criterio</th>
                                    <th width="45%">Descripción</th>
                                    <th width="20%">Peso</th>
                                    <th width="20%">Nota</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($curso->formulas as $key=>$formula)
                                    <tr class="{{$formula->variable_id == 0?'bg-gray-dark text-bold':''}}">
                                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$key+1}}</td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$formula->variable}}</td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$formula->descripcion}}</td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;">
                                            @if ($formula->variable_id == 0)
                                                {{$formula->peso}}
                                            @else
                                                {{$formula->peso*100}}%
                                            @endif
                                        </td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;">
                                            @if ($formula->tipo == 1)
                                                {{($formula->notaAlumno($alumno->id)->first()?$formula->notaAlumno($alumno->id)->first()->valor:21)>20?'No ingresado':($formula->notaAlumno($alumno->id)->first()?$formula->notaAlumno($alumno->id)->first()->valor:21)}}
                                            @else
                                                <span style="display: none">
                                                {{$sum = 0}}
                                                    @foreach($curso->formulas->whereLoose('variable_id', $formula->id) as $detalle)
                                                        {{$valor = ($detalle->notaAlumno($alumno->id)->first()?$detalle->notaAlumno($alumno->id)->first()->valor:21)>20?0:($detalle->notaAlumno($alumno->id)->first()?$detalle->notaAlumno($alumno->id)->first()->valor:21) * $detalle->peso}}
                                                        {{$sum = $sum + $valor}}
                                                    @endforeach
                                                </span>
                                                {{$sum / $curso->formulas->whereLoose('variable_id', $formula->id)->sum('peso')}}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-bold">Promedio Final</td>
                                    <td class="text-bold">{{--
                                        @if($formulas->whereLoose('tipo','1')->whereLoose('curso_programado_id', $curso->CursoProgramado)->sum('peso')!=0)
                                            {{round($formulas->whereLoose('tipo','1')->whereLoose('curso_programado_id', $curso->CursoProgramado)->sum('nota')/$formulas->whereLoose('tipo','1')->whereLoose('curso_programado_id', $curso->CursoProgramado)->sum('peso'))}}
                                        @endif--}}
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection