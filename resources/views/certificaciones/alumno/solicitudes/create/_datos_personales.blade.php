<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label class="control-label"
                   for="demo-text-input">Domicilio</label>
            <input style='text-transform:uppercase' type="text"
                   name="Direccion"
                   class="form-control"
                   placeholder="Jr/Av/Psje." value="{{$alumno->Direccion}}">
            <small class="help-block">Por favor actualice su dirección
            </small>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label class="control-label" for="demo-email-input">Correo
                Electrónico</label>
            <input style='text-transform:uppercase' type="email"
                   name="Email"
                   class="form-control" value='{{$alumno->Email}}'
                   placeholder="xxxxx @ xxxxx">
            <small class="help-block">Por favor escriba su e-mail</small>
        </div>
    </div>
    <div class="col-md-4 col-md-offset-1">
        <div class="form-group">

            <label class="control-label"
                   for="demo-text-input">Celular</label>
            <input type="text" name="Celular" class="form-control"
                   placeholder="(999) 999-99" value="{{$alumno->Celular}}">
            <small class="help-block">Por favor actualice su número celular
            </small>
        </div>
    </div>
</div>