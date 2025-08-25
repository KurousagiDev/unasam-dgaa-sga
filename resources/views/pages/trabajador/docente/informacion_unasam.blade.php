<h5 class="mb-3 mt-4">Información de la UNASAM</h5>
<hr>
<div class="row g-3">
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.fecha_ingreso_unasam}">
            <label for="informacion_fecha_ingreso" class="form-label">Fecha de ingreso a la labor docente en la UNASAM</label>
            <input type="date" class="form-control date-input" id="informacion_fecha_ingreso" name="informacion_fecha_ingreso"
                   v-model="docente.fecha_ingreso_unasam" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.num_resolucion_ingreso}">
            <label for="informacion_resolucion_ingreso" class="form-label">Resolución de ingreso</label>
            <input type="text" class="form-control" id="informacion_resolucion_ingreso" required
                   name="informacion_resolucion_ingreso" v-model="docente.num_resolucion_ingreso"
                   placeholder="Resolución de ingreso">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.fecha_resolucion_ingreso}">
            <label for="informacion_fecha_resolucion" class="form-label">Fecha de la resolución</label>
            <input type="date" class="form-control date-input" id="informacion_fecha_resolucion" required
                   name="informacion_fecha_resolucion" v-model="docente.fecha_resolucion_ingreso">
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="regimen_dedicacion_sv" class="form-label">Régimen de dedicación</label>
            <select class="form-select" id="regimen_dedicacion_sv" v-model="docente.dedicacion" required>
                <option>Tiempo completo</option>
                <option>Dedicación exclusiva</option>
                <option>Tiempo parcial</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="categoria_sv" class="form-label">Categoría</label>
            <select class="form-select" id="categoria_sv" v-model="docente.categoria" required>
                <option>Auxiliar</option>
                <option>Asociado</option>
                <option>Principal</option>
                <option>Jefe de práctica</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Niveles en el que ejerce la docencia</label>
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" v-model="docente.docencia_pregrado" id="pregrado">
                <label class="form-check-label" for="pregrado">Pregrado</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" v-model="docente.docencia_postgrado_maestria" id="maestria">
                <label class="form-check-label" for="maestria">Postgrado - Maestría</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" v-model="docente.docencia_postgrado_doctorado" id="doctorado">
                <label class="form-check-label" for="doctorado">Postgrado - Doctorado</label>
            </div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="Condicion" class="form-label">Condición:</label>
            <select class="form-select" id="Condicion" v-model="docente.tipo_contrato">
                <option value="Nombrado">Nombrado</option>
                <option value="Contratado">Contratado</option>
            </select>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">¿Actualmente es integrante en algún proyecto de investigación?</label>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" v-model="docente.tiene_proyecto" id="tiene_proyecto">
                <label class="form-check-label" for="tiene_proyecto">
                    @{{ docente.tiene_proyecto ? 'Sí soy miembro' : 'No soy miembro' }}
                </label>
            </div>
        </div>
    </div>
</div>
<div class="row g-3" v-if="docente.tiene_proyecto">
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.fuente_financiamiento && docente.tiene_proyecto}">
            <label for="fuente" class="form-label">Fuente de financiamiento</label>
            <select class="form-select" v-model="docente.fuente_financiamiento" :required="docente.tiene_proyecto">
                <option value="Canon">Canon</option>
                <option value="RO">RO</option>
                <option value="RDR">RDR</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.dina}">
            <label for="dina" class="form-label">¿Se encuentra inscrito en el DINA?</label>
            <select class="form-select" id="dina" v-model="docente.dina" required>
                <option value="1">Sí</option>
                <option value="0">No</option>
            </select>
        </div>
    </div>
</div>
<div class="row g-3" v-if="docente.tiene_proyecto">
    <div class="col-md-12">
        <div class="mb-3" :class="{'is-invalid': !docente.titulo_proyecto && docente.tiene_proyecto}">
            <label for="titulo_proyecto" class="form-label">Título del proyecto</label>
            <input type="text" class="form-control" id="titulo_proyecto" v-model="docente.titulo_proyecto"
                   placeholder="Título del proyecto" :required="docente.tiene_proyecto">
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">¿Actualmente ocupa algún cargo administrativo en la UNASAM?</label>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" v-model="docente.tiene_cargo_administrativo" id="tiene_cargo">
                <label class="form-check-label" for="tiene_cargo">
                    @{{ docente.tiene_cargo_administrativo ? 'Sí ocupo un cargo' : 'No ocupo un cargo' }}
                </label>
            </div>
        </div>
    </div>
</div>
<div class="row g-3" v-if="docente.tiene_cargo_administrativo">
    <div class="col-md-6">
        <div class="mb-3" :class="{'is-invalid': !docente.cargo && docente.tiene_cargo_administrativo}">
            <label for="cargo" class="form-label">Cargo</label>
            <input type="text" class="form-control" id="cargo" v-model="docente.cargo"
                   placeholder="Cargo" :required="docente.tiene_cargo_administrativo">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3" :class="{'is-invalid': !docente.dependencia && docente.tiene_cargo_administrativo}">
            <label for="dependencia" class="form-label">Dependencia</label>
            <input type="text" class="form-control" id="dependencia" v-model="docente.dependencia"
                   placeholder="Dependencia" :required="docente.tiene_cargo_administrativo">
        </div>
    </div>
</div>