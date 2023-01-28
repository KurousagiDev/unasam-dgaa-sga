<div class="panel">
    <!-- Simple profile -->
    <div class="text-center pad-all bord-btm">
        <div class="pad-ver">
            <img src="/res/fotos/{{$alumno->alumno}}.jpg"
                 alt="Foto de perfil" class="img-lg img-border"
                 onerror="{{'this.src="'.asset("images/av".(!$alumno->Varon?'6':'1').".png".'"')}}">
        </div>
        <h4 class="text-lg  mar-no">{{$alumno->NombreCompleto}}</h4>

        <p class="text-sm text-muted">{{$alumno->escuela->nombre}}</p>

        <div class="pad-ver btn-group">
            <a title="" href="#" class="btn btn-icon btn-hover-primary fa fa-facebook icon-lg add-tooltip"
               data-original-title="Facebook" data-container="body"></a>
            <a title="" href="#" class="btn btn-icon btn-hover-info fa fa-twitter icon-lg add-tooltip"
               data-original-title="Twitter" data-container="body"></a>
            <a title="" href="#" class="btn btn-icon btn-hover-danger fa fa-google-plus icon-lg add-tooltip"
               data-original-title="Google+" data-container="body"></a>
            <a title="" href="#" class="btn btn-icon btn-hover-mint fa fa-envelope icon-lg add-tooltip"
               data-original-title="Email" data-container="body"></a>
        </div>
        @unless(user()->esConsultas())
            <a class="btn btn-block btn-success" href="{{route('alumno.foto.create', [$alumno->getId()])}}">Subir mi
                foto</a>
        @endunless
    </div>
    <div class="pad-hor mar-btm" style="color: #222">
        <small><b>Apellido paterno:</b><br>{{$alumno->ApellidoPaterno}}
        </small>
        <br>
        <small><b>Apellido materno:</b><br>{{$alumno->ApellidoMaterno}}
        </small>
        <br>
        <small><b>Nombres:</b><br>{{$alumno->Nombre}}
        </small>
        <br>
        <small><b>DNI:</b><br>{{$alumno->Dni}}
        </small>
        <br>
        <small><b>Escuela:</b><br>{{$alumno->escuela->nombre}}
        </small>
    </div>

    <p class="text-semibold text-main pad-all mar-no">Sobre mí</p>
    <ul class="list-group bg-trans text-sm">

        <!-- Profile Details -->
        <li class="list-group-item list-item-sm">
            <i class="ti-map-alt icon-lg icon-fw"></i> {{$alumno->Direccion==''?'Desconocida':$alumno->Direccion}}
        </li>
        <li class="list-group-item list-item-sm text-primary text-semibold">
            <a href="#" class="btn-link text-semibold">
                <i class="ti-email icon-lg icon-fw"></i> {{$alumno->Email==''?'Desconocida':$alumno->Email}}
            </a>
        </li>
        <li class="list-group-item list-item-sm text-primary text-semibold">
            <a href="#" class="btn-link text-semibold">
                <i class="fa fa-phone icon-lg icon-fw"></i> {{$alumno->Telefono==''?'Desconocida':$alumno->Telefono}}
            </a>
        </li>
        <li class="list-group-item list-item-sm text-primary text-semibold">
            <a href="#" class="btn-link text-semibold">
                <i class="fa fa-phone icon-lg icon-fw"></i> {{$alumno->Celular==''?'Desconocida':$alumno->Celular}}
            </a>
        </li>
        <li class="list-group-item list-item-sm text-primary text-semibold">
            <a href="#" class="btn-link text-semibold">
                <i class="ti-email icon-lg icon-fw"></i> {{$alumno->correo_institucional==''?'Desconocida':$alumno->correo_institucional}}
            </a>
        </li>
    </ul>
    <div class="pad-hor mar-btm">
        <small class="text-muted">{{user()->administrador()?$alumno->Observacion:''}}
        </small>
    </div>


    <p class="text-semibold text-main pad-all mar-no">Estado</p>
    <ul class="list-inline mar-hor">
        <li class="tag tag-sm">{{$alumno->Activo?'Activo':'Inactivo'}}</li>

        @if(isset($cursos))
            <li class="tag tag-sm">{{count($cursos)>0?'Matriculado':'No Matriculado'}}</li>

            @if(isset($estado_alumno) && count($cursos)>0)
                <!--li class="tag tag-sm">{{$estado_alumno['estado']}}</li-->
            @endif
            @if(isset($estado_alumno) && count($cursos)>0)
                <!--li class="tag tag-sm">Hasta {{$estado_alumno['creditos']}} créditos</li-->
            @endif
        @endif
    </ul>
</div>
