<div class="col-xs-12">
    <p><b>4. Perfil del egresado</b></p>
    <div class="row mar-lft">
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>4.1. Competencias genéricas</b></p>
                @foreach($plan->modelo_educativo->competenciasgenericas as $genericas)
                    <br>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>- </b>{{utf8_encode($genericas->descripcion)}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <br>
            <div class="col-xs-12">
                <p><b>4.2. Competencias específicas</b></p>
                @foreach($plan->areasdesempenio as $area)
                    @foreach($area->competenciasespecificas as $especifica)
                        <br>
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="row mar-lft">
                                    <p><b>- </b>{{utf8_encode($especifica->descripcion)}}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</div>