<div class="row">
    <div class="col-md-12">
        <h5>Boletas registradas:
            <span class="pull-right text-normal">@{{ solicitud.boletas.length }}</span>
        </h5>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <h5>Monto a pagar:
            <span class="pull-right text-normal">S/. @{{ formatea_numero(solicitud.monto,2) }}</span>
        </h5>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <h5>Monto pagado:
            <span class="pull-right text-normal">S/ @{{ formatea_numero(sumar(solicitud.boletas, 'monto'),2) }}
                        </span></h5>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <h5>Monto restante:
            <span class="pull-right text-normal">S/ @{{ formatea_numero(boleta_monto_restante,2) }}</span>
        </h5>
    </div>
</div>
