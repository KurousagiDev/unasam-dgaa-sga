<div class="modal fade" id="modal_mostrar" role="dialog">
    <div class="modal-dialog" role="document" id="modal_mostrar_distribucion">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Distribución diaria</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <h5>Ocupación por ciclo</h5>
                </div>
                <div class="row">
                    Ciclo I:
                </div>
                <div class="row">
                    <div class="progress">
                        <div class="progress-bar progress-bar-danger" style="width: {{rand(26,76)}}%">
                        </div>
                    </div>
                </div>
                <div class="row">
                    Ciclo III:
                </div>
                <div class="row">
                    <div class="progress">
                        <div class="progress-bar progress-bar-info" style="width: {{rand(50,100)}}%">
                        </div>
                    </div>
                </div>
                <div class="row">
                    Ciclo V:
                </div>
                <div class="row">
                    <div class="progress">
                        <div class="progress-bar progress-bar-success" style="width: {{rand(25,50)}}%">
                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <h5>Aulas Libres</h5>

                    <p>
                        B200, B201
                    </p>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-hover-danger" data-dismiss="modal">Cancelar
                </button>
            </div>
        </div>
    </div>
</div>