<div class="row">
    <input type="hidden" id="departamento_id" value="{{$departamento->id}}">
    <input type="hidden" id="semestre_id" value="{{$semestre->Semestre}}">
    <div class="col-md-4">
        <div class="form-group">
            <label for="escuela" class="control-label text-bold">Departamento
                académico</label>
            <select v-model="departamento_id" id="departamento" class="form-control">
                @foreach($departamentos as $dep)
                    <option value="{{$dep->id}}">{{$dep->nombre}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="escuela" class="control-label text-bold">Semestre</label>
            <select v-model="semestre_id" id="semestre" class="form-control">
                @foreach($semestres as $sem)
                    <option value="{{$sem->Semestre}}">{{$sem->Semestre}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <label class="control-label text-bold">&nbsp;</label><br>
        <a type="submit"
           :href="'/departamento/'+departamento_id+'/integracion/'+semestre_id+'/edit'"
           class="btn btn-bordered-primary btn-hover-primary">
            <i class="ti-check"> </i> Seleccionar
        </a>
    </div>
</div>