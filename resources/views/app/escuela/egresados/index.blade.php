@extends('print.layout')

@section('title', 'Lista de alumnos egresados por '. ($por_facultad?'facultad':'programa de estudio'). ' - ' . $semestre)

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
            <div class="col-xs-10">
                <h2>Lista de estudiantes egresados por {{$por_facultad?'facultad':'programa de estudio'}}</h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()?user()->getId():'Invitado'}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Semestre
                    <small>{{$semestre}}</small>
                </h3>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-condensed" id="table_data"
                       style="font-size: 12px">
                    <thead>
                    <tr>
                        <th>{{$por_facultad?'Facultad':'Programa de estudio'}}</th>
                        <th>N° egresados</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($escuelas as $escuela)
                        <tr>
                            <td>{{utf8_encode($escuela->escuela)}}</td>
                            <td class="text-right">{{$escuela->egresados}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="text-right text-bold">Total:</td>
                        <td class="text-right">{{$escuelas->sum('egresados')}}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
