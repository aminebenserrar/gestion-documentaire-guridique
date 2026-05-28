<x-app-layout>
@push('title') Laboratoire — {{ $document->titre }} @endpush
@push('head')
<style>
  .lab{display:grid;grid-template-columns:1.4fr 1fr;gap:18px;min-height:calc(100vh - 64px - 26px - 130px)}
  .pdf-viewer{background:#2A3340;border-radius:14px;display:flex;flex-direction:column;overflow:hidden;border:1px solid #1A2230;min-height:520px}
  .pdf-toolbar{background:#1F2731;color:#fff;padding:10px 14px;display:flex;align-items:center;gap:10px;font-size:12.5px;border-bottom:1px solid #0F1722;flex-wrap:wrap}
  .pdf-toolbar button{background:rgba(255,255,255,.06);color:#fff;border:0;padding:6px 10px;border-radius:6px;cursor:pointer;display:inline-flex;gap:6px;align-items:center;font-size:12px}
  .pdf-stage{flex:1;overflow:auto;display:flex;justify-content:center;padding:24px;background:repeating-linear-gradient(45deg,#3A4756,#3A4756 8px,#2F3B47 8px,#2F3B47 16px)}
  .meta-panel{display:flex;flex-direction:column;gap:14px;overflow-y:auto;padding-right:4px}
  .actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;position:sticky;bottom:0;padding-top:14px;background:linear-gradient(180deg,transparent,var(--slate-100) 30%)}
  .btn-mega{padding:22px;border-radius:14px;border:0;color:#fff;font-weight:700;font-size:15px;letter-spacing:.5px;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:6px;transition:.15s;box-shadow:var(--shadow-md);font-family:inherit;width:100%}
  .btn-mega.ok{background:linear-gradient(180deg,#22C55E,#15803D)}
  .btn-mega.ko{background:linear-gradient(180deg,#EF4444,#B91C1C)}
  .btn-mega:hover{transform:translateY(-2px);box-shadow:var(--shadow-lg)}
  .btn-mega i{width:28px;height:28px}
</style>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Workflow / <a href="'.route('reviews.index').'">Kanban</a> / <b>DOC-'.str_pad($document->id, 5, '0', STR_PAD_LEFT).'</b>',
    'title'  => $document->titre,
    'actions'=> view('partials.status-badge', ['status' => $document->statut])->render()
              . '<span class="chip"><i data-lucide="user" style="width:13px;height:13px"></i> Saisi par '.($document->gestionnaire?->nom ?? '—').'</span>'
])

<div class="lab">
    <div class="pdf-viewer">
        <div class="pdf-toolbar">
            <button><i data-lucide="chevron-left" style="width:14px;height:14px"></i></button>
            <span style="color:#A8B5C8">Page <b style="color:#fff">1</b></span>
            <button><i data-lucide="chevron-right" style="width:14px;height:14px"></i></button>
            @if ($document->cheminFichier)
                <a href="{{ route('documents.download', $document) }}" style="margin-left:auto;background:rgba(255,255,255,.06);color:#fff;border:0;padding:6px 10px;border-radius:6px;cursor:pointer;display:inline-flex;gap:6px;align-items:center;font-size:12px;text-decoration:none"><i data-lucide="download" style="width:14px;height:14px"></i> Télécharger</a>
            @endif
        </div>
        <div class="pdf-stage">
            @if ($document->cheminFichier)
                <iframe src="{{ route('documents.download', $document) }}#toolbar=0" style="width:100%;height:100%;border:0;background:#fff;border-radius:4px"></iframe>
            @else
                <div style="background:#fff;width:520px;min-height:680px;padding:60px;color:#222;font-size:13px;line-height:1.7">
                    <h2 style="text-align:center;margin:0 0 20px">{{ $document->titre }}</h2>
                    <p style="color:#666"><i>Aucun fichier joint à ce document.</i></p>
                    <p>{!! nl2br(e($document->description)) !!}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="meta-panel">
        <div class="card">
            <div class="card-header"><h3>Métadonnées</h3><div class="sub">DOC-{{ str_pad($document->id, 5, '0', STR_PAD_LEFT) }}</div></div>
            <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px">
                <div><div class="muted" style="font-size:11px;text-transform:uppercase">Type</div><div><span class="chip">{{ $document->type ?? '—' }}</span></div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase">Date saisie</div><div>{{ optional($document->dateCreation)->format('d/m/Y H:i') }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase">Gestionnaire</div><div>{{ $document->gestionnaire?->nom ?? '—' }}</div></div>
                <div><div class="muted" style="font-size:11px;text-transform:uppercase">Client</div><div>{{ $document->client?->nom ?? '—' }}</div></div>
                @if ($document->description)
                    <div style="grid-column:1/-1"><div class="muted" style="font-size:11px;text-transform:uppercase">Description</div><p style="margin:6px 0 0">{{ $document->description }}</p></div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Vérifications de conformité</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px;font-size:13px">
                <div><i data-lucide="check-circle-2" style="width:16px;height:16px;color:var(--green-500);vertical-align:-3px"></i> Document saisi par un gestionnaire identifié</div>
                <div><i data-lucide="check-circle-2" style="width:16px;height:16px;color:var(--green-500);vertical-align:-3px"></i> Type renseigné</div>
                <div><i data-lucide="{{ $document->cheminFichier ? 'check-circle-2' : 'alert-triangle' }}" style="width:16px;height:16px;color:{{ $document->cheminFichier ? 'var(--green-500)' : 'var(--amber-500)' }};vertical-align:-3px"></i> Fichier numérique attaché</div>
                <div><i data-lucide="alert-triangle" style="width:16px;height:16px;color:var(--amber-500);vertical-align:-3px"></i> Conformité métier — à valider</div>
            </div>
        </div>

        <form method="POST" action="{{ route('reviews.approve', $document) }}" class="actions" style="margin-top:0">
            @csrf
            <input type="hidden" name="commentaire" value="">
            <button class="btn-mega ok" type="submit" formaction="{{ route('reviews.approve', $document) }}"><i data-lucide="shield-check"></i> VALIDER LA CONFORMITÉ</button>
            <button class="btn-mega ko" type="submit" formaction="{{ route('reviews.reject', $document) }}"
                    onclick="this.form.action=this.getAttribute('formaction');var c=prompt('Motif du rejet (optionnel) :');if(c!==null){this.form.commentaire.value=c;return true;}return false;">
                <i data-lucide="x-octagon"></i> REJETER LE DOCUMENT
            </button>
        </form>
    </div>
</div>
</x-app-layout>
