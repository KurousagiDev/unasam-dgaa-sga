<validator name="datos-generales-validator">
    <div class="row"><h3>Información general</h3></div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group"
                 :class="{'has-error': !$datosGeneralesValidator.colegio_procedencia.valid}">
                <label for="colegio_procedencia" class="control-label">Colegio de procedencia</label>
                <input type="text" class="form-control" id="colegio_procedencia" name="colegio_procedencia"
                       v-model="datos_socioeconomicos.colegio_procedencia" placeholder="Colegio de procedencia"
                       v-validate:colegio_procedencia="{required: true}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !$datosGeneralesValidator.egreso_secundaria.valid}">
                <label for="egreso_secundaria" class="control-label">Año de egreso de secundaria</label>
                <input type="number" min="1900" max="9999" class="form-control" id="egreso_secundaria"
                       name="egreso_secundaria" v-model="datos_socioeconomicos.egreso_secundaria"
                       v-validate:egreso_secundaria="{required: true, minlength: 4, maxlength: 4}"
                       placeholder="Año de egreso de secundaria"
                >
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.ubicacion_colegio}">
                <label for="ubicacion_colegio" class="control-label">Ubicación del colegio</label>
                <input type="text" class="form-control" id="ubicacion_colegio" name="ubicacion_colegio"
                       v-model="datos_socioeconomicos.ubicacion_colegio" placeholder="Ubicación del colegio"
                       v-validate:datos_socioeconomicos[ubicacion_colegio]="{required: true}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.fecha_ingreso_universidad}">
                <label for="fecha_ingreso_universidad" class="control-label">Fecha de ingreso a la universidad</label>
                <input type="date" class="form-control" id="fecha_ingreso_universidad1" name="fecha_ingreso_universidad"
                       v-model="datos_socioeconomicos.fecha_ingreso_universidad"
                       placeholder="Fecha de ingreso a la universidad"
                       v-validate:datos_socioeconomicos[fecha_ingreso_universidad]="{required: true}">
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
            <div class="form-group">
                <label for="fecha_ingreso_comedor" class="control-label">Fecha de ingreso al comedor</label>
                <input type="date" class="form-control" id="fecha_ingreso_comedor1" name="fecha_ingreso_comedor"
                       v-model="datos_socioeconomicos.fecha_ingreso_comedor" placeholder="Fecha de ingreso al comedor">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2">
            <div class="form-group" :class="{'has-error': !alumno.FechaNacimiento}">
                <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento</label>
                <input type="date" class="form-control" id="fecha_nacimiento2" name="fecha_nacimiento"
                       v-model="alumno.FechaNacimiento" placeholder="Fecha de nacimiento"
                       value="{{$alumno->FechaNacimiento}}"
                       v-validate:alumno[fecha_nacimiento]="{required: true}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label class="control-label">Sexo</label><br>
                <label class="form-radio form-icon btn btn-mint btn-labeled active">
                    <input type="radio" value="0" name="sexo"
                           v-model="alumno.Varon" {{!$alumno->Varon?'checked':''}}>
                    Mujer
                </label>
                <label class="form-radio form-icon btn btn-info btn-labeled">
                    <input type="radio" value="1" name="sexo"
                           v-model="alumno.Varon" {{$alumno->Varon?'checked':''}}>
                    Varón
                </label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label for="Celular" class="control-label">Celular</label>
                <input type="number" class="form-control" id="Celular" name="Celular" placeholder="Celular"
                       v-model="alumno.Celular"
                       value="{{$alumno->Celular}}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group" :class="{'has-error': !alumno.Dni}">
                <label for="dni" class="control-label">DNI</label>
                <input type="number" class="form-control" id="dni" name="dni" placeholder="DNI" v-model="alumno.Dni"
                       v-validate:Dni="{required: true, minlength: 8, maxlength: 8}" value="{{$alumno->Dni}}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group" :class="{'has-error': !alumno.Email}">
                <label for="correo" class="control-label">Correo</label>
                <input type="email" class="form-control" id="correo" name="correo" placeholder="correo"
                       v-model="alumno.Email" value="{{$alumno->Email}}"
                       v-validate:alumno[email]="{required: true}">

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.domicilio_origen}">
                <label for="domicilio_origen" class="control-label">Domicilio en su lugar de origen</label>
                <input type="text" class="form-control" id="domicilio_origen"
                       v-model="datos_socioeconomicos.domicilio_origen" placeholder="Domicilio lugar de origen"
                       v-validate:datos_socioeconomicos[domicilio_origen]="{required: true}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.referencia_origen}">
                <label for="referencia_origen" class="control-label">Referencia en su lugar de origen</label>
                <input type="text" class="form-control" id="referencia_origen"
                       v-model="datos_socioeconomicos.referencia_origen" placeholder="Referencia lugar de origen"
                       v-validate:datos_socioeconomicos[referencia_origen]="{required: true}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !datos_socioeconomicos.telefono_origen}">
                <label for="telefono_origen" class="control-label">Telefono de su lugar de origen</label>
                <input type="text" class="form-control" id="telefono_origen"
                       v-model="datos_socioeconomicos.telefono_origen" placeholder="Telefono lugar de origen"
                       v-validate:datos_socioeconomicos[telefono_origen]="{required: true}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <label for="lugar_nacimiento" class="control-label"><p class="text-bold">Lugar de nacimiento</p></label>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <select class="form-control" id="depa_sv" v-model="datos_socioeconomicos.departamento_id"
                        placeholder="">
                    @foreach($departamentos as $departamento)
                        <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <select v-if="datos_socioeconomicos.departamento_id == 2" class="form-control" id="distrito_sv"
                        v-model="datos_socioeconomicos.distrito_id"
                        placeholder="">
                    @foreach($distritos as $distrito)
                        <option value="{{$distrito->id}}">{{$distrito->nombre}}</option>
                    @endforeach
                </select>
                <input v-else type="hidden" v-model="datos_socioeconomicos.distrito_id" value="21">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <input type="text" class="form-control" id="lugar_nacimiento_caserio"
                       name="lugar_nacimiento_caserio" v-model="datos_socioeconomicos.lugar_nacimiento_caserio"
                       placeholder="Caserio">
            </div>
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
        <div class="col-md-7">
            <div class="form-group">
                <label for="otros_estudios" class="control-label">Otros estudios</label>
                <input type="text" class="form-control" id="otros_estudios" name="otros_estudios"
                       v-model="datos_socioeconomicos.otros_estudios"
                       placeholder="Otros estudios">
            </div>
        </div>
        <div class="col-md-1">
            <div v-if="$datosGeneralesValidator.valid">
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