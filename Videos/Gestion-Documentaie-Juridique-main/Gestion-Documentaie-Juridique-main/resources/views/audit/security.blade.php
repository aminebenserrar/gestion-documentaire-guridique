<x-app-layout>
@push('title') Security & Compliance @endpush
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<style>
  .gauge-card{background:#fff;border:1px solid var(--slate-200);border-radius:14px;padding:20px;box-shadow:var(--shadow-sm);text-align:center;position:relative;overflow:hidden}
  .gauge-card .arc{width:160px;height:90px;margin:0 auto;position:relative}
  .gauge-card svg{position:absolute;top:0;left:0}
  .gauge-card .num{font-size:30px;font-weight:700;letter-spacing:-1px;margin-top:-6px}
  .gauge-card .label{font-size:11px;color:var(--slate-500);text-transform:uppercase;letter-spacing:1px;margin-top:6px}
  .alert{display:flex;gap:12px;padding:14px 16px;border-radius:12px;border:1px solid;align-items:flex-start}
  .alert.red{background:#FEF2F2;border-color:#FECACA;color:#991B1B}
  .alert.amber{background:#FFFBEB;border-color:#FDE68A;color:#92400E}
  .alert.green{background:#ECFDF5;border-color:#A7F3D0;color:#065F46}
</style>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Conformité / <b>Security &amp; Compliance Dashboard</b>',
    'title'  => 'Posture de sécurité — '.$totals['totalDocs'].' documents · '.$totals['totalLogs'].' logs',
    'actions'=> '<a href="'.route('audit.index').'" class="btn btn-ghost"><i data-lucide="terminal"></i> Live Audit Trail</a>'
              . '<a href="'.route('audit.reports').'" class="btn btn-gold"><i data-lucide="file-output"></i> Rapport mensuel</a>'
])

@php
    $offset = fn ($pct) => 220 - ($pct * 2.2);
@endphp

<div class="grid-3" style="grid-template-columns:repeat(4,1fr)">
    <div class="gauge-card">
        <div class="arc"><svg width="160" height="90" viewBox="0 0 160 90"><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#E4E8EF" stroke-width="14"/><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#16A34A" stroke-width="14" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="{{ $offset($kpi['integrity']) }}"/></svg></div>
        <div class="num" style="color:var(--green-500)">{{ $kpi['integrity'] }}</div>
        <div class="label">Intégrité</div>
        <div style="font-size:11.5px;color:var(--slate-500);margin-top:6px">{{ $totals['archivedDocs'] }} hashes valides</div>
    </div>
    <div class="gauge-card">
        <div class="arc"><svg width="160" height="90" viewBox="0 0 160 90"><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#E4E8EF" stroke-width="14"/><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#F59E0B" stroke-width="14" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="{{ $offset($kpi['twofa']) }}"/></svg></div>
        <div class="num" style="color:var(--amber-500)">{{ $kpi['twofa'] }}</div>
        <div class="label">Adoption 2FA</div>
        <div style="font-size:11.5px;color:var(--slate-500);margin-top:6px">{{ (int) round($totals['totalUsers'] * $kpi['twofa']/100) }} / {{ $totals['totalUsers'] }} utilisateurs</div>
    </div>
    <div class="gauge-card">
        <div class="arc"><svg width="160" height="90" viewBox="0 0 160 90"><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#E4E8EF" stroke-width="14"/><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#16A34A" stroke-width="14" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="{{ $offset($kpi['uptime']) }}"/></svg></div>
        <div class="num" style="color:var(--green-500)">{{ $kpi['uptime'] }}</div>
        <div class="label">Disponibilité</div>
        <div style="font-size:11.5px;color:var(--slate-500);margin-top:6px">SLA 99.9%</div>
    </div>
    <div class="gauge-card">
        <div class="arc"><svg width="160" height="90" viewBox="0 0 160 90"><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#E4E8EF" stroke-width="14"/><path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="#DC2626" stroke-width="14" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="{{ $offset(min(100, $kpi['anomalies'] * 5)) }}"/></svg></div>
        <div class="num" style="color:var(--red-500)">{{ $kpi['anomalies'] }}</div>
        <div class="label">Rejets totaux</div>
        <div style="font-size:11.5px;color:var(--slate-500);margin-top:6px">historique complet</div>
    </div>
</div>

<div style="height:18px"></div>

<div class="grid-2" style="grid-template-columns:1fr 1fr">
    <div class="card">
        <div class="card-header"><h3>⚠ Alertes &amp; anomalies</h3><div class="sub">{{ count($alerts) }} active(s)</div></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
            @foreach ($alerts as $a)
                <div class="alert {{ $a['level'] }}">
                    <i data-lucide="{{ $a['icon'] }}" style="width:22px;height:22px;flex-shrink:0;margin-top:2px"></i>
                    <div>
                        <div style="font-weight:700">{{ $a['title'] }}</div>
                        <div style="font-size:12px;margin-top:4px">{{ $a['msg'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Activité — 30 jours</h3><div class="sub">événements quotidiens</div></div>
        <div class="card-body" style="height:340px"><canvas id="secChart"></canvas></div>
    </div>
</div>

@push('scripts')
<script>
const series = @json(collect($series)->pluck('count'));
const labels = @json(collect($series)->pluck('date'));
new Chart(document.getElementById('secChart'),{
    type:'line',
    data:{labels,datasets:[
        {label:'Événements',data:series,borderColor:'#0B1F3A',backgroundColor:'rgba(11,31,58,.10)',fill:true,tension:.35,borderWidth:2}
    ]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{usePointStyle:true,boxWidth:8}}},scales:{y:{grid:{color:'#EEF1F6'}},x:{grid:{display:false}}}}
});
</script>
@endpush
</x-app-layout>
