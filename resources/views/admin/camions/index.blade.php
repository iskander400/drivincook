@extends('layouts.admin')

@section('title', 'Gestion du parc de camions')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Parc de camions</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.camions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un camion
            </a>
        </div>
    </div>

    <!-- Statistiques du parc -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total camions
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] ?? 0 }}</div>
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
                                Disponibles
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['disponibles'] ?? 0 }}</div>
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
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['maintenance'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tools fa-2x text-gray-300"></i>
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
                                En mission
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['mission'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-route fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filtrer les camions</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-control">
                        <option value="">Tous</option>
                        <option value="disponible" {{ request('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="en_mission" {{ request('statut') == 'en_mission' ? 'selected' : '' }}>En mission</option>
                        <option value="maintenance" {{ request('statut') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="hors_service" {{ request('statut') == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Franchise</label>
                    <select name="franchise_id" class="form-control">
                        <option value="">Toutes</option>
                        @foreach($franchises ?? [] as $franchise)
                            <option value="{{ $franchise->id }}" {{ request('franchise_id') == $franchise->id ? 'selected' : '' }}>
                                {{ $franchise->nom_entreprise }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Recherche</label>
                    <input type="text" name="search" class="form-control" placeholder="Immatriculation, modèle..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.camions.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des camions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des camions</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Immatriculation</th>
                            <th>Modèle</th>
                            <th>Franchise</th>
                            <th>Statut</th>
                            <th>Emplacement</th>
                            <th>Dernière maintenance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($camions ?? [] as $camion)
                            <tr>
                                <td class="font-weight-bold">{{ $camion->immatriculation }}</td>
                                <td>{{ $camion->marque }} {{ $camion->modele }}</td>
                                <td>
                                    @if($camion->franchise)
                                        <span class="badge bg-info">{{ $camion->franchise->nom_entreprise }}</span>
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'disponible' => 'success',
                                            'en_mission' => 'primary',
                                            'maintenance' => 'warning',
                                            'hors_service' => 'danger'
                                        ];
                                        $color = $statusColors[$camion->statut] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst(str_replace('_', ' ', $camion->statut)) }}</span>
                                </td>
                                <td>{{ $camion->emplacement_actuel ?? 'Non défini' }}</td>
                                <td>
                                    @if($camion->date_derniere_revision)
                                        {{ $camion->date_derniere_revision->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">Jamais</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.camions.show', $camion) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.camions.edit', $camion) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($camion->statut != 'maintenance')
                                            <button type="button" class="btn btn-sm btn-outline-info" 
                                                    data-bs-toggle="modal" data-bs-target="#maintenanceModal{{ $camion->id }}">
                                                <i class="fas fa-tools"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal maintenance -->
                            <div class="modal fade" id="maintenanceModal{{ $camion->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Programmer une maintenance</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('admin.camions.maintenance', $camion) }}">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Type de maintenance</label>
                                                    <select name="type_maintenance" class="form-control" required>
                                                        <option value="revision">Révision générale</option>
                                                        <option value="reparation">Réparation</option>
                                                        <option value="entretien">Entretien préventif</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Date prévue</label>
                                                    <input type="date" name="date_maintenance" class="form-control" required 
                                                           min="{{ date('Y-m-d') }}" 
                                                           title="Veuillez sélectionner une date future">
                                                    <small class="form-text text-muted">
                                                        <i class="fas fa-info-circle"></i> 
                                                        Vous ne pouvez pas programmer une maintenance dans le passé
                                                    </small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Description</label>
                                                    <textarea name="description" class="form-control" rows="3" placeholder="Détails de la maintenance..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-primary">Programmer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun camion trouvé</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection