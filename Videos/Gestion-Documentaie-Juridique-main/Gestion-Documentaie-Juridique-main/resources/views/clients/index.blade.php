<x-app-layout>
@push('title') Galerie des Dossiers @endpush
@push('head')
<style>
  .gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:22px}
  .case-card{background:#fff;border:1px solid var(--slate-200);border-radius:18px;overflow:hidden;box-shadow:var(--shadow-sm);transition:.22s;display:flex;flex-direction:column}
  .case-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:var(--gold-500)}
  .case-cover{height:130px;background:linear-gradient(135deg,var(--navy-700),var(--navy-900));position:relative;overflow:hidden;color:#fff;padding:18px;display:flex;flex-direction:column;justify-content:space-between}
  .case-cover.violet{background:linear-gradient(135deg,#5B21B6,#3B0764)}
  .case-cover.emerald{background:linear-gradient(135deg,#047857,#064E3B)}
  .case-cover.amber{background:linear-gradient(135deg,#B45309,#7C2D12)}
  .case-cover.crimson{background:linear-gradient(135deg,#9F1239,#4C0519)}
  .case-cover::after{content:"J";position:absolute;font-size:150px;right:6px;bottom:-38px;opacity:.08;font-weight:800;letter-spacing:-8px}
  .case-cover .ref{font-size:10.5px;letter-spacing:2px;text-transform:uppercase;color:var(--gold-500);font-weight:700}
  .case-cover h3{font-size:18px;margin:0;color:#fff;font-weight:600;line-height:1.3}
  .case-body{padding:18px;flex:1;display:flex;flex-direction:column;gap:12px}
  .meta-line{display:flex;justify-content:space-between;font-size:12px;color:var(--slate-700)}
  .case-foot{padding:14px 18px;border-top:1px solid var(--slate-200);display:flex;justify-content:space-between;align-items:center;background:var(--slate-100)}
  .hero-portal{
    background:radial-gradient(circle at 70% 0%,rgba(201,162,75,.18),transparent 50%),linear-gradient(180deg,#0B1F3A 0%,#06132A 100%);
    color:#fff;border-radius:18px;padding:50px 40px 40px;position:relative;overflow:hidden;border:1px solid rgba(201,162,75,.18);margin-bottom:28px;
  }
  .hero-portal h1{font-size:30px;margin:8px 0 6px;letter-spacing:-1px}
  .hero-portal .lead{color:rgba(255,255,255,.7);font-size:14px;max-width:560px;margin:0 0 22px}
  .big-search{position:relative;max-width:680px}
  .big-search input{width:100%;height:54px;border:0;border-radius:14px;padding:0 60px 0 56px;font-size:15px;background:#fff;box-shadow:0 12px 40px rgba(0,0,0,.18);outline:none;color:var(--navy-900);font-family:inherit}
  .big-search i.search-i{position:absolute;left:20px;top:50%;transform:translateY(-50%);color:var(--gold-600);width:22px;height:22px}
</style>
@endpush

<div class="hero-portal">
    <span style="display:inline-flex;gap:8px;align-items:center;background:rgba(201,162,75,.12);border:1px solid rgba(201,162,75,.3);color:var(--gold-500);padding:6px 12px;border-radius:999px;font-size:11px;letter-spacing:2px;text-transform:uppercase;font-weight:700">J Portail client prive</span>
    <h1>Bienvenue, {{ auth()->user()->nom }}</h1>
    <p class="lead">{{ $counters['total'] }} dossier(s) accessibles · {{ $counters['archive'] }} scellé(s) · {{ $counters['valide'] }} validé(s)</p>
    <div class="big-search">
        <i data-lucide="search" class="search-i"></i>
        <input placeholder="Rechercher dans mes dossiers…">
    </div>
</div>

<h3 style="margin:0 0 16px;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--slate-500);font-weight:700">Mes dossiers juridiques</h3>

@if ($documents->isEmpty())
    <div class="card" style="padding:80px;text-align:center;color:var(--slate-500)">
        <i data-lucide="folder-x" style="width:48px;height:48px;margin-bottom:12px"></i>
        <h3 style="color:var(--navy-900);margin:6px 0">Aucun dossier accessible</h3>
        <p>Votre conseiller juridique n'a pas encore partagé de dossiers avec vous.</p>
    </div>
@else
<div class="gallery">
    @foreach ($documents as $i => $d)
        @php
            $skins = ['', 'violet', 'emerald', 'amber', 'crimson'];
            $skin = $skins[$i % count($skins)];
        @endphp
        <div class="case-card">
            <div class="case-cover {{ $skin }}">
                <div class="ref">DOSSIER {{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</div>
                <h3>{{ Str::limit($d->titre, 48) }}</h3>
            </div>
            <div class="case-body">
                <div class="meta-line"><span class="muted">Type</span><span>{{ $d->type ?? '—' }}</span></div>
                <div class="meta-line"><span class="muted">Conseiller</span><span>{{ $d->responsable?->nom ?? '—' }}</span></div>
                <div class="meta-line"><span class="muted">Date</span><span>{{ optional($d->dateCreation)->format('d/m/Y') }}</span></div>
                <div class="meta-line"><span class="muted">Statut</span><span>@include('partials.status-badge', ['status' => $d->statut])</span></div>
                <div class="progress green"><span style="width:{{ $d->statut === 'ARCHIVE' ? 100 : 75 }}%"></span></div>
            </div>
            <div class="case-foot">
                <span class="muted" style="font-size:11.5px">{{ optional($d->dateCreation)->diffForHumans() }}</span>
                <a href="{{ route('client.timeline', $d) }}" class="btn btn-gold"><i data-lucide="eye"></i> Consulter</a>
            </div>
        </div>
    @endforeach
</div>
@endif
</x-app-layout>
