<div class="row">
    <h3>Situación económica</h3>
</div>
<div class="row">
    <h4>Situación económica de las personas de las que depende</h4>
</div>
<div class="row">
    <div class="col-md-12">
        <saludfamiliar :datos="situacion_economica.dependencia_economica"></saludfamiliar>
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
                <input type="radio" value="1" name="trabajo_estable" v-model="situacion_economica.trabajo_estable"> Sí
            </label>
            <label class="form-radio form-icon btn btn-danger btn-labeled">
                <input type="radio" value="0" name="trabajo_estable" v-model="situacion_economica.trabajo_estable"> No
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="control-label">Trabajo estable: </label><br>
            <label class="form-radio form-icon btn btn-info btn-labeled active">
                <input type="radio" value="1" name="trabajo_eventual" v-model="situacion_economica.trabajo_eventual"> Sí
            </label>
            <label class="form-radio form-icon btn btn-danger btn-labeled">
                <input type="radio" value="0" name="trabajo_eventual" v-model="situacion_economica.trabajo_eventual"> No
            </label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="trabajo_se" class="control-label">Trabajo que realiza</label>
            <input type="text" class="form-control" id="trabajo_se" name="trabajo_se"
                   v-model="situacion_economica.trabajo" placeholder="Trabajo que realiza">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="lugar_se" class="control-label">Lugar</label>
            <input type="text" class="form-control" id="lugar_se" name="lugar_se" v-model="situacion_economica.lugar"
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
