<template>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label class="control-label">¿Estudios concluidos?</label>
                <label class="form-radio form-icon form-text">
                    <input type="radio" value="1" name="grados_estudios_concluidos_{{* index}}" v-model="grados.estudios_concluidos">Sí
                </label>
                <label class="form-radio form-icon active form-text">
                    <input type="radio" value="0" name="grados_estudios_concluidos_{{* index}}" v-model="grados.estudios_concluidos" checked>No
                </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label class="form-checkbox form-icon form-text">
                    <input type="checkbox" v-model="grados.graduado">Graduado
                </label>
            </div>
        </div>
        <div class="col-md-4">
            <slot></slot>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group" :class="{'has-error': !grados.titulo}">
                <label for="grados_maestria_en" class="control-label">{{nivel}} en</label>
                <input type="text" class="form-control" id="grados_maestria_en" name="grados_maestria_en" required
                       v-model="grados.titulo" placeholder="{{nivel}} en">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group" :class="{'has-error': !grados.mencion}">
                <label for="grados_mencion" class="control-label">Mencion</label>
                <input type="text" class="form-control" id="grados_mencion" name="grados_mencion" required
                       v-model="grados.mencion" placeholder="Mencion">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group" :class="{'has-error': !grados.universidad_titulo}">
                <label for="grados_universidad" class="control-label">Universidad que otorgó</label>
                <input type="text" class="form-control" id="grados_universidad" name="grados_universidad" required
                       v-model="grados.universidad_titulo" placeholder="Universidad que otorgó">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="grados_pais" class="control-label">Pais en el que se le otorgó el grado</label>
                <input type="text" class="form-control" id="grados_pais" name="grados_pais" v-model="grados.pais_titulo" required
                       placeholder="País">
            </div>
    </div>
        <div class="col-md-2">
            <div class="form-group" v-if="grados.graduado">
                <label for="grados_anio" class="control-label">Año de graduación</label>
                <input type="text" v-if="grados.graduado" class="form-control" id="grados_anio" name="grados_anio"
                       v-model="grados.anio_graduacion" placeholder="Año de graduación">
            </div>
        </div>
    </div>
    <hr>
</template>
<style>

</style>
<script>
    export default{
        props: ['grados','index' ,'nivel'],
        data: function () {
            return {}
        }
    }
</script>