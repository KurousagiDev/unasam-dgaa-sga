    <validator name="datos-familia-validator">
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
                <input type="number" class="form-control" id="observacion_ds" name="observacion_ds"
                       v-model="datos_socioeconomicos.observacion" v-validate:observacion_ds="{required: true}"
                       placeholder="Observaciones: N° Hectareas de terreno">
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-group">
                <label for="problemas_hogar" class="control-label">Problemas en el hogar</label>
                <textarea cols="3" class="form-control" id="problemas_hogar" name="problemas_hogar"
                       v-model="datos_socioeconomicos.problemas_hogar" placeholder="Problemas en el hogar"></textarea>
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
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.hermanos_dependientes}">
                <label for="hermanos_dependientes" class="control-label">N° de hermanos dependientes</label>
                <input type="number" class="form-control" id="hermanos_dependientes" name="hermanos_dependientes"
                       v-model="datos_socioeconomicos.hermanos_dependientes" placeholder="N° de hermanos dependientes"
                       v-validate:hermanos_dependientes="{required: true, min:0}" value="0">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.hermanos_independientes}">
                <label for="hermanos_independientes" class="control-label">N° de hermanos independientes</label>
                <input type="number" class="form-control" id="hermanos_independientes" name="hermanos_independientes"
                       v-model="datos_socioeconomicos.hermanos_independientes"
                       v-validate:hermanos_independientes="{required: true, min:0}" value="0"
                       placeholder="N° de hermanos independientes">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.hermanos_unasam}">
                <label for="hermanos_unasam" class="control-label">N° de hermanos en la UNASAM</label>
                <input type="number" class="form-control" id="hermanos_unasam" name="hermanos_unasam"
                       v-model="datos_socioeconomicos.hermanos_unasam" value="0"
                       v-validate:hermanos_unasam="{required: true, min:0}"
                       placeholder="N° de hermanos en la UNASAM">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="observaciones_familia" class="control-label">Observaciones</label>
                <input type="text" class="form-control" id="observaciones_familia" name="observaciones_familia"
                       v-model="datos_socioeconomicos.observaciones_familia" placeholder="Observaciones">
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group">
                <label for="observaciones_familia" class="control-label">Situación de orfandad</label>
                <select v-model="situacion_orfandad" class="form-control">
                    <option value="1">Huerfano de padres o Independizado</option>
                    <option value="2">Huerfano de padre o madre</option>
                    <option value="3">Aunsencia de padre o madre por separación</option>
                    <option value="4">Con padres</option>
                </select>
            </div>
        </div>
        <div class="col-md-1">
            <div v-if="$datosFamiliaValidator.valid">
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