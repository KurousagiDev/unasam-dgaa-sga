<div class="row">
    <div class="col-xs-9">
        <p><b>Nombres y apellidos: </b><br>{{ $alumno->NombreCompleto }}</p>
    </div>
</div>
<div class="row">
    <div class="col-xs-4">
        <div class="form-group">
            <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento</label><br>
            {{ \Carbon\Carbon::parse($alumno->FechaNacimiento)->format('d/m/Y') }}
        </div>
    </div>
    <div class="col-xs-3">
        <div class="form-group">
            <label for="sexo" class="control-label">Sexo</label><br>
            {{ $alumno->Varon==0?'Femenino':'Masculino' }}
        </div>
        </d>
    </div>
    <div class="col-xs-5">
        <div class="form-group">
            <label for="lugar_nacimiento" class="control-label">Lugar de nacimiento</label><br>
            {{$ficha->lugar_nacimiento}}
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-4">
        <div class="form-group">
            <label for="direccion" class="control-label">Dirección</label><br>
            {{ $alumno->Direccion }}
        </div>
    </div>
    <div class="col-xs-4">
        <div class="form-group">
            <label for="telefono" class="control-label">Teléfono</label><br>
            {{ $alumno->Telefono }}
        </div>
    </div>
    <div class="col-xs-4">
        <div class="form-group">
            <label for="celular" class="control-label">Celular</label><br>
            {{ $alumno->Celular }}
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-4">
        <div class="form-group">
            <label for="email" class="control-label">Email</label><br>
            {{ utf8_encode($alumno->Email) }}
        </div>
    </div>
    <div class="col-xs-5">
        <div class="form-group">
            <label for="persona_contacto" class="control-label">Persona a contactar en caso de emergencia</label><br>
            {{utf8_encode($ficha->persona_contacto)}}
        </div>
    </div>
    <div class="col-xs-3">
        <div class="form-group">
            <label for="telefono_contacto" class="control-label">Telefono de contacto</label><br>
            {{$ficha->telefono_contacto}}
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12">
        <h5>Situación familiar</h5>
    </div>
</div>
<div class="row">
    <div class="col-xs-12">
        <table class="table table-condensed">
            <thead>
            <tr>
                <th>Familiar</th>
                <th>Nivel de instrucción</th>
                <th>Idiomas</th>
                <th>Telefono</th>
                <th>Estado</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ficha->familiares as $familiar)
                <tr>
                    <td>{{utf8_encode($familiar->nombre_familiar)}}</td>
                    <td>{{$familiar->nivel_instruccion->nombre}}</td>
                    <td>{{implode(',',$familiar->idiomas->pluck('nombre')->toArray())}}</td>
                    <td>{{$familiar->telefono}}</td>
                    <td>{{$familiar->vivo==1?'Vivo':'Fallecido'}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-xs-4">
        <div class="form-group">
            <label for="hermanos" class="control-label">Hermanos</label><br>
            {{$ficha->hermanos}}
        </div>
    </div>
</div>