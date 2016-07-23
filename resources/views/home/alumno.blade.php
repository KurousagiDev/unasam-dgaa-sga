<div class="row">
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
                    <a href="{{route('alumno.photo',user())}}" class="btn btn-primary btn-labeled fa fa-upload mar-ver">
                        Subir mi foto
                    </a>
                </div>
                <div class="col-xs-4 text-left">
                    <h5>La imagen debe cumplir con las siguientes especificaciones:</h5>

                    <div class="list-group">
                        <a class="list-group-item  list-item-sm active" href="#">Requisitos</a>
                        <a class="list-group-item list-item-sm" href="#">Imagen a color con fondo blanco</a>
                        <a class="list-group-item list-item-sm" href="#">Tomada de frente</a>
                        <a class="list-group-item list-item-sm" href="#">No se permiten fotos con gafas o lentes de
                            color oscuro (a excepción de los invidentes)</a>
                        <a class="list-group-item list-item-sm" href="#">No se permiten fotos con gorra.</a>
                        <a class="list-group-item list-item-sm" href="#">La imagen debe enfocarse en el rostro del
                            estudiante a partir de los hombros.</a>
                        <a class="list-group-item list-item-sm" href="#">No mostrar medio cuerpo.</a>
                    </div>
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