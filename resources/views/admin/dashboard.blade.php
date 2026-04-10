<x-app-layout>
    <x-slot name="title">Administration — Vue d'ensemble</x-slot>
    <x-slot name="header">Vue d'ensemble — Administration</x-slot>

    {{-- Welcome banner --}}
    <div class="card-custom mb-4" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(15, 23, 42, 0.8)); border-left: 4px solid var(--accent);">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1" style="font-family: 'Outfit'; color: white;">Administration Centrale</h4>
                <p class="mb-0 text-muted">Supervisez l'ensemble des activités de StudySpace Mali.</p>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.8rem; background: rgba(239, 68, 68, 0.1); color: var(--accent);">
                <i class="bi bi-shield-lock"></i>
            </div>
        </div>
    </div>

    {{-- ── Stats cards ── --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(16, 185, 129, 0.1); color: var(--primary);">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Étudiants</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $stats['total_students'] ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(252, 211, 77, 0.1); color: var(--secondary);">
                        <i class="bi bi-person-video3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Enseignants</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $stats['total_teachers'] ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 fs-3" style="background: rgba(239, 68, 68, 0.1); color: var(--accent);">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Admins</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $stats['total_admins'] ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-3" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary fs-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Total Utilisateurs</div>
                        <div class="fs-3 fw-bold" style="color: white; font-family: 'Outfit';">{{ $stats['total_users'] ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent users table ── --}}
    <div class="card-custom">
        <div class="card-header-custom d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-activity text-primary"></i> <h6 class="mb-0" style="color: white;">Derniers inscrits</h6>
            </div>
            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-light" style="border-radius: 8px;">Voir l'annuaire</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0" style="background: transparent;">
                    <thead>
                        <tr>
                            <th class="ps-4">Utilisateur</th>
                            <th>E-mail</th>
                            <th>Rôle</th>
                            <th>Date d'inscription</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($recent_users) && count($recent_users) > 0)
                            @foreach ($recent_users as $user)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3 py-2">
                                            <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold"
                                                 style="width:38px; height:38px; font-size:.9rem; background: var(--bg-lighter); border: 1px solid var(--glass-border);">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <span style="color: white; font-weight: 500;">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-1 role-{{ $user->role }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td><i class="bi bi-clock me-1 text-muted"></i>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;"><i class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center py-4">Aucune donnée récente.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
