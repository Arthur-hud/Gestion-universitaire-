<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'StudySpace') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ── Sidebar + layout ── */
        body { background: #f0f2f5; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f3460 0%, #16213e 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: width .25s;
        }
        .sidebar .brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
        }
        .sidebar .brand .logo-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: #4ea8de;
        }
        .sidebar .brand .logo-text span { color: #fff; }

        .sidebar .nav-section-label {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255,255,255,.35);
            padding: 1rem 1.5rem .4rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.7);
            padding: .6rem 1.5rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            font-size: .875rem;
            border-radius: 0;
            transition: background .15s, color .15s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.1);
            padding: 1rem 1.5rem;
        }

        /* ── Main area ── */
        .main-wrapper {
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left .25s;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }

        .page-content { padding: 1.75rem 1.5rem; flex: 1; }

        /* ── Cards ── */
        .stat-card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-3px); }

        /* ── Role badge ── */
        .role-badge-admin   { background: #fde8d8; color: #c05621; }
        .role-badge-teacher { background: #d1fae5; color: #065f46; }
        .role-badge-student { background: #dbeafe; color: #1e40af; }

        /* ── Responsive ── */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .overlay {
                display: none;
                position: fixed; inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 99;
            }
            .overlay.show { display: block; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Mobile overlay --}}
<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

{{-- ════════════ SIDEBAR ════════════ --}}
<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <a class="brand" href="{{ url('/') }}">
        <svg width="32" height="44" viewBox="0 0 44 60" fill="none" aria-hidden="true">
            <rect x="0" y="10" width="44" height="40" rx="8" fill="#4ea8de" opacity=".9"/>
            <text x="22" y="37" text-anchor="middle" font-size="22" font-weight="bold" fill="white" font-family="Arial,sans-serif">S</text>
            <rect x="8" y="0" width="28" height="14" rx="3" fill="#4ea8de" opacity=".5"/>
        </svg>
        <div class="logo-text">Study<span>Space</span></div>
    </a>

    {{-- User info --}}
    <div class="px-3 py-3 border-bottom border-white border-opacity-10">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;font-size:.9rem;flex-shrink:0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div style="overflow:hidden">
                <div class="text-white fw-semibold text-truncate" style="font-size:.85rem">
                    {{ auth()->user()->name }}
                </div>
                <span class="badge rounded-pill px-2 py-1 role-badge-{{ auth()->user()->role }}"
                      style="font-size:.65rem">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="mt-2 flex-grow-1">
        <div class="nav-section-label">Principal</div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.users') }}"
               class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
            <a href="{{ route('admin.formations') }}"
               class="nav-link {{ request()->routeIs('admin.formations') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Formations
            </a>
            <a href="{{ route('admin.schedule') }}"
               class="nav-link {{ request()->routeIs('admin.schedule') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Emplois du temps
            </a>
            <div class="nav-section-label">Paramètres</div>
            <a href="{{ route('admin.settings') }}"
               class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Paramètres
            </a>

        @elseif(auth()->user()->role === 'teacher')
            <a href="{{ route('teacher.dashboard') }}"
               class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="{{ route('teacher.courses') }}"
               class="nav-link {{ request()->routeIs('teacher.courses') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i> Mes cours
            </a>
            <a href="{{ route('teacher.students') }}"
               class="nav-link {{ request()->routeIs('teacher.students') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Mes étudiants
            </a>
            <a href="{{ route('teacher.grades') }}"
               class="nav-link {{ request()->routeIs('teacher.grades') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> Notes
            </a>
            <a href="{{ route('teacher.schedule') }}"
               class="nav-link {{ request()->routeIs('teacher.schedule') ? 'active' : '' }}">
                <i class="bi bi-calendar3-week"></i> Emploi du temps
            </a>

        @else
            <a href="{{ route('student.dashboard') }}"
               class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="{{ route('student.courses') }}"
               class="nav-link {{ request()->routeIs('student.courses') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Mes cours
            </a>
            <a href="{{ route('student.grades') }}"
               class="nav-link {{ request()->routeIs('student.grades') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Mes notes
            </a>
            <a href="{{ route('student.schedule') }}"
               class="nav-link {{ request()->routeIs('student.schedule') ? 'active' : '' }}">
                <i class="bi bi-calendar3-week"></i> Emploi du temps
            </a>
            <a href="{{ route('student.documents') }}"
               class="nav-link {{ request()->routeIs('student.documents') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Documents
            </a>
        @endif
    </nav>

    {{-- Sidebar footer --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
            </button>
        </form>
    </div>
</aside>

{{-- ════════════ MAIN WRAPPER ════════════ --}}
<div class="main-wrapper">

    {{-- Topbar --}}
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            @isset($header)
                <h6 class="mb-0 fw-bold text-dark">{{ $header }}</h6>
            @endisset
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small d-none d-sm-block">
                {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-light">
                <i class="bi bi-person-circle"></i>
            </a>
        </div>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-3 mt-3 mb-0 rounded-3">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3 mb-0 rounded-3">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Page content --}}
    <main class="page-content">
        {{ $slot }}
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
</script>
@stack('scripts')
</body>
</html>
