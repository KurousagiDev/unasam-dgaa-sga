@extends('print.layout')

@section('title',$alumno->id)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}"
                     style="float: left;"
                     width="50px" height="50px" alt="Unasam">
                <h3 class="text-center">Universidad Nacional Santiago Antúnez de Mayolo</h3>
            </div>
        </div>
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Ficha de matrícula</h3>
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
                                <strong>Escuela: </strong>{{$alumno->escuelas()->first()->nombre}}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <table class="table table-bordered" width="100%">
                        <thead>
                        <tr>
                            <th>Código</th>
                            <th>Sección</th>
                            <th>Grupo</th>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Créditos</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos as $curso)
                            <tr>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Curricula}} {{$curso->Curso}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Seccion}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Grupo}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->curso->Nombre:''}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->curso->Ciclo:''}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->curso->NumeroCreditos:''}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-bold">Total:</td>
                            <td class="text-bold">{{$cursos->sum('curso.NumeroCreditos')}}</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Proforma de matrícula
                    <small class="hidden-print">Aprobado con RR 417 - 2015. UNASAM</small>
                </h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <table class="table table-bordered" width="100%">
                        <thead>
                        <tr>
                            <th>Código</th>
                            <th>Curso</th>
                            <th>Veces</th>
                            <th>Créditos</th>
                            <th>Costo</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos as $curso)
                            <tr>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Curricula}} {{$curso->Curso}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->curso->Nombre:''}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->Vez:''}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->curso->NumeroCreditos:''}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso?$curso->costo=$curso->curso->NumeroCreditos*(($curso->Vez<=4?$curso->Vez:4)-1):''}}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Costo por matrícula:</td>
                            <td>S/. 30.00</td>
                        </tr>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-bold">Total:</td>
                            <td class="text-bold">S/. {{$cursos->sum('costo') + 30}}.00</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection