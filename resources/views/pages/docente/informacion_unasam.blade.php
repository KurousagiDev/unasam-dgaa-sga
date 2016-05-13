<h4>Información de la UNASAM</h4>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.fecha_ingreso_unasam}">
            <label for="informacion_fecha_ingreso" class="control-label">Fecha de ingreso a la labor docente en la
                UNASAM</label>
            <input type="text" class="form-control" id="informacion_fecha_ingreso" name="informacion_fecha_ingreso"
                   v-model="docente.fecha_ingreso_unasam" placeholder="Fecha de ingreso" required
                   value="{{$docente->FechaIngreso}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.num_resolucion_ingreso}">
            <label for="informacion_resolucion_ingreso" class="control-label">Resolución de ingreso</label>
            <input type="text" class="form-control" id="informacion_resolucion_ingreso" required
                   name="informacion_resolucion_ingreso" v-model="docente.num_resolucion_ingreso"
                   placeholder="Resolución de ingreso">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.fecha_resolucion_ingreso}">
            <label for="informacion_fecha_resolucion" class="control-label">Fecha de la resolución</label>
            <input type="text" class="form-control" id="informacion_fecha_resolucion" required
                   name="informacion_fecha_resolucion" v-model="docente.fecha_resolucion_ingreso" placeholder="Fecha">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="regimen_dedicacion_sv" class="control-label">Regimen de dedicación</label>
            <select class="form-control" id="regimen_dedicacion_sv" v-model="docente.dedicacion" required>
                <option>Tiempo completo</option>
                <option>Dedicación exclusiva</option>
                <option>Tiempo parcial</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="categoria_sv" class="control-label">Categoria</label>
            <select class="form-control" id="categoria_sv" v-model="docente.categoria" required>
                <option>Auxiliar</option>
                <option>Asociado</option>
                <option>Principal</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <label class="control-label">Niveles en el que ejerce la docencia</label>

        <div class="form-block">
            <label class="form-checkbox form-icon form-text">
                <input type="checkbox" v-model="docente.docencia_pregrado">Pregrado
            </label>
            <label class="form-checkbox form-icon form-text">
                <input type="checkbox" v-model="docente.docencia_postgrado_maestria">Postgrado - Maestría
            </label>
            <label class="form-checkbox form-icon form-text">
                <input type="checkbox" v-model="docente.docencia_postgrado_doctorado">Postgrado - Doctorado
            </label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.dina}">
            <label for="dina" class="control-label">¿Se encuentra inscrito en el DINA?</label>

            <div class="form-group">
                <label for="a_sv" class="control-label"></label>
                <select class="form-control" id="a_sv" v-model="docente.dina" placeholder="DINA" required>
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>
        </div>
    </div>
</div>