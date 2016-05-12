@extends('print.layout')

@section('title','PreActa')

@section('content')
    <div class="container-fluid" style="font-size: 9px" id="app">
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
                <input type="hidden" id="notas" value="{{$notas}}">
                <input type="hidden" id="variables" value="{{$variables}}">

                <div class="col-xs-4">
                    <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
                </div>
                <div class="col-xs-4">
                    <p class="text-center">
                        <strong>Usuario: </strong>{{Auth::guard(Session::get('guard'))->user()->NombreCompleto}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p class="text-center"><strong>Semestre: </strong>{{$curso_programado->Semestre}}</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <table class="" style="width:100%">
                    <tr>
                        <td style='width:10%'><b>Sede: </b></td>
                        <td>Huaraz
                    </tr>
                    <tr>
                        <td><b>Escuela: </b></td>
                        <td>{{$escuela->nombre}}</td>
                    </tr>
                    <tr>
                        <td><b>Curso: </b></td>
                        <td>{{$curso->Nombre}}&nbsp;&nbsp;<b>Grupo: </b>{{$curso_programado->Seccion}}</td>
                    </tr>
                    <tr>
                        <td><b>Docente: </b></td>
                        <td>{{user()->NombreCompleto}}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="panel">
                <div class="panel-body">
                    <notas :notas="notas" :variables="variables"></notas>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        <?php include(public_path() . '/js/main.js');?>
        <?php include(public_path() . '/js/nota.js');?>
    </script>
    <script>

    </script>
@endsection