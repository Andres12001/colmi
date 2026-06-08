<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colmi CV - Sitio en Mantenimiento</title>
    <meta name="description" content="Colmi CV está en mantenimiento. Volveremos pronto con mejoras increíbles.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary-50: #eff6ff; --primary-100: #dbeafe; --primary-200: #bfdbfe;
            --primary-400: #60a5fa; --primary-500: #3b82f6; --primary-600: #2563eb; --primary-700: #1d4ed8;
            --purple-400: #a78bfa; --purple-500: #7c3aed; --pink-500: #ec4899;
        }
        body {
            min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-family: 'Inter', system-ui, sans-serif; background: #ffffff; color: #1f2937;
            -webkit-font-smoothing: antialiased; overflow: hidden; position: relative;
        }
        body::before {
            content: ''; position: absolute; inset: 0;
            background-image:
                radial-gradient(at 40% 20%, rgba(37,99,235,0.08) 0px, transparent 50%),
                radial-gradient(at 80% 0%, rgba(124,58,237,0.08) 0px, transparent 50%),
                radial-gradient(at 0% 50%, rgba(236,72,153,0.06) 0px, transparent 50%),
                radial-gradient(at 80% 80%, rgba(37,99,235,0.05) 0px, transparent 50%);
            z-index: 0;
        }
        .orb { position: absolute; border-radius: 50%; filter: blur(80px); z-index: 0; }
        .orb-1 { width: 400px; height: 400px; background: rgba(37,99,235,0.12); top: -100px; left: -100px; animation: float 8s ease-in-out infinite; }
        .orb-2 { width: 500px; height: 500px; background: rgba(124,58,237,0.08); bottom: -150px; right: -150px; animation: float 8s ease-in-out 3s infinite; }
        .orb-3 { width: 300px; height: 300px; background: rgba(236,72,153,0.06); top: 50%; left: 60%; animation: float 10s ease-in-out 1.5s infinite; }
        .dots-bg { position: absolute; inset: 0; background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 24px 24px; opacity: 0.4; z-index: 0; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-25px); } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes spinSlow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .container { position: relative; z-index: 1; text-align: center; max-width: 640px; width: 90%; padding: 20px 20px; }
        .logo { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 24px; animation: slideUp 0.6s ease-out forwards; }
        .logo-icon { width: 44px; height: 44px; background: linear-gradient(135deg, var(--primary-500), var(--primary-700)); border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px -4px rgba(37,99,235,0.35); }
        .logo-icon i { color: #fff; font-size: 16px; }
        .logo-text { font-size: 24px; font-weight: 900; color: #111827; letter-spacing: -0.025em; }
        .logo-text span { color: var(--primary-600); }
        .badge { display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, var(--primary-50), #f5f3ff); color: var(--primary-700); padding: 8px 20px; border-radius: 100px; font-size: 13px; font-weight: 600; border: 1px solid var(--primary-100); margin-bottom: 20px; animation: slideUp 0.7s ease-out forwards; opacity: 0; animation-delay: 0.1s; }
        .badge-dot { width: 8px; height: 8px; background: #f59e0b; border-radius: 50%; animation: pulse 2s ease-in-out infinite; }
        .icon-wrapper { display: flex; align-items: center; justify-content: center; margin-bottom: 20px; animation: slideUp 0.8s ease-out forwards; opacity: 0; animation-delay: 0.2s; }
        .gear-ring { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-50), #f5f3ff, #fdf2f8); display: flex; align-items: center; justify-content: center; position: relative; }
        .gear-ring::before { content: ''; position: absolute; inset: -2px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-400), var(--purple-400), var(--pink-500)); z-index: -1; opacity: 0.3; animation: spinSlow 12s linear infinite; }
        .gear-ring i { font-size: 40px; background: linear-gradient(135deg, var(--primary-600), var(--purple-500)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        h1 { font-size: 2.5rem; font-weight: 900; line-height: 1.1; letter-spacing: -0.035em; margin-bottom: 12px; color: #111827; animation: slideUp 0.9s ease-out forwards; opacity: 0; animation-delay: 0.3s; }
        .text-gradient { background: linear-gradient(135deg, #2563eb, #7c3aed, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .description { font-size: 1rem; color: #6b7280; line-height: 1.6; max-width: 480px; margin: 0 auto 24px; animation: slideUp 1s ease-out forwards; opacity: 0; animation-delay: 0.4s; }
        .glass-card { background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(229,231,235,0.8); border-radius: 20px; padding: 20px 28px; margin-bottom: 24px; box-shadow: 0 4px 24px -4px rgba(0,0,0,0.06); animation: slideUp 1.1s ease-out forwards; opacity: 0; animation-delay: 0.5s; }
        .progress-label { display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 16px; }
        .progress-label i { color: var(--primary-500); }
        .progress-track { width: 100%; height: 8px; background: #f3f4f6; border-radius: 100px; overflow: hidden; margin-bottom: 20px; }
        .progress-fill { height: 100%; width: 75%; border-radius: 100px; background: linear-gradient(90deg, var(--primary-500), var(--purple-500), var(--pink-500)); background-size: 200% 100%; animation: shimmer 2s ease-in-out infinite; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .features-row { display: flex; justify-content: center; gap: 24px; flex-wrap: wrap; }
        .feature-item { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #6b7280; }
        .feature-item i { color: #22c55e; font-size: 12px; }
        .access-link { animation: slideUp 1.15s ease-out forwards; opacity: 0; animation-delay: 0.55s; margin-bottom: 28px; }
        .access-link a { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: var(--primary-700); text-decoration: none; font-weight: 700; padding: 12px 28px; border-radius: 14px; background: linear-gradient(135deg, var(--primary-50), #f5f3ff); border: 1.5px solid var(--primary-200); transition: all 0.3s ease; }
        .access-link a:hover { background: var(--primary-100); transform: translateY(-2px); box-shadow: 0 8px 20px -4px rgba(37,99,235,0.2); border-color: var(--primary-400); }
        .access-link a i { font-size: 15px; }
        .contact { animation: slideUp 1.2s ease-out forwards; opacity: 0; animation-delay: 0.6s; }
        .contact p { font-size: 14px; color: #9ca3af; margin-bottom: 8px; }
        .contact a { display: inline-flex; align-items: center; gap: 8px; color: var(--primary-600); text-decoration: none; font-size: 14px; font-weight: 600; padding: 10px 24px; border-radius: 14px; background: var(--primary-50); border: 1px solid var(--primary-100); transition: all 0.3s ease; }
        .contact a:hover { background: var(--primary-100); transform: translateY(-2px); box-shadow: 0 8px 20px -4px rgba(37,99,235,0.15); }
        .footer { position: absolute; bottom: 24px; font-size: 13px; color: #d1d5db; z-index: 1; animation: fadeIn 1.5s ease-out forwards; opacity: 0; animation-delay: 0.8s; }
        @media (max-width: 640px) {
            h1 { font-size: 2.2rem; } .description { font-size: 1rem; }
            .gear-ring { width: 100px; height: 100px; } .gear-ring i { font-size: 32px; }
            .glass-card { padding: 20px; } .features-row { gap: 12px; }
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="dots-bg"></div>

    <div class="container">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-file-alt"></i></div>
            <div class="logo-text">Colmi<span>CV</span></div>
        </div>

        <div class="badge">
            <span class="badge-dot"></span>
            Mantenimiento programado
        </div>

        <div class="icon-wrapper">
            <div class="gear-ring"><i class="fas fa-cogs"></i></div>
        </div>

        <h1>Estamos <span class="text-gradient">mejorando</span><br>tu experiencia</h1>

        <p class="description">{{ $message }}</p>

        <div class="glass-card">
            <div class="progress-label"><i class="fas fa-rocket"></i> Progreso de actualización</div>
            <div class="progress-track"><div class="progress-fill"></div></div>
            <div class="features-row">
                <div class="feature-item"><i class="fas fa-check-circle"></i> Nuevas plantillas</div>
                <div class="feature-item"><i class="fas fa-check-circle"></i> IA mejorada</div>
                <div class="feature-item"><i class="fas fa-check-circle"></i> Más rápido</div>
            </div>
        </div>

        <div class="access-link">
            <a href="{{ route('maintenance.access') }}"><i class="fas fa-lock"></i> Acceso autorizado</a>
        </div>

        <div class="contact">
            <p>¿Necesitas ayuda? Contáctanos</p>
            <a href="mailto:contacto@colmi.cl"><i class="fas fa-envelope"></i> contacto@colmi.cl</a>
        </div>
    </div>

    <div class="footer">&copy; {{ date('Y') }} Colmi CV. Todos los derechos reservados.</div>
</body>
</html>
