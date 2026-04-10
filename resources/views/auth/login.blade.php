<x-guest-layout>
    @section('title', 'Connexion')

    <h2 style="font-family: 'Outfit'; font-size: 1.5rem; margin-bottom: 0.5rem; text-align: center; color: white;">Bon retour !</h2>
    <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Accédez à votre espace universitaire.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email Universitaire</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" placeholder="etudiant@studyspace.ml">
            <x-input-error :messages="$errors->get('email')" class="text-danger" />
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" type="password" name="password" required class="form-control" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="text-danger" />
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;" class="form-group">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-muted); font-size: 0.9rem;">
                <input type="checkbox" name="remember" style="accent-color: var(--primary);">
                Se souvenir de moi
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="color: var(--text-muted); font-size: 0.85rem; text-decoration: none;">Mot de passe oublié ?</a>
            @endif
        </div>

        <button type="submit" class="btn-submit">
            Se connecter <i class="bi bi-box-arrow-in-right ms-2"></i>
        </button>

        <div class="auth-links">
            Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a>
        </div>
    </form>
</x-guest-layout>
