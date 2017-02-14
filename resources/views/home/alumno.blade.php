<div class="row">
    <div class="col-md-4">
        <div class="panel">
            <div class="panel-body text-center">
                <div class="row">
                    <a href="{{route('alumno.photo', user())}}" class="btn btn-primary btn-labeled fa fa-external-link">Subir
                        mi foto</a>
                </div>
                <br>

                <div class="row">
                    <div class="col-xs-12">
                        <img alt="Imagen de perfil" class="img-border-light mar-btm"
                             src="/res/fotos/{{user()->alumno}}.jpg"
                             onerror="{{'this.src="'.asset("images/av".(user()->Varon?'1':'6').".png".'"')}}"
                             width="100px" height="144px">

                        <p class="text-lg text-semibold mar-no text-main">{{user()->NombreCompleto}}</p>

                        <p class="text-muted">{{user()->escuela->nombre}}</p>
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
    <div class="col-md-5">
        <div class="row">
            @include('home.widgets._widget_mainlink', ['size' => 12, 'bg' => 'purple', 'icon' => 'fa-edit',
            'text' => 'Preinscripcion ciclo de nivelación 2017-0',
            'a' => route('nivelacion.alumno.matricula.create', user())])
        </div>
        <div class="row">
            @include('home.widgets._widget_mainlink', ['size' => 12, 'bg' => 'mint', 'icon' => 'fa-file',
            'text' => 'Ficha socioeconómica', 'desc' => 'Para el comedor universitario', 'a' => route('alumno.ficha.create', user())])
        </div>
    </div>
</div>
<div class="row">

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