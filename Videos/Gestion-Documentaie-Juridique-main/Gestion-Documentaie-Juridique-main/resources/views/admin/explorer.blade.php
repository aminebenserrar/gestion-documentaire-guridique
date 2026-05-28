<x-app-layout>
@push('title') Explorateur Global @endpush

@include('partials.page-title', [
    'crumbs' => 'Pilotage / <b>Explorateur Global des Archives</b>',
    'title'  => number_format(\App\Models\Document::count()).' documents — vue forensique complète',
    'actions'=> '<a href="'.route('admin.explorer.export', request()->query()).'" class="btn btn-ghost"><i data-lucide="download"></i> CSV</a>'
              . '<a href="'.route('admin.command-center').'" class="btn btn-gold"><i data-lucide="gauge-circle"></i> Command Center</a>'
])

<div class="card">
    <form method="GET" action="{{ route('admin.explorer') }}" class="filter-bar">
        <div class="field"><i data-lucide="calendar" style="width:14px;height:14px"></i><input type="date" name="from" value="{{ request('from') }}"></div>
        <div class="field"><i data-lucide="calendar" style="width:14px;height:14px"></i><input type="date" name="to" value="{{ request('to') }}"></div>
        <div class="field"><i data-lucide="folder" style="width:14px;height:14px"></i>
            <select name="type">
                <option value="">Type — Tous</option>
                @foreach ($types as $t)
                    <option value="{{ $t }}" @selected(request('type')===$t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><i data-lucide="circle" style="width:14px;height:14px"></i>
            <select name="statut">
                <option value="">Statut — Tous</option>
                @foreach (['SAISI','VALIDE','ARCHIVE','REJETE'] as $s)
                    <option value="{{ $s }}" @selected(request('statut')===$s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><i data-lucide="search" style="width:14px;height:14px"></i><input name="search" placeholder="Titre du document…" value="{{ request('search') }}" style="width:240px"></div>
        <button class="btn btn-navy" style="margin-left:auto"><i data-lucide="filter"></i> Filtrer</button>
        <a href="{{ route('admin.explorer') }}" class="btn btn-ghost"><i data-lucide="x"></i></a>
    </form>

    @if ($documents->isEmpty())
        <div style="padding:60px;text-align:center;color:var(--slate-500)">
            <i data-lucide="search-x" style="width:48px;height:48px;margin-bottom:12px"></i>
            <div>Aucun document ne correspond aux critères.</div>
        </div>
    @else
    <table class="data">
        <thead><tr>
            <th style="width:30px"><input type="checkbox"></th>
            <th>ID</th><th>Document</th><th>Type</th><th>Auteur</th><th>Date</th><th>Statut</th><th></th>
        </tr></thead>
        <tbody>
        @foreach ($documents as $d)
            <tr>
                <td><input type="checkbox"></td>
                <td class="cell-id">DOC-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td><div style="font-weight:600">{{ $d->titre }}</div><div class="cell-id">{{ Str::limit($d->description, 60) }}</div></td>
                <td><span class="chip">{{ $d->type ?? '—' }}</span></td>
                <td>{{ $d->gestionnaire?->nom ?? '—' }}</td>
                <td>{{ optional($d->dateCreation)->format('d/m/Y H:i') }}</td>
                <td>@include('partials.status-badge', ['status' => $d->statut])</td>
                <td><a href="{{ route('documents.show', $d) }}" class="btn btn-ghost"><i data-lucide="eye"></i></a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="padding:14px 18px;display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--slate-200);font-size:12.5px;color:var(--slate-500)">
        <div>Affichage de <b>{{ $documents->count() }}</b> document(s) (limite 50)</div>
    </div>
    @endif
</div>
</x-app-layout>
