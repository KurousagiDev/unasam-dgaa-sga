<div class="row">
    <div class="col-xs-6">
        <ul class="list-group">
            @foreach($ficha->pasatiempos as $pasatiempo)
                <li class="list-group-item list-item-sm">
                    {{encode($pasatiempo->nombre)}}
                </li>
            @endforeach
        </ul>
    </div>
</div>