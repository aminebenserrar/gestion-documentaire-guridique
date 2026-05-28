<x-app-layout>
@push('title') Le Vault @endpush

@include('partials.page-title', [
    'crumbs' => 'Coffre-fort / <b>Le Vault</b>'.($year ? ' / '.$year : ''),
    'title'  => 'Coffre-fort numérique — '.$recent->count().' document(s) affiché(s)',
    'actions'=> '<a href="'.route('archives.index').'" class="btn btn-ghost"><i data-lucide="shield-plus"></i> Salle de Scellement</a>'
              . '<a href="'.route('archives.retention').'" class="btn btn-gold"><i data-lucide="timer"></i> Plan de Rétention</a>'
])

<div style="display:flex;gap:8px;align-items:center;margin-bottom:16px;font-size:13px;flex-wrap:wrap">
    <a href="{{ route('archives.vault') }}" class="chip" style="text-decoration:none;{{ !$year ? 'background:var(--navy-800);color:#fff;border-color:var(--navy-800);' : '' }}"><i data-lucide="folder-lock" style="width:13px;height:13px"></i> Vault</a>
    @if ($year)
        <i data-lucide="chevron-right" style="width:14px;height:14px;color:var(--slate-500)"></i>
        <span class="chip" style="background:var(--navy-800);color:#fff;border-color:var(--navy-800)">{{ $year }}</span>
    @endif
</div>

<h3 style="margin:0 0 12px;font-size:11px;color:var(--slate-500);letter-spacing:1.5px;text-transform:uppercase">Années</h3>
<div class="folder-grid" style="margin-bottom:28px">
    @forelse ($years as $y)
        <a href="{{ route('archives.vault', ['year' => $y->y]) }}" class="folder yellow" style="text-decoration:none;color:inherit">
            <div class="ic"></div>
            <i data-lucide="lock" class="lock" style="width:14px;height:14px"></i>
            <h4>{{ $y->y }}</h4>
            <div class="info">{{ $y->n }} document{{ $y->n > 1 ? 's' : '' }}</div>
        </a>
    @empty
        <div class="muted" style="padding:30px">Aucune archive pour le moment.</div>
    @endforelse
</div>

@if ($byType->isNotEmpty())
    <h3 style="margin:0 0 12px;font-size:11px;color:var(--slate-500);letter-spacing:1.5px;text-transform:uppercase">
        Catégories juridiques @if ($year) ({{ $year }}) @endif
    </h3>
    <div class="folder-grid" style="margin-bottom:28px">
        @foreach ($byType as $type => $count)
            @php $colors = ['blue','green','red','yellow']; $color = $colors[crc32((string) $type) % count($colors)]; @endphp
            <div class="folder {{ $color }}">
                <div class="ic"></div>
                <h4>{{ $type ?: 'Divers' }}</h4>
                <div class="info">{{ $count }} document{{ $count > 1 ? 's' : '' }}</div>
            </div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="card-header"><h3>Documents archivés récents</h3><div class="sub">{{ $recent->count() }} dernier(s)</div></div>
    @if ($recent->isEmpty())
        <div style="padding:40px;text-align:center;color:var(--slate-500)">Aucun document archivé.</div>
    @else
    <table class="data">
        <thead><tr><th>Document</th><th>Type</th><th>Archivé par</th><th>Date</th><th>Statut</th><th></th></tr></thead>
        <tbody>
            @foreach ($recent as $d)
                <tr>
                    <td><i data-lucide="file-text" style="width:14px;height:14px;vertical-align:-2px;color:var(--red-500)"></i> <b>{{ $d->titre }}</b><div class="cell-id">DOC-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</div></td>
                    <td><span class="chip">{{ $d->type ?? '—' }}</span></td>
                    <td>{{ $d->archiviste?->nom ?? '—' }}</td>
                    <td>{{ optional($d->dateCreation)->format('d/m/Y') }}</td>
                    <td>@include('partials.status-badge', ['status' => $d->statut])</td>
                    <td><a href="{{ route('documents.show', $d) }}" class="btn btn-ghost"><i data-lucide="eye"></i></a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
</x-app-layout>
