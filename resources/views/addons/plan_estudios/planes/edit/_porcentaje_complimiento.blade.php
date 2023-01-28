<div class="progress progress-sm">
    <div style="width: {{$porcentaje}}%;" class="progress-bar progress-bar-{{$porcentaje<=25?'danger':($porcentaje<=85?'warning':'primary')}}"></div>
</div>
<p style="font-size: 10px" class="text-thin text-muted">Completado al {{$porcentaje}}%</p>
