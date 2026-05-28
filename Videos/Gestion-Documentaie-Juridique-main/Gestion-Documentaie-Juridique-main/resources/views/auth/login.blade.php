<x-guest-layout>
    <h2>Connexion</h2>
    <p class="lead">Accédez à l'espace correspondant à votre rôle.</p>

    @if (session('status'))
        <div style="background:var(--green-100);color:#15803D;padding:10px 12px;border-radius:8px;font-size:13px;margin-bottom:14px">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required>
            @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field" style="display:flex;align-items:center;justify-content:space-between;font-size:12.5px;color:var(--slate-500)">
            <label style="display:flex;gap:6px;align-items:center"><input type="checkbox" name="remember"> Se souvenir de moi</label>
        </div>
        <button class="btn btn-gold btn-lg" type="submit" style="width:100%;justify-content:center">
            <i data-lucide="log-in"></i> Se connecter
        </button>
    </form>
</x-guest-layout>
