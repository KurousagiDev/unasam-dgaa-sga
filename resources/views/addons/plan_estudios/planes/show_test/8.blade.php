<div class="row no-break break-after">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>8. Perfil docente</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <ul>
            @foreach($plan->perfildocente as $perfil)
               <li>{{utf8_encode($perfil->descripcion)}}</li>
            @endforeach
        </ul>
    </div>
</div>