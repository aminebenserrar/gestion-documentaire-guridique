<x-app-layout>
@push('title') Calendrier Juridique @endpush

@php
    $prevM = $month == 1 ? 12 : $month - 1;
    $prevY = $month == 1 ? $year - 1 : $year;
    $nextM = $month == 12 ? 1 : $month + 1;
    $nextY = $month == 12 ? $year + 1 : $year;
    $totalEvents = collect($events)->flatten(1)->count();
@endphp

@include('partials.page-title', [
    'crumbs' => 'Workflow / <b>Calendrier Juridique</b>',
    'title'  => Str::title($monthLabel).' — '.$totalEvents.' événement(s)',
    'actions'=> '<a href="?m='.$prevM.'&y='.$prevY.'" class="btn btn-ghost"><i data-lucide="chevron-left"></i></a>'
              . '<a href="?m='.now()->month.'&y='.now()->year.'" class="btn btn-ghost">Aujourd\'hui</a>'
              . '<a href="?m='.$nextM.'&y='.$nextY.'" class="btn btn-ghost"><i data-lucide="chevron-right"></i></a>'
])

<div class="grid-2" style="grid-template-columns:1fr 320px">
    <div class="card">
        <div class="card-header">
            <h3>{{ Str::title($monthLabel) }}</h3>
            <div style="display:flex;gap:10px;font-size:11.5px;color:var(--slate-500);align-items:center;flex-wrap:wrap">
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--amber-500);vertical-align:middle"></span> Saisi</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--green-500);vertical-align:middle"></span> Validé</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--navy-800);vertical-align:middle"></span> Archivé</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--red-500);vertical-align:middle"></span> Rejeté</span>
            </div>
        </div>
        <div class="card-body">
            <div class="cal-head"><div>Lun</div><div>Mar</div><div>Mer</div><div>Jeu</div><div>Ven</div><div>Sam</div><div>Dim</div></div>
            <div class="cal-grid">
                @for ($i = 0; $i < $startOffset; $i++)
                    <div class="cal-day muted"><div class="num">·</div></div>
                @endfor
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $todayCls = ($d == now()->day && $month == now()->month && $year == now()->year) ? 'today' : '';
                        $dayEvents = $events[$d] ?? [];
                    @endphp
                    <div class="cal-day {{ $todayCls }}">
                        <div class="num">{{ $d }}</div>
                        @foreach (array_slice($dayEvents, 0, 3) as $e)
                            <span class="ev {{ $e['cls'] }}">{{ $e['title'] }}</span>
                        @endforeach
                        @if (count($dayEvents) > 3)
                            <div class="muted" style="font-size:10px;margin-top:3px">+{{ count($dayEvents) - 3 }}</div>
                        @endif
                    </div>
                @endfor
                @php $cells = $startOffset + $daysInMonth; $remaining = (42 - $cells) % 7; $remaining = $cells <= 35 ? 35 - $cells : 42 - $cells; @endphp
                @for ($i = 0; $i < $remaining; $i++)
                    <div class="cal-day muted"><div class="num">·</div></div>
                @endfor
            </div>
        </div>
    </div>

    <div class="col-flex">
        <div class="card">
            <div class="card-header"><h3>Aujourd'hui</h3><div class="sub">{{ now()->translatedFormat('d F') }}</div></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px;font-size:12.5px">
                @php $todayEv = $events[(int) now()->format('j')] ?? []; @endphp
                @forelse ($todayEv as $e)
                    <div style="border-left:3px solid var(--gold-500);padding:8px 12px;background:var(--slate-100);border-radius:8px">
                        <div style="font-weight:600">{{ $e['title'] }}</div>
                        <div class="muted" style="font-size:11.5px">DOC-{{ str_pad($e['id'], 5, '0', STR_PAD_LEFT) }}</div>
                    </div>
                @empty
                    <div class="muted">Aucun événement aujourd'hui.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Récapitulatif du mois</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px;font-size:12.5px">
                <div style="display:flex;justify-content:space-between"><span>Total événements</span><b>{{ $totalEvents }}</b></div>
                <div style="display:flex;justify-content:space-between"><span>Jours actifs</span><b>{{ count($events) }}</b></div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
