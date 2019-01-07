<div class="row">
    <div class="col-md-12">
        @foreach($riesgos->chunk(3) as $items)
            <div class="row">
                @foreach($items as $riesgo)
                    <div class="col-md-4">
                        <input type="checkbox" name="riesgo{{$riesgo->id}}" v-model="ficha.riesgos_aprendizaje"
                               value="{{$riesgo->id}}" class="labelauty"
                               data-labelauty="{{$riesgo->nombre}}">
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>