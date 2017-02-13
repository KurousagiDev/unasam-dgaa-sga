@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de precarga docente
        <small></small>
    </h1>
@endsection
@section('content')
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-primary" id="app">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed" id="table_docentes_departamento"
                           style="width: 100%; font-size: 12px">
                        <thead>
                        <tr>
                            <th>N°</th>
                            <th>Apellidos y nombres</th>
                            <th>Condicion</th>
                            <th>HT</th>
                            <th>HP</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($docentes as $key=>$docente)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td>{{utf8_encode($docente->nombre)}}</td>
                                <td>{{utf8_encode($docente->condicion)}}</td>
                                <td class="text-right text-bold">{{$docente->carga->sum('horasteoria')}} </td>
                                <td class="text-right text-bold">{{$docente->carga->sum('horaspractica')}} </td>
                                <td>
                                    <a href="#"
                                       class="btn btn-xs btn-mint-basic btn-labeled fa fa-external-link-square toggler"
                                       data-prod-cat="{{$key+1}}">Ver
                                        carga
                                    </a>
                                </td>
                            </tr>
                            <tr class="cat{{$key+1}}" style="display:none">
                                <td colspan="6" class="bg-gray">
                                    <table class="table table-condensed table-bordered">
                                        <thead>
                                        <tr class="bg-gray-dark">
                                            <th>Código</th>
                                            <th>Curso</th>
                                            <th>Ciclo</th>
                                            <th>Cred.</th>
                                            <th>HT</th>
                                            <th>HP</th>
                                            <th>Matr.</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($docente->carga as $carga)
                                            <tr>
                                                <td>{{$carga->curso}}</td>
                                                <td>{{utf8_encode($carga->nombre)}}</td>
                                                <td>{{$carga->ciclo}}</td>
                                                <td class="text-right">{{$carga->numerocreditos}}</td>
                                                <td class="text-right">{{$carga->horasteoria}}</td>
                                                <td class="text-right">{{$carga->horaspractica}}</td>
                                                <td class="text-right">{{$carga->matriculados}}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td class="text-right text-bold" colspan="4">Total:</td>
                                            <td class="text-right text-bold">{{$docente->carga->sum('horasteoria')}} </td>
                                            <td class="text-right text-bold">{{$docente->carga->sum('horaspractica')}} </td>
                                            <td class="text-right text-bold">{{$docente->carga->sum('horaspractica')+$docente->carga->sum('horasteoria')}} </td>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        // $("#table_docentes_departamento").DataTable();
        $(document).ready(function () {
            $(".toggler").click(function (e) {
                e.preventDefault();
                $('.cat' + $(this).attr('data-prod-cat')).toggle();
            });
        });
    </script>
@endsection

