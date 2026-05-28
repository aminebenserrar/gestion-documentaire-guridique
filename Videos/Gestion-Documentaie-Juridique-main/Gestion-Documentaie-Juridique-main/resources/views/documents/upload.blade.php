<x-app-layout>
@push('title') Mass Upload Center @endpush

@include('partials.page-title', [
    'crumbs' => 'Productivité / <b>Mass Upload Center</b>',
    'title'  => 'Téléchargement en masse — OCR &amp; classification',
    'actions'=> '<a href="'.route('documents.create').'" class="btn btn-gold"><i data-lucide="plus"></i> Saisie unitaire</a>'
])

<form id="upload-form" method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="dropzone" id="drop" onclick="document.getElementById('file-input').click()">
        <div class="big-ic"><i data-lucide="upload-cloud" style="width:36px;height:36px"></i></div>
        <h2>Glissez-déposez vos documents ici</h2>
        <p class="muted">ou cliquez pour sélectionner — PDF, JPG, PNG · jusqu'à 50 MB par fichier</p>
        <input id="file-input" type="file" name="fichier" accept=".pdf,.png,.jpg,.jpeg,.tiff" style="display:none" required>
        <div style="display:flex;gap:8px;justify-content:center;margin-top:18px;flex-wrap:wrap">
            <span class="chip"><i data-lucide="scan-line" style="width:13px;height:13px"></i> OCR multilingue</span>
            <span class="chip"><i data-lucide="sparkles" style="width:13px;height:13px"></i> Auto-classification</span>
            <span class="chip"><i data-lucide="shield" style="width:13px;height:13px"></i> Hash SHA-256</span>
        </div>
    </div>

    <div style="height:18px"></div>

    <div class="card">
        <div class="card-header"><h3>Métadonnées du document</h3><div class="sub">Étape unique</div></div>
        <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div>
                <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Titre *</label>
                <input name="titre" required value="{{ old('titre') }}"
                       style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
            </div>
            <div>
                <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Type</label>
                <input name="type" placeholder="Ex: Contrat, Procuration…" value="{{ old('type') }}"
                       style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
            </div>
            <div style="grid-column:1/-1">
                <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Description</label>
                <textarea name="description" rows="3" style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">{{ old('description') }}</textarea>
            </div>
            <div>
                <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Client</label>
                <select name="client_id" style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
                    <option value="">— aucun —</option>
                    @foreach ($clients as $c) <option value="{{ $c->id }}">{{ $c->nom }}</option> @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Auditeur</label>
                <select name="auditeur_id" style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
                    <option value="">— aucun —</option>
                    @foreach ($auditeurs as $a) <option value="{{ $a->id }}">{{ $a->nom }}</option> @endforeach
                </select>
            </div>
        </div>
    </div>

    <div style="height:18px"></div>
    <div class="card" id="preview" style="display:none">
        <div class="card-header"><h3>Aperçu du fichier</h3></div>
        <div class="card-body" id="preview-body" style="font-size:13px;color:var(--slate-700)"></div>
    </div>

    <div style="display:flex;gap:10px;margin-top:24px;justify-content:flex-end">
        <a href="{{ route('documents.index') }}" class="btn btn-ghost">Annuler</a>
        <button class="btn btn-gold btn-lg" type="submit"><i data-lucide="upload-cloud"></i> Téléverser &amp; soumettre en révision</button>
    </div>
</form>

@push('scripts')
<script>
const drop = document.getElementById('drop');
const input = document.getElementById('file-input');
const preview = document.getElementById('preview');
const body = document.getElementById('preview-body');

['dragover','dragenter'].forEach(e=>drop.addEventListener(e,ev=>{ev.preventDefault();drop.style.borderColor='var(--gold-500)';drop.style.background='linear-gradient(180deg,#FFFBEF,#FFF7DD)';}));
['dragleave','drop'].forEach(e=>drop.addEventListener(e,ev=>{ev.preventDefault();drop.style.borderColor='';drop.style.background='';}));
drop.addEventListener('drop',ev=>{if(ev.dataTransfer.files.length){input.files=ev.dataTransfer.files;showPreview();}});
input.addEventListener('change',showPreview);
function showPreview(){
    if(!input.files.length){preview.style.display='none';return;}
    const f=input.files[0];
    body.innerHTML = `
      <div style="display:flex;gap:14px;align-items:center">
        <div class="thumb"></div>
        <div style="flex:1">
          <div style="font-weight:600;color:var(--navy-900)">${f.name}</div>
          <div class="muted" style="font-size:11.5px">${(f.size/1024/1024).toFixed(2)} MB · ${f.type || 'inconnu'}</div>
          <div class="progress" style="margin-top:8px"><span style="width:100%"></span></div>
          <div style="margin-top:6px;color:var(--green-500);font-size:12px"><i data-lucide="check-circle-2" style="width:13px;height:13px;vertical-align:-2px"></i> Prêt à téléverser</div>
        </div>
      </div>`;
    preview.style.display='block';
    if(window.lucide) lucide.createIcons();
}
</script>
@endpush
</x-app-layout>
