@extends('layouts.admin')

@section('title', 'Signalements de pannes')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Signalements de pannes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <!-- <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportSignalements()">
                    <i class="fas fa-download"></i> Export PDF
                </button>
            </div> -->
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Signalements
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En attente
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['en_attente'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                En cours
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['en_cours'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tools fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Urgents
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['urgents'] }}</div>
                            <div class="text-xs text-danger">Haute/Critique</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-fire fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label for="filter-statut" class="form-label">Statut</label>
                    <select id="filter-statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente">En attente</option>
                        <option value="en_cours">En cours</option>
                        <option value="resolu">Résolu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter-urgence" class="form-label">Urgence</label>
                    <select id="filter-urgence" class="form-control">
                        <option value="">Toutes urgences</option>
                        <option value="critique">Critique</option>
                        <option value="haute">Haute</option>
                        <option value="moyenne">Moyenne</option>
                        <option value="faible">Faible</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter-type" class="form-label">Type de panne</label>
                    <select id="filter-type" class="form-control">
                        <option value="">Tous les types</option>
                        <option value="Moteur">Moteur</option>
                        <option value="Freins">Freins</option>
                        <option value="Électricité">Électricité</option>
                        <option value="Refroidissement">Refroidissement</option>
                        <option value="Transmission">Transmission</option>
                        <option value="Pneus">Pneus</option>
                        <option value="Éclairage">Éclairage</option>
                        <option value="Équipement cuisine">Équipement cuisine</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>&nbsp;</label>
                    <div>
                        <button type="button" class="btn btn-secondary btn-block" onclick="clearFilters()">
                            <i class="fas fa-times"></i> Effacer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des signalements -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des signalements</h6>
        </div>
        <div class="card-body">
            @if($signalements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="signalements-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Camion</th>
                                <th>Franchise</th>
                                <th>Type de panne</th>
                                <th>Urgence</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($signalements as $signalement)
                            <tr data-statut="{{ $signalement->statut }}" data-urgence="{{ $signalement->urgence }}" data-type="{{ $signalement->type_panne }}">
                                <td>{{ $signalement->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <strong>{{ $signalement->camion->nom ?? 'Camion #' . $signalement->camion->id }}</strong><br>
                                    <small class="text-muted">{{ $signalement->camion->numero_immatriculation }}</small>
                                </td>
                                <td>
                                    <strong>{{ $signalement->franchise->nom_entreprise }}</strong><br>
                                    <small class="text-muted">{{ $signalement->franchise->user->name }}</small>
                                </td>
                                <td>{{ $signalement->type_panne }}</td>
                                <td>
                                    @switch($signalement->urgence)
                                        @case('critique')
                                            <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                                🔴 Critique
                                            </span>
                                            @break
                                        @case('haute')
                                            <span class="badge" style="background-color: #fd7e14 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                                🟠 Haute
                                            </span>
                                            @break
                                        @case('moyenne')
                                            <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-weight: bold; padding: 6px 12px;">
                                                🟡 Moyenne
                                            </span>
                                            @break
                                        @case('faible')
                                            <span class="badge" style="background-color: #28a745 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                                🟢 Faible
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @switch($signalement->statut)
                                        @case('en_attente')
                                            <span class="badge" style="background-color: #6c757d !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                                <i class="fas fa-clock"></i> En attente
                                            </span>
                                            @break
                                        @case('en_cours')
                                            <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                                <i class="fas fa-tools"></i> En cours
                                            </span>
                                            @break
                                        @case('resolu')
                                            <span class="badge" style="background-color: #28a745 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                                <i class="fas fa-check"></i> Résolu
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.signalements.show', $signalement) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($signalement->statut !== 'resolu')
                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                onclick="changerStatut({{ $signalement->id }}, 'en_cours')" title="Marquer en cours">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" 
                                                onclick="changerStatut({{ $signalement->id }}, 'resolu')" title="Marquer résolu">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $signalements->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucun signalement de panne</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Fonction de filtrage
function filterSignalements() {
    const statutFilter = document.getElementById('filter-statut').value;
    const urgenceFilter = document.getElementById('filter-urgence').value;
    const typeFilter = document.getElementById('filter-type').value;
    
    const rows = document.querySelectorAll('#signalements-table tbody tr');
    
    rows.forEach(row => {
        const statut = row.dataset.statut;
        const urgence = row.dataset.urgence;
        const type = row.dataset.type;
        
        const matchStatut = statutFilter === '' || statut === statutFilter;
        const matchUrgence = urgenceFilter === '' || urgence === urgenceFilter;
        const matchType = typeFilter === '' || type === typeFilter;
        
        if (matchStatut && matchUrgence && matchType) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Fonction pour effacer les filtres
function clearFilters() {
    document.getElementById('filter-statut').value = '';
    document.getElementById('filter-urgence').value = '';
    document.getElementById('filter-type').value = '';
    filterSignalements();
}

// Fonction pour changer le statut
function changerStatut(signalementId, nouveauStatut) {
    if (confirm('Voulez-vous vraiment changer le statut de ce signalement ?')) {
        // Créer un formulaire et le soumettre
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/signalements/${signalementId}/statut`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const statutInput = document.createElement('input');
        statutInput.type = 'hidden';
        statutInput.name = 'statut';
        statutInput.value = nouveauStatut;
        
        form.appendChild(csrfToken);
        form.appendChild(statutInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Fonction d'export PDF
function exportSignalements() {
    alert('Fonctionnalité d\'export PDF à implémenter');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('filter-statut').addEventListener('change', filterSignalements);
    document.getElementById('filter-urgence').addEventListener('change', filterSignalements);
    document.getElementById('filter-type').addEventListener('change', filterSignalements);
});
</script>
@endpush