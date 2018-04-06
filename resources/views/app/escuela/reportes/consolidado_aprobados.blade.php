@extends('layout.principal')
@section('pagetitle','Reporte consolidado de aprobados y  desaprobados - ' . $escuela->nombre . ' - ' . $semestre->Semestre)
@section('content')
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Reporte consolidado de aprobados
                    </h3>
                </div>
                <div class="panel-body">
                    <form action="#">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="semestre" class="control-label">Semestre: </label>
                                    <select name="semestre" id="semestre" v-model="semestre" class="form-control">
                                        @foreach($semestres as $sem)
                                            <option value="{{$sem->Semestre}}">{{$sem->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="escuela" class="control-label">Escuela: </label>
                                    <select name="semestre" id="semestre" v-model="escuela" class="form-control">
                                        @foreach($escuelas as $escuela)
                                            <option value="{{$escuela->id}}">{{$escuela->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">

                            <div class="col-md-6">
                                <a :href="'/escuela/'+escuela+'/reporte/'+semestre+'/consolidado'" class="
                       btn btn-primary pull-right btn-labeled fa fa-send">
                                    Seleccionar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        {{$escuela->nombre}}
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h5>Consolidado de aprobados y desaprobados</h5>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <table style="font-size: 11px" class="table table-condensed table-bordered" id="tabla">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th>Curr.</th>
                                    <th>Nombre</th>
                                    <th>Ciclo</th>
                                    <th>Créd.</th>
                                    <th>Aprobados</th>
                                    <th>Desaprobados</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos as $key=>$curso)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$curso->curso_id}}</td>
                                        <td>{{$curso->curricula}}</td>
                                        <td>{{$curso->curso}}</td>
                                        <td>{{$curso->ciclo}}</td>
                                        <td>{{$curso->numero_creditos}}</td>
                                        <td>{{$curso->aprobado}}</td>
                                        <td>{{$curso->desaprobado}}</td>
                                        <td>{{$curso->total}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla").DataTable();
        });

        new Vue({
            el: '#app',
            data: {
                semestre: '{{$semestre->Semestre}}',
                escuela: '{{$escuelas->first()->id}}'
            }
        });
    </script>
@endsection