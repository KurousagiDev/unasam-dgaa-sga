<div class="row"><h3>Información general</h3></div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.colegio_procedencia}">
            <label for="colegio_procedencia" class="control-label">Colegio de procedencia</label>
            <input type="text" class="form-control" id="colegio_procedencia" name="colegio_procedencia"
                   v-model="datos_socioeconomicos.colegio_procedencia" placeholder="Colegio de procedencia">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.egreso_secundaria}">
            <label for="egreso_secundaria" class="control-label">Año de egreso de secundaria</label>
            <input type="number" min="1900" max="9999" class="form-control" id="egreso_secundaria"
                   name="egreso_secundaria" v-model="datos_socioeconomicos.egreso_secundaria"
                   placeholder="Año de egreso de secundaria"
            >
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.ubicacion_colegio}">
            <label for="ubicacion_colegio" class="control-label">Ubicación del colegio</label>
            <input type="text" class="form-control" id="ubicacion_colegio" name="ubicacion_colegio"
                   v-model="datos_socioeconomicos.ubicacion_colegio" placeholder="Ubicación del colegio">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.fecha_ingreso_universidad}">
            <label for="fecha_ingreso_universidad" class="control-label">Fecha de ingreso a la universidad</label>
            <input type="text" class="form-control" id="fecha_ingreso_universidad" name="fecha_ingreso_universidad"
                   v-model="datos_socioeconomicos.fecha_ingreso_universidad"
                   placeholder="Fecha de ingreso a la universidad">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="modalidad_id" class="control-label">Modalidad</label>
            <select class="form-control" id="modalidad_id" v-model="datos_socioeconomicos.modalidad_id"
                    placeholder="Modalidad">
                @foreach($modalidades as $key => $modalidad)
                    <option value="{{$modalidad->id}}" {{$key == 0 ? 'selected':''}}>
                        {{$modalidad->modalidad}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.fecha_ingreso_comedor}">
            <label for="fecha_ingreso_comedor" class="control-label">Fecha de ingreso al comedor</label>
            <input type="text" class="form-control" id="fecha_ingreso_comedor" name="fecha_ingreso_comedor"
                   v-model="datos_socioeconomicos.fecha_ingreso_comedor" placeholder="Fecha de ingreso al comedor"
            >
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !datos_socioeconomicos.fecha_nacimiento}">
            <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento</label>
            <input type="text" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                   v-model="fecha_nacimiento" placeholder="Fecha de nacimiento" value="{{$alumno->fecha_nacimiento}}"
            >
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="control-label">Sexo</label><br>
            <label class="form-radio form-icon btn btn-mint btn-labeled active">
                <input type="radio" value="0" name="sexo" v-model="es_varon" {{ !$alumno->es_varon?'checked':''}}> Mujer
            </label>
            <label class="form-radio form-icon btn btn-info btn-labeled">
                <input type="radio" value="1" name="sexo" v-model="es_varon" {{$alumno->es_varon?'checked':''}}> Varón
            </label>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label for="edad" class="control-label" :class="{'has-error': !dni}">DNI</label>
            <input type="number" class="form-control" id="dni" name="dni" placeholder="DNI" v-model="dni">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label for="correo" class="control-label"
                   :class="{'has-error': !datos_socioeconomicos.correo}">Correo</label>
            <input type="number" class="form-control" id="correo" name="correo" placeholder="correo"
                   v-model="datos_socioeconomicos.correo">
        </div>
    </div>
</div>
<div class="row">
    <div class="row col-md-12">
        <label for="lugar_nacimiento" class="control-label"><p class="text-bold">Lugar de nacimiento</p></label>
    </div>
    <div class="form-group col-md-3">
        <input type="text" class="form-control" id="lugar_nacimiento_caserio"
               name="lugar_nacimiento_caserio" v-model="datos_socioeconomicos.lugar_nacimiento_caserio"
               placeholder="Caserio">
    </div>
    <div class="form-group col-md-3">
        <input type="text" class="form-control col-md-3" id="lugar_nacimiento_distrito" name="lugar_nacimiento_distrito"
               v-model="datos_socioeconomicos.lugar_nacimiento_distrito" placeholder='Distrito'>
    </div>
    <div class="form-group col-md-3">
        <input type="text" class="form-control col-md-3" id="lugar_nacimiento_provincia"
               name="lugar_nacimiento_provincia" v-model="datos_socioeconomicos.lugar_nacimiento_provincia"
               placeholder="Provincia">
    </div>
    <div class="form-group col-md-3">
        <input type="text" class="form-control col-md-3" id="lugar_nacimiento_departamento"
               name="lugar_nacimiento_departamento" v-model="datos_socioeconomicos.lugar_nacimiento_departamento"
               placeholder="Departamento">
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="estado_civil" class="control-label">Estado civil</label>
            <select class="form-control" id="estado_civil" v-model="datos_socioeconomicos.estado_civil">
                <option selected>Soltero</option>
                <option>Casado</option>
                <option>Divorciado</option>
                <option>Viudo</option>
            </select>
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group">
            <label for="otros_estudios" class="control-label">Otros estudios</label>
            <input type="text" class="form-control" id="otros_estudios" name="otros_estudios"
                   v-model="datos_socioeconomicos.otros_estudios"
                   placeholder="Otros estudios">
        </div>
    </div>
</div>
