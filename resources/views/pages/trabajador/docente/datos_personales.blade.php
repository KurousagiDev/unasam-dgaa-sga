<h5 class="mb-3">Datos personales</h5>
<hr>
<div class="row g-3">
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.apellido_paterno}">
            <label for="docente_ApellidoPaterno" class="form-label">Apellido Paterno</label>
            <input type="text" class="form-control" id="docente_ApellidoPaterno" required
                   name="docente_ApellidoPaterno" v-model="docente.apellido_paterno"
                   placeholder="Apellido Paterno">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.apellido_materno}">
            <label for="docente_ApellidoMaterno" class="form-label">Apellido Materno</label>
            <input type="text" class="form-control" id="docente_ApellidoMaterno" required
                   name="docente_ApellidoMaterno" v-model="docente.apellido_materno"
                   placeholder="Apellido Materno">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.nombres}">
            <label for="docente_Nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="docente_Nombre" name="docente_Nombre" required
                   v-model="docente.nombres" placeholder="Nombre">
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-3">
        <div class="mb-3" :class="{'is-invalid': !docente.dni}">
            <label for="docente_Dni" class="form-label">DNI</label>
            <input type="text" class="form-control" id="docente_Dni" name="docente_Dni" required
                   v-model="docente.dni" placeholder="DNI">
        </div>
    </div>
    <div class="col-md-3">
        <div class="mb-3" :class="{'is-invalid': !docente.email}">
            <label for="docente_Email" class="form-label">Email</label>
            <input type="email" class="form-control" id="docente_Email" name="docente_Email" required
                   v-model="docente.email" placeholder="Email">
        </div>
    </div>
    <div class="col-md-3">
        <div class="mb-3" :class="{'is-invalid': !docente.telefono}">
            <label for="docente_Telefono" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="docente_Telefono" name="docente_Telefono" required
                   v-model="docente.telefono" placeholder="Teléfono">
        </div>
    </div>
    <div class="col-md-3">
        <div class="mb-3">
            <label for="docente_Celular" class="form-label">Celular</label>
            <input type="text" class="form-control" id="docente_Celular" name="docente_Celular"
                   v-model="docente.celular" placeholder="Celular">
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.nacionalidad}">
            <label for="docente_nacionalidad" class="form-label">Nacionalidad</label>
            <input type="text" class="form-control" id="docente_nacionalidad" name="docente_nacionalidad" required
                   v-model="docente.nacionalidad" placeholder="Nacionalidad">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.fecha_nacimiento}">
            <label for="docente_fechanacimiento" class="form-label">Fecha de Nacimiento</label>
            <input type="date" class="form-control date-input" id="docente_fechanacimiento" required
                   name="docente_fechanacimiento" v-model="docente.fecha_nacimiento">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="estado_civil_sv" class="form-label">Estado civil</label>
            <select class="form-select" id="estado_civil_sv" v-model="docente.estado_civil">
                <option value="Soltero">Soltero</option>
                <option value="Casado">Casado</option>
                <option value="Viudo">Viudo</option>
                <option value="Divorciado">Divorciado</option>
            </select>
        </div>
    </div>
</div>