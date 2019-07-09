@extends('print.layout')

@section('title',$alumno->getId())

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <h3 class="text-center">Universidad Nacional Santiago Antúnez de Mayolo</h3>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <div class="col-xs-4">
                    <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
                </div>
                <div class="col-xs-4">
                    <p class="text-center"><strong>Usuario: </strong>{{Auth::guard(Session::get('guard'))->user()->id}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p class="text-center"><strong>Semestre: </strong>{{$semestre->Semestre}}</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <div class="col-xs-6">
                    <p class="text-center"><strong>Alumno: </strong>{{$alumno->NombreCompleto}}</p>
                </div>
                <div class="col-xs-6">
                    <p class="text-center"><strong>Escuela: </strong>{{$alumno->escuelas()->first()->Descripcion}}
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <table class="table table-bordered">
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
                        <td>{{$curso->Curricula}} {{$curso->Curso}}</td>
                        <td>{{$curso->Seccion}}</td>
                        <td>{{$curso->Grupo}}</td>
                        <td>{{$curso?$curso->curso->Nombre:''}}</td>
                        <td>{{$curso?$curso->curso->Ciclo:''}}</td>
                        <td>{{$curso?$curso->curso->NumeroCreditos:''}}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><p class="text-bold">Total: </p></td>
                    <td class="text-bold">{{$cursos->sum('curso.NumeroCreditos')}}</td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection