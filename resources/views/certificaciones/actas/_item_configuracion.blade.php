<div class="col-4 row content-center">
    <div>{{ $nombre }}</div>
</div>
@if (isset($simple) && $simple)
    <div class="col-8">
        <q-input outlined dense v-model="c.{{ $variable }}" label="{{$variable}}" :loading="loading"></q-input>
    </div>
@else
    <div class="col-4">
        <q-input outlined dense v-model="c.{{ $variable }}.x" label="X" :loading="loading"></q-input>
    </div>
    <div class="col-4">
        <q-input outlined dense v-model="c.{{ $variable }}.y" label="Y" :loading="loading"></q-input>
    </div>
@endif
