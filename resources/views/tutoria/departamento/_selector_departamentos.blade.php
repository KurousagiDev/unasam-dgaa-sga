<div class="row q-col-gutter-md">
    <div class="col-md-6 col-sm-12 col-xs-12">
        <q-select label="Departamento académico" v-model="departamento_id"
                  :options="departamentos" option-value="id" option-label="nombre" :options-dense="true"
                  emit-value map-options outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2 col-sm-6 col-xs-6">
        <q-select label="Semestre" v-model="semestre"
                  :options="semestres" option-value="Semestre" option-label="Semestre" :options-dense="true"
                  emit-value outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2 col-sm-4 col-xs-4">
        <q-btn type="a" :href="{{$ruta}}" flat color="primary">Seleccionar</q-btn>
    </div>
    @if(isset($printable) && $printable)
        <div class="col-md-2 col-sm-2 col-xs-2">
            <form action="{{request()->url()}}/{{$semestre}}" target="_blank">
                <q-btn type="submit" name="pdf" value="1" flat color="primary" icon="print"
                       :label="$q.screen.gt.sm?'Imprimir':''"></q-btn>
            </form>
        </div>
    @endif
</div>

