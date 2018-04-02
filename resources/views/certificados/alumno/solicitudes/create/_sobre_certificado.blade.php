<div class="form-group">
    <label class="col-md-3 control-label" for="demo-text-input">Razón de Solicitud (Tipo)</label>

    <div class="col-md-6">
        <select name="tipo_id" class="form-control" v-model="certificado.tipo_id">
            @foreach($tipos as $tipo)
                <option value="{{$tipo->id}}">
                    Para {{utf8_encode($tipo->descripcion)}}
                </option>
            @endforeach
        </select>
        <small class="help-block">Elija la razón por favor</small>
    </div>
</div>
<div class="form-group">
    <label class="col-md-3 control-label"
           for="demo-text-input">Cantidad</label>

    <div class="col-md-2">
        <input type="number" name="cantidad" id="copias"
               v-model="certificado.cantidad"
               onchange="handleChange(this);"
               min='1' maxlength="2" value="1"
               class="form-control">
    </div>
    <small class="help-block">Una copia equivale al mismo precio <br>
        Ejm: Un certificado a 100 soles, 2 a 200 soles
    </small>
</div>