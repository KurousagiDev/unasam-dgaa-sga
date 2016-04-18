<h4>Datos personales</h4>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.ApellidoPaterno}">
            <label for="docente_ApellidoPaterno" class="control-label">Apellido Paterno</label>
            <input type="text" class="form-control" id="docente_ApellidoPaterno"
                   name="docente_ApellidoPaterno" v-model="docente.apellido_paterno"
                   placeholder="Apellido Paterno" value="{{$docente->ApellidoPaterno}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.ApellidoMaterno}">
            <label for="docente_ApellidoMaterno" class="control-label">Apellido Materno</label>
            <input type="text" class="form-control" id="docente_ApellidoMaterno"
                   name="docente_ApellidoMaterno" v-model="docente.apellido_materno"
                   placeholder="Apellido Materno" value="{{$docente->ApellidoMaterno}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.Nombre}">
            <label for="docente_Nombre" class="control-label">Nombre</label>
            <input type="text" class="form-control" id="docente_Nombre" name="docente_Nombre"
                   v-model="docente.nombres" placeholder="Nombre" value="{{$docente->Nombre}}">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.Dni}">
            <label for="docente_Dni" class="control-label">Dni</label>
            <input type="text" class="form-control" id="docente_Dni" name="docente_Dni"
                   v-model="docente.dni"
                   placeholder="Dni" value="{{$docente->Dni}}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.Email}">
            <label for="docente_Email" class="control-label">Email</label>
            <input type="email" class="form-control" id="docente_Email" name="docente_Email"
                   v-model="docente.email" placeholder="Email" value="{{$docente->Email}}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.Telefono}">
            <label for="docente_Telefono" class="control-label">Telefono</label>
            <input type="text" class="form-control" id="docente_Telefono" name="docente_Telefono"
                   v-model="docente.telefono" placeholder="Telefono" value="{{$docente->Telefono}}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.Celular}">
            <label for="docente_Celular" class="control-label">Celular</label>
            <input type="text" class="form-control" id="docente_Celular" name="docente_Celular"
                   v-model="docente.celular" placeholder="Celular" value="{{$docente->Celular}}">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.nacionalidad}">
            <label for="docente_nacionalidad" class="control-label">Nacionalidad</label>
            <input type="text" class="form-control" id="docente_nacionalidad" name="docente_nacionalidad"
                   v-model="docente.nacionalidad" placeholder="Nacionalidad"
                   value="{{$docente->nacionalidad?$docente->nacionalidad:'Perú'}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.FechaNacimiento}">
            <label for="docente_fechanacimiento" class="control-label">Fecha de Nacimiento</label>
            <input type="text" class="form-control" id="docente_fechanacimiento"
                   name="docente_fechanacimiento"
                   v-model="docente.fecha_nacimiento" value="{{$docente->FechaNacimiento}}">
        </div>
    </div>
</div>