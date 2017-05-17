<h4>Datos personales</h4>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.apellido_paterno}">
            <label for="docente_ApellidoPaterno" class="control-label">Apellido Paterno</label>
            <input type="text" class="form-control" id="docente_ApellidoPaterno" required
                   name="docente_ApellidoPaterno" v-model="docente.apellido_paterno"
                   placeholder="Apellido Paterno" value="{{utf8_encode($docente->ApellidoPaterno)}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.apellido_materno}">
            <label for="docente_ApellidoMaterno" class="control-label">Apellido Materno</label>
            <input type="text" class="form-control" id="docente_ApellidoMaterno" required
                   name="docente_ApellidoMaterno" v-model="docente.apellido_materno"
                   placeholder="Apellido Materno" value="{{utf8_encode($docente->ApellidoMaterno)}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.nombres}">
            <label for="docente_Nombre" class="control-label">Nombre</label>
            <input type="text" class="form-control" id="docente_Nombre" name="docente_Nombre" required
                   v-model="docente.nombres" placeholder="Nombre" value="{{utf8_encode($docente->Nombre)}}">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.dni}">
            <label for="docente_Dni" class="control-label">Dni</label>
            <input type="text" class="form-control" id="docente_Dni" name="docente_Dni" required
                   v-model="docente.dni"
                   placeholder="Dni" value="{{$docente->Dni}}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.email}">
            <label for="docente_Email" class="control-label">Email</label>
            <input type="email" class="form-control" id="docente_Email" name="docente_Email" required
                   v-model="docente.email" placeholder="Email" value="{{$docente->Email}}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.telefono}">
            <label for="docente_Telefono" class="control-label">Telefono</label>
            <input type="text" class="form-control" id="docente_Telefono" name="docente_Telefono" required
                   v-model="docente.telefono" placeholder="Telefono" value="{{$docente->Telefono}}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !docente.celular}">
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
            <input type="text" class="form-control" id="docente_nacionalidad" name="docente_nacionalidad" required
                   v-model="docente.nacionalidad" placeholder="Nacionalidad"
                   value="{{$docente->nacionalidad?$docente->nacionalidad:'Perú'}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" :class="{'has-error': !docente.fecha_nacimiento}">
            <label for="docente_fechanacimiento" class="control-label">Fecha de Nacimiento</label>
            <input type="date" class="form-control" id="docente_fechanacimiento" required
                   name="docente_fechanacimiento"
                   v-model="docente.fecha_nacimiento" value="{{Carbon::parse($docente->FechaNacimiento)->format('d/m/Y')}}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="estado_civil_sv" class="control-label">Estado civil</label>
            <select class="form-control" id="estado_civil_sv" v-model="docente.estado_civil" placeholder="Estado_civil">
                <option value="Soltero">Soltero</option>
                <option value="Casado">Casado</option>
                <option value="Viudo">Viudo</option>
                <option value="Divorciado">Divorciado</option>
            </select>
        </div>
    </div>
</div>