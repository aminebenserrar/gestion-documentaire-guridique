<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>DocPilot · Accueil</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css'])
</head>
<body class="welcome-body">
    <div class="welcome-page" style="min-height:100vh;display:grid;place-items:center;padding:32px 0">
        <section style="width:min(680px,100%);padding:48px;border-radius:28px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);box-shadow:0 28px 60px rgba(0,0,0,.22);text-align:center">
            <img
                src="{{ asset('images/docpilot-logo.png') }}"
                alt="DocPilot"
                style="display:block;width:min(440px,100%);margin:0 auto 22px;border-radius:22px;border:1.5px solid rgba(255,196,94,.28);box-shadow:0 0 0 1px rgba(255,255,255,.05),0 18px 36px rgba(201,162,75,.12)"
            >

            <p style="margin:0 0 10px;color:#F1D189;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase">DocPilot</p>
            <h1 style="margin:0 0 18px;font-family:'Manrope',sans-serif;font-size:54px;line-height:1;letter-spacing:-.05em;color:#fff">Gestion documentaire juridique</h1>
            <p style="margin:0 auto 28px;max-width:560px;color:rgba(255,255,255,.74);font-size:18px;line-height:1.7">
                Plateforme de gestion, validation, archivage et consultation des documents juridiques.
                Connectez-vous pour acceder a votre espace de travail.
            </p>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-gold btn-lg">Ouvrir le dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-gold btn-lg">Se connecter</a>
            @endauth
        </section>
    </div>
</body>
</html>
