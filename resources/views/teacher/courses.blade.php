<x-app-layout>
    <x-slot name="title">Mes Matières & Cours</x-slot>
    <x-slot name="header">Mes Matières & Cours</x-slot>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 text-success border-0 mb-4" style="border-radius: 12px; font-weight: 500;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Header Banner --}}
    <div class="card-custom mb-5" style="background: linear-gradient(135deg, rgba(252, 211, 77, 0.15), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--secondary);">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Espace Pédagogique</h4>
                <p class="mb-0 text-muted">Gérez vos classes, partagez des PDF et publiez des vidéos explicatives.</p>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(252, 211, 77, 0.1); color: var(--secondary);">
                <i class="bi bi-journal-plus"></i>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-folder-x d-block mb-3" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h5 style="color: white; font-family: 'Outfit';">Aucun cours assigné</h5>
            <p class="text-muted">Vous n'avez pas encore de discipline attribuée par l'administration.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($courses as $course)
                <div class="col-12 col-xl-6">
                    <div class="card-custom h-100 d-flex flex-column" style="border-top: 4px solid var(--primary);">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 border border-primary border-opacity-25" style="font-weight: 600;">{{ $course->code }}</span>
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
                                <h6 style="color: white; font-size: 0.9rem;" class="mb-3"><i class="bi bi-collection me-2 text-secondary"></i>Ressources Partagées</h6>
                                @if($course->materials->isEmpty())
                                    <div class="text-muted small p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px dashed var(--glass-border);">
                                        Aucun support n'a encore été ajouté.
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

                            {{-- Formulaire d'ajout de cours / pdf / video --}}
                            <div class="mt-auto pt-3 border-top" style="border-color: var(--glass-border) !important;">
                                <h6 style="color: white; font-size: 0.9rem;" class="mb-3"><i class="bi bi-cloud-arrow-up me-2 text-primary"></i>Ajouter un contenu</h6>
                                <form action="{{ route('teacher.materials.store', $course->id) }}" method="POST">
                                    @csrf
                                    <div class="row g-2">
                                        <div class="col-sm-5">
                                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Titre (ex: Chapitre 1)" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                        </div>
                                        <div class="col-sm-4">
                                            <select name="type" class="form-select form-select-sm" required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
                                                <option value="pdf">PDF</option>
                                                <option value="video">Vidéo YouTube</option>
                                                <option value="link">Lien externe</option>
                                                <option value="document">Document Word</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3 d-grid">
                                            <button type="submit" class="btn btn-primary btn-sm rounded text-dark fw-bold">Ajouter</button>
                                        </div>
                                        <div class="col-12">
                                            <input type="url" name="url" class="form-control form-control-sm mt-2" placeholder="URL du fichier Google Drive, lien YouTube..." required style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: white;">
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