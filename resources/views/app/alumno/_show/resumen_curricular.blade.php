<div class="bg-trans-light pad-all mar-btm clearfix">
    <hr class="new-section-xs bord-no">
    <div class="col-md-7">
        <div class="row text-center mar-btm">
            <div class="col-xs-3">
                <p class="h4 mar-no">{{$alumno->Curricula}}</p>
                <small class="text-muted">Currícula</small>
            </div>
            <div class="col-xs-3">
                <p class="h4 mar-no">{{$promedios->creditos_totales_aprobados?:'--'}}</p>
                <small class="text-muted">Créditos aprobados</small>
            </div>
            <div class="col-xs-3">
                <p class="h4 mar-no">{{$promedios->promediogeneral?:'--'}}</p>
                <small class="text-muted">Promedio Ponderado</small>
            </div>
            <div class="col-xs-3">
                <p class="h4 mar-no"><i
                            class="demo-psi-star icon-fw text-warning"></i>{{$promedios->periodo?:'--'}}</p>
                <small class="text-muted">Útima matrícula</small>
            </div>
        </div>
    </div>
    <div class="col-md-5 text-right mar-btm">
        <button class="btn btn-sm btn-primary disabled">Enviar Mensaje</button>
        <button class="btn btn-sm btn-success">Descargar CV</button>
    </div>
</div>