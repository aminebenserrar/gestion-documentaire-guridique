<x-app-layout>
@push('title') Rapports PDF @endpush
@push('head')
<style>
  .gen{display:grid;grid-template-columns:320px 1fr 280px;gap:20px}
  .opt{display:flex;align-items:center;gap:10px;padding:9px 11px;border-radius:8px;cursor:pointer;border:1px solid var(--slate-200);background:#fff;font-size:13px}
  .opt.checked{background:rgba(201,162,75,.06);border-color:var(--gold-500)}
  .stage{background:repeating-linear-gradient(45deg,var(--slate-200),var(--slate-200) 6px,var(--slate-100) 6px,var(--slate-100) 12px);border-radius:14px;padding:30px;display:flex;justify-content:center}
  @media (max-width: 1280px){ .gen{grid-template-columns:1fr} }
</style>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Conformité / <b>Générateur de Rapports PDF</b>',
    'title'  => 'Rapport d\'audit · '.now()->translatedFormat('F Y'),
    'actions'=> '<a href="'.route('audit.export').'" class="btn btn-gold"><i data-lucide="download"></i> Exporter (CSV)</a>'
])

<div class="gen">
    <div class="col-flex">
        <div class="card">
            <div class="card-header"><h3>Type de rapport</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
                <label class="opt checked"><input type="radio" name="t" checked> Audit complet (mensuel)</label>
                <label class="opt"><input type="radio" name="t"> Conformité RGPD</label>
                <label class="opt"><input type="radio" name="t"> Activité utilisateur</label>
                <label class="opt"><input type="radio" name="t"> Anomalies &amp; incidents</label>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3>Période</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;gap:8px">
                    <input type="date" value="{{ now()->subDays(30)->format('Y-m-d') }}" style="flex:1;padding:8px;border:1px solid var(--slate-200);border-radius:8px">
                    <input type="date" value="{{ now()->format('Y-m-d') }}" style="flex:1;padding:8px;border:1px solid var(--slate-200);border-radius:8px">
                </div>
                <div style="display:flex;gap:6px;flex-wrap:wrap">
                    <span class="chip">7 j</span><span class="chip" style="background:var(--navy-800);color:#fff;border-color:var(--navy-800)">30 j</span><span class="chip">Trimestre</span><span class="chip">Année</span>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3>Sections</h3></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
                <label class="opt checked"><input type="checkbox" checked> Synthèse exécutive</label>
                <label class="opt checked"><input type="checkbox" checked> Graphiques</label>
                <label class="opt checked"><input type="checkbox" checked> Logs détaillés</label>
                <label class="opt checked"><input type="checkbox" checked> Anomalies</label>
                <label class="opt"><input type="checkbox"> Hashes complets</label>
                <label class="opt checked"><input type="checkbox" checked> Page de signature</label>
            </div>
        </div>
    </div>

    <div class="stage">
        <div class="a4">
            <div class="head">
                <div>
                    <div style="font-size:10px;color:var(--gold-600);letter-spacing:3px;text-transform:uppercase;font-weight:700">Rapport d'audit · Confidentiel</div>
                    <h1>Audit · {{ $stats['period'] }}</h1>
                    <div class="sub">DocPilot · réf. AUD-{{ now()->format('Y-m') }}</div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:9px;color:var(--slate-500)">ÉMIS LE</div>
                    <div style="font-weight:700;color:var(--navy-900)">{{ now()->format('d / m / Y') }}</div>
                    <div style="font-size:9px;color:var(--slate-500);margin-top:8px">AUDITEUR</div>
                    <div style="font-weight:700;color:var(--navy-900)">{{ auth()->user()->nom }}</div>
                </div>
            </div>

            <h3>1. Synthèse exécutive</h3>
            <p>Au cours de la période sous revue, la plateforme a traité <b>{{ number_format($stats['total']) }} documents</b>. Sur l'ensemble du cycle :
            <b>{{ number_format($stats['valide']) }} validations</b> et <b>{{ number_format($stats['rejete']) }} rejets</b> ont été enregistrés.
            <b>{{ number_format($stats['archive']) }} documents</b> sont scellés et placés dans le coffre-fort numérique.
            Le journal d'audit comporte <b>{{ number_format($stats['logs']) }} entrées</b> traçant l'intégralité des actions.</p>

            <h3>2. Indicateurs clés</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin:8px 0">
                <div style="border:1px solid var(--slate-200);border-radius:8px;padding:8px;text-align:center"><div style="font-size:9px;color:var(--slate-500);text-transform:uppercase;letter-spacing:.5px">Saisis</div><div style="font-size:18px;font-weight:700;color:var(--slate-700)">{{ $stats['saisi'] }}</div></div>
                <div style="border:1px solid var(--slate-200);border-radius:8px;padding:8px;text-align:center"><div style="font-size:9px;color:var(--slate-500);text-transform:uppercase;letter-spacing:.5px">Validés</div><div style="font-size:18px;font-weight:700;color:var(--green-500)">{{ $stats['valide'] }}</div></div>
                <div style="border:1px solid var(--slate-200);border-radius:8px;padding:8px;text-align:center"><div style="font-size:9px;color:var(--slate-500);text-transform:uppercase;letter-spacing:.5px">Archivés</div><div style="font-size:18px;font-weight:700;color:var(--navy-800)">{{ $stats['archive'] }}</div></div>
            </div>

            <h3>3. Recommandations</h3>
            <p>Forcer l'activation du 2FA pour tous les comptes Saisie. Auditer trimestriellement les motifs de rejet. Maintenir la rotation hebdomadaire des sauvegardes WORM.</p>

            <div class="stamp">CONFIDENTIEL</div>
        </div>
    </div>

    <div class="col-flex">
        <div class="card">
            <div class="card-header"><h3>Sommaire</h3></div>
            <div class="card-body" style="font-size:12.5px;display:flex;flex-direction:column;gap:6px">
                <div style="display:flex;justify-content:space-between"><span>1. Synthèse</span><span class="muted">p.1</span></div>
                <div style="display:flex;justify-content:space-between"><span>2. Indicateurs</span><span class="muted">p.2</span></div>
                <div style="display:flex;justify-content:space-between"><span>3. Anomalies</span><span class="muted">p.4</span></div>
                <div style="display:flex;justify-content:space-between"><span>4. Logs</span><span class="muted">p.6</span></div>
                <div style="display:flex;justify-content:space-between"><span>5. Signatures</span><span class="muted">p.10</span></div>
            </div>
        </div>
        <a href="{{ route('audit.export') }}" class="btn btn-gold btn-xl" style="justify-content:center"><i data-lucide="file-output"></i> Exporter le rapport</a>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.opt input').forEach(i=>i.addEventListener('change',e=>{
    const o=e.target.closest('.opt');
    if(e.target.type==='radio'){o.parentElement.querySelectorAll('.opt').forEach(x=>x.classList.remove('checked'));}
    o.classList.toggle('checked',e.target.checked||e.target.type==='radio');
}));
</script>
@endpush
</x-app-layout>
