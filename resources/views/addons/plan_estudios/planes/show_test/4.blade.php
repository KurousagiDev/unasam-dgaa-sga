<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>4. Perfil del egresado</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>4.1. Competencias genéricas</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <ul>
        @foreach($plan->modelo_educativo->competenciasgenericas as $genericas)
          <li>{{utf8_encode($genericas->descripcion)}}</li>
        @endforeach
        </ul>
    </div>
</div>
<div class="row no-break break-after">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>4.2. Competencias específicas</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <ul>
        @foreach($plan->areasdesempenio as $area)
            @foreach($area->competenciasespecificas as $especifica)
                <li>{{utf8_encode($especifica->descripcion)}}</li>
            @endforeach
        @endforeach
        </ul>
    </div>
</div>