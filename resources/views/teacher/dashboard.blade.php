<x-app-layout>
    <x-slot name="title">Enseignant — Tableau de bord</x-slot>
    <x-slot name="header">Espace Professeur</x-slot>

    {{-- Welcome banner --}}
    <div class="card-custom mb-4" style="background: linear-gradient(135deg, rgba(252, 211, 77, 0.2), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--secondary);">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Bonjour, {{ auth()->user()->name }} !</h4>
                <p class="mb-0 text-muted">Préparez vos cours, corrigez vos copies et suivez vos groupes de TD.</p>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(252, 211, 77, 0.1); color: var(--secondary);">
                <i class="bi bi-person-video3"></i>
            </div>
        </div>
    </div>

    {{-- Quick stats --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(16, 185, 129, 0.1); color: var(--primary);">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Cours Dispensés</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $coursesCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary fs-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Étudiants inscrits (uniques)</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $enrolledStudentsCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(252, 211, 77, 0.1); color: var(--secondary);">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Évaluations créées</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $exercisesCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(239, 68, 68, 0.1); color: var(--accent);">
                        <i class="bi bi-calendar3-week"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Notes saisies (vos cours)</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $marksCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="card-custom">
        <div class="card-header-custom d-flex align-items-center gap-2">
            <i class="bi bi-sliders text-primary"></i> <span style="color: white;">Outils Pédagogiques</span>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="{{ route('teacher.courses') }}" class="btn w-100 py-3" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: white; border-radius: 16px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--primary)'; this.style.color='var(--bg-dark)'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(16, 185, 129, 0.1)'; this.style.color='white'; this.style.transform='translateY(0)';">
                        <i class="bi bi-upload d-block mb-2" style="font-size: 2rem;"></i>
                        <span style="font-weight: 500;">Créer un cours / TP</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('teacher.grades') }}" class="btn w-100 py-3" style="background: rgba(252, 211, 77, 0.1); border: 1px solid rgba(252, 211, 77, 0.3); color: white; border-radius: 16px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--secondary)'; this.style.color='var(--bg-dark)'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(252, 211, 77, 0.1)'; this.style.color='white'; this.style.transform='translateY(0)';">
                        <i class="bi bi-pencil-square d-block mb-2" style="font-size: 2rem;"></i>
                        <span style="font-weight: 500;">Saisir des notes</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="btn w-100 py-3" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: white; border-radius: 16px; transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent)'; this.style.color='white'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(239, 68, 68, 0.1)'; this.style.color='white'; this.style.transform='translateY(0)';">
                        <i class="bi bi-check2-square d-block mb-2" style="font-size: 2rem;"></i>
                        <span style="font-weight: 500;">Feuille de présence</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
