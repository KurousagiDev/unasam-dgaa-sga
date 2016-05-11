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
                    {{--
                   <table class="table table-bordered">
                       <thead>
                       <tr style="">
                           <th rowspan="2" style="width:15px">Nr</th>
                           <th rowspan="2" style="width:80px">Código</th>
                           <th rowspan="2" style="width:420px">Apellidos y Nombres</th>
                           <th colspan="6">Práctica<br>Calificada</th>
                           <th rowspan="2" style="width:35px">PP</th>
                           <th colspan="4">Trabajos</th>
                           <th rowspan="2" style="width:35px">PT</th>
                           <th colspan="6">Laboratorio</th>
                           <th rowspan="2"style="width:35px">PL</th>
                           <th colspan="3">Exámenes</th>
                           <th rowspan="2" style="width:40px">PF</th>
                           <th rowspan="2" style="width:40px">APL</th>
                       </tr>
                       <tr>
                           <td style="width:20px;text-align: center">P1</td>
                           <td style="width:20px;text-align: center">P2</td>
                           <td style="width:20px;text-align: center">P3</td>
                           <td style="width:20px;text-align: center">P4</td>
                           <td style="width:20px;text-align: center">P5</td>
                           <td style="width:20px;text-align: center">P6</td>
                           <td style="width:20px;text-align: center">T1</td>
                           <td style="width:20px;text-align: center">T2</td>
                           <td style="width:20px;text-align: center">T3</td>
                           <td style="width:20px;text-align: center">T4</td>
                           <!--  <td style="width:20px;text-align: center">T5</td>-->
                           <td style="width:20px;text-align: center">L1</td>
                           <td style="width:20px;text-align: center">L2</td>
                           <td style="width:20px;text-align: center">L3</td>
                           <td style="width:20px;text-align: center">L4</td>
                           <td style="width:20px;text-align: center">L5</td>
                           <td style="width:20px;text-align: center">L6</td>
                           <td style="width:35px;text-align: center">EP</td>
                           <td style="width:35px;text-align: center">EF</td>
                           <td style="width:35px;text-align: center">ES</td>
                       </tr>
                       </thead>
                       <tbody>

                       </tbody>
                   </table>
                   --}}
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr class="text-bold">
                            <td width="25%">Alumno</td>
                            <template v-for="variable in variables">
                                <td v-for="detalle in variable.detalles">@{{detalle.variable}}</td>
                                <td>@{{variable.descripcion}}</td>
                            </template>
                            <td>Promedio final</td>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="nota in notas">
                            <tr>
                                <td style="padding-bottom: 1px; padding-top: 1px;"
                                    class="pad-no">@{{ nota.nombre_alumno }}</td>
                                <template v-for="variable in nota.variables">
                                    <td v-for="detalle in variable.detalles" width="8%"
                                        style="padding-bottom: 1px; padding-top: 1px;">
                                        <div class="form-group mar-no" v-if="detalle.tipo == 1">
                                            <input type="hidden" class="form-control" v-model="detalle.valor"
                                                   :value="randomNumber()"
                                                   :placeholder="detalle.descripcion" min="0" max="20" required>
                                            @{{ detalle.valor }}
                                        </div>
                                    </td>
                                    <td style="padding-bottom: 1px; padding-top: 1px;"
                                        class="bg-gray-ligth pad-no"
                                        :class="{'danger' : variable.valor < 11 || promedioVariable(variable.detalles).toFixed(2)  < 11}">
                                        <div class="form-group mar-no" v-if="variable.tipo == 1">
                                            <input type="hidden" class="form-control" v-model="variable.valor"
                                                   :value="randomNumber()"
                                                   :placeholder="variable.descripcion" min="0" max="20" required>
                                            @{{ variable.valor }}
                                        </div>
                                        <p v-else class="text-right text-bold  pad-no mar-no">
                                            @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                        </p>
                                    </td>
                                </template>
                                <td style="padding-bottom: 1px; padding-top: 1px;"
                                    :class="{'bg-success': getPromedioFinal(nota)>=10.5}">
                                    <p class="text-right text-bold mar-no">@{{ Math.round(getPromedioFinal(nota).toFixed(2)) }}</p>
                                </td>
                            </tr>
                        </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>

        <?php include(public_path() . '/js/main.js');?>
    </script>
    <script>
        new Vue({
            el: '#app',
            data: {
                notas: [],
                variables: []
            },
            ready: function () {
                this.notas = JSON.parse($('#notas').val());
                this.variables = JSON.parse($('#variables').val());
            },
            methods: {
                promedioVariable: function (variable) {
                    var peso = 0;
                    var valor = 0;
                    for (var i in variable) {
                        peso = parseFloat(variable[i].peso) + peso;
                        valor = valor + (variable[i].peso * variable[i].valor)
                    }
                    return valor / peso;
                },
                getPromedioFinal: function (nota) {
                    var variables = nota.variables;
                    for (var i in nota.variables) {
                        // console.log(promedioVariable(variables[i].detalles));
                        if (variables[i].tipo == 1) {
                        }
                        else {
                            variables[i].valor = this.promedioVariable(variables[i].detalles);
                        }
                    }
                    return this.promedioVariable(nota.variables);
                },
                randomNumber: function () {
                    return Math.round(Math.random() * 20);
                }
            }
        });
    </script>
@endsection