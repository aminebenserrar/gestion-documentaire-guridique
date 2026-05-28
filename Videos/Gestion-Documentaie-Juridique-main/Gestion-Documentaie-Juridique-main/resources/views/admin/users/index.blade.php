<x-app-layout>
@push('title') Organigramme & Users @endpush

@include('partials.page-title', [
    'crumbs' => 'Pilotage / <b>Organigramme &amp; Utilisateurs</b>',
    'title'  => $counts['total'].' utilisateurs · '.$counts['roles']->count().' rôles actifs',
    'actions'=> '<a href="'.route('admin.users.create').'" class="btn btn-gold"><i data-lucide="user-plus"></i> Nouvel utilisateur</a>'
])

@php
    $byRole = $users->groupBy(fn ($u) => $u->getRoleNames()->first() ?? '—');
    $rolePill = function ($r) {
        return match ($r) {
            'Administrateur' => 'role-admin',
            'Responsable Juridique' => 'role-juridique',
            'Archiviste' => 'role-archiviste',
            'Gestionnaire de Saisie' => 'role-saisie',
            'Auditeur' => 'role-audit',
            default => 'role-client',
        };
    };
@endphp

<div class="card">
    <div class="card-header"><h3>Hiérarchie des rôles</h3><div class="sub">Tree-view interactive</div></div>
    <div class="card-body">
        <div class="tree">
            <ul style="border:0;padding:0">
                @foreach ($byRole as $roleName => $list)
                    <li>
                        <div class="node {{ $rolePill($roleName) }}">
                            <div class="av">{{ strtoupper(mb_substr($roleName, 0, 2)) }}</div>
                            <div>
                                <div style="font-weight:700">{{ $roleName }}</div>
                                <div class="muted" style="font-size:11px">{{ $list->count() }} utilisateur{{ $list->count() > 1 ? 's' : '' }}</div>
                            </div>
                        </div>
                        <ul>
                            @foreach ($list->take(6) as $u)
                                @php $ini = strtoupper(mb_substr(collect(preg_split('/\s+/', $u->nom))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''), 0, 2)); @endphp
                                <li>
                                    <div class="node {{ $rolePill($roleName) }}">
                                        <div class="av">{{ $ini }}</div>
                                        <div>
                                            <div style="font-weight:600">{{ $u->nom }}</div>
                                            <div class="muted" style="font-size:11px">{{ $u->email }}</div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                            @if ($list->count() > 6)
                                <li><div class="node {{ $rolePill($roleName) }}"><div class="av">+{{ $list->count() - 6 }}</div><div><div style="font-weight:600">Autres utilisateurs</div></div></div></li>
                            @endif
                        </ul>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<div style="height:18px"></div>

<div class="card">
    <div class="card-header">
        <h3>Gestion des accès &amp; mots de passe</h3>
        <div class="sub">{{ $users->count() }} compte{{ $users->count() > 1 ? 's' : '' }}</div>
    </div>
    @if ($users->isEmpty())
        <div style="padding:60px;text-align:center;color:var(--slate-500)">Aucun utilisateur enregistré.</div>
    @else
    <table class="data">
        <thead><tr>
            <th><input type="checkbox"></th><th>Utilisateur</th><th>Rôle</th><th>Email</th><th>ID</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
            @foreach ($users as $u)
                @php
                    $r = $u->getRoleNames()->first() ?? '—';
                    $ini = strtoupper(mb_substr(collect(preg_split('/\s+/', $u->nom))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''), 0, 2));
                @endphp
                <tr>
                    <td><input type="checkbox"></td>
                    <td style="display:flex;gap:10px;align-items:center">
                        <div class="av" style="width:32px;height:32px;border-radius:50%;background:var(--navy-700);color:#fff;display:grid;place-items:center;font-size:11px;font-weight:600">{{ $ini }}</div>
                        <div><div style="font-weight:600">{{ $u->nom }}</div><div class="muted" style="font-size:11px">{{ Str::slug($u->nom) }}</div></div>
                    </td>
                    <td><span class="chip">{{ $r }}</span></td>
                    <td>{{ $u->email }}</td>
                    <td class="cell-id">#{{ $u->id }}</td>
                    <td><span class="badge badge-valide">Actif</span></td>
                    <td>
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-ghost"><i data-lucide="edit-3"></i></a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
</x-app-layout>
