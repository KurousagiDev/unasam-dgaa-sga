@extends('print.layout')

@section('title', 'Ficha de matricula - ' . $alumno->id)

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
            <div class="col-xs-8">
                <h2>{{$alumno->pago?'Ficha de Matricula':'Vista previa de Matrícula'}}
                    <small>{{$semestre->Semestre}}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>{{$alumno->NombreCompleto}}
                    <small>{{$alumno->getId()}}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
            </div>
            <div class="col-xs-4 text-right">
                <p><strong>Fecha {{$alumno->pago?' de matrícula':''}}: </strong>{{$matricula->fecha_creacion}}
                    <br> {{$matricula->usuario_creacion}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <table class="table table-bordered" width="100%">
                <thead>
                <tr>
                    <th>N°</th>
                    <th>Código</th>
                    <th>Grupo</th>
                    <th>Curso</th>
                    <th>Ciclo</th>
                    <th>Créditos</th>
                    <th>Vez</th>
                    <th>Costo</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cursos as $key=>$curso)
                    <tr>
                        <td class="text-center">{{$key+1}}</td>
                        <td>{{$curso->Curricula}} {{$curso->Curso}}</td>
                        <td>{{$curso->Seccion}} - {{$curso->Grupo}}</td>
                        <td>{{$curso?$curso->curso->Nombre:''}}</td>
                        <td>{{$curso?$curso->curso->Ciclo:''}}</td>
                        <td>{{$curso?$curso->curso->NumeroCreditos:''}}</td>
                        <td>{{$curso->veces}}</td>
                        <td class="text-right">{{$curso?$curso->costo=$curso->curso->NumeroCreditos*(($curso->veces<=4?$curso->veces:4)-($curso->veces>0?1:0)):''}}
                            .00
                        </td>
                    </tr>
                @endforeach
                @if($cursos->whereLoose('adicional',1)->count()>0)
                    <tr>
                        <td colspan="8"><h4>Cursos matriculados en el proceso adicional 25, 26 y 27 de abril 2018</h4></td>
                    </tr>
                    @foreach($cursos->whereLoose('adicional',1) as $key=>$curso)
                        <tr>
                            <td class="text-center">{{$key+1}}</td>
                            <td>{{$curso->Curricula}} {{$curso->Curso}}</td>
                            <td>{{$curso->Seccion}} - {{$curso->Grupo}}</td>
                            <td>{{$curso?$curso->curso->Nombre:''}}</td>
                            <td>{{$curso?$curso->curso->Ciclo:''}}</td>
                            <td>{{$curso?$curso->curso->NumeroCreditos:''}}</td>
                            <td>{{$curso->veces}}</td>
                            <td class="text-right">{{$curso?$curso->costo=$curso->curso->NumeroCreditos*(($curso->veces<=4?$curso->veces:4)-($curso->veces>0?1:0)):''}}
                                .00
                            </td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
                <tfoot>
                @if(!$alumno->pago)
                    <tr>
                        <td colspan="8">PROFORMA DE MATRICULA</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4"></td>
                    <td class="text-bold">Créditos:</td>
                    <td class="text-bold">{{$cursos->sum('curso.NumeroCreditos')}}</td>
                    <td class="text-bold">Costo:</td>
                    <td class="text-bold text-right">S/. {{$cursos->sum('costo')}}.00</td>
                </tr>
                @if(!in_array($alumno->Escuela, [
'10','11'          ]))
                    <tr>
                        <td colspan="5"></td>
                        <td colspan="2" class="text-bold">Costo por matrícula:</td>
                        <td class="text-bold text-right">
                            S/. {{$matricula->fecha_creacion >= Carbon\Carbon::parse('2017-09-21 23:59:59')?'30':'30'}}
                            @if(user()->administrador())
                                -- {{$matricula->fecha_creacion >= Carbon\Carbon::parse('2017-09-21 23:59:59')?'30':'30'}}
                            @endif</td>
                    </tr>
                    <tr>
                        <td colspan="5"></td>
                        <td colspan="2" class="text-bold">Costo total:</td>
                        <td class="text-bold text-right">
                            S/. {{$cursos->sum('costo') + ($alumno->tipo_matricula=='normal'?30:45)}}
                            .00
                            @if(user()->administrador())
                                -- {{$cursos->sum('costo') + ($alumno->tipo_matricula=='normal'?30:45)}}
                            @endif
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5"></td>
                        <td colspan="2" class="text-bold">Costo por matrícula:</td>
                        <td class="text-bold text-right">
                            S/. {{$alumno->tipo_matricula=='normal'?30:45}}
                            @if(user()->administrador())
                                -- {{$alumno->tipo_matricula=='normal'?30:45}}
                            @endif</td>
                    </tr>
                    <tr>
                        <td colspan="5"></td>
                        <td colspan="2" class="text-bold">Costo total:</td>
                        <td class="text-bold text-right">
                            S/. {{$cursos->sum('costo') + ($alumno->tipo_matricula=='normal'?30:45)}}
                            .00
                            @if(user()->administrador())
                                -- {{$cursos->sum('costo') + ($alumno->tipo_matricula=='normal'?30:45)}}
                            @endif
                        </td>
                    </tr>
                @endif
                </tfoot>
            </table>
        </div>
        <div class="row">
            <h5>
                Mediante la impresión de esta ficha de matrícula, reconozco no tener cruces de horarios ni
                inconsistencias en mi matrícula.
                En caso contrario, tengo conocimiento de que tales inconsistencias serán corregidas automáticamente por
                el SGA.
            </h5>
        </div>
        <div class="row">
            <h5>
                Esta ficha de matrícula solo es válida acompañada de la carta de compromiso debidamente firmada por el
                alumno, en su respectiva dirección de escuela.
            </h5>
        </div>
    </div>
@endsection