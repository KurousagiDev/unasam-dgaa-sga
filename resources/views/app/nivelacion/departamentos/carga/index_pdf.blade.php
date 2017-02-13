@extends('print.layout')

@section('title','Carga docente - ' . $departamento->nombre)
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
                <h1>Carga académica
                    <small>2017-1</small>
                </h1>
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
                <h3>{{$departamento->nombre}}
                    <small>Departamento académico</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Docentes</h4>
            </div>
        </div>
        <div class="row">
            <table class="table table-hover table-condensed" id="table_docentes_departamento"
                   style="width: 100%; font-size: 12px">
                <thead>
                <tr>
                    <th>N°</th>
                    <th>Apellidos y nombres</th>
                    <th>Condicion</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($docentes as $key=>$docente)
                    <tr>
                        <td>{{$key+1}}</td>
                        <td>{{utf8_encode($docente->nombre)}}</td>
                        <td>{{utf8_encode($docente->condicion)}}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="bg-gray">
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

