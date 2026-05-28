<x-app-layout>
@push('title') Kanban Validation @endpush

@include('partials.page-title', [
    'crumbs' => 'Workflow / <b>Kanban de Validation Juridique</b>',
    'title'  => 'Pipeline — '.$toReview->count().' à réviser · '.$inAnalysis->count().' en analyse · '.$decided->count().' décidé(s)',
    'actions'=> '<a href="'.route('reviews.calendar').'" class="btn btn-ghost"><i data-lucide="calendar-days"></i> Calendrier</a>'
])

@php
    $card = function ($doc) {
        $ini = strtoupper(mb_substr(collect(preg_split('/\s+/', $doc->gestionnaire?->nom ?? 'GU'))->map(fn($p)=>mb_substr($p,0,1))->take(2)->implode(''),0,2));
        $priority = $doc->dateCreation && $doc->dateCreation->diffInHours(now()) < 24 ? 'priority-high'
                  : ($doc->dateCreation && $doc->dateCreation->diffInDays(now()) < 3 ? 'priority-mid' : 'priority-low');
        return view('reviews._kanban-card', compact('doc','ini','priority'))->render();
    };
@endphp

<div class="kanban">
    <div class="kanban-col">
        <header><div class="title"><span style="width:10px;height:10px;border-radius:50%;background:var(--slate-500);display:inline-block"></span> À RÉVISER</div><span class="count">{{ $toReview->count() }}</span></header>
        <div class="stack">
            @forelse ($toReview as $doc) {!! $card($doc) !!}
            @empty <div class="muted" style="text-align:center;padding:24px;font-size:12px">Aucun document à réviser.</div> @endforelse
        </div>
    </div>
    <div class="kanban-col">
        <header><div class="title"><span style="width:10px;height:10px;border-radius:50%;background:var(--amber-500);display:inline-block"></span> EN COURS D'ANALYSE</div><span class="count">{{ $inAnalysis->count() }}</span></header>
        <div class="stack">
            @forelse ($inAnalysis as $doc) {!! $card($doc) !!}
            @empty <div class="muted" style="text-align:center;padding:24px;font-size:12px">Aucun document en analyse.</div> @endforelse
        </div>
    </div>
    <div class="kanban-col">
        <header><div class="title"><span style="width:10px;height:10px;border-radius:50%;background:var(--green-500);display:inline-block"></span> DÉCISION PRISE</div><span class="count">{{ $decided->count() }}</span></header>
        <div class="stack">
            @forelse ($decided as $doc) {!! $card($doc) !!}
            @empty <div class="muted" style="text-align:center;padding:24px;font-size:12px">Aucune décision récente.</div> @endforelse
        </div>
    </div>
</div>
</x-app-layout>
