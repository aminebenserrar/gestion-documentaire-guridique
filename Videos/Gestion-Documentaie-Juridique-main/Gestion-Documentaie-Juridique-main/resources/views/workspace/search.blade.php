<x-app-layout>
@push('title') Recherche globale @endpush

@include('partials.page-title', [
    'crumbs' => 'Espace de travail / <b>Recherche globale</b>',
    'title' => $term !== '' ? 'Resultats pour "'.$term.'"' : 'Recherche globale',
    'actions' => '<a href="'.route('dashboard').'" class="btn btn-ghost"><i data-lucide="layout-dashboard"></i> Tableau de bord</a>'
])

<div class="card">
    <div class="card-header">
        <h3>Documents</h3>
        <div class="sub">{{ $documents->count() }} resultat(s)</div>
    </div>

    @if ($term === '')
        <div style="padding:48px;text-align:center;color:var(--slate-500)">
            <i data-lucide="search" style="width:40px;height:40px;margin-bottom:10px"></i>
            <div>Saisissez un terme dans l omnisearch pour lancer une recherche.</div>
        </div>
    @elseif ($documents->isEmpty())
        <div style="padding:48px;text-align:center;color:var(--slate-500)">
            <i data-lucide="search-x" style="width:40px;height:40px;margin-bottom:10px"></i>
            <div>Aucun document accessible ne correspond a cette recherche.</div>
        </div>
    @else
        <div style="display:flex;flex-direction:column">
            @foreach ($documents as $document)
                <a href="{{ route('documents.show', $document) }}" style="display:flex;gap:16px;padding:18px 22px;border-bottom:1px solid var(--slate-200);text-decoration:none;color:inherit">
                    <div class="thumb"></div>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px">
                            <span class="cell-id">DOC-{{ str_pad($document->id, 5, '0', STR_PAD_LEFT) }}</span>
                            @include('partials.status-badge', ['status' => $document->statut])
                            <span class="chip">{{ $document->type ?? '-' }}</span>
                        </div>
                        <div style="font-weight:700;color:var(--navy-900)">{{ $document->titre }}</div>
                        @if ($document->description)
                            <div class="muted" style="margin-top:6px;font-size:13px">{{ \Illuminate\Support\Str::limit($document->description, 180) }}</div>
                        @endif
                        <div class="muted" style="margin-top:8px;font-size:12px">
                            Cree le {{ optional($document->dateCreation)->format('d/m/Y H:i') }}
                            @if ($document->client)
                                · Client : {{ $document->client->nom }}
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
</x-app-layout>
