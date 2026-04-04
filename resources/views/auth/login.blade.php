<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — {{ config('app.name', 'StudySpace') }}</title>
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
        <div class="col-md-5 col-lg-4">
            <div class="card auth-card p-4 p-md-5 bg-dark text-white">

                {{-- Brand --}}
                <div class="text-center mb-4">
                    <div class="brand-logo">Study<span>Space</span></div>
                    <p class="text-white-50 small mt-1">Portail de Gestion Universitaire</p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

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
                                   placeholder="nom@universite.fr" required autofocus autocomplete="username">
                            @error('email')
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
                                   placeholder="••••••••" required autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Remember + forgot --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                            <label class="form-check-label text-white-50 small" for="remember_me">
                                Se souvenir de moi
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-info small text-decoration-none">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                    </button>
                </form>

                @if (Route::has('register'))
                    <div class="text-center mt-4">
                        <span class="text-white-50 small">Pas encore de compte ?</span>
                        <a href="{{ route('register') }}" class="text-info small ms-1 text-decoration-none">S'inscrire</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
