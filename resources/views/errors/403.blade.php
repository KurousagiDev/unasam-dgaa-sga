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
                background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
                padding: 28px 30px;
                color: #fff;
            ">
                <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: 1px; opacity: .95;">
                    ERROR DE AUTORIZACION
                </p>
                <h1 style="margin: 8px 0 0; font-size: 48px; line-height: 1; font-weight: 800;">
                    403
                </h1>
            </div>

            <div style="padding: 26px 30px 30px;">
                <h2 style="margin: 0 0 10px; color: #111827; font-size: 24px; font-weight: 700;">
                    Acceso denegado
                </h2>
                <p style="margin: 0 0 18px; color: #4b5563; font-size: 15px; line-height: 1.6;">
                    No tiene permisos para visualizar esta pagina. Si considera que esto es un error,
                    contacte al administrador del sistema.
                </p>

                @if(!empty($exception) && $exception->getMessage())
                    <div style="
                        margin-bottom: 22px;
                        background: #fef2f2;
                        border: 1px solid #fecaca;
                        color: #991b1b;
                        border-radius: 10px;
                        padding: 12px 14px;
                        font-size: 14px;
                    ">
                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                        {{ $exception->getMessage() }}
                    </div>
                @endif

                <a href="{{ url('/') }}" class="btn btn-danger" style="
                    border-radius: 999px;
                    padding: 10px 22px;
                    font-weight: 600;
                    text-decoration: none;
                    box-shadow: 0 8px 20px rgba(220, 38, 38, 0.28);
                ">
                    <i class="fa fa-home" aria-hidden="true"></i>
                    Volver a la pagina principal
                </a>
            </div>
        </div>
    </div>
@endsection