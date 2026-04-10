<x-app-layout>
    <x-slot name="title">Mes Inscriptions</x-slot>
    <x-slot name="header">Mes Inscriptions aux Cours</x-slot>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 text-success border-0 mb-4" style="border-radius: 12px; font-weight: 500;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Enrolled Courses Section --}}
    <div class="d-flex align-items-center mb-4 gap-2">
        <i class="bi bi-mortarboard fs-4 text-primary"></i>
        <h4 class="mb-0" style="color: white; font-family: 'Outfit'; font-weight: 700;">Mes Cours Actuels</h4>
    </div>

    @if($enrolledCourses->isEmpty())
        <div class="card-custom mb-5 text-center py-5" style="border: 1px dashed var(--glass-border);">
            <i class="bi bi-journal-x d-block mb-3" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h5 style="color: white; font-family: 'Outfit';">Vous n'êtes inscrit à aucun cours</h5>
            <p class="text-muted">Veuillez parcourir la liste ci-dessous pour choisir vos matières d'étude.</p>
        </div>
    @else
        <div class="row g-4 mb-5">
            @foreach($enrolledCourses as $course)
                <div class="col-md-6 col-xl-4">
                    <div class="card-custom h-100 d-flex flex-column" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(15, 23, 42, 0.6)); border-top: 3px solid var(--primary);">
                        <div class="card-body p-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">{{ $course->code }}</span>
                            <h5 style="color: white; font-family: 'Outfit'; font-weight: 600;" class="mb-1">{{ $course->name }}</h5>
                            <p class="small text-muted mb-3"><i class="bi bi-person-video3 me-1"></i> Prof. {{ $course->teacher->name }}</p>
                            
                            <hr style="border-color: var(--glass-border);">
                            
                            <h6 style="color: white; font-size: 0.85rem;" class="mb-3">Contenus de cours :</h6>
                            @if($course->materials->isEmpty())
                                <span class="small text-muted fst-italic">En attente de supports.</span>
                            @else
                                <div class="d-flex flex-column gap-2">
                                    @foreach($course->materials as $material)
                                        <a href="{{ $material->url }}" target="_blank" class="btn btn-sm d-flex align-items-center justify-content-start text-start" style="background: rgba(255,255,255,0.05); color: white; border: 1px solid var(--glass-border); transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                                            @if($material->type === 'pdf')
                                                <i class="bi bi-file-earmark-pdf text-danger fs-5 me-2"></i>
                                            @elseif($material->type === 'video')
                                                <i class="bi bi-youtube text-info fs-5 me-2"></i>
                                            @else
                                                <i class="bi bi-link-45deg text-primary fs-5 me-2"></i>
                                            @endif
                                            <span style="font-weight: 500; font-size: 0.85rem;" class="text-truncate">{{ $material->title }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Available Courses to Enroll --}}
    <div class="d-flex align-items-center mb-4 gap-2 mt-5">
        <i class="bi bi-plus-circle fs-4 text-secondary"></i>
        <h4 class="mb-0" style="color: white; font-family: 'Outfit'; font-weight: 700;">Cours Disponibles</h4>
    </div>

    @if($availableCourses->isEmpty())
        <div class="text-muted text-center py-4">Aucun nouveau cours disponible pour le moment.</div>
    @else
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Code</th>
                        <th>Intitulé du Cours</th>
                        <th>Enseignant</th>
                        <th>Crédits</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($availableCourses as $course)
                        <tr>
                            <td class="ps-4"><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">{{ $course->code }}</span></td>
                            <td style="color: white; font-weight: 500;">{{ $course->name }}</td>
                            <td class="text-muted">{{ $course->teacher->name }}</td>
                            <td><span class="badge" style="background: rgba(255,255,255,0.1); color: var(--text-muted);">{{ $course->credits }} ECTS</span></td>
                            <td class="text-end pe-4">
                                <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                                        S'inscrire <i class="bi bi-arrow-right-short ms-1"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>