<x-app-layout>
@push('title') Command Center @endpush
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Pilotage / <b>System Command Center</b>',
    'title'  => 'Bienvenue, '.(auth()->user()->nom).' — vue d\'ensemble du système',
    'actions'=> '<a href="'.route('admin.explorer').'" class="btn btn-ghost"><i data-lucide="database"></i> Explorateur</a>'
              . '<a href="'.route('admin.users.index').'" class="btn btn-gold"><i data-lucide="users-round"></i> Utilisateurs</a>'
])

<div class="kpi-grid">
    <div class="kpi"><div class="kpi-head"><span class="label">Utilisateurs</span><div class="ic"><i data-lucide="users"></i></div></div><div class="value">{{ number_format($totalUsers) }}</div><div class="delta up"><i data-lucide="trending-up" style="width:14px;height:14px"></i> Comptes actifs</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Documents</span><div class="ic"><i data-lucide="file-stack"></i></div></div><div class="value">{{ number_format($totalDocs) }}</div><div class="delta"><i data-lucide="layers" style="width:14px;height:14px"></i> Tous statuts</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Archivés</span><div class="ic"><i data-lucide="archive"></i></div></div><div class="value">{{ number_format($archivedDocs) }}</div><div class="delta up"><i data-lucide="shield-check" style="width:14px;height:14px"></i> Scellés &amp; signés</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Logs (LogEvenement)</span><div class="ic"><i data-lucide="terminal"></i></div></div><div class="value">{{ number_format($totalLogs) }}</div><div class="delta up"><i data-lucide="activity" style="width:14px;height:14px"></i> Traçabilité totale</div></div>
</div>

<div class="grid-2" style="grid-template-columns:2fr 1fr">
    <div class="card">
        <div class="card-header">
            <div><h3>Évolution des archives — 12 derniers mois</h3><div class="sub">par mois de création</div></div>
            <span class="chip" style="background:rgba(201,162,75,.12);border-color:var(--gold-500);color:var(--gold-600)">Annuel</span>
        </div>
        <div class="card-body" style="height:320px"><canvas id="lineChart"></canvas></div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Répartition par statut</h3><div class="sub">temps réel</div></div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:14px">
            <div style="height:200px;width:100%"><canvas id="donutChart"></canvas></div>
            <div style="width:100%;display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px">
                <div>@include('partials.status-badge', ['status' => 'SAISI'])<div class="muted" style="margin-top:4px">{{ number_format($byStatus['SAISI']) }} documents</div></div>
                <div>@include('partials.status-badge', ['status' => 'VALIDE'])<div class="muted" style="margin-top:4px">{{ number_format($byStatus['VALIDE']) }} documents</div></div>
                <div>@include('partials.status-badge', ['status' => 'ARCHIVE'])<div class="muted" style="margin-top:4px">{{ number_format($byStatus['ARCHIVE']) }} documents</div></div>
                <div>@include('partials.status-badge', ['status' => 'REJETE'])<div class="muted" style="margin-top:4px">{{ number_format($byStatus['REJETE']) }} documents</div></div>
            </div>
        </div>
    </div>
</div>

<div style="height:18px"></div>

<div class="grid-2" style="grid-template-columns:2fr 1fr">
    <div class="card">
        <div class="card-header">
            <div><h3>Heatmap des connexions — 26 dernières semaines</h3><div class="sub">issues du journal LogEvenement</div></div>
            <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:var(--slate-500)">
                Moins
                <span class="cell" style="display:inline-block;width:12px;height:12px;border-radius:3px;background:var(--slate-200)"></span>
                <span class="cell" style="display:inline-block;width:12px;height:12px;border-radius:3px;background:#D8E3F4"></span>
                <span class="cell" style="display:inline-block;width:12px;height:12px;border-radius:3px;background:#9DB7DD"></span>
                <span class="cell" style="display:inline-block;width:12px;height:12px;border-radius:3px;background:#4F78B5"></span>
                <span class="cell" style="display:inline-block;width:12px;height:12px;border-radius:3px;background:var(--navy-800)"></span> Plus
            </div>
        </div>
        <div class="card-body">
            <div class="heatmap">
                @foreach ($heat as $level)
                    <div class="cell {{ $level ? 'l'.$level : '' }}"></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Activité système</h3><div class="sub">snapshot</div></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:14px">
            <div style="display:flex;justify-content:space-between;align-items:center"><div><div style="font-weight:600">Charge CPU</div><div class="muted" style="font-size:11.5px">cluster prod-01</div></div><div style="font-weight:700;color:var(--green-500)">38%</div></div>
            <div class="progress green"><span style="width:38%"></span></div>
            <div style="display:flex;justify-content:space-between;align-items:center"><div><div style="font-weight:600">Mémoire</div><div class="muted" style="font-size:11.5px">42 / 64 GB</div></div><div style="font-weight:700;color:var(--amber-500)">66%</div></div>
            <div class="progress"><span style="width:66%"></span></div>
            <div style="display:flex;justify-content:space-between;align-items:center"><div><div style="font-weight:600">Latence API</div><div class="muted" style="font-size:11.5px">p95</div></div><div style="font-weight:700;color:var(--green-500)">82 ms</div></div>
            <div class="progress green"><span style="width:18%"></span></div>
            <div class="divider"></div>
            <div style="font-size:12px;color:var(--slate-700);display:flex;flex-direction:column;gap:8px">
                <div><i data-lucide="circle-check" style="width:14px;height:14px;color:var(--green-500);vertical-align:-3px"></i> Sauvegarde 04:00 — OK</div>
                <div><i data-lucide="circle-check" style="width:14px;height:14px;color:var(--green-500);vertical-align:-3px"></i> Hashes vérifiés ({{ number_format($archivedDocs) }})</div>
                <div><i data-lucide="alert-triangle" style="width:14px;height:14px;color:var(--amber-500);vertical-align:-3px"></i> Sessions à réviser</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const seriesData = @json($series->pluck('count'));
const seriesLabels = @json($series->pluck('label'));
const byStatus = @json($byStatus);

new Chart(document.getElementById('lineChart'),{
    type:'line',
    data:{labels:seriesLabels,
        datasets:[{
            label:'Archivés',data:seriesData,
            borderColor:'#0B1F3A',backgroundColor:'rgba(201,162,75,.12)',
            fill:true,tension:.35,borderWidth:2.5,pointRadius:4,pointBackgroundColor:'#C9A24B'
        }]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{grid:{color:'#EEF1F6'}},x:{grid:{display:false}}}}
});
new Chart(document.getElementById('donutChart'),{
    type:'doughnut',
    data:{labels:Object.keys(byStatus),datasets:[{
        data:Object.values(byStatus),
        backgroundColor:['#6A7787','#16A34A','#0B1F3A','#DC2626'],borderWidth:0
    }]},
    options:{cutout:'68%',plugins:{legend:{display:false}}}
});
</script>
@endpush
</x-app-layout>
