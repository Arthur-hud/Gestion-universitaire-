<x-app-layout>
    <x-slot name="title">Étudiant — Mes Notes</x-slot>
    <x-slot name="header">Relevé de notes</x-slot>

    <div class="card-custom mb-5" style="background: linear-gradient(135deg, rgba(6, 182, 212, 0.15), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--info);">
        <div class="card-body p-4 d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(6, 182, 212, 0.1); color: var(--info);">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Votre Relevé</h4>
                <p class="mb-0 text-muted">Consultez vos évaluations et carnets de notes pour chaque matière.</p>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-inbox d-block mb-3" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h5 style="color: white; font-family: 'Outfit';">Aucun cours</h5>
            <p class="text-muted">Vous n'êtes inscrit à aucun cours pour le moment.</p>
        </div>
    @else
        <div class="card-custom mb-4 p-4 d-flex flex-wrap align-items-center gap-4" style="border-left: 4px solid var(--secondary);">
            <div class="flex-shrink-0 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 68px; background: linear-gradient(165deg, #fcd34d 0%, #d97706 55%, #b45309 100%); clip-path: polygon(0 0, 100% 0, 100% 82%, 50% 100%, 0 82%); box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                <i class="bi bi-award-fill text-dark" style="font-size: 1.35rem; margin-top: -6px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1" style="color: white; font-family: 'Outfit';">Moyenne générale</h5>
                @if(!$gradeSummary['has_evaluations'])
                    <p class="text-muted mb-0 small">Aucune évaluation pour vos cours pour le moment.</p>
                @elseif(!$gradeSummary['all_graded'])
                    <p class="text-muted mb-0 small">Progression : {{ $gradeSummary['graded_exercises'] }} / {{ $gradeSummary['total_exercises'] }} notes. La moyenne apparaîtra lorsque toutes les notes auront été saisies.</p>
                @else
                    <p class="mb-0" style="color: white; font-family: 'Outfit'; font-size: 1.75rem; font-weight: 700;">
                        {{ number_format($gradeSummary['general_average'], 2, ',', ' ') }}<span class="fs-5 text-muted fw-normal">/20</span>
                        <span class="d-block small text-muted fw-normal mt-1" style="font-family: inherit;">Moyenne pondérée par les crédits ECTS des matières.</span>
                    </p>
                @endif
            </div>
        </div>

        <div class="row g-4">
            @foreach($courses as $course)
                <div class="col-12 col-xl-6">
                    <div class="card-custom h-100 d-flex flex-column" style="border-top: 3px solid var(--info);">
                        <div class="card-body p-4">
                            <h5 style="color: white; font-family: 'Outfit'; font-weight: 700;" class="mb-3">{{ $course->name }} <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 ms-2">{{ $course->code }}</span></h5>
                            
                            @if($course->exercises->isEmpty())
                                <p class="text-muted small fst-italic">Aucune évaluation publiée pour ce cours.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-custom align-middle text-nowrap mb-0">
                                        <thead>
                                            <tr>
                                                <th>Évaluation</th>
                                                <th>Note</th>
                                                <th>Appréciation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($course->exercises as $exercise)
                                                @php
                                                    $mark = $exercise->marks->first(); // We only loaded the marks for this student
                                                @endphp
                                                <tr>
                                                    <td style="color: white; font-weight: 500;">
                                                        {{ $exercise->title }}
                                                    </td>
                                                    <td>
                                                        @if($mark)
                                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 py-2 px-3 fw-bold" style="font-size: 0.9rem;">
                                                                {{ $mark->score }} / {{ $exercise->max_score }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 py-1 px-2">Non noté</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-muted">
                                                        @if($mark && $mark->comments)
                                                            <i class="bi bi-chat-left-quote me-1 text-primary"></i> {{ $mark->comments }}
                                                        @else
                                                            <span class="text-muted opacity-50">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>