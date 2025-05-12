<div class="panel-body" id="panel_biblioteca">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="constancia_biblioteca" class="control-label">Número de constancia</label>
                <input type="text" class="form-control" id="constancia_biblioteca" name="constancia_biblioteca"
                       v-model="solicitud.constancia_biblioteca">
            </div>
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label><br>
            <button class="btn btn-primary" type="button" v-on:click="guardarConstanciaBiblioteca">
                <i class="fa fa-save"></i> Guardar
            </button>
        </div>
    </div>


</div>