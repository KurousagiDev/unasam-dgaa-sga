<div class="row">
    <div class="col-xs-4">
        <p><b>Facultad: </b><br>{{ $alumno->escuela->facultad->nombre }}</p>
    </div>
    <div class="col-xs-4">
        <p><b>Escuela: </b><br>{{ $alumno->escuela->nombre }}</p>
    </div>
    <div class="col-xs-4 text-right">
        <!--img src="{{-- public_path() .'/res/fotos/'.$alumno->alumno.'.jpg'--}}" style="height: 150px;"-->
    </div>
</div>
<div class="row">
    <div class="col-xs-8">
        <div class="form-group">
            <label for="modalidad_ingreso" class="control-label">Modalidad de ingreso:</label><br>
            {{utf8_encode($alumno->modalidad_ingreso?$alumno->modalidad_ingreso->Descripcion:'--')}}
        </div>
    </div>
</div>