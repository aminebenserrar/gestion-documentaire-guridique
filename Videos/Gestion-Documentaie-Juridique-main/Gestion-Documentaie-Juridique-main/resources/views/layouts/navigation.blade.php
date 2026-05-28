@php
    $user = auth()->user();
    $role = $user?->rolePrincipal();

    $links = [];
    if ($user) {
        $links[] = ['type' => 'item', 'route' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => 'layout-dashboard'];
    }

    $isAdmin = $user?->hasRole('Administrateur');

    if ($isAdmin) {
        $links[] = ['type' => 'section', 'label' => 'Pilotage'];
        $links[] = ['type' => 'item', 'route' => 'admin.command-center', 'label' => 'Command Center', 'icon' => 'gauge-circle'];
        $links[] = ['type' => 'item', 'route' => 'admin.explorer', 'label' => 'Explorateur Global', 'icon' => 'database'];
        $links[] = ['type' => 'item', 'route' => 'admin.users.index', 'label' => 'Organigramme & Users', 'icon' => 'users-round'];
    }

    if ($isAdmin || $user?->hasRole('Gestionnaire de Saisie')) {
        $links[] = ['type' => 'section', 'label' => 'Productivite'];
        $links[] = ['type' => 'item', 'route' => 'documents.index', 'label' => 'Brouillons & Saisies', 'icon' => 'file-stack'];
        $links[] = ['type' => 'item', 'route' => 'documents.upload', 'label' => 'Mass Upload', 'icon' => 'upload-cloud'];
        $links[] = ['type' => 'item', 'route' => 'documents.create', 'label' => 'Nouveau document', 'icon' => 'plus-circle'];
    }

    if ($isAdmin || $user?->hasRole('Responsable Juridique')) {
        $links[] = ['type' => 'section', 'label' => 'Workflow'];
        $links[] = ['type' => 'item', 'route' => 'reviews.index', 'label' => 'Kanban Validation', 'icon' => 'kanban-square'];
        $links[] = ['type' => 'item', 'route' => 'reviews.calendar', 'label' => 'Calendrier Juridique', 'icon' => 'calendar-days'];
    }

    if ($isAdmin || $user?->hasRole('Archiviste')) {
        $links[] = ['type' => 'section', 'label' => 'Coffre-fort'];
        $links[] = ['type' => 'item', 'route' => 'archives.vault', 'label' => 'Le Vault', 'icon' => 'folder-lock'];
        $links[] = ['type' => 'item', 'route' => 'archives.retention', 'label' => 'Plan de Retention', 'icon' => 'timer'];
        $links[] = ['type' => 'item', 'route' => 'archives.index', 'label' => 'Salle de Scellement', 'icon' => 'shield-plus'];
    }

    if ($isAdmin || $user?->hasRole('Auditeur')) {
        $links[] = ['type' => 'section', 'label' => 'Conformite'];
        $links[] = ['type' => 'item', 'route' => 'audit.security', 'label' => 'Security Dashboard', 'icon' => 'shield-alert'];
        $links[] = ['type' => 'item', 'route' => 'audit.index', 'label' => 'Live Audit Trail', 'icon' => 'terminal'];
        $links[] = ['type' => 'item', 'route' => 'audit.reports', 'label' => 'Rapports PDF', 'icon' => 'file-output'];
    }

    if ($isAdmin || $user?->hasRole('Client')) {
        $links[] = ['type' => 'section', 'label' => 'Mon espace'];
        $links[] = ['type' => 'item', 'route' => 'client.documents.index', 'label' => 'Galerie des Dossiers', 'icon' => 'gallery-vertical-end'];
        $links[] = ['type' => 'item', 'route' => 'client.timeline', 'label' => 'Suivi en temps reel', 'icon' => 'milestone'];
    }
@endphp

<aside class="sidebar">
    <div class="brand">
        <img
            src="{{ asset('images/docpilot-mark.png') }}"
            alt="DocPilot"
            style="width:48px;height:48px;border-radius:14px;object-fit:cover;flex:0 0 auto;border:1.5px solid rgba(255,196,94,.38);box-shadow:0 0 0 1px rgba(255,255,255,.06),0 10px 24px rgba(201,162,75,.16)"
        >
        <div>
            <div class="name">DocPilot</div>
            <div class="tag">Doc Control</div>
        </div>
    </div>

    @auth
        <div class="role-pill">
            <span class="dot"></span>
            <div>
                <div style="font-weight:600;color:#fff">{{ $role ?? 'Utilisateur' }}</div>
                <div style="color:rgba(255,255,255,.55);font-size:10.5px;letter-spacing:.6px;text-transform:uppercase">Session active</div>
            </div>
        </div>
    @endauth

    <nav>
        @foreach ($links as $link)
            @if ($link['type'] === 'section')
                <div class="nav-section">{{ $link['label'] }}</div>
            @else
                @php
                    $href = \Illuminate\Support\Facades\Route::has($link['route']) ? route($link['route']) : '#';
                    $active = request()->routeIs($link['route']);
                @endphp
                <a href="{{ $href }}" class="nav-item {{ $active ? 'active' : '' }}">
                    <i data-lucide="{{ $link['icon'] }}"></i>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endif
        @endforeach

        @guest
            <a href="{{ route('login') }}" class="nav-item">
                <i data-lucide="log-in"></i><span>Se connecter</span>
            </a>
        @endguest
    </nav>
</aside>
