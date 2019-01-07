<div class="row">
    <div class="col-md-12">
        @foreach($razones->chunk(3) as $items)
            <div class="row">
                @foreach($items as $razon)
                    <div class="col-md-4">
                        <input type="checkbox" name="razon{{$razon->id}}" v-model="ficha.razones_estudio" value="{{$razon->id}}" class="labelauty"
                               data-labelauty="{{$razon->nombre}}">
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>