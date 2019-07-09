<div class="row">
    <div class="col-xs-6">
        <ul class="list-group">
            @foreach($ficha->razones_estudio as $razon)
                <li class="list-group-item list-item-sm">
                    {{utf8_encode($razon->nombre)}}
                </li>
            @endforeach
        </ul>

    </div>
</div>