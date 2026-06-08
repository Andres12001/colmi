<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo ticket de soporte - Colmi CV</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Inter', Arial, sans-serif; background-color: #f8fafc; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 32px 16px; }
        .card { background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #2563eb, #1d4ed8); padding: 36px 40px; text-align: center; }
        .header img { height: 48px; width: auto; filter: brightness(0) invert(1); }
        .header h1 { margin: 20px 0 0; color: #ffffff; font-size: 22px; font-weight: 700; }
        .header p { margin: 8px 0 0; color: #bfdbfe; font-size: 14px; }
        .body { padding: 36px 40px; }
        .badge { display: inline-block; background: #fef9c3; color: #a16207; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 999px; margin-bottom: 20px; }
        .body h2 { margin: 0 0 8px; font-size: 18px; font-weight: 700; color: #0f172a; }
        .body p { margin: 0 0 24px; font-size: 15px; color: #475569; line-height: 1.6; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
        .data-table tr { border-bottom: 1px solid #f1f5f9; }
        .data-table tr:last-child { border-bottom: none; }
        .data-table td { padding: 12px 0; font-size: 14px; vertical-align: top; }
        .data-table td:first-child { color: #64748b; font-weight: 500; width: 35%; }
        .data-table td:last-child { color: #0f172a; font-weight: 600; }
        .message-box { background: #f8fafc; border-left: 4px solid #2563eb; border-radius: 0 8px 8px 0; padding: 16px 20px; margin-bottom: 28px; font-size: 14px; color: #334155; line-height: 1.7; white-space: pre-wrap; }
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
                <h1>Nuevo ticket de soporte</h1>
                <p>{{ now()->format('d/m/Y H:i') }} (hora del servidor)</p>
            </div>

            <div class="body">
                <span class="badge">🎫 Ticket #{{ $ticket->id }}</span>
                <h2>{{ $ticket->subject }}</h2>
                <p>Un usuario ha abierto un nuevo ticket de soporte. Revísalo y responde desde el panel de administración.</p>

                <table class="data-table">
                    <tr>
                        <td>Usuario</td>
                        <td>{{ $ticket->user->name }}</td>
                    </tr>
                    <tr>
                        <td>Correo</td>
                        <td>{{ $ticket->user->email }}</td>
                    </tr>
                    <tr>
                        <td>País</td>
                        <td>{{ $ticket->user->country ?? 'No especificado' }}</td>
                    </tr>
                    <tr>
                        <td>Fecha</td>
                        <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td>Plan</td>
                        <td>{{ $ticket->user->currentPlan()?->name ?? 'Gratuito' }}</td>
                    </tr>
                </table>

                <p style="margin-bottom: 12px; font-size: 14px; font-weight: 600; color: #374151;">Mensaje del usuario:</p>
                <div class="message-box">{{ $ticket->message }}</div>

                <a href="{{ config('app.url') }}/admin/tickets/{{ $ticket->id }}" class="btn">
                    Ver y responder ticket
                </a>
            </div>

            <div class="footer">
                <p>Este correo es automático. Gestiona todos los tickets en el <a href="{{ config('app.url') }}/admin/tickets">panel de administración</a>.</p>
                <p style="margin-top: 8px;">&copy; {{ date('Y') }} Colmi CV &mdash; <a href="{{ config('app.url') }}">colmi.cl</a></p>
            </div>
        </div>
    </div>
</body>
</html>
