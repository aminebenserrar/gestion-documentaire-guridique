@csrf
@isset($document)
    @method('PUT')
@endisset

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
    <div style="grid-column:1/-1">
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Titre *</label>
        <input name="titre" required value="{{ old('titre', $document->titre ?? '') }}"
               style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Type</label>
        <input name="type" value="{{ old('type', $document->type ?? '') }}"
               placeholder="Contrat, Procuration, Statuts…"
               style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">
            Fichier @if(isset($document) && $document->cheminFichier) <span class="muted">(remplacer si besoin)</span> @endif
        </label>
        <input type="file" name="fichier" accept=".pdf,.png,.jpg,.jpeg,.tiff"
               style="width:100%;padding:8px;border:1px dashed var(--slate-300);border-radius:10px;background:var(--slate-100)">
    </div>
    <div style="grid-column:1/-1">
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Description</label>
        <textarea name="description" rows="4" style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">{{ old('description', $document->description ?? '') }}</textarea>
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Client</label>
        <select name="client_id" style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
            <option value="">— aucun —</option>
            @foreach ($clients as $c)
                <option value="{{ $c->id }}" @selected(old('client_id', $document->client_id ?? null) == $c->id)>{{ $c->nom }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Auditeur</label>
        <select name="auditeur_id" style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
            <option value="">— aucun —</option>
            @foreach ($auditeurs as $a)
                <option value="{{ $a->id }}" @selected(old('auditeur_id', $document->auditeur_id ?? null) == $a->id)>{{ $a->nom }}</option>
            @endforeach
        </select>
    </div>
</div>

<div style="display:flex;gap:10px;margin-top:24px">
    <button class="btn btn-gold" type="submit"><i data-lucide="save"></i> Enregistrer &amp; soumettre</button>
    <a href="{{ route('documents.index') }}" class="btn btn-ghost">Annuler</a>
</div>
