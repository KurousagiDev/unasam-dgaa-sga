<validator name="situacion-vivienda-validator">
    <div class="row">
        <h3>Situación de la vivienda</h3>
    </div>
    <div class="row">
        <h4>Vivienda familiar</h4>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="tipo_vivienda_familiar" class="control-label">Tipo</label>
                <input id="tipo_vivienda_familiar" list="tipo_vivienda_familiarl" class="form-control"
                       v-model="situacion_vivienda.tipo_vivienda_familiar">
                <datalist id="tipo_vivienda_familiarl">
                    <option value="Independiente">
                    <option value="Quinta">
                    <option value="Callejón">
                    <option value="Corralón">
                </datalist>
            </div>

        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="tenencia" class="control-label">Tenencia</label>
                <input id="tenencia" list="tenencial" class="form-control"
                       v-model="situacion_vivienda.tenencia">
                <datalist id="tenencial">
                    <option value="Propia">
                    <option value="Alquilado">
                    <option value="Alquiler venta">
                </datalist>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="material_sv" class="control-label">Material de construccion</label>
                <input id="material_sv" list="material_svl" class="form-control"
                       v-model="situacion_vivienda.material">
                <datalist id="material_svl">
                    <option value="Noble">
                    <option value="Adobe">
                    <option value="Estera">
                    <option value="Quincha">
                    <option value="Piedra">
                </datalist>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <div class="form-group">
                    <label for="ubicacion_sv" class="control-label">Ubicacion</label>
                    <select class="form-control" id="ubicacion_sv" v-model="situacion_vivienda.ubicacion"
                            placeholder="Ubicacion">
                        <option selected>Urbanizacion</option>
                        <option>Zona Rural</option>
                        <option>PPJJ</option>
                        <option>Centrica</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-group">
                <label for="referencia_sv" class="control-label">Referencia</label>
                <input type="text"
                       class="form-control" id="referencia_sv" name="referencia_sv"
                       v-model="situacion_vivienda.ubicacion_ref"
                       placeholder="Referencia">
            </div>
        </div>
    </div>
    <div class="row">
        <h5>Numero de Piezas</h5>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Dormitorio</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.piezas_dormitorio"
                       placeholder="Piezas Dormitorio">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Comedor</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.piezas_comedor"
                       placeholder="Piezas Comedor">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Sala</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.piezas_sala"
                       placeholder="Piezas Sala">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Baño</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.piezas_bano"
                       placeholder="Piezas Baño">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Cocina</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.piezas_cocina"
                       placeholder="Piezas Cocina">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Otros</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.piezas_otros" placeholder="Otros">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">N° de pisos</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.pisos" placeholder="Pisos">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Habitantes</label>
                <input type="text" class="form-control" v-model="situacion_vivienda.habitantes"
                       placeholder="Habitantes">
            </div>
        </div>
    </div>
    <div class="row">
        <h5>Servicios</h5>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="agua_sv" class="control-label">Agua</label>
                <input id="agua_sv" list="agua_svl" class="form-control"
                       v-model="situacion_vivienda.agua" value="Propia">
                <datalist id="agua_svl">
                    <option value="Propia">
                    <option value="Pileta pública">
                    <option value="Común">
                </datalist>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="desagua_sv" class="control-label">Desague</label>
                <input id="desagua_sv" list="desagua_svl" class="form-control"
                       v-model="situacion_vivienda.desague">
                <datalist id="desagua_svl">
                    <option value="Baño">
                    <option value="Letrina">
                    <option value="Corral">
                </datalist>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="alumbrado_sv" class="control-label">Alumbrado</label>
                <input id="alumbrado_sv" list="alumbrado_svl" class="form-control"
                       v-model="situacion_vivienda.alumbrado">
                <datalist id="alumbrado_svl">
                    <option value="Eléctrico">
                    <option value="Vela">
                </datalist>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !situacion_vivienda.lugar_vivienda}">
                <label for="lugar_vivienda" class="control-label">Vive en casa</label>
                <select class="form-control" id="lugar_vivienda_sv" v-model="situacion_vivienda.lugar_vivienda"
                        placeholder="Lugar_vivienda">
                    <option>Parientes</option>
                    <option>Padres</option>
                    <option>Alquilada</option>
                    <option>Amigos</option>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group" :class="{'has-error': !situacion_vivienda.forma_ocupacion}">
                <label for="forma_ocupacion_sv" class="control-label">Forma ocupacion</label>
                <select class="form-control" id="forma_ocupacion_sv" v-model="situacion_vivienda.forma_ocupacion">
                    <option>Una familia</option>
                    <option>Hermano(s)</option>
                    <option>Solo</option>
                    <option>Varios Estudiantes</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group" :class="{'has-error': !situacion_vivienda.tipo_vivienda_estudiante}">
                <label for="tipo_vivienda_estudiante_sv" class="control-label">Tipo vivienda estudiante</label>
                <select class="form-control" id="tipo_vivienda_estudiante_sv"
                        v-model="situacion_vivienda.tipo_vivienda_estudiante">
                    <option>Independiente</option>
                    <option>Quinta</option>
                    <option>Callejon</option>
                    <option>Corralon</option>
                </select>
            </div>
        </div>
        <div class="col-md-1">
            <div v-if="$situacionViviendaValidator.valid">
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