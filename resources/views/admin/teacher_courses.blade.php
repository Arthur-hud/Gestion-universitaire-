<x-app-layout>
    <x-slot name="title">Mode Superviseur : Profil Enseignant</x-slot>
    <x-slot name="header">Supervision — Espace Pédagogique ({{ $user->name }})</x-slot>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 text-success border-0 mb-4" style="border-radius: 12px; font-weight: 500;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Banner for Admin Overriding Teacher --}}
    <div class="card-custom mb-5" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--accent);">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Profil de {{ $user->name }}</h4>
                <p class="mb-0 text-muted">En tant qu'administrateur, vous pouvez superviser ces cours et publier des documents à sa place.</p>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(239, 68, 68, 0.1); color: var(--accent);">
                <i class="bi bi-incognito"></i>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-folder-x d-block mb-3" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h5 style="color: white; font-family: 'Outfit';">Aucun cours en ce moment</h5>
            <p class="text-muted">L'enseignant n'a pas encore de cours attribués auxquels intégrer du matériel. Assignez-lui un cours d'abord.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($courses as $course)
                <div class="col-12 col-xl-6">
                    <div class="card-custom h-100 d-flex flex-column" style="border-top: 4px solid var(--accent);">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-accent bg-opacity-10 text-danger mb-2 border border-danger border-opacity-25" style="font-weight: 600;">{{ $course->code }}</span>
                                    <h5 style="font-family: 'Outfit'; color: white;" class="fw-bold">{{ $course->name }}</h5>
                                </div>
                                <div class="text-end">
                                    <div style="font-size: 1.5rem; color: white; font-family: 'Outfit'; font-weight: 700;">
                                        <i class="bi bi-people-fill text-muted me-1" style="font-size: 0.9rem;"></i>{{ $course->students->count() }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Inscrits</div>
                                </div>
                            </div>
                            
                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">{{ $course->description ?? 'Aucune description disponible pour ce cours.' }}</p>

                            {{-- Liste des supports existants --}}
                            <div class="mb-4">
                                <h6 style="color: white; font-size: 0.9rem;" class="mb-3"><i class="bi bi-collection me-2 text-danger"></i>Ressources Déjà Publiées</h6>
                                @if($course->materials->isEmpty())
                                    <div class="text-muted small p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px dashed var(--glass-border);">
                                        Aucun support public.
                                    </div>
                                @else
                                    <ul class="list-group list-group-flush rounded" style="background: transparent;">
                                        @foreach($course->materials as $material)
                                            <li class="list-group-item d-flex justify-content-between align-items-center" style="background: rgba(255,255,255,0.02); border-color: var(--glass-border); color: var(--text-muted);">
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($material->type === 'pdf')
                                                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                                                    @elseif($material->type === 'video')
                                                        <i class="bi bi-play-circle-fill text-info fs-5"></i>
                                                    @elseif($material->type === 'link')
                                                        <i class="bi bi-link-45deg text-primary fs-5"></i>
                                                    @else
                                                        <i class="bi bi-file-earmark-text-fill text-secondary fs-5"></i>
                                                    @endif
                                                    <span>{{ $material->title }}</span>
                                                </div>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">{{ strtoupper($material->type) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            {{-- Formulaire d'ajout FORCÉ par ADMIN --}}
                            <div class="mt-auto pt-3 border-top pb-3" style="border-color: var(--glass-border) !important;">
                                <h6 style="color: white; font-size: 0.9rem;" class="mb-3"><i class="bi bi-clock-history me-2 text-info"></i>Assigner l'Emploi du Temps</h6>
                                <form action="{{ route('admin.courses.schedule.update', $course->id) }}" method="POST">
                                    @csrf
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <select name="day_of_week" class="form-select form-select-sm" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                                <option value="" disabled {{ !$course->day_of_week ? 'selected' : '' }}>Jour</option>
                                                @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $day)
                                                    <option value="{{ $day }}" {{ $course->day_of_week == $day ? 'selected' : '' }}>{{ $day }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="color" name="color" class="form-control form-control-sm h-100" value="{{ $course->color ?? '#0ea5e9' }}" title="Couleur du cours" style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border);">
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="text-muted small">Début</label>
                                            <input type="time" name="start_time" class="form-control form-control-sm" value="{{ $course->start_time }}" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="text-muted small">Fin</label>
                                            <input type="time" name="end_time" class="form-control form-control-sm" value="{{ $course->end_time }}" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                        </div>
                                        <div class="col-sm-4 d-grid align-items-end">
                                            <button type="submit" class="btn btn-info btn-sm rounded text-white fw-bold">Sauvegarder</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            {{-- Formulaire d'ajout FORCÉ par ADMIN --}}
                            <div class="pt-3 border-top" style="border-color: var(--glass-border) !important;">
                                <h6 style="color: white; font-size: 0.9rem;" class="mb-3"><i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>Publier au nom du professeur</h6>
                                <form action="{{ route('teacher.materials.store', $course->id) }}" method="POST">
                                    @csrf
                                    <div class="row g-2">
                                        <div class="col-sm-5">
                                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Titre (ex: Doc Officiel)" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                        </div>
                                        <div class="col-sm-4">
                                            <select name="type" class="form-select form-select-sm" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                                <option value="document">Informations</option>
                                                <option value="pdf">PDF</option>
                                                <option value="link">Lien externe</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3 d-grid">
                                            <button type="submit" class="btn btn-danger btn-sm rounded text-white fw-bold">Forcer l'ajout</button>
                                        </div>
                                        <div class="col-12">
                                            <input type="url" name="url" class="form-control form-control-sm mt-2" placeholder="URL requise..." required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
