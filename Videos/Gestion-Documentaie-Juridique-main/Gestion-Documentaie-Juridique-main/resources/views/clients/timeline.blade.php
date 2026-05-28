<x-app-layout>
@push('title') Suivi du dossier @endpush
@push('head')
<style>
  .feed{max-width:960px;margin:0 auto}
  .summary{background:linear-gradient(135deg,#06132A,#0B1F3A);color:#fff;border-radius:18px;padding:28px;margin-bottom:24px;display:grid;grid-template-columns:1fr auto;gap:20px;align-items:center}
  .summary h2{margin:0 0 4px;font-size:22px}
  .summary .pct{font-size:48px;font-weight:700;color:var(--gold-500);line-height:1}
  .axis{position:relative;display:flex;flex-direction:column;gap:18px}
  .axis::before{content:"";position:absolute;left:34px;top:16px;bottom:16px;width:3px;background:var(--slate-200);border-radius:999px}
  .feed-row{position:relative;display:grid;grid-template-columns:68px minmax(0,1fr);gap:18px;align-items:start}
  .feed-row .ic{position:relative;z-index:1;width:68px;display:flex;justify-content:center;padding-top:18px}
  .feed-row .ic-badge{width:48px;height:48px;border-radius:14px;background:#fff;border:1px solid var(--slate-200);display:grid;place-items:center;color:var(--navy-800);box-shadow:var(--shadow-sm)}
  .feed-row.done .ic-badge{background:linear-gradient(135deg,#22C55E,#15803D);color:#fff;border-color:#15803D}
  .feed-row.current .ic-badge{background:linear-gradient(135deg,var(--gold-500),var(--gold-600));color:#fff;border-color:var(--gold-600)}
  .feed-row.future .ic-badge{background:#fff;color:var(--slate-500);border-style:dashed}
  .feed-row .step{padding:22px 24px;border:1px solid var(--slate-200);border-radius:18px;background:#fff;box-shadow:var(--shadow-sm)}
  .feed-row .step-top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
  .feed-row .step-copy{min-width:0;flex:1 1 420px}
  .feed-row .step-title{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
  .feed-row .step-title h3{margin:0;font-size:15px;line-height:1.35;color:var(--navy-900)}
  .feed-row .when{margin-top:6px;font-size:12px;color:var(--slate-500);line-height:1.5}
  .feed-row p{margin:12px 0 0;color:var(--slate-700);font-size:13px;line-height:1.7}
  .state-pill{display:inline-flex;align-items:center;justify-content:center;white-space:nowrap;min-height:38px;padding:0 14px;border-radius:999px;border:1px solid var(--slate-200);font-size:12px;font-weight:600}
  .state-pill.done{background:var(--green-100);color:#15803D;border-color:#BBF7D0}
  .state-pill.current{background:var(--gold-100);color:var(--gold-700);border-color:#F1D189}
  .state-pill.future{background:var(--slate-100);color:var(--slate-700)}
  @media (max-width: 720px){
    .summary{grid-template-columns:1fr}
    .axis::before{left:24px}
    .feed-row{grid-template-columns:48px minmax(0,1fr);gap:14px}
    .feed-row .ic{width:48px;padding-top:16px}
    .feed-row .ic-badge{width:40px;height:40px;border-radius:12px}
    .feed-row .step{padding:18px}
  }
</style>
@endpush

@if (! $document)
    @include('partials.page-title', ['crumbs' => 'Mon espace / <b>Suivi</b>', 'title' => 'Aucun dossier disponible'])
    <div class="card" style="padding:80px;text-align:center;color:var(--slate-500)">
        <i data-lucide="folder-x" style="width:48px;height:48px;margin-bottom:12px"></i>
        <p>Aucun dossier ne vous est attribue pour le moment.</p>
        <a href="{{ route('client.documents.index') }}" class="btn btn-gold">Retour a la galerie</a>
    </div>
@else
@php
    $steps = [
        [
            'icon' => 'upload',
            'state' => $document->gestionnaire ? 'done' : 'future',
            'title' => 'Document saisi',
            'when' => optional($document->dateCreation)->format('d M Y - H:i'),
            'desc' => 'Le document a ete numerise, indexe et depose dans la file de validation.',
            'actor' => $document->gestionnaire?->nom,
            'badge' => 'SAISI',
        ],
        [
            'icon' => 'shield-check',
            'state' => in_array($document->statut, ['VALIDE', 'ARCHIVE', 'REJETE'], true) ? 'done' : 'future',
            'title' => $document->statut === 'REJETE' ? 'Document rejete par le Responsable Juridique' : 'Valide par le Responsable Juridique',
            'when' => $document->responsable ? 'recent' : 'a venir',
            'desc' => $document->statut === 'REJETE'
                ? 'Le document a ete retourne pour correction avant validation finale.'
                : 'Le Responsable Juridique a verifie la conformite de l ensemble des clauses.',
            'actor' => $document->responsable?->nom,
            'badge' => $document->statut === 'REJETE' ? 'REJETE' : 'VALIDE',
        ],
        [
            'icon' => 'lock',
            'state' => $document->statut === 'ARCHIVE' ? 'done' : ($document->statut === 'VALIDE' ? 'current' : 'future'),
            'title' => $document->statut === 'ARCHIVE' ? 'Scellement numerique effectue' : 'Archivage en cours',
            'when' => $document->archiviste ? 'recent' : 'a venir',
            'desc' => 'Horodatage RFC 3161, signature eIDAS qualifiee, hash SHA-256 et verrou WORM.',
            'actor' => $document->archiviste?->nom,
            'badge' => 'ARCHIVE',
        ],
        [
            'icon' => 'bell',
            'state' => $document->statut === 'ARCHIVE' ? 'done' : 'future',
            'title' => 'Notification envoyee',
            'when' => 'auto',
            'desc' => 'Un email vous a ete envoye pour vous informer que le document est consultable.',
            'actor' => 'Systeme DocPilot',
            'badge' => null,
        ],
    ];

    $progress = match ($document->statut) {
        'SAISI' => 25,
        'VALIDE' => 65,
        'ARCHIVE' => 100,
        'REJETE' => 50,
        default => 10,
    };

    $stateLabels = [
        'done' => 'Fait',
        'current' => 'En cours',
        'future' => 'A venir',
    ];
@endphp

@include('partials.page-title', [
    'crumbs' => 'Mon espace / <a href="'.route('client.documents.index').'">Galerie</a> / <b>DOSSIER '.str_pad($document->id, 5, '0', STR_PAD_LEFT).'</b>',
    'title'  => 'Suivi en temps reel - ou en est mon dossier ?',
    'actions'=> '<a href="'.route('client.documents.index').'" class="btn btn-ghost"><i data-lucide="arrow-left"></i> Galerie</a>'
              . ($document->cheminFichier ? '<a href="'.route('documents.download', $document).'" class="btn btn-gold"><i data-lucide="download"></i> Telecharger</a>' : '')
])

<div class="summary">
    <div>
        <div style="font-size:11px;letter-spacing:2px;color:var(--gold-500);text-transform:uppercase;font-weight:700;margin-bottom:6px">Dossier {{ str_pad($document->id, 5, '0', STR_PAD_LEFT) }}</div>
        <h2>{{ $document->titre }}</h2>
        <div style="color:rgba(255,255,255,.65);font-size:13px;margin-top:6px">{{ $document->type ?? '-' }} - saisi le {{ optional($document->dateCreation)->format('d/m/Y') }}</div>
        <div style="display:flex;gap:8px;margin-top:14px;flex-wrap:wrap">
            <span class="chip" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.15);color:#fff"><i data-lucide="user" style="width:13px;height:13px"></i> {{ $document->responsable?->nom ?? 'Conseiller a venir' }}</span>
            <span class="chip" style="background:rgba(201,162,75,.18);border-color:var(--gold-500);color:var(--gold-500)"><i data-lucide="shield-check" style="width:13px;height:13px"></i> Scellement eIDAS</span>
        </div>
    </div>
    <div style="text-align:center">
        <div class="pct">{{ $progress }}%</div>
        <div style="font-size:11px;letter-spacing:2px;color:rgba(255,255,255,.6)">AVANCEMENT</div>
    </div>
</div>

<div class="feed axis">
    @foreach ($steps as $step)
        <div class="feed-row {{ $step['state'] }}">
            <div class="ic">
                <div class="ic-badge">
                    <i data-lucide="{{ $step['icon'] }}"></i>
                </div>
            </div>
            <div class="step">
                <div class="step-top">
                    <div class="step-copy">
                        <div class="step-title">
                            <h3>{{ $step['title'] }}</h3>
                            @if ($step['badge'])
                                @include('partials.status-badge', ['status' => $step['badge']])
                            @endif
                        </div>
                        <div class="when">
                            {{ $step['when'] }}
                            @if ($step['actor'])
                                - {{ $step['actor'] }}
                            @endif
                        </div>
                    </div>
                    <span class="state-pill {{ $step['state'] }}">{{ $stateLabels[$step['state']] }}</span>
                </div>
                <p>{{ $step['desc'] }}</p>
            </div>
        </div>
    @endforeach

    @foreach ($document->historique->sortBy('dateHeure') as $log)
        <div class="feed-row done">
            <div class="ic">
                <div class="ic-badge">
                    <i data-lucide="history"></i>
                </div>
            </div>
            <div class="step">
                <div class="step-top">
                    <div class="step-copy">
                        <div class="step-title">
                            <h3>{{ $log->action }}</h3>
                        </div>
                        <div class="when">{{ optional($log->dateHeure)->format('d/m/Y H:i') }} - {{ $log->utilisateur?->nom ?? 'Systeme' }}</div>
                    </div>
                    <span class="state-pill done">Trace</span>
                </div>
                @if ($log->details)
                    <p>{{ $log->details }}</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endif
</x-app-layout>
