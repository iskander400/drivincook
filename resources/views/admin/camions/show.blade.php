@extends('layouts.admin')

@section('title', 'Détail du Camion - ' . $camion->nom)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">{{ $camion->nom }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.camions.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <a href="{{ route('admin.camions.edit', $camion) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="{{ route('admin.maintenances.carnet', $camion) }}" class="btn btn-sm btn-info">
                    <i class="fas fa-book"></i> Carnet d'entretien
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du camion</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nom:</th>
                                    <td><strong>{{ $camion->nom }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Immatriculation:</th>
                                    <td>
                                        <span class="badge" style="background-color: #343a40 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">
                                            {{ $camion->numero_immatriculation }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Marque/Modèle:</th>
                                    <td><strong>{{ $camion->marque }} {{ $camion->modele }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Année:</th>
                                    <td>{{ $camion->annee }}</td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
                                    <td>
                                        @switch($camion->statut)
                                            @case('disponible')
                                                <span class="badge" style="background-color: #28a745 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold; border-radius: 15px;">
                                                    <i class="fas fa-check"></i> Disponible
                                                </span>
                                                @break
                                            @case('maintenance')
                                                <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold; border-radius: 15px;">
                                                    <i class="fas fa-tools"></i> Maintenance
                                                </span>
                                                @break
                                            @case('en_mission')
                                                <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold; border-radius: 15px;">
                                                    <i class="fas fa-truck"></i> En mission
                                                </span>
                                                @break
                                            @case('hors_service')
                                                <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold; border-radius: 15px;">
                                                    <i class="fas fa-times"></i> Hors service
                                                </span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Capacité volume:</th>
                                    <td><i class="fas fa-cube text-info"></i> <strong>{{ $camion->capacite_volume }}m³</strong></td>
                                </tr>
                                <tr>
                                    <th>Capacité poids:</th>
                                    <td><i class="fas fa-weight-hanging text-warning"></i> <strong>{{ $camion->capacite_poids }}kg</strong></td>
                                </tr>
                                @if($camion->kilometrage)
                                <tr>
                                    <th>Kilométrage:</th>
                                    <td>{{ number_format($camion->kilometrage) }} km</td>
                                </tr>
                                @endif
                                @if($camion->couleur)
                                <tr>
                                    <th>Couleur:</th>
                                    <td>{{ $camion->couleur }}</td>
                                </tr>
                                @endif
                                @if($camion->numero_chassis)
                                <tr>
                                    <th>N° Chassis:</th>
                                    <td>{{ $camion->numero_chassis }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations franchise -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Franchise associée</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                @if($camion->franchise)
                                <tr>
                                    <th width="40%">Entreprise:</th>
                                    <td><strong>{{ $camion->franchise->nom_entreprise }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Contact:</th>
                                    <td>{{ $camion->franchise->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $camion->franchise->user->email }}</td>
                                </tr>
                                @else
                                <tr>
                                    <th width="40%">Statut:</th>
                                    <td><span class="badge bg-warning">Non assigné à une franchise</span></td>
                                </tr>
                                <tr>
                                    <th>Note:</th>
                                    <td class="text-muted">Ce camion est disponible dans le parc central</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                @if($camion->franchise)
                                    @if($camion->franchise->telephone)
                                    <tr>
                                        <th width="40%">Téléphone:</th>
                                        <td>{{ $camion->franchise->telephone }}</td>
                                    </tr>
                                    @endif
                                    @if($camion->franchise->ville)
                                    <tr>
                                        <th>Ville:</th>
                                        <td>{{ $camion->franchise->ville }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th>N° Franchise:</th>
                                        <td>{{ $camion->franchise->numero_franchise }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <th width="40%">Disponibilité:</th>
                                        <td><span class="badge bg-success">Prêt pour assignation</span></td>
                                    </tr>
                                    <tr>
                                        <th>Emplacement:</th>
                                        <td>{{ $camion->emplacement_actuel ?? 'Non défini' }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Maintenance -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Suivi maintenance</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Dernière révision:</strong>
                            @if($camion->date_derniere_revision)
                                <p class="text-muted">{{ $camion->date_derniere_revision->format('d/m/Y') }}</p>
                            @else
                                <p class="text-muted">Non définie</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <strong>Prochaine révision:</strong>
                            @if($camion->date_prochaine_revision)
                                <p class="text-muted">
                                    {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                                    @if($camion->date_prochaine_revision < now())
                                        <span class="badge ms-1" style="background-color: #dc3545 !important; color: white !important; font-weight: bold;">En retard</span>
                                    @elseif($camion->date_prochaine_revision < now()->addDays(30))
                                        <span class="badge ms-1" style="background-color: #ffc107 !important; color: #000000 !important; font-weight: bold;">Bientôt</span>
                                    @endif
                                </p>
                            @else
                                <p class="text-muted">Non définie</p>
                            @endif
                        </div>
                    </div>

                    @if($camion->maintenances->count() > 0)
                    <hr>
                    <h6>Historique des maintenances</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Coût</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($camion->maintenances->take(5) as $maintenance)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($maintenance->date_intervention)->format('d/m/Y') }}</td>
                                    <td>{{ $maintenance->type }}</td>
                                    <td>{{ Str::limit($maintenance->description, 50) }}</td>
                                    <td>{{ $maintenance->cout ? number_format($maintenance->cout, 2) . '€' : '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Équipements et localisation -->
            @if($camion->equipements || $camion->adresse || $camion->emplacement_actuel)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">Détails supplémentaires</h6>
                </div>
                <div class="card-body">
                    @if($camion->equipements)
                        <p><strong>Équipements:</strong> {{ $camion->equipements }}</p>
                    @endif
                    @if($camion->adresse)
                        <p><strong>Adresse:</strong> {{ $camion->adresse }}</p>
                    @endif
                    @if($camion->emplacement_actuel)
                        <p><strong>Emplacement actuel:</strong> {{ $camion->emplacement_actuel }}</p>
                    @endif
                    @if($camion->notes)
                        <p><strong>Notes:</strong> {{ $camion->notes }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Actions administrateur -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions administrateur</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.camions.edit', $camion) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Modifier le camion
                        </a>
                        
                        <!-- Changer le statut -->
                        <div class="dropdown">
                            <button class="btn btn-info dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-exchange-alt"></i> Changer le statut
                            </button>
                            <ul class="dropdown-menu w-100">
                                @if($camion->statut !== 'disponible')
                                <li><a class="dropdown-item" href="#" onclick="changerStatut('disponible')">
                                    <i class="fas fa-check text-success"></i> Marquer disponible
                                </a></li>
                                @endif
                                @if($camion->statut !== 'en_mission')
                                <li><a class="dropdown-item" href="#" onclick="changerStatut('en_mission')">
                                    <i class="fas fa-truck text-info"></i> Mettre en mission
                                </a></li>
                                @endif
                                @if($camion->statut !== 'maintenance')
                                <li><a class="dropdown-item" href="#" onclick="changerStatut('maintenance')">
                                    <i class="fas fa-tools text-warning"></i> Maintenance
                                </a></li>
                                @endif
                                @if($camion->statut !== 'hors_service')
                                <li><a class="dropdown-item" href="#" onclick="changerStatut('hors_service')">
                                    <i class="fas fa-times text-danger"></i> Hors service
                                </a></li>
                                @endif
                            </ul>
                        </div>

                        <!-- Réassigner à une autre franchise -->
                        <button class="btn btn-warning" onclick="reassignerFranchise()">
                            <i class="fas fa-exchange-alt"></i> Réassigner franchise
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Résumé</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-6">
                                <div class="h5 mb-0 font-weight-bold text-primary">{{ $camion->capacite_volume }}m³</div>
                                <div class="text-xs text-muted">Volume</div>
                            </div>
                            <div class="col-6">
                                <div class="h5 mb-0 font-weight-bold text-info">{{ $camion->capacite_poids }}kg</div>
                                <div class="text-xs text-muted">Poids max</div>
                            </div>
                        </div>
                        <hr>
                        <div class="text-muted small">
                            <strong>Ajouté le:</strong> {{ $camion->created_at->format('d/m/Y') }}<br>
                            <strong>Modifié le:</strong> {{ $camion->updated_at->format('d/m/Y à H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Zone dangereuse -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Zone dangereuse</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        Supprimer ce camion supprimera définitivement toutes les données associées.
                    </p>
                    <form action="{{ route('admin.camions.destroy', $camion) }}" method="POST" 
                          onsubmit="return confirm('Êtes-vous absolument sûr de vouloir supprimer ce camion ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Supprimer le camion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function changerStatut(nouveauStatut) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut de ce camion ?')) {
        // Créer un formulaire pour envoyer la requête
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.camions.update", $camion) }}';
        
        // CSRF token
        const csrfField = document.createElement('input');
        csrfField.type = 'hidden';
        csrfField.name = '_token';
        csrfField.value = '{{ csrf_token() }}';
        form.appendChild(csrfField);
        
        // Method PATCH
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'PATCH';
        form.appendChild(methodField);
        
        // Nouveau statut
        const statutField = document.createElement('input');
        statutField.type = 'hidden';
        statutField.name = 'statut';
        statutField.value = nouveauStatut;
        form.appendChild(statutField);
        
        // Autres champs requis (reprendre les valeurs actuelles)
        const requiredFields = {
            'nom': '{{ $camion->nom }}',
            'numero_immatriculation': '{{ $camion->numero_immatriculation }}',
            'marque': '{{ $camion->marque }}',
            'modele': '{{ $camion->modele }}',
            'annee': '{{ $camion->annee }}',
            'capacite_volume': '{{ $camion->capacite_volume }}',
            'capacite_poids': '{{ $camion->capacite_poids }}'
        };
        
        Object.keys(requiredFields).forEach(fieldName => {
            const field = document.createElement('input');
            field.type = 'hidden';
            field.name = fieldName;
            field.value = requiredFields[fieldName];
            form.appendChild(field);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}

function reassignerFranchise() {
    alert('Fonctionnalité de réassignation à implémenter');
}
</script>
@endpush