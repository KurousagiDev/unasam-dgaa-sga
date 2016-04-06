<h4>Grados y Títulos</h4>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !grados.bachiller}">
            <label for="grados_bachiller" class="control-label">Bachiller en</label>
            <input type="text" class="form-control" id="grados_bachiller" name="grados_bachiller"
                   v-model="grados.bachiller"
                   placeholder="Bachiller">
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group" :class="{'has-error': !grados.titulo_profesional}">
            <label for="grados_titulo_profesional" class="control-label">Titulo profesional</label>
            <input type="text" class="form-control" id="grados_titulo_profesional" name="grados_titulo_profesional"
                   v-model="grados.titulo_profesional" placeholder="Titulo profesional">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.universidad}">
            <label for="grados_universidad" class="control-label">Universidad que le otorgó</label>
            <input type="text" class="form-control" id="grados_universidad" name="grados_universidad"
                   v-model="grados.universidad" placeholder="Universidad que le otorgó">
        </div>
    </div>
</div>
<div class="row">
    <h5>Estudios de maestría</h5>

    <div class="col-md-12">
        <div class="form-group">
            <label class="control-label">¿Está actualmente estudiando?</label>
            <label class="form-radio form-icon form-text">
                <input type="radio" name="grados_maestria" value="1" v-model="grados.cursando_maestria">Sí
            </label>
            <label class="form-radio form-icon active form-text">
                <input type="radio" name="grados_maestria" value="0" v-model="grados.cursando_maestria" checked>No
            </label>
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_maestria == '1'">
    <div class="col-md-4">
        <div class="form-group">
            <label class="control-label">¿Estudios concluidos?</label>
            <label class="form-radio form-icon form-text">
                <input type="radio" name="maestria_concluida" value="1" v-model="grados.maestria_concluida">Sí
            </label>
            <label class="form-radio form-icon active form-text">
                <input type="radio" name="maestria_concluida" value="0" v-model="grados.maestria_concluida" checked>No
            </label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="form-checkbox form-icon form-text">
                <input type="checkbox" name="maestria_concluida" v-model="grados.graduado">Graduado
            </label>
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_maestria == '1'">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.maestria_en}">
            <label for="grados_maestria_en" class="control-label">Maestria en</label>
            <input type="text" class="form-control" id="grados_maestria_en" name="grados_maestria_en"
                   v-model="grados.maestria_en" placeholder="Maestria en">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.mencion}">
            <label for="grados_mencion" class="control-label">Mencion</label>
            <input type="text" class="form-control" id="grados_mencion" name="grados_mencion" v-model="grados.mencion"
                   placeholder="Mencion">
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_maestria == '1'">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.universidad}">
            <label for="grados_universidad" class="control-label">Universidad que otorgó</label>
            <input type="text" class="form-control" id="grados_universidad" name="grados_universidad"
                   v-model="grados.universidad" placeholder="Universidad que otorgó">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="grados_pais" class="control-label">Pais en el que se le otorgó el grado</label>
            <input type="text" class="form-control" id="grados_pais" name="grados_pais" v-model="grados.pais"
                   placeholder="Pais">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group" v-if="grados.graduado">
            <label for="grados_anio" class="control-label">Año de graduación</label>
            <input type="text" class="form-control" id="grados_anio" name="grados_anio"
                   v-model="grados.anio" placeholder="Año de graduación">
        </div>
    </div>
</div>

<div class="row">
    <h5>Estudios de doctorado</h5>

    <div class="col-md-12">
        <div class="form-group">
            <label class="control-label">¿Está actualmente estudiando?</label>
            <label class="form-radio form-icon form-text">
                <input type="radio" name="grados_doctorado" value="1" v-model="grados.cursando_doctorado">Sí
            </label>
            <label class="form-radio form-icon active form-text">
                <input type="radio" name="grados_doctorado" value="0" v-model="grados.cursando_doctorado" checked>No
            </label>
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_doctorado == '1'">
    <div class="col-md-4">
        <div class="form-group">
            <label class="control-label">¿Estudios concluidos?</label>
            <label class="form-radio form-icon form-text">
                <input type="radio" name="doctorado_concluida" value="1" v-model="grados.doctorado_concluida">Sí
            </label>
            <label class="form-radio form-icon active form-text">
                <input type="radio" name="doctorado_concluida" value="0" v-model="grados.doctorado_concluida" checked>No
            </label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="form-checkbox form-icon form-text">
                <input type="checkbox" name="doctorado_concluida" v-model="grados.graduado">Graduado
            </label>
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_doctorado == '1'">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.doctorado_en}">
            <label for="grados_doctorado_en" class="control-label">Doctorado en</label>
            <input type="text" class="form-control" id="grados_doctorado_en" name="grados_doctorado_en"
                   v-model="grados.doctorado_en" placeholder="doctorado en">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.mencion}">
            <label for="grados_mencion" class="control-label">Mencion</label>
            <input type="text" class="form-control" id="grados_mencion" name="grados_mencion" v-model="grados.mencion"
                   placeholder="Mencion">
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_doctorado == '1'">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.universidad}">
            <label for="grados_universidad" class="control-label">Universidad que otorgó</label>
            <input type="text" class="form-control" id="grados_universidad" name="grados_universidad"
                   v-model="grados.universidad" placeholder="Universidad que otorgó">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="grados_pais" class="control-label">Pais en el que se le otorgó el grado</label>
            <input type="text" class="form-control" id="grados_pais" name="grados_pais" v-model="grados.pais"
                   placeholder="Pais">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group" v-if="grados.graduado">
            <label for="grados_anio" class="control-label">Año de graduación</label>
            <input type="text" class="form-control" id="grados_anio" name="grados_anio"
                   v-model="grados.anio" placeholder="Año de graduación">
        </div>
    </div>
</div>

<div class="row">
    <h5>Estudios de post-doctorado</h5>

    <div class="col-md-12">
        <div class="form-group">
            <label class="control-label">¿Está actualmente estudiando?</label>
            <label class="form-radio form-icon form-text">
                <input type="radio" name="grados_postdoctorado" value="1" v-model="grados.cursando_postdoctorado">Sí
            </label>
            <label class="form-radio form-icon active form-text">
                <input type="radio" name="grados_postdoctorado" value="0" v-model="grados.cursando_postdoctorado" checked>No
            </label>
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_postdoctorado == '1'">
    <div class="col-md-4">
        <div class="form-group">
            <label class="control-label">¿Estudios concluidos?</label>
            <label class="form-radio form-icon form-text">
                <input type="radio" name="postdoctorado_concluida" value="1" v-model="grados.postdoctorado_concluida">Sí
            </label>
            <label class="form-radio form-icon active form-text">
                <input type="radio" name="postdoctorado_concluida" value="0" v-model="grados.postdoctorado_concluida" checked>No
            </label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="form-checkbox form-icon form-text">
                <input type="checkbox" name="postdoctorado_concluida" v-model="grados.graduado">Graduado
            </label>
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_postdoctorado == '1'">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.postdoctorado_en}">
            <label for="grados_postdoctorado_en" class="control-label">Post doctorado en</label>
            <input type="text" class="form-control" id="grados_postdoctorado_en" name="grados_postdoctorado_en"
                   v-model="grados.postdoctorado_en" placeholder="postdoctorado en">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.mencion}">
            <label for="grados_mencion" class="control-label">Mencion</label>
            <input type="text" class="form-control" id="grados_mencion" name="grados_mencion" v-model="grados.mencion"
                   placeholder="Mencion">
        </div>
    </div>
</div>
<div class="row" v-if="grados.cursando_postdoctorado == '1'">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !grados.universidad}">
            <label for="grados_universidad" class="control-label">Universidad que otorgó</label>
            <input type="text" class="form-control" id="grados_universidad" name="grados_universidad"
                   v-model="grados.universidad" placeholder="Universidad que otorgó">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="grados_pais" class="control-label">Pais en el que se le otorgó el grado</label>
            <input type="text" class="form-control" id="grados_pais" name="grados_pais" v-model="grados.pais"
                   placeholder="Pais">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group" v-if="grados.graduado">
            <label for="grados_anio" class="control-label">Año de graduación</label>
            <input type="text" class="form-control" id="grados_anio" name="grados_anio"
                   v-model="grados.anio" placeholder="Año de graduación">
        </div>
    </div>
</div>

