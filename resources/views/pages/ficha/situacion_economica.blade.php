<validator name="situacion-economica-validator">
    <div class="row">
        <h3>Situación económica</h3>
    </div>
    <div class="row">
        <h4>Situación económica de las personas de las que depende</h4>
    </div>
    <div class="row">
        <div class="col-md-12">
            <ingresofamiliar :datos="situacion_economica.dependencia_economica"></ingresofamiliar>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <label for="observaciones_se" class="control-label">Observaciones: </label>
        <textarea v-model="situacion_economica.observaciones" id="observaciones_se" rows="5"
                  class="form-control"></textarea>
        </div>
    </div>
    <div class="row">
        <h4>Situación Económica del alumno</h4>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Trabajo estable: </label><br>
                <label class="form-radio form-icon btn btn-info btn-labeled active">
                    <input type="radio" value="1" name="trabajo_estable" v-model="situacion_economica.trabajo_estable">
                    Sí
                </label>
                <label class="form-radio form-icon btn btn-danger btn-labeled">
                    <input type="radio" value="0" name="trabajo_estable" v-model="situacion_economica.trabajo_estable">
                    No
                </label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Trabajo eventual: </label><br>
                <label class="form-radio form-icon btn btn-info btn-labeled active">
                    <input type="radio" value="1" name="trabajo_eventual"
                           v-model="situacion_economica.trabajo_eventual"> Sí
                </label>
                <label class="form-radio form-icon btn btn-danger btn-labeled">
                    <input type="radio" value="0" name="trabajo_eventual"
                           v-model="situacion_economica.trabajo_eventual"> No
                </label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="trabajo_se" class="control-label">Trabajo que realiza</label>
                <input type="text" class="form-control" id="trabajo_se" name="trabajo_se"
                       v-model="situacion_economica.trabajo" placeholder="Trabajo que realiza"
                       :readonly="tieneTrabajo">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label for="lugar_se" class="control-label">Lugar</label>
                <input type="text" class="form-control" id="lugar_se" name="lugar_se"
                       v-model="situacion_economica.lugar_trabajo"
                       placeholder="Lugar">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="ingreso_se" class="control-label">Ingreso</label>
                <input type="number" min="0" class="form-control" id="ingreso_se" name="ingreso_se"
                       v-model="situacion_economica.ingreso" placeholder="Ingreso">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="observacion_trabajo" class="control-label">Observaciones</label>
                <input type="text" class="form-control" id="observacion_trabajo" name="observacion_trabajo"
                       v-model="situacion_economica.observacion_trabajo" placeholder="Observaciones">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !situacion_economica.lugar_alimentos}">
                <label for="lugar_alimentos" class="control-label">Lugar donde toma sus alimentos</label>
                <input id="lugar_alimentos" list="lugares_alimentos" class="form-control"
                       v-model="situacion_economica.lugar_alimentos"
                       v-validate:lugar_alimentos="{required: true}">
                <datalist id="lugares_alimentos">
                    <option value="Su hogar">
                    <option value="Pension familiar">
                    <option value="Parientes">
                    <option value="Restaurante">
                    <option value="Comedor popular">
                    <option value="Comedor universitario">
                    <option value="Prepara sus alimentos">
                </datalist>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !situacion_economica.pension}">
                <label for="situacion_economica.pension" class="control-label">Pension que percibe</label>
                <input type="number" min="0" step="0.01" class="form-control" id="situacion_economica.pension"
                       name="situacion_economica.pension" v-model="situacion_economica.pension"
                       placeholder="Situacion economica" value="0"
                       v-validate:pension="{required: true, min:0}">

            </div>
        </div>
    </div>
    <div class="row">
        <h5>Distribución de gastos</h5>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="se_gasto_alquiler" class="control-label">Gasto alquiler</label>
                <input type="number" min="0" step="0.01" class="form-control" id="se_gasto_alquiler"
                       name="se_gasto_alquiler" v-model="situacion_economica.gasto_alquiler"
                       v-validate:gasto_alquiler="{required: true, min:0}" value="0"
                       placeholder="Gasto alquiler">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="se_gasto_alimentacion" class="control-label">Gasto alimentacion</label>
                <input type="number" min="0" step="0.01" class="form-control" id="se_gasto_alimentacion"
                       name="se_gasto_alimentacion" v-model="situacion_economica.gasto_alimentacion"
                       v-validate:gasto_alimentacion="{required: true, min:0}" value="0"
                       placeholder="Gasto alimentacion">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="se_gasto_agua_luz" class="control-label">Gasto agua luz</label>
                <input type="number" min="0" step="0.01" class="form-control" id="se_gasto_agua_luz"
                       name="se_gasto_agua_luz" v-model="situacion_economica.gasto_agua_luz"
                       v-validate:gasto_agua_luz="{required: true, min:0}" value="0"
                       placeholder="Gasto agua luz">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="se_gasto_pasaje" class="control-label">Gasto pasaje</label>
                <input type="number" min="0" step="0.01" class="form-control" id="se_gasto_pasaje"
                       name="se_gasto_pasaje"  v-validate:gasto_pasajes="{required: true, min:0}" value="0"
                       v-model="situacion_economica.gasto_pasajes" placeholder="Gasto pasaje">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="se_gasto_estudio" class="control-label">Gasto estudio</label>
                <input type="number" min="0" step="0.01" class="form-control" id="se_gasto_estudio"
                       name="se_gasto_estudio"  v-validate:gasto_estudio="{required: true, min:0}" value="0"
                       v-model="situacion_economica.gasto_estudio" placeholder="Gasto estudio">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="se_gasto_otro" class="control-label">Gasto otro</label>
                <input type="number" min="0" step="0.01" class="form-control" id="se_gasto_otro" name="se_gasto_otro"
                       v-model="situacion_economica.gasto_otro" placeholder="Gasto otro" value="0"
                       v-validate:gasto_otro="{required: true, min:0}">
            </div>
        </div>
        <div class="col-md-1">
            <div v-if="$situacionEconomicaValidator.valid">
                <i class="fa fa-3x fa-check text-success"></i>

                <p class="text-success">Datos correctos!</p>
            </div>
            <div v-else>
                <i class="fa fa-3x fa-times text-danger"></i>

                <p class="text-danger">Revise los datos ingresados!</p>
            </div>
        </div>
    </div>
</validator>