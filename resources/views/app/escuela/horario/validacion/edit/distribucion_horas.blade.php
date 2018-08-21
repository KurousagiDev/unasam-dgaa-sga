<div class="row">
    <div class="col-md-12">
        <h3>Distribución semanal de horas</h3>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-4">
        <h4>Ocupación diaria de horarios</h4>
    </div>
    <div class="col-md-8">
        <h4>Distribución diaria</h4>
    </div>
</div>
<div class="row">

    <div class="col-md-4">
        <p>Debe intentar tener un porcentaje de uso diario con poca variación.</p>

        <p><b>Lunes: </b> 88%</p>

        <div class="row">
            <div class="col-xs-12">
                <table class="table">
                    <tr>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>

        <p><b>Martes: </b> 84%</p>

        <div class="row">
            <div class="col-xs-12">
                <table class="table">
                    <tr>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>

        <p><b>Miercoles: </b> 91%</p>

        <div class="row">
            <div class="col-xs-12">
                <table class="table">
                    <tr>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td class="danger"></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>

        <p><b>Jueves: </b> 81%</p>

        <div class="row">
            <div class="col-xs-12">
                <table class="table">
                    <tr>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
        <p><b>Viernes: </b> 69%</p>

        <div class="row">
            <div class="col-xs-12">
                <table class="table">
                    <tr>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td class="success"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
        <p><b>Sábado: </b> 0%</p>

        <hr>
        <p><b>Objetivo: </b> 80%</p>

        <div class="row">
            <div class="col-xs-12">
                <table class="table">
                    <tr>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td class="bg-primary"></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
    <div class="col-md-8 table-responsive">
        <table class="table table-bordered table-condensed" style="font-size: 12px">
            <thead>
            <tr>
                <th>H. Inicio</th>
                <th>H. Fin</th>
                <th>Lunes</th>
                <th>Martes</th>
                <th>Miércoles</th>
                <th>Jueves</th>
                <th>Viernes</th>
                <th>Sábado</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="distribucion in distribuciones">
                <td class="text-center" width="11%">@{{ distribucion.inicio }}</td>
                <td class="text-center" width="11%">@{{ distribucion.fin }}</td>
                <td width="10%" class="text-center"
                    v-on:mouseenter="distribucion.visible_lunes = true"
                    v-on:mouseleave="distribucion.visible_lunes = false"
                    v-bind:style="'background-color: rgb(239,83,80, '+distribucion.lunes_porcentaje/100+' )'">
                    <div class="label label-default" data-toggle="modal"
                         data-target="#modal_mostrar"
                         v-show="distribucion.visible_lunes">
                        <b>@{{ distribucion.lunes_porcentaje }}%</b></div>
                </td>
                <td width="10%" class="text-center"
                    v-on:mouseenter="distribucion.visible_martes = true"
                    v-on:mouseleave="distribucion.visible_martes = false"
                    v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.martes_porcentaje/100+')'">
                    <div class="label label-default" data-toggle="modal"
                         data-target="#modal_mostrar"
                         v-show="distribucion.visible_martes">
                        <b>@{{ distribucion.martes_porcentaje }}%</b></div>
                </td>
                <td width="10%" class="text-center"
                    v-on:mouseenter="distribucion.visible_miercoles = true"
                    v-on:mouseleave="distribucion.visible_miercoles = false"
                    v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.miercoles_porcentaje/100+')'">
                    <div class="label label-default" data-toggle="modal"
                         data-target="#modal_mostrar"
                         v-show="distribucion.visible_miercoles">
                        <b>@{{ distribucion.miercoles_porcentaje }}%</b></div>
                </td>
                <td width="10%" class="text-center"
                    v-on:mouseenter="distribucion.visible_jueves = true"
                    v-on:mouseleave="distribucion.visible_jueves = false"
                    v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.jueves_porcentaje/100+')'">
                    <div class="label label-default" data-toggle="modal"
                         data-target="#modal_mostrar"
                         v-show="distribucion.visible_jueves">
                        <b>@{{ distribucion.jueves_porcentaje }}%</b></div>
                </td>
                <td width="10%" class="text-center"
                    v-on:mouseenter="distribucion.visible_viernes = true"
                    v-on:mouseleave="distribucion.visible_viernes = false"
                    v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.viernes_porcentaje/100+')'">
                    <div class="label label-default" data-toggle="modal"
                         data-target="#modal_mostrar"
                         v-show="distribucion.visible_viernes">
                        <b>@{{ distribucion.viernes_porcentaje }}%</b></div>
                </td>
                <td width="10%" class="text-center"
                    v-on:mouseenter="distribucion.visible_sabado = true"
                    v-on:mouseleave="distribucion.visible_sabado = false"
                    v-bind:style="'background-color: rgb(239,83,80, '+ distribucion.sabado_porcentaje/100+')'">
                    <div class="label label-default" data-toggle="modal"
                         data-target="#modal_mostrar"
                         v-show="distribucion.visible_sabado">
                        <b>@{{ distribucion.sabado_porcentaje }}%</b></div>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>