@csrf
@isset($user)
    @method('PUT')
@endisset

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Nom complet</label>
        <input name="nom" value="{{ old('nom', $user->nom ?? '') }}" required
               style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Email</label>
        <input name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required
               style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Rôle</label>
        <select name="role" required style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
            @foreach ($roles as $r)
                <option value="{{ $r }}" @selected(old('role', $user?->getRoleNames()->first()) === $r)>{{ $r }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">
            Mot de passe @isset($user)<span class="muted">(laisser vide pour ne pas changer)</span>@endisset
        </label>
        <input name="password" type="password" autocomplete="new-password" {{ isset($user) ? '' : 'required' }}
               style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px">
    </div>
</div>

<div style="display:flex;gap:10px;margin-top:24px">
    <button class="btn btn-gold" type="submit"><i data-lucide="save"></i> Enregistrer</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Annuler</a>
</div>
