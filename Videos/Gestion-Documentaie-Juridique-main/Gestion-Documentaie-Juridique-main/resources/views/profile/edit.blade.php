<x-app-layout>
@push('title') Mon profil @endpush

@include('partials.page-title', [
    'crumbs' => '<b>Mon profil</b>',
    'title'  => 'Paramètres du compte',
])

<div class="card" style="max-width:780px">
    <div class="card-header"><h3>Informations personnelles &amp; sécurité</h3><div class="sub">Mettre à jour vos identifiants</div></div>
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
                <div>
                    <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Nom</label>
                    <input name="nom" required value="{{ old('nom', $user->nom) }}"
                           style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Email</label>
                    <input name="email" type="email" required value="{{ old('email', $user->email) }}"
                           style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Mot de passe actuel</label>
                    <input name="current_password" type="password" autocomplete="current-password"
                           style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Nouveau mot de passe</label>
                    <input name="new_password" type="password" autocomplete="new-password"
                           style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">
                </div>
                <div style="grid-column:1/-1">
                    <label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:var(--slate-500);font-weight:600;margin-bottom:6px">Confirmation</label>
                    <input name="new_password_confirmation" type="password" autocomplete="new-password"
                           style="width:100%;padding:10px 12px;border:1px solid var(--slate-200);border-radius:10px;font-size:13.5px;font-family:inherit">
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px">
                <button class="btn btn-gold" type="submit"><i data-lucide="save"></i> Enregistrer</button>
                <a href="{{ route('dashboard') }}" class="btn btn-ghost">Retour</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
