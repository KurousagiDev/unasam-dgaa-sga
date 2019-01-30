<div class="row">
    <div class="col-xs-6">
            <ul class="list-group">
                @foreach($ficha->riesgos_aprendizaje as $riesgo)
                <li class="list-group-item list-item-sm">
                    {{utf8_encode($riesgo->nombre)}}
                </li>
                @endforeach
            </ul>
    </div>
</div>