<ul class="wz-nav-off wz-steps">
    @foreach($categorias as $categoria=>$preguntas)
        <li class="col-xs-1 {{$preguntas->numero==1?'active':''}}">
            <a data-toggle="tab" href="#categoria_{{$preguntas->numero}}" title="" class="add-tooltip"
               data-original-title="{{$categoria}}" aria-expanded="true">
                <div class="icon-wrap icon-wrap-sm bg-gray">
                    <i class="wz-icon ti-{{$iconos->random()}} icon-lg"></i>
                    <i class="wz-icon-done ti-check icon-lg"></i>
                </div>
            </a>
        </li>
    @endforeach
</ul>