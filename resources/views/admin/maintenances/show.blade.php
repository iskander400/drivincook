@extends('layouts.admin')

@section('title', 'Détail de la maintenance')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Maintenance #{{ $maintenance->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.maintenances.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
                <a href="{{ route('admin.maintenances.carnet', $maintenance->camion) }}" class="btn btn-outline-info">
                    <i class="fas fa-book me-2"></i>Carnet d'entretien
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Détails de la maintenance</h6>
                    @switch($maintenance->type)
                        @case('revision')
                            <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 1rem; padding: 8px 16px;">
                                <i class="fas fa-search"></i> RÉVISION
                            </span>
                            @break
                        @case('reparation')
                            <span class="badge" style="background-color: #fd7e14 !important; color: white !important; font-size: 1rem; padding: 8px 16px;">
                                <i class="fas fa-wrench"></i> RÉPARATION
                            </span>
                            @break
                        @case('panne')
                            <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-size: 1rem; padding: 8px 16px;">
                                <i class="fas fa-exclamation-triangle"></i> PANNE
                            </span>
                            @break
                    @endswitch
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations du camion</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Nom:</th>
                                    <td><strong>{{ $maintenance->camion->nom ?? 'Camion #' . $maintenance->camion->id }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Immatriculation:</th>
                                    <td>
                                        <span class="badge" style="background-color: #343a40 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                            {{ $maintenance->camion->numero_immatriculation }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Marque/Modèle:</th>
                                    <td>{{ $maintenance->camion->marque }} {{ $maintenance->camion->modele }}</td>
                                </tr>
                                <tr>
                                    <th>Kilométrage:</th>
                                    <td>{{ number_format($maintenance->kilometrage_intervention) }} km</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-warning">Détails maintenance</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Date intervention:</th>
                                    <td>{{ \Carbon\Carbon::parse($maintenance->date_intervention)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Créée le:</th>
                                    <td>{{ $maintenance->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @if($maintenance->garage)
                                <tr>
                                    <th>Garage:</th>
                                    <td>{{ $maintenance->garage }}</td>
                                </tr>
                                @endif
                                @if($maintenance->cout)
                                <tr>
                                    <th>Coût:</th>
                                    <td><strong>{{ number_format($maintenance->cout, 2) }} €</strong></td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-info">Statut actuel</h6>
                            @switch($maintenance->statut)
                                @case('planifiee')
                                    <span class="badge" style="background-color: #6c757d !important; color: white !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                        <i class="fas fa-clock"></i> PLANIFIÉE
                                    </span>
                                    @if($maintenance->date_intervention < now()->toDateString())
                                        <span class="badge ms-2" style="background-color: #dc3545 !important; color: white !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                            <i class="fas fa-exclamation-triangle"></i> EN RETARD
                                        </span>
                                    @endif
                                    <p class="small text-muted mt-2">La maintenance n'a pas encore commencé</p>
                                    @break
                                @case('en_cours')
                                    <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                        <i class="fas fa-cog"></i> EN COURS
                                    </span>
                                    <p class="small text-muted mt-2">La maintenance est en cours de réalisation</p>
                                    @break
                                @case('terminee')
                                    <span class="badge" style="background-color: #28a745 !important; color: white !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                        <i class="fas fa-check"></i> TERMINÉE
                                    </span>
                                    <p class="small text-muted mt-2">La maintenance a été réalisée avec succès</p>
                                    @break
                            @endswitch
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-secondary">Description</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $maintenance->description }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions et gestion -->
        <div class="col-md-4">
            <!-- Gestion du statut -->
            @if($maintenance->statut !== 'terminee')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Gestion du statut</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.maintenances.statut', $maintenance) }}" method="POST" id="update-status-form">
                        @csrf
                        <div class="mb-3">
                            <label for="statut" class="form-label">Nouveau statut</label>
                            <select class="form-control" id="statut" name="statut" required onchange="toggleMaintenanceField()">
                                @if($maintenance->statut == 'planifiee')
                                    <option value="planifiee" selected>Planifiée</option>
                                    <option value="en_cours">En cours</option>
                                    <option value="terminee">Terminée</option>
                                @elseif($maintenance->statut == 'en_cours')
                                    <option value="en_cours" selected>En cours</option>
                                    <option value="terminee">Terminée</option>
                                @else
                                    <option value="terminee" selected>Terminée</option>
                                @endif
                            </select>
                            <small class="form-text text-muted">
                                @if($maintenance->statut == 'planifiee')
                                    Vous pouvez passer en cours ou directement terminée.
                                @elseif($maintenance->statut == 'en_cours')
                                    Vous pouvez uniquement marquer comme terminée.
                                @else
                                    Cette maintenance est terminée et ne peut plus être modifiée.
                                @endif
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="cout" class="form-label">Coût (€)</label>
                            <input type="number" step="0.01" class="form-control" id="cout" name="cout" 
                                   value="{{ $maintenance->cout }}" placeholder="0.00">
                        </div>
                        
                        <div class="mb-3">
                            <label for="garage" class="form-label">Garage/Atelier</label>
                            <input type="text" class="form-control" id="garage" name="garage" 
                                   value="{{ $maintenance->garage }}" placeholder="Nom du garage">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description mise à jour</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Mise à jour de la description...">{{ $maintenance->description }}</textarea>
                        </div>
                        
                        <div class="mb-3" id="prochaine-maintenance-field" style="display: none;">
                            <label for="date_prochaine_maintenance" class="form-label">
                                <i class="fas fa-calendar-alt text-warning"></i> Date de la prochaine maintenance
                            </label>
                            <input type="date" class="form-control" id="date_prochaine_maintenance" name="date_prochaine_maintenance" 
                                   min="{{ date('Y-m-d') }}" 
                                   placeholder="Sélectionner la date de la prochaine maintenance">
                            <small class="form-text text-muted">
                                Cette date sera programmée automatiquement comme prochaine révision pour ce camion.
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Mettre à jour
                        </button>
                    </form>
                    
                    <hr>
                    
                    <form action="{{ route('admin.maintenances.destroy', $maintenance) }}" method="POST" class="mt-3" id="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette maintenance ?\n\nCette action est irréversible et remettra le camion dans son état normal.')">
                            <i class="fas fa-trash me-2"></i>Supprimer la maintenance
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Actions rapides -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Actions rapides</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.camions.show', $maintenance->camion) }}" class="btn btn-outline-primary">
                            <i class="fas fa-truck me-2"></i>Voir le camion
                        </a>
                        <a href="{{ route('admin.maintenances.carnet', $maintenance->camion) }}" class="btn btn-outline-info">
                            <i class="fas fa-book me-2"></i>Carnet d'entretien
                        </a>
                        @if($maintenance->camion->franchise)
                        <a href="{{ route('admin.franchises.show', $maintenance->camion->franchise) }}" class="btn btn-outline-warning">
                            <i class="fas fa-building me-2"></i>Voir la franchise
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informations temporelles -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">Informations</h6>
                </div>
                <div class="card-body">
                    <p><strong>Programmée le :</strong><br>{{ $maintenance->created_at->format('d/m/Y à H:i') }}</p>
                    <p><strong>Prévue pour le :</strong><br>{{ \Carbon\Carbon::parse($maintenance->date_intervention)->format('d/m/Y') }}</p>
                    @if($maintenance->date_intervention < now()->toDateString() && $maintenance->statut === 'planifiee')
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>En retard !</strong><br>
                            Cette maintenance devait être réalisée il y a {{ now()->diffInDays($maintenance->date_intervention) }} jour(s).
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
// Fonction globale pour gérer l'affichage du champ prochaine maintenance
function toggleMaintenanceField() {
    console.log('toggleMaintenanceField called');
    const statutSelect = document.getElementById('statut');
    const prochaineMaintenanceField = document.getElementById('prochaine-maintenance-field');
    const prochaineMaintenanceInput = document.getElementById('date_prochaine_maintenance');
    
    console.log('Statut selected:', statutSelect ? statutSelect.value : 'null');
    
    if (statutSelect && prochaineMaintenanceField) {
        if (statutSelect.value === 'terminee') {
            console.log('SHOWING field - statut is terminee');
            prochaineMaintenanceField.style.display = 'block';
            if (prochaineMaintenanceInput) {
                prochaineMaintenanceInput.required = true;
                // Set default date to 6 months from now
                const sixMonthsFromNow = new Date();
                sixMonthsFromNow.setMonth(sixMonthsFromNow.getMonth() + 6);
                prochaineMaintenanceInput.value = sixMonthsFromNow.toISOString().split('T')[0];
            }
        } else {
            console.log('HIDING field - statut is not terminee');
            prochaineMaintenanceField.style.display = 'none';
            if (prochaineMaintenanceInput) {
                prochaineMaintenanceInput.required = false;
                prochaineMaintenanceInput.value = '';
            }
        }
    } else {
        console.log('Elements not found!');
    }
}
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - Setting up maintenance form');
    
    // Appel initial pour vérifier l'état au chargement
    toggleMaintenanceField();
    
    // Form validation
    const updateForm = document.getElementById('update-status-form');
    if (updateForm) {
        updateForm.addEventListener('submit', function(e) {
            const statutSelect = document.getElementById('statut');
            const prochaineMaintenanceInput = document.getElementById('date_prochaine_maintenance');
            
            if (statutSelect && statutSelect.value === 'terminee') {
                if (!prochaineMaintenanceInput || !prochaineMaintenanceInput.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner la date de la prochaine maintenance.');
                    return false;
                }
            }
        });
    }
});
</script>
@endpush