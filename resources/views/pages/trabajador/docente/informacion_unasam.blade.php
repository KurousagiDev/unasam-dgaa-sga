<h4>Información de la UNASAM</h4>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.fecha_ingreso_unasam}">
            <label for="informacion_fecha_ingreso" class="control-label">Fecha de ingreso a la labor docente en la
                UNASAM</label>
            <input type="date" class="form-control" id="informacion_fecha_ingreso" name="informacion_fecha_ingreso"
                   v-model="docente.fecha_ingreso_unasam" placeholder="Fecha de ingreso" required
                   value="{{Carbon::parse($docente->FechaIngreso)->format('d/m/Y')}}">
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
                <option>Jefe de práctica</option>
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
    <label for="Condicion" class="control-label">Condición:</label>
    <select class="form-control" id="Condicion" v-model="docente.tipo_contrato">
        <option value="Nombrado">Nombrado</option>
        <option value="Contratado">Contratado</option>
    </select>
</div>
<div class="row">
    <div class="col-md-4">
        ¿Actualmente es integrante en algún proyecto de investigación?
        <div class="form-group">
            <label class="form-checkbox form-icon btn btn-labeled active form-text"
                   :class="docente.tiene_proyecto?'btn-info':'btn-primary'">
                <input type="checkbox"
                       v-model="docente.tiene_proyecto">@{{ docente.tiene_proyecto?'Sí soy miembro':'No soy miembro' }}
            </label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.fuente_financiamiento && docente.tiene_proyecto}">
            <label for="fuente" class="control-label">Fuente de financiamiento</label>
            <select class="form-control" v-model="docente.fuente_financiamiento" :required="!docente.tiene_proyecto" :readonly="!docente.tiene_proyecto">
                <option value="Canon">Canon</option>
                <option value="RO">RO</option>
                <option value="RDR">RDR</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.dina}">
            <label for="dina" class="control-label">¿Se encuentra inscrito en el DINA?</label>
            <select class="form-control" id="a_sv" v-model="docente.dina" placeholder="DINA" required>
                <option value="1">Sí</option>
                <option value="0">No</option>
            </select>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group" :class="{'has-error': !docente.titulo_proyecto && docente.tiene_proyecto}">
            <label for="titulo_proyecto" class="control-label">Titulo</label>
            <input type="text" class="form-control" id="titulo_proyecto" v-model="docente.titulo_proyecto"
                   placeholder="Titulo del proyecto" :readonly="!docente.tiene_proyecto" :required="!docente.tiene_proyecto">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        ¿Actualmente ocupa algún cargo administrativo en la UNASAM?
        <div class="form-group">
            <label class="form-checkbox form-icon btn btn-labeled active form-text"
                   :class="docente.tiene_cargo_administrativo?'btn-info':'btn-primary'">
                <input type="checkbox"
                       v-model="docente.tiene_cargo_administrativo">@{{ docente.tiene_cargo_administrativo?'Sí ocupo un cargo':'No ocupo un cargo' }}
            </label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group" :class="{'has-error': !docente.cargo && docente.tiene_cargo_administrativo}">
            <label for="cargo" class="control-label">Cargo</label>
            <input type="text" class="form-control" id="cargo" v-model="docente.cargo"
                   placeholder="Cargo" :readonly="!docente.tiene_cargo_administrativo" :required="!docente.tiene_cargo_administrativo">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group" :class="{'has-error': !docente.dependencia && docente.tiene_cargo_administrativo}">
            <label for="cargo" class="control-label">Dependencia</label>
            <input type="text" class="form-control" id="dependencia" v-model="docente.dependencia"
                   placeholder="Dependencia" :readonly="!docente.tiene_cargo_administrativo" :required="!docente.tiene_cargo_administrativo">
        </div>
    </div>
</div>