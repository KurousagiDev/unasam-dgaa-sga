<h4>Estudiante</h4>
<div class="col-md-4">
    <div class="form-group">
        <label for="apellido_paterno" class="control-label">Apellido paterno</label>
        <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno"
               v-model="apellido_paterno" placeholder="Apellido paterno" readonly>
    </div>
</div>
<div class="col-md-4">
    <div class="form-group">
        <label for="apellido_materno" class="control-label">Apellido materno</label>
        <input type="text" class="form-control" id="apellido_materno" name="apellido_materno"
               v-model="apellido_materno" placeholder="Apellido materno" readonly>
    </div>
</div>
<div class="col-md-4">
    <div class="form-group">
        <label for="nombre" class="control-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" v-model="nombre" placeholder="Nombre"
               readonly>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="facultad" class="control-label">Facultad</label>
        <input type="text" class="form-control" id="facultad" name="facultad" v-model="facultad"
               placeholder="Facultad" readonly>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="escuela" class="control-label">Escuela</label>
        <input type="text" class="form-control" id="escuela" name="escuela" v-model="escuela" placeholder="Escuela"
               disabled>
    </div>
</div>

<h4>Información general</h4>
<div class="col-md-4">
    <div class="form-group">
        <label for="colegio_procedencia" class="control-label">Colegio de procedencia</label>
        <input type="text" class="form-control" id="colegio_procedencia" name="colegio_procedencia"
               v-model="colegio_procedencia" placeholder="Colegio de procedencia">
    </div>
</div>
<div class="col-md-4">
    <div class="form-group">
        <label for="egreso_secundaria" class="control-label">Año de egreso de secundaria</label>
        <input type="number" class="form-control" id="egreso_secundaria" name="egreso_secundaria" v-model="egreso_secundaria" placeholder="Año de egreso de secundaria">
    </div>
</div>