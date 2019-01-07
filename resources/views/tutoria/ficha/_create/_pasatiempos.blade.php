<div class="row">
    <div class="col-md-12">
        @foreach($pasatiempos->chunk(3) as $items)
            <div class="row">
                @foreach($items as $pasatiempo)
                    <div class="col-md-4">
                        <input type="checkbox"
                               name="pasatiempo{{$pasatiempo->id}}"
                               v-model="ficha.pasatiempos" value="{{$pasatiempo->id}}" class="labelauty"
                               data-labelauty="{{$pasatiempo->nombre}}">
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>