<div class="row">
    @if (in_array(user()->escuela->facultad->id, [10, 11, 3]))
        <div class="col-md-6 col-lg-6">
            <a href="{{route('alumno.matricula.create', user())}}">
                <div class="panel media pad-all">
                    <div class="media-left">

									<span class="icon-wrap icon-wrap-sm icon-bar bg-purple">
									<i class="fa fa-external-link fa-2x"></i>
									</span>

                    </div>
                    <div class="media-body">
                        <p class="text-2x mar-no text-thin">Ir a la PreMatricula</p>
                    </div>
                </div>
            </a>
        </div>
    @else
        <div class="col-md-8 col-lg-8">
            <a href="#">
                <div class="panel media pad-all">
                    <div class="media-left">

									<span class="icon-wrap icon-wrap-sm icon-bar bg-purple">
									<i class="fa fa-external-link fa-2x"></i>
									</span>

                    </div>
                    <div class="media-body">
                        <p class="text-2x mar-no text-thin">PreMatricula no disponible, Revise su cronograma</p>
                    </div>
                </div>
            </a>
        </div>
    @endif

</div>
<div class="row">
    <div class="col-md-8">
        <div class="panel">
            <div class="panel-body text-center">
                <div class="row">
                    <div class="col-xs-8">
                        <img alt="Imagen de perfil" class="img-border-light mar-btm"
                             src="/res/fotos/{{user()->alumno}}.jpg"
                             onerror="{{'this.src="'.asset("images/av".(user()->Varon?'1':'6').".png".'"')}}"
                             width="240px" height="288px">

                        <p class="text-lg text-semibold mar-no text-main">{{user()->NombreCompleto}}</p>

                        <p class="text-muted">{{user()->escuela->nombre}}</p>

                        <p class="text-sm">La OGE convoca al proceso de obtención de carné universitario. </p>
                    </div>

                </div>
                <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                    <li class="col-xs-4">
                        <span class="text-lg text-semibold text-main">{{user()->Curricula}}</span>

                        <p class="text-muted mar-no">Currícula</p>
                    </li>
                    <li class="col-xs-4">
                        <span class="text-lg text-semibold text-main">{{user()->Dni}}</span>

                        <p class="text-muted mar-no">Dni</p>
                    </li>
                    <li class="col-xs-4">
                        <span class="text-lg text-semibold text-main">{{user()->Celular}}</span>

                        <p class="text-muted mar-no">Celular</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="col-md-6 col-lg-6">
    <div class="panel media pad-all">
        <div class="media-left">
            <a href="{{route('alumno.ficha.create', user())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-success">
									<i class="fa fa-plus fa-2x"></i>
									</span>
            </a>
        </div>
        <div class="media-body">
            <p class="text-2x mar-no text-thin">Registrar nueva ficha socioeconómica</p>
        </div>
    </div>
</div>
<div class="col-md-6 col-lg-6">

    <div class="panel media pad-all">
        <div class="media-left">
            <a href="{{route('alumno.ficha.index', user())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-danger">
									<i class="fa fa-search fa-2x"></i>
									</span>
            </a>
        </div>
        <div class="media-body">
            <p class="text-2x mar-no text-thin">Ver mis fichas registradas</p>
        </div>
    </div>
</div>