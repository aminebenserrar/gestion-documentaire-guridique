<x-app-layout>
@push('title') Brouillons & Saisies @endpush

@include('partials.page-title', [
    'crumbs' => 'Productivite / <b>Brouillons &amp; Saisies</b>',
    'title'  => 'Mes documents - '.$documents->count().' affiche(s)',
    'actions'=> '<a href="'.route('documents.upload').'" class="btn btn-ghost"><i data-lucide="upload-cloud"></i> Mass Upload</a>'
              . '<a href="'.route('documents.create').'" class="btn btn-gold"><i data-lucide="plus"></i> Nouveau document</a>'
])

<div style="display:flex;gap:8px;margin-bottom:18px;flex-wrap:wrap">
    <a href="{{ route('documents.index') }}" class="chip" style="text-decoration:none;{{ $activeStatus === null ? 'background:var(--navy-800);color:#fff;border-color:var(--navy-800)' : '' }}">Tous · {{ $counters['total'] }}</a>
    <a href="{{ route('documents.index', ['status' => 'SAISI']) }}" class="chip" style="text-decoration:none;{{ $activeStatus === 'SAISI' ? 'background:var(--navy-800);color:#fff;border-color:var(--navy-800)' : '' }}">Saisis · {{ $counters['saisi'] }}</a>
    <a href="{{ route('documents.index', ['status' => 'VALIDE']) }}" class="chip" style="text-decoration:none;{{ $activeStatus === 'VALIDE' ? 'background:var(--navy-800);color:#fff;border-color:var(--navy-800)' : '' }}">Valides · {{ $counters['valide'] }}</a>
    <a href="{{ route('documents.index', ['status' => 'ARCHIVE']) }}" class="chip" style="text-decoration:none;{{ $activeStatus === 'ARCHIVE' ? 'background:var(--navy-800);color:#fff;border-color:var(--navy-800)' : '' }}">Archives · {{ $counters['archive'] }}</a>
    <a href="{{ route('documents.index', ['status' => 'REJETE']) }}" class="chip" style="text-decoration:none;{{ $activeStatus === 'REJETE' ? 'background:var(--navy-800);color:#fff;border-color:var(--navy-800)' : '' }}">Rejetes · {{ $counters['rejete'] }}</a>
</div>

<div class="card">
    @if ($documents->isEmpty())
        <div style="padding:60px;text-align:center;color:var(--slate-500)">
            <i data-lucide="file-plus" style="width:48px;height:48px;margin-bottom:10px"></i>
            <h3 style="margin:6px 0;color:var(--navy-900)">Aucun document pour ce filtre</h3>
            <p>Essayez un autre statut ou creez un nouveau document.</p>
            <a href="{{ route('documents.create') }}" class="btn btn-gold"><i data-lucide="plus"></i> Creer un document</a>
        </div>
    @else
        @foreach ($documents as $d)
            <div style="display:flex;gap:18px;padding:18px 22px;border-bottom:1px solid var(--slate-200);align-items:flex-start">
                <div class="thumb"></div>
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap">
                        <span class="cell-id">DOC-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</span>
                        @include('partials.status-badge', ['status' => $d->statut])
                        <span class="chip">{{ $d->type ?? '-' }}</span>
                    </div>
                    <h3 style="margin:0 0 4px;font-size:15px;color:var(--navy-900)">{{ $d->titre }}</h3>
                    <div class="muted" style="font-size:12px;margin-bottom:8px">
                        Saisi le {{ optional($d->dateCreation)->format('d/m/Y H:i') }}
                        @if ($d->client)
                            · Client : {{ $d->client->nom }}
                        @endif
                    </div>
                    @if ($d->description)
                        <div style="font-size:12.5px;color:var(--slate-700);max-width:600px">{{ Str::limit($d->description, 180) }}</div>
                    @endif
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <a href="{{ route('documents.show', $d) }}" class="btn btn-ghost"><i data-lucide="eye"></i> Apercu</a>
                    @if ($d->canBeEdited())
                        <a href="{{ route('documents.edit', $d) }}" class="btn btn-navy"><i data-lucide="edit-3"></i> Modifier</a>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
</div>
</x-app-layout>
