<div class="row">
    <div class="col-md-4">
        <h5 class="text-thin">Escuela</h5>
        <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
            @foreach($escuelas as $e)
                <option value="{{$e->id}}">{{$e->nombre}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <h5 class="text-thin">Semestre</h5>
        <select class="form-control" name="semestre" id="semestre"
                v-model="semestre_id">
            @foreach($semestres as $s)
                <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <h5>&nbsp;</h5>
        <a :href="'/escuela/'+escuela_id+'/{{$modulo}}?semestre='+semestre_id"
           class="btn btn-default">Seleccionar
        </a>
    </div>
    @if(isset($exportable) && $exportable)
    <div class="col-md-4 text-right">
        <h5>&nbsp;</h5>
        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
    </div>
    @endif
</div>