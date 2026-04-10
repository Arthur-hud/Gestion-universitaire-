<x-app-layout>
    <x-slot name="title">Étudiant — Tableau de bord</x-slot>
    <x-slot name="header">Espace Personnel Étudiant</x-slot>

    {{-- Welcome banner --}}
    <div class="card-custom mb-4" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--primary);">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Courage, {{ auth()->user()->name }} !</h4>
                <p class="mb-0 text-muted">Votre apprentissage au bout des doigts. Suivez vos cours et soumettez vos devoirs.</p>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(16, 185, 129, 0.1); color: var(--primary);">
                <i class="bi bi-mortarboard"></i>
            </div>
        </div>
    </div>

    {{-- Quick stats --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(16, 185, 129, 0.1); color: var(--primary);">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.65rem;letter-spacing:.08em">Nombre de cours suivis</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $coursesCount }} <span class="badge bg-primary fs-6" style="vertical-align: middle;">Inscrit</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center"
                         style="width: 52px; height: 68px; background: linear-gradient(165deg, #fcd34d 0%, #d97706 55%, #b45309 100%); clip-path: polygon(0 0, 100% 0, 100% 82%, 50% 100%, 0 82%); box-shadow: 0 4px 12px rgba(0,0,0,0.25);"
                         title="Moyenne générale">
                        <i class="bi bi-award-fill text-dark" style="font-size: 1.35rem; margin-top: -6px;"></i>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.65rem;letter-spacing:.08em">Moyenne générale</div>
                        @if(!$gradeSummary['has_evaluations'])
                            <div class="fs-6 fw-semibold text-muted mt-1">Aucune évaluation</div>
                            <div class="small text-muted">Vos enseignants n’ont pas encore créé de notes.</div>
                        @elseif(!$gradeSummary['all_graded'])
                            <div class="fs-6 fw-semibold mt-1" style="color: var(--secondary);">En attente</div>
                            <div class="small text-muted">{{ $gradeSummary['graded_exercises'] }} / {{ $gradeSummary['total_exercises'] }} notes saisies — la moyenne s’affichera quand tout sera renseigné.</div>
                        @else
                            <div class="fs-3 fw-bold d-flex align-items-baseline gap-1" style="color: white; font-family: 'Outfit';">
                                {{ number_format($gradeSummary['general_average'], 2, ',', ' ') }}<span style="font-size: 1rem; color: var(--text-muted);">/20</span>
                            </div>
                            <div class="small text-muted">Pondérée par les crédits ECTS des matières.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.65rem;letter-spacing:.08em">Notifications / Avis</div>
                        <div class="fs-4 fw-bold" style="color: white; font-family: 'Outfit';">Aucun avis</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(239, 68, 68, 0.1); color: var(--accent);">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.65rem;letter-spacing:.08em">Évaluations notées</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $gradeSummary['graded_exercises'] }}@if($gradeSummary['has_evaluations'])<span class="fs-6 text-muted fw-normal"> / {{ $gradeSummary['total_exercises'] }}</span>@endif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Emploi du temps --}}
    <div class="card-custom mb-5">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-calendar3-week text-primary"></i> <span style="color: white;">Mon Emploi du Temps Dynamique</span>
            </div>
            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">En temps réel</span>
        </div>
        <div class="card-body p-4">
            <x-schedule-table :courses="$enrolledCourses" />
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="card-custom">
        <div class="card-header-custom d-flex align-items-center gap-2">
            <i class="bi bi-lightning text-secondary"></i> <span style="color: white;">Navigation Rapide</span>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="{{ route('student.courses') }}" class="btn w-100 py-3" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--glass-border); color: white; border-radius: 16px; transition: all 0.3s ease;">
                        <i class="bi bi-journal-text d-block mb-2" style="font-size: 2rem; color: var(--primary);"></i>
                        <span style="font-weight: 500;">Mes cours</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('student.grades') }}" class="btn w-100 py-3" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--glass-border); color: white; border-radius: 16px; transition: all 0.3s ease;">
                        <i class="bi bi-bar-chart-line d-block mb-2" style="font-size: 2rem; color: var(--secondary);"></i>
                        <span style="font-weight: 500;">Mon relevé</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('profile.edit') }}" class="btn w-100 py-3" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--glass-border); color: white; border-radius: 16px; transition: all 0.3s ease;">
                        <i class="bi bi-person-gear d-block mb-2" style="font-size: 2rem; color: var(--accent);"></i>
                        <span style="font-weight: 500;">Mon profil</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
