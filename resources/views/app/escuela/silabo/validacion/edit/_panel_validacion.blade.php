<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Validación</h3>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="label label-success" v-if="valido">Sílabo validado</div>
                <div class="label label-danger" v-else>Sílabo no validado</div>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-md-12">
                <button type="button" @click="validar(true)" class="btn btn-mint btn-block">
                    <i class="btn-label ti-check"></i> Validar sílabo
                </button>
                <button type="button" @click="validar(false)" class="btn btn-danger btn-block">
                    <i class="btn-label ti-close"></i> Marcar como no válido
                </button>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <h5 class="text-thin">Notificar al docente</h5>
                <textarea style="resize: none" name="mensaje" id="mensaje" cols="30" rows="10"
                          v-model="mensaje" class="form-control"></textarea>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-md-12">
                <button type="button" class="btn btn-default btn-block" @click="notificar">Enviar notificación</button>
            </div>
        </div>
    </div>
</div>