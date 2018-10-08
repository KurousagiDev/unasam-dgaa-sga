<div class="panel-body" id="panel_boletas" data-target="#panel_boletas">
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label for="boleta_numero">Número:</label>
                <input type="text" id="boleta_numero" name="numero"
                       class="form-control" min="0" step="any"
                       placeholder="Número de boleta" v-model="boleta.numero" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="boleta_monto" class="control-label">Monto: </label>
                <input type="number" class="form-control" id="boleta_monto" name="monto" v-model="boleta.monto" min="0"
                       step="any" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group has-feedback">
                <label for="boleta_fecha">Fecha:</label>
                <div id="demo-dp-component">
                    <div class="input-group date">
                        <input type="date" name="fecha" id="boleta_fecha" required
                               class="form-control" v-model="boleta.fecha">
                        <span class="input-group-addon"><i class="fa fa-calendar fa-lg"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <label>&nbsp;</label><br>
            <button class="btn btn-primary" type="button" v-on:click="agregarBoleta">
                <i class="fa fa-plus"></i> Agregar
            </button>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <h4>Boletas registradas:</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <table id="tabla_boletas" class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>Número</th>
                    <th>Fecha</th>
                    <th>Monto</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>

                <tr v-for="b in solicitud.boletas">
                    <td>@{{ b.numero }} </td>
                    <td>@{{ b.fecha}}</td>
                    <td class="text-right">S/ @{{ formatea_numero(b.monto,2)}}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-xs">
                            <button type="button" @click="eliminarBoleta(b)"
                                    class="btn btn-bordered-danger bord-no btn-hover-danger" data-toggle="tooltip"
                                    title="Eliminar">
                                <i class="pli-trash"></i> Eliminar
                            </button>
                        </div>
                    </td>
                </tr>

                </tbody>
            </table>

        </div>
        <div class="col-md-4">
            @include('certificados.alumno.solicitudes.edit._tab_resumen_boletas')
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <p v-if="boleta_monto_restante>0" class="text-danger">
                Le falta pagar S/. @{{formatea_numero(boleta_monto_restante,2)}}</p>
            <p v-else class="text-success">
                Ha completado con los pagos necesarios.
            </p>
        </div>
    </div>
</div>