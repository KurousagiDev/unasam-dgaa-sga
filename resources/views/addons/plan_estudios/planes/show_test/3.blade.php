<div class="row pad-lft">
    <div class="col-xs-12">
        <p><b>3. Modelo educativo de la universidad</b></p>
    </div>
</div>

@include('addons.plan_estudios.planes.show.3_modelo.3_1_a_2')
<div class="row  break-after">

</div>
<div class="row pad-lft no-break">
    <div class="col-xs-12">
        <p><b>3.3. Fundamentación de la carrera profesional</b></p>
        <div class="row pad-lft">
            <div class="col-xs-12" style="padding-top-top: 10px">
                <p>{!! nl2br($plan->fundamentacion_carrera) !!}</p>
            </div>
        </div>
    </div>
</div>
<div class="row mar-top pad-lft no-break">
    <div class="col-xs-12">
        <p><b>3.4. Objetivos educacionales de la formación profesional</b></p><br>
        @foreach($plan->objetivos as $objetivo)
            <div class="row pad-lft">
                <div class="col-xs-12" style="padding-top-top: 10px">
                    <p>- {{utf8_encode($objetivo->descripcion)}}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="row mar-top no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>3.5. Perfil del ingresante</b>
    </div>
    <div class="col-xs-12  mar-top pad-lft-2">
        <b>3.5.1. Competencias académicas</b>
    </div>
    <div class="col-xs-12  mar-top pad-lft-2">
        @foreach($plan->competenciasacademicas as $compe)
            <div class="row pad-lft">
                <p><b>- </b>{{utf8_encode($compe->descripcion)}}</p>
            </div>
        @endforeach
    </div>
</div>
<div class="row mar-top no-break break-after">
    <div class="col-xs-12 pad-lft-2">
        <b>3.5.2. Requisitos de postulación e ingreso</b>
    </div>
    <div class="col-xs-12  mar-top pad-lft-2">
        {!!  nl2br($plan->requisitos_ingreso) !!}
    </div>
</div>