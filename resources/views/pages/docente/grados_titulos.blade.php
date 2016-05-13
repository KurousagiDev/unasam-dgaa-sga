<h4>Grados y Títulos</h4>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.bachiller}">
            <label for="grados_bachiller" class="control-label">Bachiller en</label>
            <input type="text" class="form-control" id="grados_bachiller" name="grados_bachiller" required
                   v-model="docente.bachiller"
                   placeholder="Bachiller">
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group" :class="{'has-error': !docente.titulo_profesional}">
            <label for="grados_titulo_profesional" class="control-label">Titulo profesional</label>
            <input type="text" class="form-control" id="grados_titulo_profesional" name="grados_titulo_profesional" required
                   v-model="docente.titulo_profesional" placeholder="Titulo profesional">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !docente.universidad_titulo}">
            <label for="grados_universidad" class="control-label">Universidad que le otorgó</label>
            <input type="text" class="form-control" id="grados_universidad" name="grados_universidad" required
                   v-model="docente.universidad_titulo" placeholder="Universidad que le otorgó">
        </div>
    </div>
</div>
<grados :grados="grados" nivel="Maestría">Estudios de maestria</grados>
<grados :grados="grados" nivel="Doctorado">Estudios de doctorado</grados>
<grados :grados="grados" nivel="PostDoc">Estudios de post-doctorado</grados>