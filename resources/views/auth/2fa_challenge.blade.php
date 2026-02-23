<h3>Verificación 2FA</h3>

<form method="POST" action="/2fa/challenge">
    {!! csrf_field() !!}

    <div>
        <label>Código (6 dígitos)</label><br>
        <input type="text" name="code" maxlength="6" autocomplete="one-time-code" autofocus>
        @if ($errors->has('code'))
            <div style="color:red">{{ $errors->first('code') }}</div>
        @endif
    </div>

    <div style="margin-top:10px">
        <label>
            <input type="checkbox" name="remember_device" value="1">
            Recordar este dispositivo (30 días)
        </label>
    </div>

    <div style="margin-top:10px">
        <button type="submit">Continuar</button>
    </div>
</form>