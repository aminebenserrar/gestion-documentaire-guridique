@php
    $u = auth()->user();
    $role = $u?->rolePrincipal();
    $workspaceUi = $u ? app(\App\Support\WorkspaceUi::class) : null;
    $headerNotifications = $u ? $workspaceUi->notifications($u)->take(5) : collect();
    $notificationCount = $headerNotifications->count();
    $helpLinks = $u ? $workspaceUi->helpLinks($u) : [];
    $roleSlug = match ($role) {
        'Administrateur' => 'admin',
        'Gestionnaire de Saisie' => 'saisie',
        'Responsable Juridique' => 'juridique',
        'Archiviste' => 'archiviste',
        'Auditeur' => 'audit',
        'Client' => 'client',
        default => 'guest',
    };
    $initials = collect(preg_split('/\s+/', trim($u->nom ?? 'GU')))
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
    $initials = strtoupper($initials ?: 'GU');
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@stack('title') · {{ config('app.name', 'DocPilot') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-role="{{ $roleSlug }}">
<div class="app-shell">
    @include('layouts.navigation')

    <div class="main">
        <header class="topbar">
            <form class="omnisearch" method="GET" action="{{ route('workspace.search') }}">
                <input
                    id="workspace-search-input"
                    name="q"
                    value="{{ request()->routeIs('workspace.search') ? request('q') : '' }}"
                    placeholder="Search"
                />
            </form>

            <div class="top-actions">
                <a href="{{ route('dashboard') }}" class="icon-btn" title="Tableau de bord">
                    <i data-lucide="layout-dashboard"></i>
                </a>
                <a href="{{ route('workspace.notifications') }}" class="icon-btn" title="Notifications">
                    <i data-lucide="bell"></i>
                    @if ($notificationCount > 0)
                        <span class="badge-dot"></span>
                    @endif
                </a>
                <button type="button" class="icon-btn" title="Aide" data-help-toggle="true">
                    <i data-lucide="help-circle"></i>
                </button>

                <div class="profile-chip" data-profile-toggle="true" style="position:relative">
                    <div class="avatar">{{ $initials }}</div>
                    <div>
                        <div class="name">{{ $u?->nom ?? 'Invite' }}</div>
                        <div class="role">{{ $role ?? '-' }}</div>
                    </div>
                    <i data-lucide="chevron-down" style="width:14px;height:14px;color:var(--slate-500);margin-left:4px"></i>

                    <div id="profile-menu" class="hidden" style="position:absolute;top:50px;right:0;background:#fff;border:1px solid var(--slate-200);border-radius:10px;box-shadow:var(--shadow-md);min-width:200px;z-index:60;overflow:hidden">
                        <a href="{{ route('profile.edit') }}" style="display:block;padding:10px 14px;text-decoration:none;color:var(--slate-900);font-size:13px;border-bottom:1px solid var(--slate-200)">
                            <i data-lucide="user" style="width:14px;height:14px;vertical-align:-2px"></i> Mon profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0">
                            @csrf
                            <button type="submit" style="width:100%;text-align:left;background:none;border:0;padding:10px 14px;color:var(--red-500);font-size:13px;cursor:pointer;font-family:inherit">
                                <i data-lucide="log-out" style="width:14px;height:14px;vertical-align:-2px"></i> Deconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="page">
            @if (session('success'))
                <div class="card" style="border-left:4px solid var(--green-500);padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;gap:10px;color:#15803D">
                    <i data-lucide="check-circle-2"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="card" style="border-left:4px solid var(--red-500);padding:14px 18px;margin-bottom:18px;color:#B91C1C">
                    <strong><i data-lucide="alert-triangle" style="width:16px;height:16px;vertical-align:-3px"></i> Des erreurs doivent etre corrigees :</strong>
                    <ul style="margin:6px 0 0 22px;padding:0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @isset($header)
                <div class="page-title">{{ $header }}</div>
            @endisset

            {{ $slot }}
        </main>
    </div>
</div>

<aside id="help-drawer" class="side-panel">
    <header>
        <div>
            <div style="font-weight:700;color:var(--navy-900)">Aide rapide</div>
            <div class="muted" style="font-size:12px">Raccourcis et points d entree utiles</div>
        </div>
        <button type="button" class="icon-btn" data-help-close="true"><i data-lucide="x"></i></button>
    </header>
    <div class="body">
        <div class="card" style="margin-bottom:14px">
            <div class="card-body">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                    <div>
                        <div style="font-weight:700;color:var(--navy-900)">Recherche globale</div>
                        <div class="muted" style="font-size:12px">Ctrl + K focalise la barre omnisearch.</div>
                    </div>
                    <span class="chip text-mono">Ctrl + K</span>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:14px">
            <div class="card-header"><h3>Notifications recentes</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
                @forelse ($headerNotifications as $item)
                    <a href="{{ $item['href'] }}" style="display:block;text-decoration:none;color:inherit;padding:10px 12px;border:1px solid var(--slate-200);border-radius:12px;background:var(--slate-100)">
                        <div style="display:flex;justify-content:space-between;gap:10px;align-items:start">
                            <strong style="color:var(--navy-900)">{{ $item['title'] }}</strong>
                            <span class="muted" style="font-size:11px">{{ $item['time'] }}</span>
                        </div>
                        <div class="muted" style="margin-top:4px;font-size:12px">{{ $item['body'] }}</div>
                    </a>
                @empty
                    <div class="muted" style="font-size:12px">Aucune notification exploitable pour le moment.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Actions conseillees</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
                @foreach ($helpLinks as $link)
                    <a href="{{ $link['href'] }}" style="display:block;text-decoration:none;color:inherit;padding:10px 12px;border:1px solid var(--slate-200);border-radius:12px">
                        <div style="font-weight:700;color:var(--navy-900)">{{ $link['title'] }}</div>
                        <div class="muted" style="margin-top:4px;font-size:12px">{{ $link['copy'] }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>

<script>
    if (window.lucide) window.lucide.createIcons();

    document.addEventListener('click', function (event) {
        var menu = document.getElementById('profile-menu');
        var profileToggle = event.target.closest('[data-profile-toggle]');
        var helpDrawer = document.getElementById('help-drawer');
        var helpButton = event.target.closest('[data-help-toggle]');
        var helpClose = event.target.closest('[data-help-close]');

        if (menu && profileToggle && !event.target.closest('#profile-menu')) {
            menu.classList.toggle('hidden');
        } else if (menu && !event.target.closest('#profile-menu')) {
            menu.classList.add('hidden');
        }

        if (helpDrawer && helpButton) {
            helpDrawer.classList.add('open');
        }

        if (helpDrawer && helpClose) {
            helpDrawer.classList.remove('open');
        }

        if (helpDrawer && helpDrawer.classList.contains('open') && !event.target.closest('#help-drawer') && !helpButton) {
            helpDrawer.classList.remove('open');
        }
    });

    document.addEventListener('keydown', function (event) {
        var searchInput = document.getElementById('workspace-search-input');
        var helpDrawer = document.getElementById('help-drawer');
        var menu = document.getElementById('profile-menu');

        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (searchInput) searchInput.focus();
        }

        if (event.key === 'Escape') {
            if (helpDrawer) helpDrawer.classList.remove('open');
            if (menu) menu.classList.add('hidden');
        }
    });
</script>
@stack('scripts')
</body>
</html>
