<div class="row">
    <div class="col-md-6">
        <label class="form-control-label" for="departamento_id">Departamento académico</label>
        <select name="departamento_id" id="departamento_id" v-model="departamento_id"
                class="form-control">
            @foreach($departamentos as $depa)
                <option value="{{$depa->id}}">{{$depa->nombre}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-control-label" for="semestre">Semestre</label>
        <select name="semestre" id="semestre" v-model="semestre"
                class="form-control">
            @foreach($semestres as $sem)
                <option value="{{$sem->Semestre}}">{{$sem->Semestre}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-control-label">&nbsp;</label><br>
        <a :href="'/tutoria/departamento/'+departamento_id+'/tutores?semestre='+semestre"
           class="btn btn-primary btn-raised">Seleccionar</a>
    </div>
</div>
<hr>