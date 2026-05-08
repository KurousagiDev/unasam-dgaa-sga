@extends('auth.main')
@section('form')
    <div class="cls-content" style="max-width: 760px; margin: 0 auto; padding: 30px 15px;">
        <div style="
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.14);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        ">
            <div style="
                background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%);
                padding: 28px 30px;
                color: #fff;
            ">
                <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: 1px; opacity: .95;">
                    INFORMACION DE AUTENTICACION
                </p>
                <h1 style="margin: 8px 0 0; font-size: 48px; line-height: 1; font-weight: 800;">
                    401
                </h1>
            </div>

            <div style="padding: 26px 30px 30px;">
                <h2 style="margin: 0 0 10px; color: #111827; font-size: 24px; font-weight: 700;">
                    Sesión pendiente
                </h2>
                <p style="margin: 0 0 18px; color: #4b5563; font-size: 15px; line-height: 1.6;">
                    Su sesion no esta activa. Intente iniciar sesión nuevamente en unos minutos.
                </p>

                @if(!empty($razon))
                    <div style="
                        margin-bottom: 22px;
                        background: #eff6ff;
                        border: 1px solid #bfdbfe;
                        color: #1e3a8a;
                        border-radius: 10px;
                        padding: 12px 14px;
                        font-size: 14px;
                    ">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        {!! encode($razon) !!}
                    </div>
                @elseif(!empty($exception) && $exception->getMessage())
                    <div style="
                        margin-bottom: 22px;
                        background: #eff6ff;
                        border: 1px solid #bfdbfe;
                        color: #1e3a8a;
                        border-radius: 10px;
                        padding: 12px 14px;
                        font-size: 14px;
                    ">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        {{ encode($exception->getMessage()) }}
                    </div>
                @endif

                <a href="{{ url('/') }}" class="btn btn-info" style="
                    border-radius: 999px;
                    padding: 10px 22px;
                    font-weight: 600;
                    text-decoration: none;
                    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.28);
                    color: #fff;
                ">
                    <i class="fa fa-home" aria-hidden="true"></i>
                    Ir a la pagina principal
                </a>
            </div>
        </div>
    </div>
@endsection