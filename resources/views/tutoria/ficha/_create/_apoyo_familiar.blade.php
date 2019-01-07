<div class="row">
    <div class="col-md-12">
        @foreach($apoyos->chunk(2) as $grupo_apoyo)
            <div class="col-md-4">
                @foreach($grupo_apoyo as $apoyo)
                    <input type="checkbox"
                           name="apoyo{{$apoyo->id}}"
                           v-model="ficha.apoyos_familiares" value="{{$apoyo->id}}" class="labelauty"
                           data-labelauty="{{$apoyo->nombre}}">
                @endforeach
            </div>
        @endforeach
    </div>
</div>