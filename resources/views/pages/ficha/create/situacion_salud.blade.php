<div class="row g-2">
    <div class="col-12">
        <h3>Situación de salud</h3>
    </div>
    <div class="col-12">
        <h4>Salud del estudiante</h4>
    </div>
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !situacion_salud.enfermedades}">
            <label for="situacion_salud_enfermedades" class="control-label">Enfermedades</label>
            <textarea rows="5" class="form-control" id="situacion_salud_enfermedades"
                      name="situacion_salud_enfermedades" v-model="situacion_salud.enfermedades"
                      placeholder="Enfermedades"></textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group" :class="{'has-error': !situacion_salud.accidentes}">
            <label for="situacion_salud_accidentes" class="control-label">Accidentes</label>
            <textarea rows="5" class="form-control" id="situacion_salud_accidentes"
                      name="situacion_salud_accidentes" v-model="situacion_salud.accidentes"
                      placeholder="Accidentes"></textarea>
        </div>
    </div>
    <div class="col-12">
        <h4>Salud Familiar</h4>
    </div>
    <div class="col-12">
        <saludfamiliar :datos="situacion_salud.salud_familiar"></saludfamiliar>
    </div>
</div>