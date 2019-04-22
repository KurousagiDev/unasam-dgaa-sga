<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Validación</h3>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="label label-success" v-if="validado">Sílabo validado</div>
                <div class="label label-danger" v-else>Sílabo no validado</div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <button type="button" @click="validar(false)" class="btn btn-danger btn-block" v-if="validado">
                    <i class="btn-label ti-close"></i> Quitar validación
                </button>
                <button type="button" @click="validar(true)" class="btn btn-mint btn-block" v-else>
                    <i class="btn-label ti-check"></i> Validar sílabo
                </button>
            </div>
        </div>
    </div>
</div>