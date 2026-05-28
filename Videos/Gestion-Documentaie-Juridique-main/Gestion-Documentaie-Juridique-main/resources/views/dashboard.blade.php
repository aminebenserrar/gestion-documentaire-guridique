<x-app-layout>
@push('title') Tableau de bord @endpush

@include('partials.page-title', [
    'crumbs' => '<b>Tableau de bord</b>',
    'title'  => 'Bienvenue '.(auth()->user()->nom ?? ''),
])

<div class="kpi-grid">
    @forelse ($stats as $stat)
        <div class="kpi"><div class="kpi-head"><span class="label">{{ $stat['label'] }}</span><div class="ic"><i data-lucide="circle-dot"></i></div></div><div class="value">{{ $stat['value'] }}</div></div>
    @empty
        <div class="card" style="grid-column:1/-1;padding:40px;text-align:center;color:var(--slate-500)">Aucune statistique pour ce rôle.</div>
    @endforelse
</div>

<div class="card">
    <div class="card-header"><h3>Documents récents</h3></div>
    @if ($recentDocuments->isEmpty())
        <div style="padding:40px;text-align:center;color:var(--slate-500)">Aucun document à afficher.</div>
    @else
    <table class="data">
        <thead><tr><th>ID</th><th>Document</th><th>Type</th><th>Statut</th><th>Date</th><th></th></tr></thead>
        <tbody>
            @foreach ($recentDocuments as $d)
                <tr>
                    <td class="cell-id">DOC-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td><b>{{ $d->titre }}</b></td>
                    <td><span class="chip">{{ $d->type ?? '—' }}</span></td>
                    <td>@include('partials.status-badge', ['status' => $d->statut])</td>
                    <td>{{ optional($d->dateCreation)->format('d/m/Y') }}</td>
                    <td><a href="{{ route('documents.show', $d) }}" class="btn btn-ghost"><i data-lucide="eye"></i></a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
</x-app-layout>
