<div class="row">
    <div class="col-xs-6">
        <ul class="list-group">
            @foreach($ficha->apoyo_familiar as $apoyo)
                <li class="list-group-item list-item-sm">
                    {{utf8_encode($apoyo->nombre)}}
                </li>
            @endforeach
        </ul>
    </div>
</div>