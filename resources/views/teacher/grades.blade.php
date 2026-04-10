<x-app-layout>
    <x-slot name="title">Évaluations & Notes</x-slot>
    <x-slot name="header">Gestion des Évaluations</x-slot>

    @if(session('success'))
        <div class="alert mb-4 py-3 d-flex align-items-center gap-2"
             style="background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.4); border-radius: 12px; color: #34d399;">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span style="font-weight: 500;">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert mb-4 py-3 d-flex align-items-start gap-2"
             style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); border-radius: 12px; color: #f87171;">
            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
            <div>
                <strong>Erreur lors de la sauvegarde :</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Banner --}}
    <div class="card-custom mb-5" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--primary);">
        <div class="card-body p-4 d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(16, 185, 129, 0.1); color: var(--primary);">
                <i class="bi bi-check2-all"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Carnet de Notes</h4>
                <p class="mb-0 text-muted">Créez des évaluations et saisissez les notes directement sur cette page.</p>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-journal-x d-block mb-3" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h5 style="color: white; font-family: 'Outfit';">Aucun cours attribué</h5>
            <p class="text-muted">Vous n'avez pas encore de discipline attribuée pour créer des évaluations.</p>
        </div>
    @else
        @foreach($courses as $course)
            <div class="card-custom mb-4" style="border-top: 3px solid var(--secondary);">
                <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span style="color: white; font-size: 1.1rem;">{{ $course->name }}</span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 ms-2">{{ $course->code }}</span>
                    </div>
                    <span class="badge" style="background: rgba(16,185,129,0.2); color: #34d399; border: 1px solid rgba(16,185,129,0.3);">
                        <i class="bi bi-people-fill me-1"></i>{{ $course->students->count() }} inscrits
                    </span>
                </div>
                <div class="card-body p-4">

                    {{-- ① Formulaire : Ajouter évaluation --}}
                    <div class="p-3 mb-4 rounded" style="background: rgba(255,255,255,0.03); border: 1px dashed var(--glass-border);">
                        <h6 style="color: white; font-size: 0.9rem;" class="mb-3">
                            <i class="bi bi-plus-circle me-2 text-primary"></i>Créer une nouvelle évaluation
                        </h6>
                        <form action="{{ route('teacher.exercises.store', $course->id) }}" method="POST">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="text" name="title" class="form-control form-control-sm"
                                           placeholder="Titre (ex: Devoir 1, Examen Semestre…)" required
                                           style="background: rgba(15,23,42,0.4); border: 1px solid var(--glass-border); color: white;">
                                </div>
                                <div class="col-md-3">
                                    <select name="type" class="form-select form-select-sm" required
                                            style="background: rgba(15,23,42,0.4); border: 1px solid var(--glass-border); color: white;">
                                        <option value="devoir">Devoir</option>
                                        <option value="examen">Examen</option>
                                        <option value="tp">Travaux Pratiques</option>
                                        <option value="oral">Oral</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <input type="number" name="max_score" class="form-control form-control-sm text-center"
                                           value="20" min="1" max="100" required title="Barème"
                                           style="background: rgba(15,23,42,0.4); border: 1px solid var(--glass-border); color: white;">
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary btn-sm rounded fw-bold" style="color: var(--bg-dark);">
                                        <i class="bi bi-save me-1"></i>Créer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- ② Liste des évaluations --}}
                    @if($course->exercises->isEmpty())
                        <p class="text-muted small fst-italic">Aucune évaluation programmée pour ce cours.</p>
                    @else
                        @foreach($course->exercises as $exercise)
                            <div class="mb-4 p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border);">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                    <div>
                                        <h6 style="color: white; margin-bottom: 2px;" class="fw-bold">
                                            <i class="bi bi-file-earmark-text me-2 text-secondary"></i>{{ $exercise->title }}
                                            @if($exercise->type)
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 ms-1" style="font-size: 0.65rem;">{{ strtoupper($exercise->type) }}</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted">Barème : sur <strong class="text-white">{{ $exercise->max_score }}</strong></small>
                                    </div>
                                    <span class="badge" style="background: rgba(252,211,77,0.15); color: #fbbf24; border: 1px solid rgba(252,211,77,0.3);">
                                        {{ $exercise->marks->count() }}/{{ $course->students->count() }} notés
                                    </span>
                                </div>

                                {{-- ③ Formulaire saisie notes — PAGE DIRECT, PAS DE MODAL --}}
                                @if($course->students->isEmpty())
                                    <p class="text-muted small fst-italic">Aucun étudiant inscrit à ce cours.</p>
                                @else
                                    <form action="{{ route('teacher.grades.store', $exercise->id) }}" method="POST">
                                        @csrf
                                        <div class="table-responsive">
                                            <table class="table table-custom align-middle mb-2" style="font-size: 0.9rem;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 40%;">Étudiant</th>
                                                        <th style="width: 20%;">Note (0 – 20)</th>
                                                        <th>Appréciation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($course->students as $key => $student)
                                                        @php
                                                            $existingMark = $exercise->marks->firstWhere('student_id', $student->id);
                                                            $score = $existingMark ? $existingMark->score : null;
                                                            $noteColor = $score !== null
                                                                ? ($score >= 10 ? '#34d399' : '#f87171')
                                                                : 'white';
                                                            $displayName = trim((string) $student->name) !== '' ? $student->name : $student->email;
                                                            $scoreInputId = 'score-'.$exercise->id.'-'.$student->id;
                                                        @endphp
                                                        <input type="hidden" name="grades[{{ $key }}][student_id]" value="{{ $student->id }}">
                                                        <tr>
                                                            <td style="color: white; font-weight: 500;">
                                                                <label for="{{ $scoreInputId }}" class="d-block mb-0 cursor-pointer">
                                                                    <i class="bi bi-person-circle me-2 text-muted"></i>
                                                                    <span class="fw-semibold">{{ $displayName }}</span>
                                                                </label>
                                                                @if(trim((string) $student->name) !== '' && $student->email)
                                                                    <small class="text-muted d-block ms-4 mt-1" style="font-size: 0.75rem;">{{ $student->email }}</small>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="d-md-none text-muted small mb-1">Note pour : <strong class="text-white">{{ $displayName }}</strong></div>
                                                                <input type="number" step="0.5" min="0" max="20"
                                                                       id="{{ $scoreInputId }}"
                                                                       name="grades[{{ $key }}][score]"
                                                                       class="form-control form-control-sm text-center fw-bold grade-input"
                                                                       value="{{ $score }}"
                                                                       placeholder="—"
                                                                       title="Note (0–20) pour {{ $displayName }}"
                                                                       aria-label="Note sur 20 pour {{ $displayName }}"
                                                                       autocomplete="off"
                                                                       style="background: rgba(15,23,42,0.4); border: 1px solid var(--glass-border); color: {{ $noteColor }}; width: 90px;">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="grades[{{ $key }}][comments]"
                                                                       class="form-control form-control-sm"
                                                                       placeholder="Observation pour {{ $displayName }}"
                                                                       aria-label="Appréciation pour {{ $displayName }}"
                                                                       value="{{ $existingMark ? $existingMark->comments : '' }}"
                                                                       style="background: rgba(15,23,42,0.4); border: 1px solid var(--glass-border); color: white;">
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="text-end mt-2">
                                            <button type="submit" class="btn btn-primary fw-bold px-4" style="border-radius: 8px; color: var(--bg-dark);">
                                                <i class="bi bi-cloud-check-fill me-2"></i>Enregistrer les notes
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        @endforeach
    @endif

@push('scripts')
<script>
    // Couleur dynamique selon la valeur saisie
    document.querySelectorAll('.grade-input').forEach(function(input) {
        function applyColor(el) {
            const val = parseFloat(el.value);
            if (el.value === '' || isNaN(val)) {
                el.style.color = 'white';
            } else if (val >= 10) {
                el.style.color = '#34d399'; // vert
            } else {
                el.style.color = '#f87171'; // rouge
            }
        }
        applyColor(input);
        input.addEventListener('input', function() { applyColor(this); });
    });
</script>
@endpush

</x-app-layout>