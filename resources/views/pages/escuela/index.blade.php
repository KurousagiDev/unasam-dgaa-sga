@extends('print.layout')


@section('title', 'Lista de alumnos por escuela')


{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12" id="ficha_index">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Lista de alumnos matriculados por escuela</h3>
                </div>
                <div class="panel-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-condensed" id="table_data"
                               style="font-size: 12px">
                            <thead>
                            <tr>
                                <th>Abreviación</th>
                                <th>Escuela</th>
                                <th>N° matriculados</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($escuelas as $escuela)
                                <tr>
                                    <td>{{$escuela->abreviatura}}</td>
                                    <td>{{$escuela->nombre}}</td>
                                    <td>{{$escuela->alumnos()->count()}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection