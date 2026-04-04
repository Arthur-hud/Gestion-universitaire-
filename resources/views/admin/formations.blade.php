<x-app-layout>
    <x-slot name="title">Administration — Gestion des Formations</x-slot>
    <x-slot name="header">Gestion des Formations</x-slot>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Durée (heures)</th>
                            <th>Prix (€)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($formations as $formation)
                        <tr>
                            <td>{{ $formation->id }}</td>
                            <td>{{ $formation->name }}</td>
                            <td>{{ Str::limit($formation->description, 50) }}</td>
                            <td>{{ $formation->duration_hours }}</td>
                            <td>{{ number_format($formation->price, 2) }} €</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">Modifier</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $formations->links() }}
        </div>
    </div>
</x-app-layout>