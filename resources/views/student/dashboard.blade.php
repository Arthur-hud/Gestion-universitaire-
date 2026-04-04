<x-app-layout>
    <x-slot name="title">Étudiant — Tableau de bord</x-slot>
    <x-slot name="header">Tableau de bord Étudiant</x-slot>

    {{-- Welcome banner --}}
    <div class="card border-0 mb-4 text-white"
         style="background:linear-gradient(135deg,#0f3460,#4ea8de);border-radius:.75rem">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">Bonjour, {{ auth()->user()->name }} !</h4>
                <p class="mb-0 opacity-75">Bienvenue sur votre espace étudiant.</p>
            </div>
            <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center"
                 style="width:64px;height:64px;font-size:1.8rem">
                <i class="bi bi-mortarboard text-white"></i>
            </div>
        </div>
    </div>

    {{-- Quick stats --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary fs-3">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Cours inscrits</div>
                        <div class="fs-3 fw-bold">—</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success fs-3">
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Moyenne générale</div>
                        <div class="fs-3 fw-bold">—</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning fs-3">
                        <i class="bi bi-calendar3-week"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Séances cette semaine</div>
                        <div class="fs-3 fw-bold">—</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger fs-3">
                        <i class="bi bi-file-earmark-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Devoirs rendus</div>
                        <div class="fs-3 fw-bold">—</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="fw-bold mb-0">Accès rapide</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="#" class="btn btn-outline-primary w-100 py-3">
                        <i class="bi bi-journal-text d-block fs-3 mb-2"></i>
                        Mes cours
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="btn btn-outline-success w-100 py-3">
                        <i class="bi bi-bar-chart-line d-block fs-3 mb-2"></i>
                        Mes notes
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="btn btn-outline-info w-100 py-3">
                        <i class="bi bi-calendar3-week d-block fs-3 mb-2"></i>
                        Emploi du temps
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
