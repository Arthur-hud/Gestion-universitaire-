<x-app-layout>
    <x-slot name="title">Gestion des Utilisateurs</x-slot>
    <x-slot name="header">Annuaire & Gestion des Utilisateurs</x-slot>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 text-success border-0 mb-4" style="border-radius: 12px; font-weight: 500;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 mb-4" style="border-radius: 12px; font-weight: 500;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-warning bg-warning bg-opacity-10 text-warning border-0 mb-4" style="border-radius: 12px; font-weight: 500;">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <strong>Oops ! Il y a un problème avec votre saisie :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h4 style="color: white; font-family: 'Outfit'; font-weight: 700;">Base de données utilisateurs</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal" style="border-radius: 8px;">
            <i class="bi bi-person-plus-fill me-2"></i>Ajouter un profil
        </button>
    </div>

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date d'inscription</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width:38px; height:38px; font-size:.9rem; background: var(--bg-lighter); border: 1px solid var(--glass-border);">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span style="color: white; font-weight: 500;">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-1">Administrateur</span>
                                @elseif($user->role === 'teacher')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-1">Enseignant</span>
                                @else
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1">Étudiant</span>
                                @endif
                            </td>
                            <td class="text-muted"><i class="bi bi-calendar-event me-2"></i>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex gap-2 justify-content-end">
                                    @if($user->role === 'teacher')
                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#assignCourseModal{{ $user->id }}" title="Assigner un cours">
                                            <i class="bi bi-journal-plus"></i>
                                        </button>
                                        <a href="{{ route('admin.users.teacher.courses', $user->id) }}" class="btn btn-sm btn-outline-info" title="Voir profil & publier infos">
                                            <i class="bi bi-box-arrow-in-right"></i>
                                        </a>
                                    @endif
                                    
                                    @if($user->role === 'student')
                                        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#scolariteModal{{ $user->id }}" title="Gérer Scolarité">
                                            <i class="bi bi-wallet2"></i>
                                        </button>
                                    @endif
                                    
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur définitivement ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Assign Course for Teacher --}}
                        @if($user->role === 'teacher')
                            <div class="modal fade" id="assignCourseModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="background: var(--bg-dark); border: 1px solid var(--glass-border); border-radius: 16px;">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title" style="color: white; font-family: 'Outfit';">Assigner un cours à {{ $user->name }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('admin.users.assign_course', $user->id) }}" method="POST">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Filière / Programme</label>
                                                    <select name="formation_id" class="form-select" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;">
                                                        @foreach($formations as $form)
                                                            <option value="{{ $form->id }}">{{ $form->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Nom de la matière</label>
                                                    <input type="text" name="name" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" placeholder="ex: Mathématiques Avancées">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Code d'identification (Unique)</label>
                                                    <input type="text" name="code" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" placeholder="ex: MATH-401">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Description rapide</label>
                                                    <textarea name="description" class="form-control" rows="2" style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;"></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-success w-100">Enregistrer l'assignation</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Modal Scolarite for Student --}}
                        @if($user->role === 'student')
                            @php $scolarite = $user->scolarite; @endphp
                            <div class="modal fade" id="scolariteModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="background: var(--bg-dark); border: 1px solid var(--glass-border); border-radius: 16px;">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title" style="color: white; font-family: 'Outfit';">Scolarité de {{ $user->name }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('admin.users.scolarite', $user->id) }}" method="POST">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Montant Total de la Scolarité</label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.01" name="montant_total" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" value="{{ $scolarite ? $scolarite->montant_total : 0 }}">
                                                        <span class="input-group-text" style="background: var(--bg-lighter); border-color: var(--glass-border); color: var(--text-muted);">FCFA</span>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Montant Payé</label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.01" name="montant_paye" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" value="{{ $scolarite ? $scolarite->montant_paye : 0 }}">
                                                        <span class="input-group-text" style="background: var(--bg-lighter); border-color: var(--glass-border); color: var(--text-muted);">FCFA</span>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Statut de paiement</label>
                                                    <select name="statut" class="form-select" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;">
                                                        <option value="non_paye" {{ ($scolarite && $scolarite->statut == 'non_paye') ? 'selected' : '' }}>Non payé</option>
                                                        <option value="tranche_1" {{ ($scolarite && $scolarite->statut == 'tranche_1') ? 'selected' : '' }}>1ère Tranche</option>
                                                        <option value="tranche_2" {{ ($scolarite && $scolarite->statut == 'tranche_2') ? 'selected' : '' }}>2ème Tranche</option>
                                                        <option value="totalite" {{ ($scolarite && $scolarite->statut == 'totalite') ? 'selected' : '' }}>Totalité payée</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted">Informations sur l'école (Visible par l'étudiant)</label>
                                                    <textarea name="info_ecole" class="form-control" rows="3" style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" placeholder="Informations importantes à communiquer...">{{ $scolarite ? $scolarite->info_ecole : '' }}</textarea>
                                                </div>
                                                <button type="submit" class="btn btn-warning w-100 fw-bold">Mettre à jour</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top" style="border-color: var(--glass-border) !important;">
            {{ $users->links() }}
        </div>
    </div>

    {{-- Modal Add User --}}
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--bg-dark); border: 1px solid var(--glass-border); border-radius: 16px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title" style="color: white; font-family: 'Outfit';">Ajouter un Utilisateur</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted">Nom complet</label>
                            <input type="text" name="name" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" placeholder="Prénom Nom">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Email</label>
                            <input type="email" name="email" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" placeholder="utilisateur@studyspace.ml">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Rôle sur la plateforme</label>
                            <select name="role" class="form-select" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;">
                                <option value="teacher">Enseignant</option>
                                <option value="student">Étudiant</option>
                                <option value="admin">Administrateur</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted">Mot de passe provisoire</label>
                            <input type="password" name="password" class="form-control" required style="background: rgba(15, 23, 42, 0.4); border-color: var(--glass-border); color: white;" value="password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Créer le compte</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>