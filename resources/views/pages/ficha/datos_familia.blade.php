<div class="row">
    <h3>Datos Generales de la familia</h3>
</div>
<div class="row">
    <h4>Composición familiar <span class="text-bold">Padres y hermanos</span></h4>
</div>
<div class="row">
    <div class="col-md-12">
        <familiares :datos="familiares_directos" tipo="1"></familiares>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.observacion}">
            <label for="observacion_ds" class="control-label">N° Hectareas de terreno</label>
            <input type="text" class="form-control" id="observacion_ds" name="observacion_ds"
                   v-model="datos_socioeconomicos.observacion"
                   placeholder="Observaciones: N° Hectareas de terreno">
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group">
            <label for="problemas_hogar" class="control-label">Problemas en el hogar</label>
            <input type="text" class="form-control" id="problemas_hogar" name="problemas_hogar"
                   v-model="datos_socioeconomicos.problemas_hogar" placeholder="Problemas en el hogar">
        </div>
    </div>
</div>
<hr>
<div class="row">
    <h4>Composición familiar <span class="text-bold">Esposa(o) e hijos</span></h4>
</div>
<div class="row">
    <familiares :datos="familiares_estudiante" tipo="2"></familiares>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !hermanos_dependientes}">
            <label for="hermanos_dependientes" class="control-label">N° de hermanos dependientes</label>
            <input type="number" class="form-control" id="hermanos_dependientes" name="hermanos_dependientes"
                   v-model="datos_socioeconomicos.hermanos_dependientes" placeholder="N° de hermanos dependientes">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !hermanos_independientes}">
            <label for="hermanos_independientes" class="control-label">N° de hermanos independientes</label>
            <input type="number" class="form-control" id="hermanos_independientes" name="hermanos_independientes"
                   v-model="datos_socioeconomicos.hermanos_independientes" placeholder="N° de hermanos independientes">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !hermanos_unasam}">
            <label for="hermanos_unasam" class="control-label">N° de hermanos en la UNASAM</label>
            <input type="number" class="form-control" id="hermanos_unasam" name="hermanos_unasam"
                   v-model="datos_socioeconomicos.hermanos_unasam" placeholder="N° de hermanos en la UNASAM">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="observaciones_familia" class="control-label">Observaciones</label>
            <input type="text" class="form-control" id="observaciones_familia" name="observaciones_familia"
                   v-model="observaciones_familia" placeholder="Observaciones">
        </div>
    </div>
</div>