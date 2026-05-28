<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'DocPilot') }} · Connexion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body{background:#06132A;color:#fff;font-family:'Inter',sans-serif;margin:0;min-height:100vh;display:grid;grid-template-columns:1fr 1fr}
        .left{padding:60px 8% 40px;background:radial-gradient(circle at 80% -10%,rgba(201,162,75,.18),transparent 50%);position:relative;display:flex;flex-direction:column;justify-content:space-between}
        .left .logo{display:flex;align-items:center;gap:12px;font-weight:700;font-size:20px}
        .left h1{font-size:36px;line-height:1.1;letter-spacing:-1px;margin:0 0 14px}
        .left p{color:rgba(255,255,255,.65);font-size:15px;max-width:440px}
        .right{background:#fff;color:var(--slate-900);display:flex;justify-content:center;align-items:center;padding:40px}
        .login-card{width:100%;max-width:420px}
        .login-card h2{font-size:24px;color:var(--navy-900);margin:0 0 6px}
        .login-card .lead{color:var(--slate-500);margin:0 0 26px}
        .field{margin-bottom:14px}
        .field label{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px}
        .field input{width:100%;padding:11px 14px;border:1px solid var(--slate-200);border-radius:10px;font-size:14px;font-family:inherit;outline:none;transition:.15s}
        .field input:focus{border-color:var(--navy-700);box-shadow:0 0 0 4px rgba(19,41,75,.08)}
        .field .err{color:var(--red-500);font-size:12px;margin-top:4px}
        @media (max-width:900px){body{grid-template-columns:1fr}.left{display:none}}
    </style>
</head>
<body>
    <aside class="left">
        <div class="logo">
            <img src="{{ asset('images/docpilot-mark.png') }}" alt="DocPilot" style="width:44px;height:44px;border-radius:12px;object-fit:cover;border:1.5px solid rgba(255,196,94,.38);box-shadow:0 0 0 1px rgba(255,255,255,.06),0 10px 24px rgba(201,162,75,.16)">
            <span>DocPilot</span>
        </div>
        <div>
            <span class="chip" style="background:rgba(201,162,75,.12);border:1px solid rgba(201,162,75,.3);color:var(--gold-500);font-weight:700;letter-spacing:2px">DOCUMENT CONTROL</span>
            <h1 style="margin-top:18px">Bienvenue sur la plateforme.</h1>
            <p>Connectez-vous pour acceder a votre espace selon votre role : admin, saisie, juridique, archiviste, audit ou client.</p>
        </div>
        <div style="font-size:12px;color:rgba(255,255,255,.4)">© {{ date('Y') }} DocPilot · ISO 27001 · eIDAS</div>
    </aside>
    <main class="right">
        <div class="login-card">
            {{ $slot }}
        </div>
    </main>
    <script>lucide.createIcons();</script>
</body>
</html>
