@if ($alumno->dnis()->count() > 0)
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Mis dnis digitalizados
                @if($alumno->dnis()->first()->revisado)
                    @if($alumno->dnis()->first()->validado)
                        <span class="label label-success">Dni verificado <i class="fa fa-check"></i>
                    </span>
                    @else
                        <span class="label label-danger">Dni no válido<i class="fa fa-remove"></i>
                    </span>
                    @endif
                @else
                    <span class="label label-info">Dni pendiente de verificación<i class="fa fa-warning"></i>
                </span>
                @endif
            </h3>
        </div>
        <div class="panel-body">
            @foreach($alumno->dnis as $imagen)
                <a href="/res/dnis/{{$imagen->slug}}"
                   data-fancybox="alumno{{--str_replace('.','-',$imagen->alumno_id)--}}"
                   data-caption="Imágenes">
                    @if(substr($imagen->slug, -3) =='pdf')
                        <div>
                            <iframe src="/res/dnis/{{$imagen->slug}}"
                                    width="300" height="300"></iframe>
                            Ampliar
                        </div>
                    @else
                        <img src="/res/dnis/{{$imagen->slug}}"
                             width="150" height="150">
                    @endif
                </a>
            @endforeach
        </div>
    </div>
@endif

@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/jquery.fancybox.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/jquery.fancybox.js')}}"></script>
@endsection


