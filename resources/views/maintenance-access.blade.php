<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Autorizado - Colmi CV</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Inter', system-ui, sans-serif; background: #f9fafb;
            background-image:
                radial-gradient(at 40% 20%, rgba(37,99,235,0.06) 0px, transparent 50%),
                radial-gradient(at 80% 0%, rgba(124,58,237,0.06) 0px, transparent 50%);
        }
        .card {
            background: white; border-radius: 20px; padding: 40px; width: 90%; max-width: 420px;
            box-shadow: 0 4px 24px -4px rgba(0,0,0,0.08); border: 1px solid #e5e7eb; text-align: center;
        }
        .logo { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 32px; }
        .logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .logo-icon i { color: #fff; font-size: 14px; }
        .logo-text { font-size: 22px; font-weight: 900; color: #111827; }
        .logo-text span { color: #2563eb; }
        .lock-icon { width: 64px; height: 64px; background: linear-gradient(135deg, #eff6ff, #f5f3ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .lock-icon i { font-size: 24px; color: #2563eb; }
        h2 { font-size: 1.25rem; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #6b7280; margin-bottom: 28px; }
        .form-group { text-align: left; margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        input[type="password"] {
            width: 100%; padding: 12px 16px; border: 1.5px solid #e5e7eb; border-radius: 12px;
            font-size: 14px; font-family: inherit; outline: none; transition: all 0.2s;
        }
        input[type="password"]:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .error { color: #dc2626; font-size: 13px; margin-top: 6px; }
        button {
            width: 100%; padding: 12px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white;
            border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer;
            font-family: inherit; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        button:hover { transform: translateY(-1px); box-shadow: 0 8px 20px -4px rgba(37,99,235,0.35); }
        .back-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 20px; font-size: 13px; color: #6b7280; text-decoration: none; }
        .back-link:hover { color: #2563eb; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-file-alt"></i></div>
            <div class="logo-text">Colmi<span>CV</span></div>
        </div>

        <div class="lock-icon"><i class="fas fa-shield-alt"></i></div>
        <h2>Acceso Autorizado</h2>
        <p class="subtitle">Ingresa la contraseña para acceder al sitio durante el mantenimiento.</p>

        <form method="POST" action="{{ route('maintenance.access') }}">
            @csrf
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Ingresa la contraseña" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"><i class="fas fa-unlock"></i> Acceder</button>
        </form>

        <a href="/" class="back-link"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</body>
</html>
