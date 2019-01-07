<div class="row">
    <div class="col-md-9">
        <p><b>Nombres y apellidos: </b><br>@{{ alumno.NombreCompleto }}</p>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento</label>
            <input type="date" class="form-control" id="fecha_nacimiento" required name="fecha_nacimiento"
                   v-model="alumno.FechaNacimiento">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="sexo" class="control-label">Sexo</label>
            <select class="form-control" id="sexo" name="sexo" v-model="alumno.Varon" required>
                <option value="0">Femenino</option>
                <option value="1">Masculino</option>
            </select>
        </div>
        </d>
    </div>
    <div class="col-md-5">
        <div class="form-group">
            <label for="lugar_nacimiento" class="control-label">Lugar de nacimiento</label>
            <input type="text" class="form-control" id="lugar_nacimiento" required name="lugar_nacimiento"
                   v-model="ficha.lugar_nacimiento">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="direccion" class="control-label">Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" required v-model="alumno.Direccion">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="telefono" class="control-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" v-model="alumno.Telefono">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="celular" class="control-label">Celular</label>
            <input type="text" class="form-control" id="celular" name="celular" v-model="alumno.Celular">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="email" class="control-label">Email</label>
            <input type="text" class="form-control" id="email" name="email" v-model="alumno.Email" required>
        </div>
    </div>
    <div class="col-md-5">
        <div class="form-group">
            <label for="persona_contacto" class="control-label">Persona a contactar en caso de emergencia</label>
            <input type="text" class="form-control" id="persona_contacto" name="persona_contacto" required
                   v-model="ficha.persona_contacto">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="telefono_contacto" class="control-label">Telefono de contacto</label>
            <input type="text" class="form-control" id="telefono_contacto" name="telefono_contacto" required
                   v-model="ficha.telefono_contacto">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <h5>Situación familiar</h5>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="btn-group">
            <button class="btn btn-primary btn-labeled fa fa-plus" @click="agregarFamiliar">Agregar familiar</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <table class="table table-condensed">
            <thead>
            <tr>
                <th>Familiar</th>
                <th>Nivel de instrucción</th>
                <th>Idiomas</th>
                <th>Telefono</th>
                <th>Estado</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(index, familiar) in ficha.familiares">
                <td>
                    <select class="form-control" :name="'nombre_familiar'+index" required
                            v-model="familiar.nombre_familiar">
                        <option value="Padre">Padre</option>
                        <option value="Madre">Madre</option>
                        <option value="Hermano(a)">Hermano(a)</option>
                        <option value="Otro">Otro</option>
                    </select>
                </td>
                <td>
                    <select class="form-control" :name="'nivel_instruccion_id'+index" required
                            v-model="familiar.nivel_instruccion_id">
                        @foreach($niveles as $nivel)
                            <option value="{{$nivel->id}}">{{$nivel->nombre}}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select v-selectmultiple="familiar.idiomas" class="form-control"
                            :name="'idioma'+index" multiple required
                            v-model="veces" style="font-size: 12px; width: 100%">
                        @foreach($idiomas as $idioma)
                            <option value="{{$idioma->id}}">{{$idioma->nombre}}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control" v-model="familiar.telefono" required
                           :name="'telefono'+index" placeholder="Teléfono">
                </td>
                <td>
                    <select class="form-control" :name="'vivo'+index" required
                            v-model="familiar.vivo">
                        <option value="0">Fallecido</option>
                        <option value="1">Vivo</option>
                    </select>
                </td>
                <td class="text-center" style="vertical-align: middle">
                    <button class="btn btn-xs btn-danger btn-icon fa fa-remove"
                            @click="ficha.familiares.$remove(familiar)"></button>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="hermanos" class="control-label">Hermanos</label>
            <input type="number" class="form-control" id="hermanos" name="hermanos" v-model="ficha.hermanos" required>
        </div>
    </div>
</div>