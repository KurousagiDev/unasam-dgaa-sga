<div class="panel pos-rel">
    <div class="widget-control text-right">
        <a href="#" class="add-tooltip btn btn-trans" data-original-title="Activo"><span
                class="{{ $resultado->Activo ? 'favorite-color' : '' }}"><i class="psi-star icon-lg"></i></span></a>

        <div class="btn-group dropdown">
            <a href="#" class="dropdown-toggle btn btn-trans" data-toggle="dropdown" aria-expanded="false"><i
                    class="psi-dot-vertical icon-lg"></i></a>
            <ul class="dropdown-menu dropdown-menu-right" style="">
                <li>
                    <a href="{{ route('alumno.edit', $resultado->alumno) }}"><i
                            class="icon-lg icon-fw psi-pen-5"></i>Editar</a>
                </li>
                @if (user()->administrador())
                    <li>

                        <a href="{{ route('auth.password.reset_user', $resultado) }}"
                            data-original-title="Cambiar contraseña">
                            <i class="icon-lg icon-fw pli-lock"></i> Cambiar contraseña
                        </a>
                    </li>
                    <li class="divider"></li>
                    {{-- }}  <li><a href="#"><i class="icon-lg icon-fw pli-mail"></i> Estado</a>
                  </li>
                  <li><a href="#"><i class="icon-lg icon-fw pli-calendar-4"></i>Ver detalles</a>
                  </li> --}}
                    <li><a href="{{ route('alumno.estado.index', $resultado->alumno) }}"><i
                                class="icon-lg icon-fw pli-lock-user"></i> Estado</a>
                    </li>
                    <li><a href="{{ route('alumno.convalidar.create', $resultado->alumno) }}"><i
                                class="icon-lg icon-fw pli-equalizer"></i> Convalidar</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
    <div class="pad-all">
        <div class="media pad-ver">
            <div class="media-left">
                <a href="#" class="box-inline">
                    <img alt="Foto de perfil" class="img-md img-circle" src="/res/fotos/{{ $resultado->alumno }}.jpg"
                        onerror="{{ 'this.src="' . asset('images/av' . (!$resultado->Varon == 1 ? '6' : '1') . '.png' . '"') }}"></a>
            </div>
            <div class="media-body pad-top">
                <a href="#" class="box-inline">
                    <span class="text-md text-semibold text-main">{{ $resultado->NombreCompleto }}</span>

                    <p class="text-sm">{{ $resultado->alumno }}</p>
                </a>
            </div>
        </div>
        <p class="pad-btm bord-bt text-sm">{{ $resultado->escuela->nombre }}</p>

        <div class="text-center pad-to">
            <div class="btn-group">
                @if (config('settings.matricula') || config('settings.matricula_extemporanea') || user()->administrador())
                    <a href="{{ route('alumno.matricula.index', [$resultado->alumno, config('settings.semestre')]) }}"
                        class="btn btn-sm btn-default"><i class="pli-consulting icon-lg icon-fw"></i> Matrícula</a>
                @endif
                @if (user()->can('puede_realizar_retiro_materias', $resultado->escuela))
                    <a href="{{ route('alumno.matricula.edit', [$resultado->alumno, config('settings.semestre')]) }}"
                        class="btn btn-sm btn-default"><i class="pli-consulting icon-lg icon-fw"></i> Retiro de
                        materias</a>
                @endif
                @if (config('settings.prematricula'))
                    <a href="{{ route('alumno.prematricula.create', [$resultado->alumno, config('settings.semestre')]) }}"
                        class="btn btn-sm btn-default"><i class="pli-consulting icon-lg icon-fw"></i> Prematrícula</a>
                @endif
                <a href="{{ route('alumno.reportes', [$resultado->alumno]) }}" class="btn btn-sm btn-default"><i
                        class="pli-mail icon-lg icon-fw"></i>
                    Reportes</a>
                @if (user()->administrador() || user()->esDirectorEscuela())
                    <!--a href="{{-- route('certificados.alumno.solicitudes.index', [$resultado->alumno]) --}}"
                       class="btn btn-sm btn-default"><i
                                class="pli-pen-5 icon-lg icon-fw"></i>
                        Certificados</a-->
                    <a href="/alumno/{{ $resultado->alumno }}/recibos" class="btn btn-sm btn-default"><i
                            class="pli-pen-5 icon-lg icon-fw"></i>
                        Recibos</a>
                @endif
            </div>
        </div>
    </div>
</div>
