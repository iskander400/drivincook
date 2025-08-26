@extends('layouts.admin')

@section('title', 'Gestion des maintenances')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des maintenances</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <!-- <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportMaintenances()">
                    <i class="fas fa-download"></i> Export PDF
                </button> -->
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tools fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Planifiées
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['planifiees'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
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
                            <i class="fas fa-cog fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Terminées
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['terminees'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                En retard
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['en_retard'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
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
                        <option value="planifiee">Planifiée</option>
                        <option value="en_cours">En cours</option>
                        <option value="terminee">Terminée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter-type" class="form-label">Type</label>
                    <select id="filter-type" class="form-control">
                        <option value="">Tous les types</option>
                        <option value="revision">Révision</option>
                        <option value="reparation">Réparation</option>
                        <option value="panne">Panne</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="search-camion" class="form-label">Camion</label>
                    <input type="text" id="search-camion" class="form-control" placeholder="Nom, immatriculation...">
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

    <!-- Liste des maintenances -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des maintenances</h6>
        </div>
        <div class="card-body">
            @if($maintenances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="maintenances-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Camion</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th>Coût</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($maintenances as $maintenance)
                            <tr data-statut="{{ $maintenance->statut }}" data-type="{{ $maintenance->type }}" 
                                data-camion="{{ strtolower($maintenance->camion->nom ?? 'Camion #' . $maintenance->camion->id) }} {{ strtolower($maintenance->camion->numero_immatriculation) }}">
                                <td>
                                    {{ \Carbon\Carbon::parse($maintenance->date_intervention)->format('d/m/Y') }}
                                    @if($maintenance->statut === 'planifiee' && $maintenance->date_intervention < now()->toDateString())
                                        <span class="badge ms-1" style="background-color: #dc3545 !important; color: white !important; font-size: 0.8rem;">
                                            En retard
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $maintenance->camion->nom ?? 'Camion #' . $maintenance->camion->id }}</strong><br>
                                    <small class="text-muted">{{ $maintenance->camion->numero_immatriculation }}</small>
                                </td>
                                <td>
                                    @switch($maintenance->type)
                                        @case('revision')
                                            <span class="badge" style="background-color: #17a2b8 !important; color: white !important;">
                                                <i class="fas fa-search"></i> Révision
                                            </span>
                                            @break
                                        @case('reparation')
                                            <span class="badge" style="background-color: #fd7e14 !important; color: white !important;">
                                                <i class="fas fa-wrench"></i> Réparation
                                            </span>
                                            @break
                                        @case('panne')
                                            <span class="badge" style="background-color: #dc3545 !important; color: white !important;">
                                                <i class="fas fa-exclamation-triangle"></i> Panne
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td>{{ Str::limit($maintenance->description, 50) }}</td>
                                <td>
                                    @switch($maintenance->statut)
                                        @case('planifiee')
                                            <span class="badge" style="background-color: #6c757d !important; color: white !important;">
                                                <i class="fas fa-clock"></i> Planifiée
                                            </span>
                                            @break
                                        @case('en_cours')
                                            <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important;">
                                                <i class="fas fa-cog"></i> En cours
                                            </span>
                                            @break
                                        @case('terminee')
                                            <span class="badge" style="background-color: #28a745 !important; color: white !important;">
                                                <i class="fas fa-check"></i> Terminée
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($maintenance->cout)
                                        {{ number_format($maintenance->cout, 2) }} €
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.maintenances.show', $maintenance) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.maintenances.carnet', $maintenance->camion) }}" class="btn btn-sm btn-outline-info" title="Carnet d'entretien">
                                            <i class="fas fa-book"></i>
                                        </a>
                                        @if($maintenance->statut !== 'terminee')
                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                onclick="changerStatut({{ $maintenance->id }}, 'en_cours')" title="Marquer en cours">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                onclick="changerStatut({{ $maintenance->id }}, 'terminee')" title="Marquer terminée">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <form action="{{ route('admin.maintenances.destroy', $maintenance) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette maintenance ?')" 
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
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
                    {{ $maintenances->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucune maintenance programmée</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Fonction de filtrage
function filterMaintenances() {
    const statutFilter = document.getElementById('filter-statut').value;
    const typeFilter = document.getElementById('filter-type').value;
    const searchTerm = document.getElementById('search-camion').value.toLowerCase();
    
    const rows = document.querySelectorAll('#maintenances-table tbody tr');
    
    rows.forEach(row => {
        const statut = row.dataset.statut;
        const type = row.dataset.type;
        const camion = row.dataset.camion;
        
        const matchStatut = statutFilter === '' || statut === statutFilter;
        const matchType = typeFilter === '' || type === typeFilter;
        const matchSearch = searchTerm === '' || camion.includes(searchTerm);
        
        if (matchStatut && matchType && matchSearch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Fonction pour effacer les filtres
function clearFilters() {
    document.getElementById('filter-statut').value = '';
    document.getElementById('filter-type').value = '';
    document.getElementById('search-camion').value = '';
    filterMaintenances();
}

// Fonction pour changer le statut
function changerStatut(maintenanceId, nouveauStatut) {
    if (confirm('Voulez-vous vraiment changer le statut de cette maintenance ?')) {
        // Créer un formulaire et le soumettre
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/maintenances/${maintenanceId}/statut`;
        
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
function exportMaintenances() {
    alert('Fonctionnalité d\'export PDF à implémenter');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('filter-statut').addEventListener('change', filterMaintenances);
    document.getElementById('filter-type').addEventListener('change', filterMaintenances);
    document.getElementById('search-camion').addEventListener('input', filterMaintenances);
});
</script>
@endpush