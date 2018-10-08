<div class="panel-body">
    <div class="row">
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <h4>Boletas de pago</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    @include('certificados.alumno.solicitudes.edit._tab_resumen_boletas')
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <h4>Constancia de no adeudo</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p><b>Número: </b>@{{ solicitud.constancia_biblioteca }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-danger" v-if="boleta_monto_restante>0">
                        <p class="text-bold">Le falta pagar S/. @{{formatea_numero(boleta_monto_restante,2)}}</p>
                    </div>
                    <div class="alert alert-success" v-else>
                        <p class="text-bold">Pagos completos.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-danger" v-if="solicitud.constancia_biblioteca.length <= 0">
                        <p class="text-bold">Debe ingresar un número de constancia</p>
                    </div>
                    <div class="alert alert-success" v-else>
                        <p class="text-bold">Contancia registrada</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6 col-md-offset-3 text-center">
            <button class="btn btn-lg btn-primary" @click="aprobarSolicitud">
                   <i class="pli-cat"></i>&nbsp;&nbsp;&nbsp; Aprobar solicitud
            </button>
        </div>
        <div class="col-md-3 text-right">
            <a href="{{route('certificados.alumno.solicitudes.index', $alumno)}}"
               class="btn btn-lg btn-bordered-danger btn-hover-danger">
                <i class="pli-remove"></i> Cancelar
            </a>
        </div>
    </div>
</div>