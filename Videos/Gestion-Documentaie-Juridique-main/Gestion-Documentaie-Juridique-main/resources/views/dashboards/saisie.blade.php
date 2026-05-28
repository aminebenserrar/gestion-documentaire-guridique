<x-app-layout>
@push('title') Mes Statistiques @endpush
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Productivité / <b>Mes Statistiques</b>',
    'title'  => 'Bonjour '.(auth()->user()->nom).' — semaine du '.now()->startOfWeek()->format('d/m').' au '.now()->endOfWeek()->format('d/m'),
    'actions'=> '<a href="'.route('documents.upload').'" class="btn btn-ghost"><i data-lucide="upload-cloud"></i> Mass Upload</a>'
              . '<a href="'.route('documents.create').'" class="btn btn-gold"><i data-lucide="plus"></i> Nouveau document</a>'
])

<div class="kpi-grid">
    <div class="kpi"><div class="kpi-head"><span class="label">Saisis aujourd'hui</span><div class="ic"><i data-lucide="file-plus"></i></div></div><div class="value">{{ $counters['today'] }}</div><div class="delta up"><i data-lucide="calendar-clock" style="width:14px;height:14px"></i> {{ now()->translatedFormat('l') }}</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Saisis cette semaine</span><div class="ic"><i data-lucide="check-circle-2"></i></div></div><div class="value">{{ $counters['week'] }}</div><div class="delta up"><i data-lucide="trending-up" style="width:14px;height:14px"></i> objectif {{ $weekTarget }}</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">En attente</span><div class="ic"><i data-lucide="clock"></i></div></div><div class="value">{{ $counters['pending'] }}</div><div class="delta"><i data-lucide="loader" style="width:14px;height:14px"></i> en révision</div></div>
    <div class="kpi"><div class="kpi-head"><span class="label">Rejetés</span><div class="ic"><i data-lucide="x-circle"></i></div></div><div class="value">{{ $counters['rejected'] }}</div><div class="delta down"><i data-lucide="alert-triangle" style="width:14px;height:14px"></i> à corriger</div></div>
</div>

<div class="grid-2" style="grid-template-columns:1fr 2fr">
    <div class="card">
        <div class="card-header"><h3>🎯 Objectif de la semaine</h3><div class="sub">cible : {{ $weekTarget }} documents</div></div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:14px">
            @php $offset = max(0, 402 - ($weekPct * 4.02)); @endphp
            <div class="gauge">
                <svg width="160" height="160" viewBox="0 0 160 160">
                    <circle cx="80" cy="80" r="64" fill="none" stroke="#E4E8EF" stroke-width="14"/>
                    <circle cx="80" cy="80" r="64" fill="none" stroke="url(#g1)" stroke-width="14" stroke-linecap="round"
                        stroke-dasharray="402" stroke-dashoffset="{{ $offset }}"/>
                    <defs><linearGradient id="g1" x1="0" x2="1"><stop offset="0%" stop-color="#C9A24B"/><stop offset="100%" stop-color="#B07B2E"/></linearGradient></defs>
                </svg>
                <div class="center"><div><div class="v">{{ $weekDone }}<span style="font-size:14px;color:var(--slate-500)">/{{ $weekTarget }}</span></div><div class="l">{{ $weekPct }}% atteint</div></div></div>
            </div>
            <div style="text-align:center;font-size:13px;color:var(--slate-700)">
                @if ($weekDone >= $weekTarget) 🎉 Objectif atteint !
                @else Encore <b>{{ $weekTarget - $weekDone }}</b> document{{ ($weekTarget - $weekDone) > 1 ? 's' : '' }} pour atteindre votre objectif. @endif
            </div>
            <div style="display:flex;gap:8px;width:100%">
                <div style="flex:1;padding:10px;border:1px solid var(--slate-200);border-radius:10px;text-align:center"><div class="muted" style="font-size:11px">Archivés</div><div style="font-weight:700;color:var(--gold-600)">{{ $counters['archived'] }}</div></div>
                <div style="flex:1;padding:10px;border:1px solid var(--slate-200);border-radius:10px;text-align:center"><div class="muted" style="font-size:11px">Total</div><div style="font-weight:700;color:var(--navy-800)">{{ $counters['week'] + $counters['pending'] + $counters['archived'] }}</div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Activité — 14 derniers jours</h3><div class="sub">documents saisis &amp; validés</div></div>
        <div class="card-body" style="height:260px"><canvas id="bar"></canvas></div>
    </div>
</div>

<div style="height:18px"></div>

<div class="card">
    <div class="card-header"><h3>Historique d'activité personnel</h3><div class="sub">{{ $activities->count() }} dernière(s) action(s)</div></div>
    <div class="card-body">
        @if ($activities->isEmpty())
            <div style="padding:30px;text-align:center;color:var(--slate-500)">Aucune activité enregistrée pour le moment.</div>
        @else
        <div class="timeline">
            @foreach ($activities as $a)
                <div class="step done">
                    <h4>{{ $a->action }}
                        @if ($a->document)
                            @include('partials.status-badge', ['status' => $a->document->statut])
                        @endif
                    </h4>
                    <div class="time">{{ optional($a->dateHeure)->format('d/m/Y H:i') }}
                        @if ($a->document) · {{ $a->document->titre }} @endif
                    </div>
                    @if ($a->details) <p>{{ $a->details }}</p> @endif
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
const labels = @json($series->pluck('label'));
const saisis = @json($series->pluck('saisis'));
const valides = @json($series->pluck('valides'));
new Chart(document.getElementById('bar'),{
    type:'bar',
    data:{labels,datasets:[
        {label:'Saisis',data:saisis,backgroundColor:'#C9A24B',borderRadius:6},
        {label:'Validés',data:valides,backgroundColor:'#16A34A',borderRadius:6}
    ]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{usePointStyle:true,boxWidth:8}}},scales:{y:{grid:{color:'#EEF1F6'}},x:{grid:{display:false}}}}
});
</script>
@endpush
</x-app-layout>
