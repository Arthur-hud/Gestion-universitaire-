<x-app-layout>
    <x-slot name="title">Emploi du temps global</x-slot>
    <x-slot name="header">Emploi du temps Administratif</x-slot>

    <div class="card-custom p-5 text-center mb-4">
        <i class="bi bi-calendar-range text-primary d-block mb-3" style="font-size: 3rem;"></i>
        <h4 style="color: white; font-family: 'Outfit';">Planning Global de la Scolarité</h4>
        <p class="text-muted mb-0">Consultez l'ensemble des créneaux horaires, examens et rattrapages pour toutes les filières.</p>
    </div>

    {{-- Simulation of a Calendar / Timeline Desktop --}}
    <div class="card-custom p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0" style="min-width: 800px;">
                <thead style="background: rgba(255,255,255,0.03);">
                    <tr>
                        <th style="width: 10%;">Heure</th>
                        <th style="width: 18%;">Lundi</th>
                        <th style="width: 18%;">Mardi</th>
                        <th style="width: 18%;">Mercredi</th>
                        <th style="width: 18%;">Jeudi</th>
                        <th style="width: 18%;">Vendredi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center fw-bold" style="color: var(--text-muted); border-right: 1px solid var(--glass-border);">08:00 - 10:00</td>
                        <td>
                            <div class="p-2 rounded bg-primary bg-opacity-10 border border-primary border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Algorithmique</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Amphi 500</div>
                                <div class="text-primary mt-1">L1 Informatique</div>
                            </div>
                        </td>
                        <td></td>
                        <td>
                            <div class="p-2 rounded bg-success bg-opacity-10 border border-success border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Mathématiques</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Salle 12</div>
                                <div class="text-success mt-1">L2 Physique</div>
                            </div>
                        </td>
                        <td></td>
                        <td>
                            <div class="p-2 rounded bg-warning bg-opacity-10 border border-warning border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Réunion Pédagogique</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Salle des profs</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center fw-bold" style="color: var(--text-muted); border-right: 1px solid var(--glass-border);">10:15 - 12:15</td>
                        <td></td>
                        <td>
                            <div class="p-2 rounded bg-info bg-opacity-10 border border-info border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Programmation Web</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Labo 4</div>
                                <div class="text-info mt-1">L3 Informatique</div>
                            </div>
                        </td>
                        <td></td>
                        <td>
                            <div class="p-2 rounded bg-danger bg-opacity-10 border border-danger border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Examen : Chimie</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Amphi 500</div>
                                <div class="text-danger mt-1">L1 Chimie</div>
                            </div>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center py-2" style="background: rgba(16, 185, 129, 0.05); font-weight: 600; color: var(--primary);">PAUSE DÉJEUNER</td>
                    </tr>
                    <tr>
                        <td class="text-center fw-bold" style="color: var(--text-muted); border-right: 1px solid var(--glass-border);">13:30 - 15:30</td>
                        <td>
                            <div class="p-2 rounded bg-secondary bg-opacity-10 border border-secondary border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Mécanique Quantique</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Amphi 200</div>
                                <div class="text-secondary mt-1">M1 Physique</div>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>
                            <div class="p-2 rounded bg-primary bg-opacity-10 border border-primary border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Réseaux Sociaux</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Salle 11</div>
                                <div class="text-primary mt-1">L2 Communication</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center fw-bold" style="color: var(--text-muted); border-right: 1px solid var(--glass-border);">15:45 - 17:45</td>
                        <td></td>
                        <td>
                            <div class="p-2 rounded bg-primary bg-opacity-10 border border-primary border-opacity-25" style="font-size: 0.8rem;">
                                <div class="fw-bold" style="color: white;">Base de données</div>
                                <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>Labo 1</div>
                                <div class="text-primary mt-1">L1 Informatique</div>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>