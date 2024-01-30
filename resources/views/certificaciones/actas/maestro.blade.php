@extends('print.layout')
@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h1> Listado maestro </h1>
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
                <h3> {{$escuela->nombre}} <small>{{$semestre}}</small> </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Cic.</th>
                            <th>Cur.</th>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Gru.</th>
                            <th>Nombre Docente</th>
                            <th>Mat.</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cursos as $key=>$curso)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$curso->curso->ciclo}}</td>
                            <td>{{$curso->curricula}}</td>
                            <td>{{$curso->curso->codigo}}</td>
                            <td>{{$curso->curso->nombre}}</td>
                            <td>{{$curso->seccion}}</td>
                            <td>{{$curso->docente_actas}}</td>
                            <td>{{$curso->alumnos_count}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
