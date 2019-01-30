<div class="row">
    <div class="col-xs-4">
        <p><b>Facultad: </b><br>{{ $alumno->escuela->facultad->nombre }}</p>
    </div>
    <div class="col-xs-4">
        <p><b>Escuela: </b><br>{{ $alumno->escuela->nombre }}</p>
    </div>
</div>
<div class="row">
    <div class="col-xs-8">
        <div class="form-group">
            <label for="modalidad_ingreso" class="control-label">Modalidad de ingreso:</label>
            <select class="form-control" id="modalidad_ingreso" name="modalidad_ingreso" value="{{$alumno->ModalidadIngreso}}">
                <option value="A">EXAMEN DE ADMISION ORDINARIO</option>
                <option value="B">1RO. Y 2DO. PUESTOS BACHILLERATO</option>
                <option value="C">GRADUADO TITULADO</option>
                <option value="D">TRASLADO EXTERNO</option>
                <option value="E">CENTRO PRE UNIVERSITARIO</option>
                <option value="F">DEPORTISTA CALIFICADO</option>
                <option value="G">INSEFIC</option>
                <option value="H">VICTIMAS DEL TERRORISMO</option>
                <option value="I">CONVENIOS</option>
                <option value="J">PERSONAS CON DISCAPACIDAD</option>
                <option value="O">CONVENIO COMUNIDADES CAMPESINAS</option>
                <option value="X" disabled>NO ESPECIFICADO</option>
            </select>
        </div>
    </div>
</div>