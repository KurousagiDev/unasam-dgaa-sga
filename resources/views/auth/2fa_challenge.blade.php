@extends('layouts.nifty3.auth')
@section('content')
    <div class="card border-0 bg-light">
        <div class="card-body p-3">
            <h6 class="card-title text-muted mb-3">Verificación 2FA</h6>
            <p class="small text-muted mb-3">Ingresa el código de tu app autenticadora para continuar.</p>

            <form method="POST" action="/2fa/challenge">
                {!! csrf_field() !!}

                <div class="mb-3">
                    <label class="text-uppercase small">Código (6 dígitos)</label>
                    <input type="text" name="code" maxlength="6" autocomplete="one-time-code" autofocus
                           class="form-control form-control-sm" placeholder="000000"
                           inputmode="numeric" pattern="[0-9]*">
                    @if ($errors->has('code'))
                        <div class="text-danger small mt-1">{{ $errors->first('code') }}</div>
                    @endif
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember_device" value="1" id="remember_device" class="form-check-input">
                    <label for="remember_device" class="form-check-label small">Recordar este dispositivo (30 días)</label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Continuar</button>
                </div>
            </form>
        </div>
    </div>
@endsection
