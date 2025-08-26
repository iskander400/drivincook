@extends('layouts.franchise')

@section('title', 'Mes Camions')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mes Camions</h1>
        <!-- <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportCamions()">
                    <i class="fas fa-download"></i> Export PDF
                </button>
                <button type="button" class="btn btn-sm btn-outline-info" onclick="toggleView()">
                    <i class="fas fa-th-large" id="view-icon"></i> <span id="view-text">Vue Cartes</span>
                </button>
            </div>
        </div> -->
    </div>

    <!-- Statistiques améliorées -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Camions
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total_camions'] }}</div>
                            <small class="text-muted">
                                @if($stats['total_camions'] > 0)
                                    Capacité totale: {{ $camions->sum('capacite_volume') }}m³
                                @endif
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Actifs
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['camions_actifs'] }}</div>
                            <small class="text-success">
                                @if($stats['total_camions'] > 0)
                                    {{ number_format(($stats['camions_actifs'] / $stats['total_camions']) * 100, 1) }}% de la flotte
                                @endif
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                                En maintenance
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['camions_maintenance'] }}</div>
                            @php
                                $prochaines_revisions = $camions->filter(function($c) { 
                                    return $c->date_prochaine_revision && $c->date_prochaine_revision < now()->addDays(30); 
                                })->count();
                            @endphp
                            <small class="text-warning">
                                @if($prochaines_revisions > 0)
                                    {{ $prochaines_revisions }} révision{{ $prochaines_revisions > 1 ? 's' : '' }} prévue{{ $prochaines_revisions > 1 ? 's' : '' }}
                                @endif
                            </small>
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
                                Alertes
                            </div>
                            @php
                                $alertes = $camions->filter(function($c) { 
                                    return $c->date_prochaine_revision && $c->date_prochaine_revision < now(); 
                                })->count() + $stats['camions_hors_service'];
                            @endphp
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $alertes }}</div>
                            <small class="text-danger">
                                @if($alertes > 0)
                                    Nécessitent votre attention
                                @else
                                    Aucune alerte
                                @endif
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label for="search-camion" class="form-label">Rechercher un camion</label>
                    <input type="text" id="search-camion" class="form-control" placeholder="Nom, immatriculation, marque...">
                </div>
                <div class="col-md-3">
                    <label for="filter-statut" class="form-label">Statut</label>
                    <select id="filter-statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="disponible">Disponible</option>
                        <option value="en_mission">En mission</option>
                        <option value="maintenance">En maintenance</option>
                        <option value="hors_service">Hors service</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter-marque" class="form-label">Marque</label>
                    <select id="filter-marque" class="form-control">
                        <option value="">Toutes les marques</option>
                        @foreach($camions->pluck('marque')->unique()->filter() as $marque)
                            <option value="{{ $marque }}">{{ $marque }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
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

    <!-- Liste des camions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste des camions</h6>
            <span class="badge badge-info" id="camion-count">{{ $camions->count() }} camion{{ $camions->count() > 1 ? 's' : '' }}</span>
        </div>
        <div class="card-body">
            @if($camions->count() > 0)
                <!-- Vue tableau (par défaut) -->
                <div id="table-view">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0" id="camions-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Immatriculation</th>
                                    <th>Marque/Modèle</th>
                                    <th>Capacité</th>
                                    <th>Statut</th>
                                    <th>Prochaine révision</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($camions as $camion)
                                <tr>
                                    <td>
                                        <a href="{{ route('franchise.camions.show', $camion) }}" class="text-decoration-none">
                                            <strong>{{ $camion->nom }}</strong>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #343a40 !important; color: white !important; font-size: 0.85rem; padding: 6px 10px; font-weight: bold; display: inline-block; min-width: 80px; text-align: center;">{{ $camion->numero_immatriculation }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $camion->marque }} {{ $camion->modele }}</strong>
                                        <small class="text-muted d-block">Année {{ $camion->annee }}</small>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="fas fa-cube text-info"></i> <strong>{{ $camion->capacite_volume }}m³</strong></div>
                                            <div><i class="fas fa-weight-hanging text-warning"></i> <strong>{{ $camion->capacite_poids }}kg</strong></div>
                                        </div>
                                    </td>
                                    <td>
                                        @switch($camion->statut)
                                            @case('disponible')
                                                <span class="badge" style="background-color: #28a745 !important; color: white !important; font-size: 0.85rem; padding: 6px 10px; font-weight: bold; display: inline-block; border-radius: 15px;">
                                                    <i class="fas fa-check"></i> Disponible
                                                </span>
                                                @break
                                            @case('en_mission')
                                                <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 0.85rem; padding: 6px 10px; font-weight: bold; display: inline-block; border-radius: 15px;">
                                                    <i class="fas fa-truck"></i> En mission
                                                </span>
                                                @break
                                            @case('maintenance')
                                                <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-size: 0.85rem; padding: 6px 10px; font-weight: bold; display: inline-block; border-radius: 15px;">
                                                    <i class="fas fa-tools"></i> Maintenance
                                                </span>
                                                @break
                                            @case('hors_service')
                                                <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-size: 0.85rem; padding: 6px 10px; font-weight: bold; display: inline-block; border-radius: 15px;">
                                                    <i class="fas fa-times"></i> Hors service
                                                </span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($camion->date_prochaine_revision)
                                            {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                                            @if($camion->date_prochaine_revision < now())
                                                <span class="badge ms-1" style="background-color: #dc3545 !important; color: white !important; font-weight: bold; padding: 4px 8px;">En retard</span>
                                            @elseif($camion->date_prochaine_revision < now()->addDays(30))
                                                <span class="badge ms-1" style="background-color: #ffc107 !important; color: #000000 !important; font-weight: bold; padding: 4px 8px;">Bientôt</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Non définie</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('franchise.camions.show', $camion) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('franchise.camions.carnet', $camion) }}" class="btn btn-sm btn-outline-info" title="Carnet d'entretien">
                                                <i class="fas fa-book"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-warning" 
                                                    onclick="signalerPanne({{ $camion->id }})" title="Signaler une panne">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vue en cartes (masquée par défaut) -->
                <div id="card-view" style="display: none;">
                    <div class="row">
                        @foreach($camions as $camion)
                        <div class="col-xl-4 col-lg-6 col-md-6 mb-4 camion-card" 
                             data-nom="{{ strtolower($camion->nom) }}" 
                             data-immatriculation="{{ strtolower($camion->numero_immatriculation) }}" 
                             data-marque="{{ strtolower($camion->marque) }}" 
                             data-statut="{{ $camion->statut }}">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 font-weight-bold">{{ $camion->nom }}</h6>
                                    @switch($camion->statut)
                                        @case('disponible')
                                            <span class="badge" style="background-color: #28a745 !important; color: white !important; font-weight: bold; display: inline-block; border-radius: 15px; padding: 6px 12px;">
                                                <i class="fas fa-check"></i> Disponible
                                            </span>
                                            @break
                                        @case('en_mission')
                                            <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-weight: bold; display: inline-block; border-radius: 15px; padding: 6px 12px;">
                                                <i class="fas fa-truck"></i> En mission
                                            </span>
                                            @break
                                        @case('maintenance')
                                            <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-weight: bold; display: inline-block; border-radius: 15px; padding: 6px 12px;">
                                                <i class="fas fa-tools"></i> Maintenance
                                            </span>
                                            @break
                                        @case('hors_service')
                                            <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-weight: bold; display: inline-block; border-radius: 15px; padding: 6px 12px;">
                                                <i class="fas fa-times"></i> Hors service
                                            </span>
                                            @break
                                    @endswitch
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span class="badge" style="background-color: #343a40 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold; display: inline-block; min-width: 100px; text-align: center;">
                                            {{ $camion->numero_immatriculation }}
                                        </span>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <small class="text-muted">Marque/Modèle</small>
                                            <div class="font-weight-bold">{{ $camion->marque }} {{ $camion->modele }}</div>
                                            <small class="text-muted">Année {{ $camion->annee }}</small>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Capacité</small>
                                            <div><i class="fas fa-cube text-info"></i> {{ $camion->capacite_volume }}m³</div>
                                            <div><i class="fas fa-weight-hanging text-warning"></i> {{ $camion->capacite_poids }}kg</div>
                                        </div>
                                    </div>

                                    @if($camion->date_prochaine_revision)
                                    <div class="mb-3">
                                        <small class="text-muted">Prochaine révision</small>
                                        <div>
                                            {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                                            @if($camion->date_prochaine_revision < now())
                                                <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-size: 0.8rem;">En retard</span>
                                            @elseif($camion->date_prochaine_revision < now()->addDays(30))
                                                <span class="badge" style="background-color: #ffc107 !important; color: #212529 !important; font-size: 0.8rem;">Bientôt</span>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group w-100" role="group">
                                        <a href="{{ route('franchise.camions.show', $camion) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                        <a href="{{ route('franchise.camions.carnet', $camion) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-book"></i> Carnet
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                onclick="signalerPanne({{ $camion->id }})">
                                            <i class="fas fa-exclamation-triangle"></i> Signaler
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucun camion enregistré</p>
                    <p class="text-muted">Les camions sont assignés par l'administration.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Alertes maintenance -->
    @php
        $camionsMaintenanceRetard = $camions->filter(function($camion) {
            return $camion->date_prochaine_revision && $camion->date_prochaine_revision < now();
        });
        $camionsMaintenanceBientot = $camions->filter(function($camion) {
            return $camion->date_prochaine_revision && 
                   $camion->date_prochaine_revision >= now() && 
                   $camion->date_prochaine_revision < now()->addDays(30);
        });
    @endphp

    @if($camionsMaintenanceRetard->count() > 0)
        <div class="alert alert-danger">
            <h5><i class="fas fa-exclamation-triangle"></i> Maintenance en retard</h5>
            <p>Les camions suivants ont une maintenance en retard :</p>
            <ul class="mb-0">
                @foreach($camionsMaintenanceRetard as $camion)
                    <li>
                        <strong>{{ $camion->nom }}</strong> ({{ $camion->numero_immatriculation }}) 
                        - Prévue le {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($camionsMaintenanceBientot->count() > 0)
        <div class="alert alert-warning">
            <h5><i class="fas fa-clock"></i> Maintenance à prévoir</h5>
            <p>Les camions suivants ont une maintenance prévue dans les 30 prochains jours :</p>
            <ul class="mb-0">
                @foreach($camionsMaintenanceBientot as $camion)
                    <li>
                        <strong>{{ $camion->nom }}</strong> ({{ $camion->numero_immatriculation }}) 
                        - Prévue le {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection

@push('scripts')
<script>
// État de la vue (tableau ou cartes)
let isCardView = false;

// Fonction pour basculer entre vue tableau et vue cartes
function toggleView() {
    const tableView = document.getElementById('table-view');
    const cardView = document.getElementById('card-view');
    const viewIcon = document.getElementById('view-icon');
    const viewText = document.getElementById('view-text');
    
    if (isCardView) {
        // Passer à la vue tableau
        tableView.style.display = 'block';
        cardView.style.display = 'none';
        viewIcon.className = 'fas fa-th-large';
        viewText.textContent = 'Vue Cartes';
        isCardView = false;
    } else {
        // Passer à la vue cartes
        tableView.style.display = 'none';
        cardView.style.display = 'block';
        viewIcon.className = 'fas fa-table';
        viewText.textContent = 'Vue Tableau';
        isCardView = true;
    }
}

// Fonction de recherche et filtrage
function filterCamions() {
    const searchTerm = document.getElementById('search-camion').value.toLowerCase();
    const statutFilter = document.getElementById('filter-statut').value;
    const marqueFilter = document.getElementById('filter-marque').value;
    
    // Filtrer les lignes du tableau
    const tableRows = document.querySelectorAll('#camions-table tbody tr');
    let visibleTableRows = 0;
    
    tableRows.forEach(row => {
        const nom = row.cells[0].textContent.toLowerCase();
        const immat = row.cells[1].textContent.toLowerCase();
        const marque = row.cells[2].textContent.toLowerCase();
        const statutCell = row.cells[4];
        let statut = '';
        if (statutCell.textContent.includes('Disponible')) statut = 'disponible';
        else if (statutCell.textContent.includes('En mission')) statut = 'en_mission';
        else if (statutCell.textContent.includes('Maintenance')) statut = 'maintenance';
        else if (statutCell.textContent.includes('Hors service')) statut = 'hors_service';
        
        const matchSearch = searchTerm === '' || 
                           nom.includes(searchTerm) || 
                           immat.includes(searchTerm) || 
                           marque.includes(searchTerm);
        const matchStatut = statutFilter === '' || statut === statutFilter;
        const matchMarque = marqueFilter === '' || marque.includes(marqueFilter.toLowerCase());
        
        if (matchSearch && matchStatut && matchMarque) {
            row.style.display = '';
            visibleTableRows++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Filtrer les cartes
    const cards = document.querySelectorAll('.camion-card');
    let visibleCards = 0;
    
    cards.forEach(card => {
        const nom = card.dataset.nom;
        const immat = card.dataset.immatriculation;
        const marque = card.dataset.marque;
        const statut = card.dataset.statut;
        
        const matchSearch = searchTerm === '' || 
                           nom.includes(searchTerm) || 
                           immat.includes(searchTerm) || 
                           marque.includes(searchTerm);
        const matchStatut = statutFilter === '' || statut === statutFilter;
        const matchMarque = marqueFilter === '' || marque.includes(marqueFilter.toLowerCase());
        
        if (matchSearch && matchStatut && matchMarque) {
            card.style.display = 'block';
            visibleCards++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Mettre à jour le compteur
    const count = isCardView ? visibleCards : visibleTableRows;
    document.getElementById('camion-count').textContent = count + ' camion' + (count > 1 ? 's' : '');
}

// Fonction pour effacer les filtres
function clearFilters() {
    document.getElementById('search-camion').value = '';
    document.getElementById('filter-statut').value = '';
    document.getElementById('filter-marque').value = '';
    filterCamions();
}

// Fonction d'export PDF
function exportCamions() {
    // Ici vous pouvez implémenter la logique d'export PDF
    alert('Fonctionnalité d\'export PDF à implémenter');
}

// Fonction pour signaler une panne
function signalerPanne(camionId) {
    // Rediriger vers la page de détails du camion pour ouvrir le modal de signalement
    window.location.href = '/franchise/camions/' + camionId;
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Ajouter les event listeners pour les filtres
    document.getElementById('search-camion').addEventListener('input', filterCamions);
    document.getElementById('filter-statut').addEventListener('change', filterCamions);
    document.getElementById('filter-marque').addEventListener('change', filterCamions);
});
</script>
@endpush