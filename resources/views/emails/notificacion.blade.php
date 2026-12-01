<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
</head>
<body style="margin:0; padding:0; background-color:#020617; font-family: Arial, Helvetica, sans-serif; color:#e2e8f0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#020617; padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:580px; background-color:#0f172a; border:1px solid #1e293b; border-radius:20px; overflow:hidden;">
                    <!-- CABECERA -->
                    <tr>
                        <td style="padding:28px 32px; background:linear-gradient(135deg, #064e3b 0%, #0f172a 100%); border-bottom:1px solid #1e293b;">
                            <span style="display:inline-block; padding:4px 12px; border-radius:999px; background-color:rgba(16,185,129,0.2); color:#34d399; font-size:11px; font-weight:bold; letter-spacing:1px; text-transform:uppercase;">
                                VoluntMatch Cusco • Proyección Social
                            </span>
                            <h1 style="margin:12px 0 0 0; font-size:22px; color:#ffffff; line-height:1.3;">
                                {{ $titulo }}
                            </h1>
                        </td>
                    </tr>

                    <!-- CUERPO -->
                    <tr>
                        <td style="padding:28px 32px; font-size:15px; line-height:1.6; color:#cbd5e1;">
                            <p style="margin-top:0;">Hola, <strong style="color:#ffffff;">{{ $nombreDestinatario }}</strong>:</p>
                            
                            <p style="margin:16px 0;">{!! nl2br(e($mensajePrincipal)) !!}</p>

                            @if($detalleExtra)
                                <div style="margin:20px 0; padding:16px; background-color:#020617; border-left:4px solid #10b981; border-radius:10px; font-size:13px; color:#94a3b8;">
                                    {!! nl2br(e($detalleExtra)) !!}
                                </div>
                            @endif

                            @if($textoBoton && $urlBoton)
                                <div style="margin:28px 0 8px 0; text-align:center;">
                                    <a href="{{ $urlBoton }}" style="display:inline-block; padding:14px 28px; background-color:#10b981; color:#020617; font-weight:bold; font-size:14px; text-decoration:none; border-radius:12px;">
                                        {{ $textoBoton }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>

                    <!-- PIE DE PÁGINA -->
                    <tr>
                        <td style="padding:18px 32px; background-color:#020617; border-top:1px solid #1e293b; text-align:center; font-size:11px; color:#64748b;">
                            Este es un mensaje automático de la plataforma <strong>VoluntMatch Cusco</strong>.<br>
                            Por favor, no respondas directamente a este correo.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>