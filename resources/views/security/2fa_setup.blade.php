<h3>2FA (Authenticator)</h3>

@if (session('status'))
    <div style="color:green">{{ session('status') }}</div>
@endif

@if ($enabled)
    <p><b>Estado:</b> Activado</p>

    <form method="POST" action="/security/2fa/disable">
        {!! csrf_field() !!}
        <button type="submit">Desactivar 2FA</button>
    </form>
@else
    <p><b>Estado:</b> Desactivado</p>
    <p>Escanea este QR con tu app autenticadora y luego ingresa el código para confirmar.</p>

    <div>
        {!! QrCode::size(220)->generate($qrUrl) !!}
    </div>

    <p>Si no puedes escanear, ingresa manualmente este secret: <code>{{ $secret }}</code></p>

    <form method="POST" action="/security/2fa/enable">
        {!! csrf_field() !!}

        <div>
            <label>Código (6 dígitos)</label><br>
            <input type="text" name="code" maxlength="6" autocomplete="one-time-code">
            @if ($errors->has('code'))
                <div style="color:red">{{ $errors->first('code') }}</div>
            @endif
        </div>

        <div style="margin-top:10px">
            <button type="submit">Activar 2FA</button>
        </div>
    </form>
@endif