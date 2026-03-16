@extends('layouts.nifty3.auth')
@section('content')
    @if (session('status'))
        <div class="alert alert-success mb-3">{{ session('status') }}</div>
    @endif

    @if ($enabled)
        <div class="card border-0 bg-light">
            <div class="card-body p-3">
                <h6 class="card-title text-muted mb-3">Autenticación en dos pasos (2FA)</h6>
                <p class="small text-muted mb-3"><b>Estado:</b> Activado</p>
                <form method="POST" action="/2fa/security/disable">
                    {!! csrf_field() !!}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Desactivar 2FA</button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="card border-0 bg-light">
            <div class="card-body p-3">
                <h6 class="card-title text-muted mb-3">Autenticación en dos pasos (2FA)</h6>
                <p class="small text-muted mb-2"><b>Estado:</b> Desactivado</p>
                <p class="small text-muted mb-3">Escanea el código QR con tu app autenticadora y luego ingresa el código para confirmar.</p>

                <div class="text-center mb-3">
                    {!! QrCode::size(200)->generate($qrUrl) !!}
                </div>

                <p class="small text-muted mb-3">Si no puedes escanear, ingresa manualmente: <code class="small">{{ $secret }}</code></p>

                <form method="POST" action="/2fa/security/enable">
                    {!! csrf_field() !!}
                    <div class="mb-3">
                        <label class="text-uppercase small">Código (6 dígitos)</label>
                        <input type="text" name="code" maxlength="6" autocomplete="one-time-code"
                               class="form-control form-control-sm" placeholder="000000"
                               inputmode="numeric" pattern="[0-9]*">
                        @if ($errors->has('code'))
                            <div class="text-danger small mt-1">{{ $errors->first('code') }}</div>
                        @endif
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-primary btn-sm">Activar 2FA</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
