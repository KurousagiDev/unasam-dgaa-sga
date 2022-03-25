@extends('layout.principal')
@section('pagetitle', 'API Indicadores de calidad')
@section('title')
    <h1 class="page-header text-overflow">Indicadores de calidad - API</h1>
@endsection
@section('breadcrumb')
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="row">
            <div class="col-xs-12 col-md-offset-2 col-md-8">
                <div class="panel">
                    @foreach ($grupos as $grupo)
                        <div class="panel-heading">
                            <h3 class="panel-title">{{ $grupo->nombre }}</h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-xs-12">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>Requerimiento</th>
                                                <th>Dato de entrada</th>
                                                <th>Dato de salida</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($grupo->requerimientos as $indicador)
                                                <tr>
                                                    <td class="text-center">{{ $indicador->numero }}</td>
                                                    <td>
                                                        <strong>{{ $indicador->requerimiento }}</strong> <br>
                                                        <small><a href="{{ $indicador->url }}" class="btn-link">{{ $indicador->url }}</a></small>
                                                    </td>
                                                    <td class="text-center">{{ $indicador->entrada }}</td>
                                                    <td class="text-center">{{ $indicador->salida }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
