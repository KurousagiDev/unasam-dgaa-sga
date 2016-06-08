@extends('print.layout')

@section('title','PreActa')

@section('content')
    <div class="container-fluid" style="font-size: 9px" id="app">
        <input type="hidden" id="notas" value="{{$notas}}">
        <input type="hidden" id="variables" value="{{$variables}}">
        <template v-for="(pagina, nota) in notas" >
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
                    <div class="col-xs-3">
                        <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
                    </div>
                    <div class="col-xs-3">
                        <p class="text-center">
                            <strong>Usuario: </strong>{{Auth::guard(Session::get('guard'))->user()->NombreCompleto}}
                        </p>
                    </div>
                    <div class="col-xs-3">
                        <p class="text-center"><strong>Semestre: </strong>{{$curso_programado->Semestre}}</p>
                    </div>
                    <div class="col-xs-3">
                        <p class="text-center"><strong>Página: </strong>@{{ pagina + 1 }} / @{{ notas.length }}</p>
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
            <div class="row" style="page-break-after: always">
                <div class="panel">
                    <div class="panel-body">
                        <notas :notas="nota" :variables="variables" docente="{{user()->NombreCompleto}}"></notas>
                        <table class="table table-bordered" style="font-size: 10px">
                            <tbody>
                            <tr>
                                <td class="bold" style="width:117px;text-align: center;vertical-align: middle"
                                    rowspan="4">
                                    INFORMACIÓN<br>ESTADÍSTICA
                                </td>
                                <td class="bold" style="width:126px;text-align: center">DESCRIPCIÓN</td>
                                <td class="bold" style="width:69px;text-align: center">Cantidad</td>
                                <td class="bold" style="width:22px;text-align: center">%</td>
                                <td class="bold" style="width:275px;text-align: center; font-size: 11px" rowspan="4">
                                    FÓRMULA<br><br><br>
                                    @foreach($variables as $key=>$variable)
                                        @if($key==0)
                                            {{$variable->peso . '(' . $variable->variable . ')' }}
                                        @else
                                            {{' + ' . $variable->peso . '(' . $variable->variable . ')' }}
                                        @endif
                                    @endforeach
                                    __________________________________________
                                    <br>
                                    {{$variables->sum('peso')}}
                                </td>
                                <td class="bold" style="width:259px;text-align: center; vertical-align: bottom"
                                    rowspan="4"><br>
                                    <br><br>______________________________________<br>
                                    {{user()->NombreCompleto}}
                                </td>
                            </tr>
                            <tr>
                                <td>Matriculados</td>
                                <td style="text-align: center">@{{ notas.length }}</td>
                                <td> 100%</td>
                            </tr>
                            <tr>
                                <td>Aprobados</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Desaprobados</td>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </template>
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