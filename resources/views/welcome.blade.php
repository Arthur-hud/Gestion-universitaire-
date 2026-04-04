<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'StudySpace') }} — Portail Universitaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ── Navbar ── */
        .navbar { background: rgba(10, 15, 40, 0.7) !important; backdrop-filter: blur(8px); }
        .navbar-brand .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #4ea8de;
            letter-spacing: -.5px;
            line-height: 1;
        }
        .navbar-brand .logo-text span { color: #fff; }
        .navbar-brand img { height: 60px; }

        /* ── Hero Carousel ── */
        .carousel-slide {
            height: 90vh;
            min-height: 480px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .carousel-slide::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            z-index: 1;
        }
        .slide-1 { background: linear-gradient(135deg, #0f3460 0%, #16213e 100%); }
        .slide-2 { background: linear-gradient(135deg, #1a472a 0%, #0d1b2a 100%); }
        .slide-3 { background: linear-gradient(135deg, #4a0e8f 0%, #1a1a2e 100%); }

        .carousel-caption-custom {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
        }
        .badge-pill {
            background: rgba(78, 168, 222, .2);
            border: 1px solid rgba(78, 168, 222, .5);
            color: #4ea8de;
            font-size: .75rem;
            padding: .4rem 1.2rem;
            border-radius: 50rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            display: inline-block;
        }

        /* ── Feature cards ── */
        .feature-card {
            border: none;
            border-radius: .75rem;
            transition: transform .25s, box-shadow .25s;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,.12); }
        .feature-icon {
            width: 64px; height: 64px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem; margin: 0 auto 1rem;
        }

        /* ── Stats ── */
        .stats-strip { background: linear-gradient(135deg, #0f3460, #16213e); }
        .stat-item h2 { font-size: 2.5rem; font-weight: 800; }

        footer { background: #0d1117; }
    </style>
</head>
<body>

{{-- ════════════════ NAVBAR ════════════════ --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <svg width="44" height="60" viewBox="0 0 44 60" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="0" y="10" width="44" height="40" rx="8" fill="#4ea8de" opacity=".9"/>
                <text x="22" y="37" text-anchor="middle" font-size="22" font-weight="bold" fill="white" font-family="Arial, sans-serif">S</text>
                <rect x="8" y="0" width="28" height="14" rx="3" fill="#4ea8de" opacity=".5"/>
            </svg>
            <div class="logo-text">Study<span>Space</span></div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto ms-3 gap-1">
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ url('/') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="#features">Formations</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="#about">À propos</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="#contact">Contact</a></li>
            </ul>

            @if (Route::has('login'))
                <div class="d-flex gap-2 align-items-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1"></i>Mon espace
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">
                                <i class="bi bi-person-plus me-1"></i>S'inscrire
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>
</nav>

{{-- ════════════════ HERO CAROUSEL ════════════════ --}}
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        {{-- Slide 1 --}}
        <div class="carousel-item active">
            <div class="carousel-slide slide-1">
                <div class="carousel-caption-custom">
                    <span class="badge-pill mb-3">Bienvenue sur StudySpace</span>
                    <h1 class="display-3 fw-bold text-white mb-3">
                        Gérez votre parcours<br>
                        <span style="color:#4ea8de">universitaire</span> facilement
                    </h1>
                    <p class="lead text-white-50 mb-4 mx-auto" style="max-width:580px">
                        Un portail unique pour les étudiants, les enseignants et l'administration.
                        Accédez à vos cours, notes et ressources en quelques clics.
                    </p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 py-3 fw-semibold">
                            <i class="bi bi-rocket-takeoff me-2"></i>Commencer
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-5 py-3">
                            <i class="bi bi-info-circle me-2"></i>En savoir plus
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Slide 2 --}}
        <div class="carousel-item">
            <div class="carousel-slide slide-2">
                <div class="carousel-caption-custom">
                    <span class="badge-pill mb-3" style="border-color:rgba(25,200,115,.5);color:#19c873;background:rgba(25,200,115,.15)">
                        Espace Étudiant
                    </span>
                    <h1 class="display-3 fw-bold text-white mb-3">
                        Vos cours &amp; résultats<br>
                        <span style="color:#19c873">en un seul endroit</span>
                    </h1>
                    <p class="lead text-white-50 mb-4 mx-auto" style="max-width:580px">
                        Consultez votre emploi du temps, téléchargez vos supports de cours
                        et suivez vos notes en temps réel.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-lg px-5 py-3 fw-semibold"
                       style="background:#19c873;color:#fff;border:none">
                        <i class="bi bi-mortarboard me-2"></i>Accès étudiant
                    </a>
                </div>
            </div>
        </div>

        {{-- Slide 3 --}}
        <div class="carousel-item">
            <div class="carousel-slide slide-3">
                <div class="carousel-caption-custom">
                    <span class="badge-pill mb-3" style="border-color:rgba(167,114,255,.5);color:#a772ff;background:rgba(167,114,255,.15)">
                        Administration
                    </span>
                    <h1 class="display-3 fw-bold text-white mb-3">
                        Pilotez votre établissement<br>
                        <span style="color:#a772ff">avec précision</span>
                    </h1>
                    <p class="lead text-white-50 mb-4 mx-auto" style="max-width:580px">
                        Gérez les inscriptions, les affectations et les statistiques
                        depuis un tableau de bord centralisé.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-lg px-5 py-3 fw-semibold"
                       style="background:#a772ff;color:#fff;border:none">
                        <i class="bi bi-shield-lock me-2"></i>Accès administration
                    </a>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Suivant</span>
    </button>
</div>

{{-- ════════════════ STATS STRIP ════════════════ --}}
<section class="stats-strip py-5">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-6 col-md-3 stat-item py-3">
                <h2 class="text-info">5 000+</h2>
                <p class="text-white-50 mb-0 small text-uppercase fw-semibold">Étudiants</p>
            </div>
            <div class="col-6 col-md-3 stat-item py-3">
                <h2 style="color:#19c873">300+</h2>
                <p class="text-white-50 mb-0 small text-uppercase fw-semibold">Enseignants</p>
            </div>
            <div class="col-6 col-md-3 stat-item py-3">
                <h2 style="color:#a772ff">120+</h2>
                <p class="text-white-50 mb-0 small text-uppercase fw-semibold">Formations</p>
            </div>
            <div class="col-6 col-md-3 stat-item py-3">
                <h2 class="text-warning">98%</h2>
                <p class="text-white-50 mb-0 small text-uppercase fw-semibold">Satisfaction</p>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════ FEATURES ════════════════ --}}
<section id="features" class="bg-light py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2">Tout ce dont vous avez besoin</h2>
            <p class="text-muted mx-auto" style="max-width:520px">
                StudySpace regroupe les outils essentiels pour chaque acteur de l'université.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100 p-4 text-center">
                    <div class="feature-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h5 class="fw-bold">Espace Étudiant</h5>
                    <p class="text-muted small">
                        Accédez à votre emploi du temps, vos notes, vos cours et vos devoirs.
                        Soumettez vos travaux en ligne en quelques secondes.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-outline-info btn-sm mt-auto">
                        Accéder <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100 p-4 text-center">
                    <div class="feature-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-person-video3"></i>
                    </div>
                    <h5 class="fw-bold">Espace Enseignant</h5>
                    <p class="text-muted small">
                        Publiez vos supports de cours, gérez les absences, saisissez les notes
                        et communiquez avec vos étudiants.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm mt-auto">
                        Accéder <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100 p-4 text-center">
                    <div class="feature-icon" style="background:rgba(167,114,255,.12);color:#a772ff">
                        <i class="bi bi-buildings-fill"></i>
                    </div>
                    <h5 class="fw-bold">Administration</h5>
                    <p class="text-muted small">
                        Gérez les inscriptions, les filières, les emplois du temps et l'ensemble
                        des utilisateurs depuis un panneau centralisé.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-sm mt-auto"
                       style="color:#a772ff;border:1px solid #a772ff">
                        Accéder <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════ ABOUT ════════════════ --}}
<section id="about" class="py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">À propos de StudySpace</h2>
                <p class="text-muted mb-4">
                    StudySpace est la plateforme de gestion universitaire moderne conçue pour simplifier
                    la vie des étudiants, enseignants et administrateurs. Notre mission est de centraliser
                    tous les outils nécessaires à une gestion efficace de l'établissement.
                </p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <span>Interface intuitive</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <span>Sécurité garantie</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <span>Support 24/7</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <span>Mises à jour régulières</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/600x400/0f3460/ffffff?text=StudySpace" alt="About StudySpace" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

{{-- ════════════════ CONTACT ════════════════ --}}
<section id="contact" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2">Contactez-nous</h2>
            <p class="text-muted mx-auto" style="max-width:520px">
                Une question ? Besoin d'aide ? N'hésitez pas à nous contacter.
            </p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-envelope-fill text-primary fs-3 me-3"></i>
                                    <div>
                                        <h6 class="mb-1">Email</h6>
                                        <p class="text-muted small mb-0">support@studyspace.fr</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-telephone-fill text-success fs-3 me-3"></i>
                                    <div>
                                        <h6 class="mb-1">Téléphone</h6>
                                        <p class="text-muted small mb-0">01 23 45 67 89</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-alt-fill text-warning fs-3 me-3"></i>
                                    <div>
                                        <h6 class="mb-1">Adresse</h6>
                                        <p class="text-muted small mb-0">123 Rue de l'Université<br>75000 Paris, France</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock-fill text-info fs-3 me-3"></i>
                                    <div>
                                        <h6 class="mb-1">Horaires</h6>
                                        <p class="text-muted small mb-0">Lun-Ven: 9h-18h<br>Sam: 9h-12h</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════ FOOTER ════════════════ --}}
<footer class="py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start text-white-50 small">
                &copy; {{ date('Y') }} <strong class="text-white">StudySpace</strong> — Portail de Gestion Universitaire
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <a href="{{ route('login') }}" class="text-white-50 small text-decoration-none me-3">Connexion</a>
                <a href="{{ route('register') }}" class="text-white-50 small text-decoration-none">Inscription</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
