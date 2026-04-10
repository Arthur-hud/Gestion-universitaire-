<x-app-layout>
    <x-slot name="title">Mes Étudiants</x-slot>
    <x-slot name="header">Auditoire & Trombinoscope</x-slot>

    <div class="card-custom mb-5" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--primary);">
        <div class="card-body p-4 d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Suivi des Inscriptions</h4>
                <p class="mb-0 text-muted">Consultez ici la liste des élèves qui suivent chacun de vos enseignements.</p>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-person-x d-block mb-3" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h5 style="color: white; font-family: 'Outfit';">Aucun cours</h5>
            <p class="text-muted">Vous n'avez pas encore de discipline attribuée ou d'étudiants inscrits.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($courses as $course)
                <div class="col-12">
                    <div class="card-custom h-100" style="border-top: 2px solid var(--primary);">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 style="color: white; font-family: 'Outfit'; font-weight: 700;" class="mb-1">{{ $course->name }} <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 ms-2" style="font-weight: 600; font-size: 0.75rem;">{{ $course->code }}</span></h5>
                                    <p class="small text-muted mb-0">{{ $course->description }}</p>
                                </div>
                                <span class="badge bg-primary px-3 py-2" style="font-size: 0.9rem;"><i class="bi bi-person-check me-2"></i>{{ $course->students->count() }} Inscrits</span>
                            </div>

                            @if($course->students->isEmpty())
                                <div class="alert text-center py-4 mb-0" style="background: rgba(255,255,255,0.02); border: 1px dashed var(--glass-border); color: var(--text-muted);">
                                    Aucun étudiant n'a encore rejoint ce module.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-custom align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th class="ps-4">Étudiant</th>
                                                <th>Email de contact</th>
                                                <th>Matricule / Date d'inscription</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($course->students as $student)
                                                <tr>
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold"
                                                                 style="width:38px; height:38px; font-size:.9rem; background: var(--bg-lighter); border: 1px solid var(--glass-border);">
                                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                                            </div>
                                                            <span style="color: white; font-weight: 500;">{{ $student->name }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="text-muted"><a href="mailto:{{ $student->email }}" class="text-decoration-none text-info">{{ $student->email }}</a></td>
                                                    <td class="text-muted">
                                                        <span class="badge" style="background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: var(--text-muted);">ID-{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</span>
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