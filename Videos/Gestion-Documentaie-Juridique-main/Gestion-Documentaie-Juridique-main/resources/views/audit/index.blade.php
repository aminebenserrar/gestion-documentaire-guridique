<x-app-layout>
@push('title') Live Audit Trail @endpush

@include('partials.page-title', [
    'crumbs' => 'Conformité / <b>Live Audit Trail</b>',
    'title'  => 'Journal des événements — '.number_format($logCount).' entrées',
    'actions'=> '<a href="'.route('audit.export').'" class="btn btn-ghost"><i data-lucide="download"></i> Export CSV</a>'
              . '<a href="'.route('audit.security').'" class="btn btn-gold"><i data-lucide="shield-alert"></i> Security Dashboard</a>'
])

<div class="terminal" style="min-height:560px">
    <header>
        <div class="b"></div><div class="b y"></div><div class="b g"></div>
        <div style="margin-left:auto;color:#7DD3FC;font-size:11px">docpilot@audit:~$ tail -n 200 /var/log/docpilot/events.log</div>
    </header>
    <div class="row" style="font-weight:700;border-bottom:1px solid rgba(255,255,255,.15);color:#94A3B8">
        <div>ID</div><div>TIMESTAMP</div><div>IP</div><div>UTILISATEUR</div><div>ACTION · DÉTAILS</div>
    </div>
    @forelse ($logs as $log)
        @php
            $cls = match (strtolower($log->action ?? '')) {
                'rejet', 'modification' => 'warn',
                'archivage definitif', 'archivage' => '',
                default => '',
            };
            if (str_contains(strtolower($log->action ?? ''), 'rejet')) $cls = 'warn';
            if (str_contains(strtolower($log->action ?? ''), 'destruction')) $cls = 'err';
        @endphp
        <div class="row">
            <div class="id">#{{ str_pad($log->id, 7, '0', STR_PAD_LEFT) }}</div>
            <div class="ts">{{ optional($log->dateHeure)->format('Y-m-d\TH:i:s.v\Z') }}</div>
            <div class="ip">{{ $log->adresseIP }}</div>
            <div class="usr">@{{ Str::slug($log->utilisateur?->nom ?? 'inconnu') }}</div>
            <div class="act {{ $cls }}">[{{ Str::upper($log->action) }}] {{ $log->document ? 'doc='.str_pad($log->document->id, 5, '0', STR_PAD_LEFT).' "'.Str::limit($log->document->titre, 40).'" ' : '' }}{{ $log->details }}</div>
        </div>
    @empty
        <div style="padding:30px;text-align:center;color:#7DD3FC">Aucun événement enregistré.</div>
    @endforelse
</div>
</x-app-layout>
