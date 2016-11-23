@extends('print.layout')


@section('title', 'Lista de alumnos por facultad')


{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12" id="ficha_index">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Lista de alumnos por facultad</h3>
                </div>
                <div class="panel-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-condensed" id="table_data"
                               style="font-size: 12px">
                            <thead>
                            <tr>
                                <th>Abreviación</th>
                                <th>Facultad</th>
                                <th>N° matriculados</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($facultades as $facultad)
                                <tr>
                                    <td>{{$facultad->abreviatura}}</td>
                                    <td>{{$facultad->nombre}}</td>
                                    <td>{{$facultad->numero_alumnos()}}</td>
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