<div class="card h-100 profile-widget">
    <div class="profile-cover"></div>
    <div class="card-body pt-0">
        <div class="profile-header">
            <img alt="Profile Picture" class="profile-avatar" src="/images/av7.png" width="96" height="96">
            @unless(user()->esConsultas())
                <a href="{{ route('trabajador.edit', $trabajador->Trabajador) }}" class="btn btn-sm btn-success" title="Modificar">
                    <i class="pli-pen-5"></i>
                </a>
            @endunless
        </div>

        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="pli-teacher text-primary"></i>
            <h5 class="mb-0">{{ encode($trabajador->NombreCompleto) }}</h5>
        </div>
        <p class="text-muted mb-3 d-flex align-items-center gap-2">
            <i class="pli-building"></i>
            <span>{{ $trabajador->departamento->nombre }}</span>
        </p>

        <div class="row g-2">
            <div class="col-12 col-sm-6">
                <div class="profile-stat">
                    <span class="profile-stat__label"><i class="pli-check me-1"></i>Condición</span>
                    <span class="profile-stat__value">{{ $trabajador->condicion ? encode($trabajador->condicion->Descripcion) : 'No definido' }}</span>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <div class="profile-stat">
                    <span class="profile-stat__label"><i class="pli-clock me-1"></i>Dedicación</span>
                    <span class="profile-stat__value">{{ $trabajador->dedicacion ? encode($trabajador->dedicacion->Descripcion) : 'No definido' }}</span>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <div class="profile-stat">
                    <span class="profile-stat__label"><i class="pli-bookmark me-1"></i>Categoría</span>
                    <span class="profile-stat__value">{{ $trabajador->categoria ? encode($trabajador->categoria->Descripcion) : 'No definido' }}</span>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <div class="profile-stat">
                    <span class="profile-stat__label"><i class="pli-id-card me-1"></i>Cargo</span>
                    <span class="profile-stat__value">{{ $trabajador->cargo ? encode($trabajador->cargo->Descripcion) : 'No definido' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>