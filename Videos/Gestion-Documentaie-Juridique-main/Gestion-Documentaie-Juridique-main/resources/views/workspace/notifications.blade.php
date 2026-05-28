<x-app-layout>
@push('title') Notifications @endpush

@include('partials.page-title', [
    'crumbs' => 'Espace de travail / <b>Notifications</b>',
    'title' => 'Centre de notifications',
    'actions' => '<a href="'.route('dashboard').'" class="btn btn-ghost"><i data-lucide="layout-dashboard"></i> Tableau de bord</a>'
])

<div class="card">
    <div class="card-header">
        <h3>Evenements utiles</h3>
        <div class="sub">{{ $items->count() }} notification(s)</div>
    </div>

    @if ($items->isEmpty())
        <div style="padding:48px;text-align:center;color:var(--slate-500)">
            <i data-lucide="bell-off" style="width:40px;height:40px;margin-bottom:10px"></i>
            <div>Aucune notification disponible pour le moment.</div>
        </div>
    @else
        <div style="display:flex;flex-direction:column">
            @foreach ($items as $item)
                <a href="{{ $item['href'] }}" style="display:flex;gap:16px;padding:18px 22px;border-bottom:1px solid var(--slate-200);text-decoration:none;color:inherit">
                    <div style="width:52px;height:52px;border-radius:16px;display:grid;place-items:center;margin-bottom:0;background:var(--slate-100);color:var(--navy-800)">
                        <i data-lucide="{{ $item['icon'] }}"></i>
                    </div>
                    <div style="flex:1">
                        <div style="display:flex;justify-content:space-between;gap:12px;align-items:start">
                            <strong style="color:var(--navy-900)">{{ $item['title'] }}</strong>
                            <span class="muted" style="font-size:12px">{{ $item['time'] }}</span>
                        </div>
                        <div class="muted" style="margin-top:6px;font-size:13px">{{ $item['body'] }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
</x-app-layout>
