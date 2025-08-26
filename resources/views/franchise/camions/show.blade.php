@extends('layouts.franchise')

@section('title', 'Détail du Camion - ' . $camion->nom)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">{{ $camion->nom }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('franchise.camions.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#signalerPanneModal">
                    <i class="fas fa-exclamation-triangle"></i> Signaler une panne
                </button>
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
                </div>
            </div>

            <!-- Équipements -->
            @if($camion->equipements)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Équipements</h6>
                </div>
                <div class="card-body">
                    <p>{{ $camion->equipements }}</p>
                </div>
            </div>
            @endif

            <!-- Adresse/Localisation -->
            @if($camion->adresse || $camion->emplacement_actuel)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">Localisation</h6>
                </div>
                <div class="card-body">
                    @if($camion->adresse)
                        <p><strong>Adresse:</strong> {{ $camion->adresse }}</p>
                    @endif
                    @if($camion->emplacement_actuel)
                        <p><strong>Emplacement actuel:</strong> {{ $camion->emplacement_actuel }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($camion->notes)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">Notes</h6>
                </div>
                <div class="card-body">
                    <p>{{ $camion->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Actions rapides -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('franchise.camions.carnet', $camion) }}" class="btn btn-info">
                            <i class="fas fa-book"></i> Carnet d'entretien
                        </a>
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#signalerPanneModal">
                            <i class="fas fa-exclamation-triangle"></i> Signaler une panne
                        </button>
                        
                        @if($camion->signalementsPannes->where('statut', '!=', 'resolu')->count() > 0)
                        <div class="alert alert-info mt-2">
                            <small><i class="fas fa-info-circle"></i> 
                            {{ $camion->signalementsPannes->where('statut', '!=', 'resolu')->count() }} 
                            signalement(s) en cours</small>
                        </div>
                        @endif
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
                            Ajouté le {{ $camion->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Signaler Panne -->
    <div class="modal fade" id="signalerPanneModal" tabindex="-1" aria-labelledby="signalerPanneModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('franchise.camions.signaler-panne', $camion) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="signalerPanneModalLabel">
                            <i class="fas fa-exclamation-triangle text-warning"></i> 
                            Signaler une panne - {{ $camion->nom }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="type_panne" class="form-label">Type de panne <span class="text-danger">*</span></label>
                            <select class="form-control" id="type_panne" name="type_panne" required>
                                <option value="">Sélectionner le type de panne</option>
                                <option value="Moteur">Problème moteur</option>
                                <option value="Freins">Problème de freins</option>
                                <option value="Électricité">Problème électrique</option>
                                <option value="Refroidissement">Système de refroidissement</option>
                                <option value="Transmission">Transmission</option>
                                <option value="Pneus">Problème de pneus</option>
                                <option value="Éclairage">Éclairage défaillant</option>
                                <option value="Équipement cuisine">Équipement de cuisine</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="urgence" class="form-label">Niveau d'urgence <span class="text-danger">*</span></label>
                            <select class="form-control" id="urgence" name="urgence" required>
                                <option value="">Sélectionner l'urgence</option>
                                <option value="faible" class="text-success">🟢 Faible - Peut attendre</option>
                                <option value="moyenne" class="text-warning">🟡 Moyenne - À traiter prochainement</option>
                                <option value="haute" class="text-danger">🟠 Haute - À traiter rapidement</option>
                                <option value="critique" class="text-danger">🔴 Critique - Arrêt immédiat requis</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description détaillée <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="4" 
                                      placeholder="Décrivez précisément le problème rencontré, les circonstances, les symptômes observés..." required></textarea>
                        </div>

                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle"></i> 
                                <strong>Important :</strong> En cas de panne critique, arrêtez immédiatement l'utilisation du camion et contactez le support téléphonique.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Annuler
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-exclamation-triangle"></i> Signaler la panne
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function changerStatut(nouveauStatut) {
    alert('Les franchisés ne peuvent pas modifier le statut des camions. Seule l\'administration peut effectuer cette action.');
}
</script>
@endpush