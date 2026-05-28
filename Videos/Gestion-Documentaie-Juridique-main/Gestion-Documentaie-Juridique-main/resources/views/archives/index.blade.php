<x-app-layout>
@push('title') Salle de Scellement @endpush
@push('head')
<style>
  .modal-back{position:fixed;inset:0;background:rgba(11,31,58,.6);backdrop-filter:blur(6px);display:none;justify-content:center;align-items:center;z-index:80;padding:20px}
  .modal-back.open{display:flex}
  .modal{width:560px;max-width:100%;animation:pop .25s ease-out}
  @keyframes pop{from{transform:scale(.92);opacity:0}to{transform:scale(1);opacity:1}}
</style>
@endpush

@include('partials.page-title', [
    'crumbs' => 'Coffre-fort / <b>Salle de Scellement Numérique</b>',
    'title'  => $documents->count().' document(s) validé(s) en attente de scellement',
    'actions'=> '<a href="'.route('archives.vault').'" class="btn btn-ghost"><i data-lucide="folder-lock"></i> Le Vault</a>'
])

<div class="grid-2" style="grid-template-columns:1fr 320px">
    <div class="card">
        <div class="card-header"><h3>File d'attente — documents validés</h3><div class="sub">tous validés par le Responsable Juridique</div></div>
        @if ($documents->isEmpty())
            <div style="padding:60px;text-align:center;color:var(--slate-500)">
                <i data-lucide="inbox" style="width:48px;height:48px;margin-bottom:10px"></i>
                <div>Aucun document en attente d'archivage.</div>
            </div>
        @else
        <table class="data">
            <thead><tr><th>ID</th><th>Document</th><th>Validé par</th><th>Date</th><th>Statut</th><th></th></tr></thead>
            <tbody>
                @foreach ($documents as $d)
                    <tr>
                        <td class="cell-id">DOC-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td><b>{{ $d->titre }}</b><div class="cell-id">{{ $d->type ?? '—' }}</div></td>
                        <td>{{ $d->responsable?->nom ?? '—' }}</td>
                        <td>{{ optional($d->dateCreation)->format('d/m/Y') }}</td>
                        <td>@include('partials.status-badge', ['status' => $d->statut])</td>
                        <td>
                            <form method="POST" action="{{ route('archives.store', $d) }}" style="display:inline">
                                @csrf
                                <button class="btn btn-gold" onclick="return confirm('Sceller définitivement le document {{ addslashes($d->titre) }} ?')"><i data-lucide="lock"></i> Archiver</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <div class="col-flex">
        <div class="card">
            <div class="card-header"><h3>Procédure de scellement</h3></div>
            <div class="card-body" style="font-size:12.5px;display:flex;flex-direction:column;gap:10px">
                <div><i data-lucide="check-circle-2" style="width:14px;height:14px;color:var(--green-500);vertical-align:-2px"></i> 1. Calcul du hash SHA-256</div>
                <div><i data-lucide="check-circle-2" style="width:14px;height:14px;color:var(--green-500);vertical-align:-2px"></i> 2. Horodatage qualifié RFC 3161</div>
                <div><i data-lucide="check-circle-2" style="width:14px;height:14px;color:var(--green-500);vertical-align:-2px"></i> 3. Signature eIDAS niveau qualifié</div>
                <div><i data-lucide="check-circle-2" style="width:14px;height:14px;color:var(--green-500);vertical-align:-2px"></i> 4. Génération QR + certificat</div>
                <div><i data-lucide="check-circle-2" style="width:14px;height:14px;color:var(--green-500);vertical-align:-2px"></i> 5. Verrou WORM (Write Once Read Many)</div>
            </div>
        </div>
        <div class="card" style="background:var(--navy-900);color:#fff;border-color:var(--navy-800)">
            <div class="card-body" style="text-align:center">
                <i data-lucide="shield-check" style="width:48px;height:48px;color:var(--gold-500);margin-bottom:8px"></i>
                <div style="font-size:11px;letter-spacing:2px;color:var(--gold-500);text-transform:uppercase;font-weight:700">Conformité</div>
                <div style="font-size:14px;color:#fff;margin-top:6px;line-height:1.5">eIDAS · ISO 27001<br>RGPD · Loi 09-08</div>
            </div>
        </div>
    </div>
</div>

@if ($sealedRecently->isNotEmpty())
    <div style="height:18px"></div>
    <div class="card">
        <div class="card-header"><h3>Derniers scellements</h3><div class="sub">{{ $sealedRecently->count() }} document(s)</div></div>
        <table class="data">
            <thead><tr><th>ID</th><th>Document</th><th>Archivé par</th><th>Date</th><th>Statut</th></tr></thead>
            <tbody>
                @foreach ($sealedRecently as $d)
                    <tr>
                        <td class="cell-id">DOC-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $d->titre }}</td>
                        <td>{{ $d->archiviste?->nom ?? '—' }}</td>
                        <td>{{ optional($d->dateCreation)->format('d/m/Y') }}</td>
                        <td>@include('partials.status-badge', ['status' => $d->statut])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
</x-app-layout>
