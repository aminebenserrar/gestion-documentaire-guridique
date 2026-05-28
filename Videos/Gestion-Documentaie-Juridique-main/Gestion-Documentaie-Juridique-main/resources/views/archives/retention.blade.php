<x-app-layout>
@push('title') Plan de Retention @endpush
@push('head')
<style>
  .timeline-h{position:relative;padding:60px 0 30px;margin-top:10px}
  .timeline-h .axis{position:absolute;left:0;right:0;top:90px;height:6px;background:linear-gradient(90deg,var(--green-500) 0%,var(--green-500) 25%,var(--amber-500) 25%,var(--amber-500) 65%,var(--red-500) 65%,var(--red-500) 100%);border-radius:3px}
  .timeline-h .markers{display:grid;grid-template-columns:repeat(11,1fr);position:relative;z-index:2}
  .timeline-h .mk{text-align:center;position:relative}
  .timeline-h .mk::before{content:"";position:absolute;top:18px;left:50%;transform:translateX(-50%);width:14px;height:14px;border-radius:50%;background:#fff;border:3px solid var(--slate-300)}
  .timeline-h .mk.major::before{background:var(--navy-800);border-color:#fff;box-shadow:0 0 0 4px var(--navy-800);width:18px;height:18px;top:14px}
  .timeline-h .mk.legal::before{background:var(--red-500);border-color:#fff;box-shadow:0 0 0 4px var(--red-500);width:18px;height:18px;top:14px}
  .timeline-h .mk .y{font-weight:700;color:var(--navy-900);font-size:13px;margin-top:42px}
  .timeline-h .mk .l{font-size:10.5px;color:var(--slate-500);text-transform:uppercase;letter-spacing:.6px}
</style>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Coffre-fort / <b>Plan de Retention</b>',
    'title'  => 'Cycle de vie legal des documents - '.$total.' archive(s) suivie(s)',
    'actions'=> '<a href="'.route('archives.vault').'" class="btn btn-ghost"><i data-lucide="folder-lock"></i> Le Vault</a>'
])

<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="kpi"><div class="kpi-head"><span class="label">Conservation 1 an</span><div class="ic" style="background:var(--green-100);color:var(--green-500)"><i data-lucide="leaf"></i></div></div><div class="value">{{ $bucketed['1'] }}</div><div class="delta">notes &amp; correspondances</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Conservation 5 ans</span><div class="ic" style="background:var(--amber-100);color:#92400E"><i data-lucide="briefcase"></i></div></div><div class="value">{{ $bucketed['5'] }}</div><div class="delta">contrats commerciaux</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Conservation 10 ans</span><div class="ic" style="background:var(--red-100);color:var(--red-500)"><i data-lucide="shield"></i></div></div><div class="value">{{ $bucketed['10'] }}</div><div class="delta">actes &amp; statuts</div></div>
</div>

<div class="card">
    <div class="card-header"><h3>Frise de retention - 0 a 10 ans</h3><div class="sub">documents groupes par echeance legale de destruction</div></div>
    <div class="card-body">
        <div class="timeline-h">
            <div class="axis"></div>
            <div class="markers">
                <div class="mk"><div class="y">0</div><div class="l">Aujourd hui</div></div>
                <div class="mk"><div class="y">+1 an</div></div>
                <div class="mk major"><div class="y">+1 an</div><div class="l">Seuil 1 an</div></div>
                <div class="mk"><div class="y">+2 ans</div></div>
                <div class="mk"><div class="y">+3 ans</div></div>
                <div class="mk"><div class="y">+4 ans</div></div>
                <div class="mk major"><div class="y">+5 ans</div><div class="l">Seuil 5 ans</div></div>
                <div class="mk"><div class="y">+6 ans</div></div>
                <div class="mk"><div class="y">+7 ans</div></div>
                <div class="mk"><div class="y">+8 ans</div></div>
                <div class="mk legal"><div class="y">+10 ans</div><div class="l">Destruction</div></div>
            </div>
        </div>
    </div>
</div>

<div style="height:18px"></div>

<div class="card">
    <div class="card-header"><h3>Documents arrivant a echeance - 90 prochains jours</h3><div class="sub">{{ $upcoming->count() }} document(s)</div></div>
    @if ($upcoming->isEmpty())
        <div style="padding:40px;text-align:center;color:var(--slate-500)">Aucune destruction prevue dans les 90 prochains jours.</div>
    @else
        <table class="data">
            <thead><tr><th><input type="checkbox"></th><th>ID</th><th>Document</th><th>Conservation</th><th>Echeance</th><th>Restant</th><th>Action</th></tr></thead>
            <tbody>
                @foreach ($upcoming as $row)
                    @php $color = $row['days'] < 30 ? 'var(--red-500)' : 'var(--amber-500)'; @endphp
                    <tr>
                        <td><input type="checkbox"></td>
                        <td class="cell-id">DOC-{{ str_pad($row['doc']->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td><b>{{ $row['doc']->titre }}</b><div class="cell-id">{{ $row['doc']->type ?? '-' }}</div></td>
                        <td>{{ $row['rule'] }} an{{ $row['rule'] > 1 ? 's' : '' }}</td>
                        <td>{{ $row['expires']->format('d/m/Y') }}</td>
                        <td><span style="color:{{ $color }};font-weight:600">Dans {{ $row['days'] }} j</span></td>
                        <td><a href="{{ route('documents.show', $row['doc']) }}" class="btn btn-ghost"><i data-lucide="eye"></i> Voir dossier</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
</x-app-layout>
