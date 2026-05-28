<x-app-layout>
@push('title') {{ $document->titre }} @endpush

@include('partials.page-title', [
    'crumbs' => 'Documents / <b>DOC-'.str_pad($document->id, 5, '0', STR_PAD_LEFT).'</b>',
    'title'  => $document->titre,
    'actions'=> ($document->cheminFichier ? '<a href="'.route('documents.download', $document).'" class="btn btn-ghost"><i data-lucide="download"></i> Télécharger</a>' : '')
              . (auth()->user()->can('update', $document) ? '<a href="'.route('documents.edit', $document).'" class="btn btn-gold"><i data-lucide="edit-3"></i> Modifier</a>' : '')
])

<div class="grid-2" style="grid-template-columns:2fr 1fr">
    <div class="col-flex">
        <div class="card">
            <div class="card-header">
                <h3>Métadonnées</h3>
                @include('partials.status-badge', ['status' => $document->statut])
            </div>
            <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;font-size:13.5px">
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Identifiant</div><div class="cell-id" style="font-size:13px">DOC-{{ str_pad($document->id, 5, '0', STR_PAD_LEFT) }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Type</div><div><span class="chip">{{ $document->type ?? '—' }}</span></div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Date de saisie</div><div>{{ optional($document->dateCreation)->format('d/m/Y H:i') }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Gestionnaire</div><div>{{ $document->gestionnaire?->nom ?? '—' }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Validateur</div><div>{{ $document->responsable?->nom ?? '—' }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Archiviste</div><div>{{ $document->archiviste?->nom ?? '—' }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Client</div><div>{{ $document->client?->nom ?? '—' }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Auditeur</div><div>{{ $document->auditeur?->nom ?? '—' }}</div></div>
                @if ($document->description)
                    <div style="grid-column:1/-1"><div class="muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px">Description</div><p style="margin:6px 0 0">{{ $document->description }}</p></div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Historique des événements</h3><div class="sub">{{ $document->historique->count() }} log{{ $document->historique->count() > 1 ? 's' : '' }}</div></div>
            <div class="card-body">
                @if ($document->historique->isEmpty())
                    <div class="muted" style="text-align:center;padding:14px">Aucun événement enregistré.</div>
                @else
                <div class="timeline">
                    @foreach ($document->historique->sortByDesc('dateHeure') as $log)
                        <div class="step done">
                            <h4>{{ $log->action }}</h4>
                            <div class="time">{{ optional($log->dateHeure)->format('d/m/Y H:i') }} · {{ $log->utilisateur?->nom ?? 'Système' }} · IP {{ $log->adresseIP }}</div>
                            @if ($log->details) <p>{{ $log->details }}</p> @endif
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-flex">
        <div class="card" style="background:linear-gradient(180deg,#FFFBEF,#fff);border-color:var(--gold-500)">
            <div class="card-body" style="text-align:center">
                <i data-lucide="shield-check" style="width:48px;height:48px;color:var(--gold-600);margin-bottom:8px"></i>
                <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gold-600);font-weight:700">Intégrité</div>
                <div style="font-size:13px;color:var(--navy-900);margin-top:6px">
                    @if ($document->statut === 'ARCHIVE') Document scellé &amp; signé @else En cours de cycle @endif
                </div>
            </div>
        </div>

        @if (auth()->user()->can('update', $document))
            <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Supprimer définitivement ce document ?');">
                @csrf @method('DELETE')
                <button class="btn btn-danger" style="width:100%"><i data-lucide="trash-2"></i> Supprimer</button>
            </form>
        @endif
    </div>
</div>
</x-app-layout>
