<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'StudySpace Mali') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --secondary: #fcd34d;
            --accent: #ef4444;
            --bg-dark: #0f172a;
            --bg-lighter: #1e293b;
            --bg-card: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-logo { font-family: 'Outfit', sans-serif; }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--bg-lighter);
            border-right: 1px solid var(--glass-border);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
            font-size: 1.25rem;
            font-weight: 800;
            border-bottom: 1px solid var(--glass-border);
        }

        .brand span { color: var(--primary); }

        .logo-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--bg-dark);
            font-weight: 900;
            font-family: 'Outfit', sans-serif;
        }

        .nav-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            padding: 1.5rem 1.5rem 0.5rem;
        }

        .nav-link {
            color: var(--text-muted);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            text-decoration: none;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.05);
            color: white;
            border-left-color: var(--primary);
        }

        .nav-link i { font-size: 1.1rem; width: 24px; text-align: center; }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--glass-border);
            padding: 1rem 1.5rem;
        }

        /* ── Main Wrapper & Topbar ── */
        .main-wrapper {
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar h6 {
            color: white;
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
        }

        .page-content { padding: 2rem; flex: 1; }

        /* ── Reusable Premium Cards ── */
        .card-custom {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            color: white;
        }

        .card-header-custom {
            border-bottom: 1px solid var(--glass-border);
            padding: 1.5rem;
            font-family: 'Outfit';
            font-weight: 600;
            font-size: 1.1rem;
        }

        .table-custom { color: var(--text-muted); }
        .table-custom th { color: white; border-bottom-color: var(--glass-border); font-weight: 600; }
        .table-custom td { border-bottom-color: var(--glass-border); vertical-align: middle; }

        /* ── Role badges ── */
        .role-admin   { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .role-teacher { background: rgba(252, 211, 77, 0.15); color: #fbbf24; border: 1px solid rgba(252, 211, 77, 0.3); }
        .role-student { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }

        .btn-primary-custom {
            background: var(--primary);
            color: var(--bg-dark);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }
        .btn-primary-custom:hover { background: var(--primary-hover); color: var(--bg-dark); }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ url('/') }}">
        <div class="logo-icon">S</div>
        StudySpace <span>Mali</span>
    </a>

    <div class="px-4 py-4 border-bottom" style="border-color: var(--glass-border) !important;">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 45px; height: 45px; border-radius: 12px; background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: bold; color: var(--bg-dark); font-family: Outfit;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div style="overflow: hidden;">
                <div style="font-weight: 600; font-size: 0.95rem; white-space: nowrap; text-overflow: ellipsis; overflow: hidden; color: white;">
                    {{ auth()->user()->name }}
                </div>
                <span class="badge rounded-pill px-2 py-1 mt-1 role-{{ auth()->user()->role }}" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>
        </div>
    </div>

    <nav class="mt-2 flex-grow-1">
        <div class="nav-section-label">Navigation</div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Vue d'ensemble
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
            <a href="{{ route('admin.formations') }}" class="nav-link {{ request()->routeIs('admin.formations') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Filières (Formations)
            </a>
            <a href="{{ route('admin.schedule') }}" class="nav-link {{ request()->routeIs('admin.schedule') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Emplois du temps
            </a>
        @elseif(auth()->user()->role === 'teacher')
            <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Tableau de bord
            </a>
            <a href="{{ route('teacher.courses') }}" class="nav-link {{ request()->routeIs('teacher.courses') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i> Mes Matières
            </a>
            <a href="{{ route('teacher.students') }}" class="nav-link {{ request()->routeIs('teacher.students') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i> Étudiants
            </a>
            <a href="{{ route('teacher.grades') }}" class="nav-link {{ request()->routeIs('teacher.grades') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> Évaluations & Notes
            </a>
        @else
            <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Espace Personnel
            </a>
            <a href="{{ route('student.courses') }}" class="nav-link {{ request()->routeIs('student.courses') ? 'active' : '' }}">
                <i class="bi bi-journals"></i> Mes Cours
            </a>
            <a href="{{ route('student.grades') }}" class="nav-link {{ request()->routeIs('student.grades') ? 'active' : '' }}">
                <i class="bi bi-award"></i> Relevé de Notes
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100" style="border-radius: 8px; font-weight: 500;">
                <i class="bi bi-power me-2"></i>Déconnexion
            </button>
        </form>
    </div>
</aside>

<div class="main-wrapper">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" onclick="toggleSidebar()" style="border-color: var(--glass-border); color: white;">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="mb-0">{{ $header ?? 'Tableau de bord' }}</h6>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span style="color: var(--text-muted); font-size: 0.9rem;">
                {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
            <a href="{{ route('profile.edit') }}" style="color: white; font-size: 1.2rem; margin-left: 1rem;">
                <i class="bi bi-person-circle"></i>
            </a>
        </div>
    </div>

    <main class="page-content">
        {{ $slot }}
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() { document.getElementById('sidebar').classList.toggle('show'); }
</script>
@stack('scripts')
</body>
</html>
