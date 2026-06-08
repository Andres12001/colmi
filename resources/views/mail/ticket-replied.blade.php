<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respuesta a tu ticket - Colmi CV</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Inter', Arial, sans-serif; background-color: #f8fafc; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 32px 16px; }
        .card { background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #2563eb, #1d4ed8); padding: 36px 40px; text-align: center; }
        .header img { height: 48px; width: auto; filter: brightness(0) invert(1); }
        .header h1 { margin: 20px 0 0; color: #ffffff; font-size: 22px; font-weight: 700; }
        .header p { margin: 8px 0 0; color: #bfdbfe; font-size: 14px; }
        .body { padding: 36px 40px; }
        .badge { display: inline-block; background: #dbeafe; color: #1d4ed8; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 999px; margin-bottom: 20px; }
        .body h2 { margin: 0 0 8px; font-size: 18px; font-weight: 700; color: #0f172a; }
        .body p { margin: 0 0 24px; font-size: 15px; color: #475569; line-height: 1.6; }
        .subject-box { background: #f1f5f9; border-radius: 8px; padding: 12px 16px; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 24px; }
        .subject-box span { font-weight: 400; color: #64748b; font-size: 12px; display: block; margin-bottom: 2px; }
        .message-box { background: #eff6ff; border-left: 4px solid #2563eb; border-radius: 0 8px 8px 0; padding: 16px 20px; margin-bottom: 28px; font-size: 14px; color: #1e3a8a; line-height: 1.7; white-space: pre-wrap; }
        .btn { display: inline-block; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #ffffff !important; text-decoration: none; padding: 14px 28px; border-radius: 10px; font-size: 15px; font-weight: 600; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 40px; text-align: center; }
        .footer p { margin: 0; font-size: 12px; color: #94a3b8; }
        .footer a { color: #3b82f6; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <img src="{{ config('app.url') }}/logo-transparent.png" alt="Colmi CV">
                <h1>Tienes una respuesta</h1>
                <p>{{ now()->format('d/m/Y H:i') }}</p>
            </div>

            <div class="body">
                <span class="badge">💬 Ticket #{{ $ticket->id }}</span>
                <h2>¡Hola, {{ $ticket->user->name }}!</h2>
                <p>El equipo de soporte de Colmi CV ha respondido a tu ticket. Aquí está la respuesta:</p>

                <div class="subject-box">
                    <span>Asunto</span>
                    {{ $ticket->subject }}
                </div>

                <p style="margin-bottom: 12px; font-size: 14px; font-weight: 600; color: #374151;">Respuesta del equipo de soporte:</p>
                <div class="message-box">{{ $reply->message }}</div>

                @if(!$ticket->isClosed())
                <p>Si tienes más dudas puedes responder directamente desde tu panel.</p>
                @else
                <p>Este ticket ha sido cerrado. Si necesitas más ayuda puedes abrir un nuevo ticket.</p>
                @endif

                <a href="{{ config('app.url') }}/tickets/{{ $ticket->id }}" class="btn">
                    Ver mi ticket
                </a>
            </div>

            <div class="footer">
                <p>Recibiste este correo porque tienes un ticket abierto en Colmi CV.</p>
                <p style="margin-top: 8px;">&copy; {{ date('Y') }} Colmi CV &mdash; <a href="{{ config('app.url') }}">colmi.cl</a></p>
            </div>
        </div>
    </div>
</body>
</html>
