<x-guest-layout>
    @section('title', 'Inscription')

    <h2 style="font-family: 'Outfit'; font-size: 1.5rem; margin-bottom: 0.5rem; text-align: center; color: white;">Créer un compte</h2>
    <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Rejoignez la communauté universitaire.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nom Complet</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control" placeholder="ex: Awa Sanogo">
            <x-input-error :messages="$errors->get('name')" class="text-danger" />
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="etudiant@studyspace.ml">
            <x-input-error :messages="$errors->get('email')" class="text-danger" />
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" type="password" name="password" required class="form-control" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="text-danger" />
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="text-danger" />
        </div>

        <div class="form-group">
            <label for="role" class="form-label">Type de compte</label>
            <select id="role" name="role" required class="form-control" style="appearance: auto;">
                <option value="student">Étudiant</option>
                <option value="teacher">Enseignant</option>
                <option value="admin">Administrateur</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="text-danger" />
        </div>

        <button type="submit" class="btn-submit">
            S'inscrire <i class="bi bi-person-plus ms-2"></i>
        </button>

        <div class="auth-links">
            Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </form>
</x-guest-layout>
