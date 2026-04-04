<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — {{ config('app.name', 'StudySpace') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }
        .brand-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #4ea8de;
            letter-spacing: -.5px;
        }
        .brand-logo span { color: #fff; }
        .input-group-text { color: rgba(255,255,255,.6); }
        ::placeholder { color: rgba(255,255,255,.35) !important; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card p-4 p-md-5 bg-dark text-white">

                {{-- Brand --}}
                <div class="text-center mb-4">
                    <div class="brand-logo">Study<span>Space</span></div>
                    <p class="text-white-50 small mt-1">Créer un compte</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label text-white-50 small">Nom complet</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary border-secondary text-white-50">
                                <i class="bi bi-person"></i>
                            </span>
                            <input id="name" type="text" name="name"
                                   value="{{ old('name') }}"
                                   class="form-control bg-secondary border-secondary text-white @error('name') is-invalid @enderror"
                                   placeholder="Prénom Nom" required autofocus autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label text-white-50 small">Adresse e-mail</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary border-secondary text-white-50">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input id="email" type="email" name="email"
                                   value="{{ old('email') }}"
                                   class="form-control bg-secondary border-secondary text-white @error('email') is-invalid @enderror"
                                   placeholder="nom@universite.fr" required autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label for="role" class="form-label text-white-50 small">Rôle</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary border-secondary text-white-50">
                                <i class="bi bi-shield-check"></i>
                            </span>
                            <select id="role" name="role"
                                    class="form-select bg-secondary border-secondary text-white @error('role') is-invalid @enderror"
                                    required>
                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Choisir un rôle --</option>
                                <option value="student"  {{ old('role') === 'student'  ? 'selected' : '' }}>Étudiant(e)</option>
                                <option value="teacher"  {{ old('role') === 'teacher'  ? 'selected' : '' }}>Enseignant(e)</option>
                                <option value="admin"    {{ old('role') === 'admin'    ? 'selected' : '' }}>Administrateur</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label text-white-50 small">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary border-secondary text-white-50">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input id="password" type="password" name="password"
                                   class="form-control bg-secondary border-secondary text-white @error('password') is-invalid @enderror"
                                   placeholder="••••••••" required autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label text-white-50 small">Confirmer le mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary border-secondary text-white-50">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="form-control bg-secondary border-secondary text-white @error('password_confirmation') is-invalid @enderror"
                                   placeholder="••••••••" required autocomplete="new-password">
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>Créer mon compte
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-white-50 small">Déjà inscrit ?</span>
                    <a href="{{ route('login') }}" class="text-info small ms-1 text-decoration-none">Se connecter</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
