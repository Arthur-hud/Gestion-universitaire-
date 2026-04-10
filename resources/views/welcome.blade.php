<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="StudySpace Mali - Portail Universitaire. Gérez vos cours, notes et absences en toute simplicité.">
    <title>StudySpace Mali — L'Excellence Universitaire</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --secondary: #fcd34d;
            --accent: #ef4444;
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-muted: #cbd5e1;
            --glass-border: rgba(255, 255, 255, 0.1);
            --glass-bg: rgba(15, 23, 42, 0.85);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(16, 185, 129, 0.15), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(239, 68, 68, 0.15), transparent 25%);
        }

        h1, h2, h3, h4, h5, .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* ── Advanced Glassmorphism Navbar ── */
        header {
            position: fixed;
            top: 0; width: 100%; z-index: 1000;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            background: var(--glass-bg);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .nav-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .logo span { color: var(--primary); }

        .logo-icon {
            width: clamp(32px, 5vw, 40px); height: clamp(32px, 5vw, 40px);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--bg-dark);
            font-weight: 900;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a:hover, .nav-links a.active { color: white; }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px; left: 0;
            width: 0%; height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }

        .auth-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
        }

        .btn {
            padding: 0.6rem clamp(1rem, 3vw, 1.5rem);
            border-radius: 50px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 1px solid var(--glass-border);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--primary);
            color: var(--bg-dark);
            border: none;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        /* ── Dynamic Hero Section ── */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 6rem;
            padding-bottom: 4rem;
        }

        .hero-content {
            flex: 1;
            max-width: 650px;
            z-index: 2;
        }

        .badge {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            line-height: 1.1;
            margin-bottom: 1.5rem;
            color: white;
            font-weight: 800;
        }

        .hero h1 span {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 600px;
        }
        
        .hero-actions {
            display: flex; 
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* ── Premium Statistics ── */
        .stats-section {
            padding: 4rem 0;
            border-top: 1px solid var(--glass-border);
            border-bottom: 1px solid var(--glass-border);
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(5px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item h3 {
            font-size: clamp(2rem, 4vw, 3rem);
            color: white;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #fff, var(--text-muted));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item p {
            color: var(--text-muted);
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        /* ── Features Section ── */
        .features { padding: clamp(4rem, 8vw, 8rem) 0; }

        .section-header {
            text-align: center;
            margin-bottom: clamp(3rem, 5vw, 5rem);
            padding: 0 1rem;
        }

        .section-header h2 {
            font-size: clamp(2rem, 4vw, 2.5rem);
            color: white;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(255,255,255,0.2);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .feature-card:hover::before { opacity: 1; }

        .f-icon {
            width: 60px; height: 60px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .c-student { background: rgba(16, 185, 129, 0.1); color: var(--primary); }
        .c-teacher { background: rgba(252, 211, 77, 0.1); color: var(--secondary); }
        .c-admin { background: rgba(239, 68, 68, 0.1); color: var(--accent); }

        .feature-card h3 {
            color: white;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .feature-link {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            transition: gap 0.3s ease, color 0.3s ease;
            margin-top: auto;
        }

        .feature-card:hover .feature-link { gap: 0.8rem; color: var(--primary); }

        /* ── Graphic Elements (Desktop only) ── */
        .hero-graphic {
            position: absolute;
            right: 0%;
            top: 50%;
            transform: translateY(-50%);
            width: 500px;
            height: 500px;
            z-index: 1;
            pointer-events: none;
        }

        .floating-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            position: absolute;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: float 6s ease-in-out infinite;
        }

        .card-1 { top: 10%; right: 10%; animation-delay: 0s; width: 250px; }
        .card-2 { bottom: 20%; left: 0; animation-delay: 2s; width: 280px; border-left: 4px solid var(--primary); }
        .card-3 { top: 40%; right: -5%; animation-delay: 4s; width: 200px; border-left: 4px solid var(--accent); }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* ── Footer ── */
        footer {
            background: #020617;
            padding: 4rem 0 2rem;
            border-top: 1px solid var(--glass-border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: clamp(2rem, 5vw, 4rem);
            margin-bottom: 3rem;
        }

        .footer-brand p {
            color: var(--text-muted);
            margin-top: 1rem;
            max-width: 300px;
            line-height: 1.6;
        }

        .footer-links h4 {
            color: white;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            font-family: 'Outfit';
        }

        .footer-links ul { list-style: none; }
        .footer-links li { margin-bottom: 0.8rem; }
        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover { color: var(--primary); }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: #64748b;
            font-size: 0.9rem;
        }

        /* ── Real Responsiveness overrides ── */
        @media (max-width: 900px) {
            .hero-graphic { display: none; }
            .hero-content {
                max-width: 100%;
                text-align: center;
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            .hero-actions { justify-content: center; }
            .badge { margin: 0 auto 1.5rem; }
            
            /* Responsive nav */
            .nav-links {
                position: fixed;
                top: 70px;
                left: 0;
                width: 100%;
                background: var(--bg-dark);
                flex-direction: column;
                padding: 2rem;
                gap: 1.5rem;
                border-bottom: 1px solid var(--glass-border);
                transform: translateY(-150%);
                transition: transform 0.3s ease;
                z-index: 999;
            }
            
            .nav-links.active { transform: translateY(0); }
            
            .mobile-toggle { display: block; }
            .auth-buttons { display: none; }
            
            .nav-links .auth-buttons-mobile {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                width: 100%;
                margin-top: 1rem;
                padding-top: 1.5rem;
                border-top: 1px solid var(--glass-border);
            }
            
            .nav-links .auth-buttons-mobile .btn { width: 100%; justify-content: center; }
            
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
            .footer-brand p { margin: 1rem auto; }
        }

        @media (min-width: 901px) {
            .auth-buttons-mobile { display: none; }
        }

        @media (max-width: 480px) {
            .hero { padding-top: 8rem; }
            .hero-actions { flex-direction: column; width: 100%; }
            .hero-actions .btn { width: 100%; justify-content: center; }
            .feature-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>

    <header>
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="logo">
                <div class="logo-icon">S</div>
                StudySpace <span>Mali</span>
            </a>
            
            <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            
            <nav class="nav-links" id="navLinks">
                <a href="{{ url('/') }}" class="active">Accueil</a>
                <a href="#formations">Filières</a>
                <a href="#about">À propos</a>
                
                {{-- Mobile Auth Buttons --}}
                <div class="auth-buttons-mobile">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                <i class="bi bi-grid-fill"></i> Mon Espace
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline">Se connecter</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>

            <div class="auth-buttons">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            <i class="bi bi-grid-fill"></i> Mon Espace
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">Se connecter</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <section class="hero container">
        <div class="hero-content">
            <div class="badge"><i class="bi bi-star-fill me-1"></i> Plateforme N°1 au Mali</div>
            <h1>Façonnez votre avenir académique <span>dès aujourd'hui</span></h1>
            <p>Le Portail Universitaire de Bamako. Connectez-vous à vos cours, consultez vos notes et interagissez avec vos professeurs depuis une interface unique, moderne et sécurisée.</p>
            
            <div class="hero-actions">
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">
                    Rejoindre maintenant <i class="bi bi-arrow-right"></i>
                </a>
                <a href="#formations" class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1.1rem;">
                    Découvrir plus
                </a>
            </div>
        </div>

        <div class="hero-graphic">
            <div class="floating-card card-1">
                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #34d399;"></div>
                    <div>
                        <div style="font-weight: 600; color: white;">Aïssata Traoré</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">Informatique G3</div>
                    </div>
                </div>
                <div style="height: 8px; background: rgba(255,255,255,0.1); border-radius: 4px; margin-bottom: 0.5rem;"><div style="width: 85%; height: 100%; background: var(--primary); border-radius: 4px;"></div></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);">Moyenne: 17.5/20</div>
            </div>

            <div class="floating-card card-2">
                <h4 style="color: white; margin-bottom: 0.5rem;"><i class="bi bi-journal-code text-warning"></i> Algorithmique</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;">Prof. Oumar Koné a publié un nouveau TD.</p>
                <span style="font-size: 0.75rem; background: rgba(255,255,255,0.1); padding: 4px 8px; border-radius: 4px; color: white;">Il y a 2 heures</span>
            </div>

            <div class="floating-card card-3">
                <h4 style="color: white; margin-bottom: 0.5rem; font-size: 1rem;">Présences</h4>
                <div style="font-size: 2rem; color: var(--primary); font-weight: 700; font-family: 'Outfit';">98%</div>
                <div style="font-size: 0.8rem; color: var(--text-muted);">Ce mois-ci</div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container stats-grid">
            <div class="stat-item">
                <h3>15k+</h3>
                <p>Étudiants Maliens</p>
            </div>
            <div class="stat-item">
                <h3>500+</h3>
                <p>Professeurs Qualifiés</p>
            </div>
            <div class="stat-item">
                <h3>45</h3>
                <p>Filières d'Excellence</p>
            </div>
            <div class="stat-item">
                <h3>100%</h3>
                <p>Gestion Numérique</p>
            </div>
        </div>
    </section>

    <section class="features container" id="formations">
        <div class="section-header">
            <h2>Une expérience sur-mesure</h2>
            <p>Notre portail est conçu spécifiquement pour les réalités des universités du Mali, apportant fluidité et transparence dans l'enseignement supérieur.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="f-icon c-student"><i class="bi bi-mortarboard"></i></div>
                <h3>Espace Étudiant</h3>
                <p>Retrouvez vos cours, téléchargez les supports de TD/TP, consultez vos notes d'examens (Semestre 1 & 2) et soumettez vos devoirs en ligne.</p>
                <a href="{{ route('login') }}" class="feature-link">Accéder au portail <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="feature-card">
                <div class="f-icon c-teacher"><i class="bi bi-person-workspace"></i></div>
                <h3>Espace Professeur</h3>
                <p>Saisissez les notes, gérez les absences, planifiez vos évaluations et communiquez directement avec vos groupes de TD.</p>
                <a href="{{ route('login') }}" class="feature-link">Espace Enseignant <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="feature-card">
                <div class="f-icon c-admin"><i class="bi bi-shield-lock"></i></div>
                <h3>Administration Centrale</h3>
                <p>Gérez les inscriptions académiques de Bamako, de Ségou ou Sikasso. Obtenez des statistiques en temps réel sur les performances.</p>
                <a href="{{ route('login') }}" class="feature-link">Dashoard Admin <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="#" class="logo" style="margin-bottom: 1rem; display: inline-flex;">
                        <div class="logo-icon" style="width: 24px; height: 24px; font-size: 0.8rem; border-radius: 6px;">S</div>
                        <span style="color: var(--primary);">StudySpace</span> Mali
                    </a>
                    <p>Propulsant l'éducation supérieure au Mali grâce aux technologies numériques modernes. Fièrement développé pour nos étudiants.</p>
                </div>
                <div class="footer-links" id="about">
                    <h4>Raccourcis</h4>
                    <ul>
                        <li><a href="#">Accueil</a></li>
                        <li><a href="#formations">Filières</a></li>
                        <li><a href="#">Règlement Académique</a></li>
                        <li><a href="#">Inscriptions</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="#"><i class="bi bi-geo-alt me-2"></i> Colline de Badalabougou, Bamako, Mali</a></li>
                        <li><a href="#"><i class="bi bi-envelope me-2"></i> contact@studyspace.ml</a></li>
                        <li><a href="#"><i class="bi bi-telephone me-2"></i> +223 20 22 XX XX</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                &copy; {{ date('Y') }} StudySpace Mali - Tous droits réservés.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileToggle = document.getElementById('mobileToggle');
            const navLinks = document.getElementById('navLinks');
            const toggleIcon = mobileToggle.querySelector('i');

            mobileToggle.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                
                if (navLinks.classList.contains('active')) {
                    toggleIcon.classList.replace('bi-list', 'bi-x-lg');
                } else {
                    toggleIcon.classList.replace('bi-x-lg', 'bi-list');
                }
            });

            // Close menu when clicking a link
            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('active');
                    toggleIcon.classList.replace('bi-x-lg', 'bi-list');
                });
            });
        });
    </script>
</body>
</html>
