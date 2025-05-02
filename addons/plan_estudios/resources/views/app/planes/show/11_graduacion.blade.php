<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>11. Graduación y titulación </b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>11.1. Evaluación de fin de carrera</b><br>
    </div>
    <div class="col-xs-12  mar-top pad-lft-2">
        {!! nl2br($plan->eval_fin_carrera) !!}
    </div>
</div>
<div class="row no-break pad-lft">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>11.2. Requisitos de egreso</b><br>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        {!! nl2br($plan->requisitos_egreso) !!}
    </div>
</div>
<div class="row no-break pad-lft">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>11.3. Requisitos para obtener el grado de bachiller</b><br>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        {!! nl2br($plan->requisitos_bachiller) !!}<br>
    </div>
</div>
<div class="row no-break pad-lft break-after">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>11.4. Requisitos para la titulación</b><br>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        {!! nl2br($plan->requisitos_titulo) !!}<br>
    </div>
</div>