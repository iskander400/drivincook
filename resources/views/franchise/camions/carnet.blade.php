@extends('layouts.franchise')

@section('title', 'Carnet d\'entretien - ' . ($camion->nom ?? 'Camion #' . $camion->id))

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <i class="fas fa-book text-primary me-2"></i>
            Carnet d'entretien - {{ $camion->nom ?? 'Camion #' . $camion->id }}
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('franchise.camions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux camions
                </a>
                <a href="{{ route('franchise.camions.show', $camion) }}" class="btn btn-outline-primary">
                    <i class="fas fa-truck me-2"></i>Voir le camion
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations du camion -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du véhicule</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th>Nom:</th>
                            <td><strong>{{ $camion->nom ?? 'Camion #' . $camion->id }}</strong></td>
                        </tr>
                        <tr>
                            <th>Immatriculation:</th>
                            <td>
                                <span class="badge" style="background-color: #343a40 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                    {{ $camion->numero_immatriculation }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Marque:</th>
                            <td>{{ $camion->marque }}</td>
                        </tr>
                        <tr>
                            <th>Modèle:</th>
                            <td>{{ $camion->modele }}</td>
                        </tr>
                        <tr>
                            <th>Année:</th>
                            <td>{{ $camion->annee }}</td>
                        </tr>
                        <tr>
                            <th>Kilométrage actuel:</th>
                            <td><strong>{{ number_format($camion->kilometrage ?? 0) }} km</strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Statistiques maintenance -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Statistiques maintenance</h6>
                </div>
                <div class="card-body">
                    @php
                        $stats = [
                            'total' => $camion->maintenances->count(),
                            'revisions' => $camion->maintenances->where('type', 'revision')->count(),
                            'reparations' => $camion->maintenances->where('type', 'reparation')->count(),
                            'pannes' => $camion->maintenances->where('type', 'panne')->count(),
                        ];
                    @endphp
                    <div class="row text-center">
                        <div class="col-12">
                            <div class="h4 mb-0 font-weight-bold text-primary">{{ $stats['total'] }}</div>
                            <div class="text-xs text-muted">Interventions totales</div>
                        </div>
                    </div>
                    <hr>
                    <div class="small">
                        <div class="mb-1">
                            <i class="fas fa-search text-info"></i> 
                            <strong>{{ $stats['revisions'] }}</strong> révision{{ $stats['revisions'] > 1 ? 's' : '' }}
                        </div>
                        <div class="mb-1">
                            <i class="fas fa-wrench text-warning"></i> 
                            <strong>{{ $stats['reparations'] }}</strong> réparation{{ $stats['reparations'] > 1 ? 's' : '' }}
                        </div>
                        <div class="mb-1">
                            <i class="fas fa-exclamation-triangle text-danger"></i> 
                            <strong>{{ $stats['pannes'] }}</strong> panne{{ $stats['pannes'] > 1 ? 's' : '' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prochaines échéances -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Prochaines échéances</h6>
                </div>
                <div class="card-body">
                    @if($camion->date_prochaine_revision)
                        <p class="mb-2">
                            <strong>Prochaine révision :</strong><br>
                            {{ $camion->date_prochaine_revision->format('d/m/Y') }}
                            @if($camion->date_prochaine_revision < now())
                                <span class="badge ms-1" style="background-color: #dc3545 !important; color: white !important; font-size: 0.8rem;">
                                    En retard
                                </span>
                            @elseif($camion->date_prochaine_revision < now()->addDays(30))
                                <span class="badge ms-1" style="background-color: #ffc107 !important; color: #000000 !important; font-size: 0.8rem;">
                                    Bientôt
                                </span>
                            @endif
                        </p>
                    @else
                        <p class="text-muted">Aucune révision programmée</p>
                    @endif
                    
                    @php
                        $maintenancesEnCours = $camion->maintenances->where('statut', 'planifiee')->sortBy('date_intervention');
                    @endphp
                    @if($maintenancesEnCours->count() > 0)
                        <hr>
                        <small class="text-primary"><strong>Maintenances programmées :</strong></small>
                        @foreach($maintenancesEnCours->take(3) as $maintenance)
                        <div class="small mt-1">
                            <i class="fas fa-clock text-muted"></i>
                            {{ \Carbon\Carbon::parse($maintenance->date_intervention)->format('d/m/Y') }} - 
                            {{ ucfirst($maintenance->type) }}
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Historique des maintenances -->
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Historique des interventions</h6>
                </div>
                <div class="card-body">
                    @if($camion->maintenances->count() > 0)
                        <div class="timeline">
                            @foreach($camion->maintenances as $maintenance)
                            <div class="timeline-item mb-4">
                                <div class="row">
                                    <div class="col-2 text-center">
                                        <div class="timeline-marker">
                                            @switch($maintenance->type)
                                                @case('revision')
                                                    <div class="bg-info text-white rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-search"></i>
                                                    </div>
                                                    @break
                                                @case('reparation')
                                                    <div class="bg-warning text-dark rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-wrench"></i>
                                                    </div>
                                                    @break
                                                @case('panne')
                                                    <div class="bg-danger text-white rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                    </div>
                                                    @break
                                            @endswitch
                                        </div>
                                        <div class="small text-muted mt-1">
                                            {{ \Carbon\Carbon::parse($maintenance->date_intervention)->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="col-10">
                                        <div class="card border-left-{{ $maintenance->type === 'revision' ? 'info' : ($maintenance->type === 'reparation' ? 'warning' : 'danger') }} h-100">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <h6 class="mb-1">
                                                            {{ ucfirst($maintenance->type) }}
                                                            @switch($maintenance->statut)
                                                                @case('planifiee')
                                                                    <span class="badge badge-secondary ms-2">Planifiée</span>
                                                                    @break
                                                                @case('en_cours')
                                                                    <span class="badge badge-warning ms-2">En cours</span>
                                                                    @break
                                                                @case('terminee')
                                                                    <span class="badge badge-success ms-2">Terminée</span>
                                                                    @break
                                                            @endswitch
                                                        </h6>
                                                        <p class="mb-2">{{ $maintenance->description }}</p>
                                                        <div class="small text-muted">
                                                            <i class="fas fa-tachometer-alt"></i> {{ number_format($maintenance->kilometrage_intervention) }} km
                                                            @if($maintenance->garage)
                                                                | <i class="fas fa-map-marker-alt"></i> {{ $maintenance->garage }}
                                                            @endif
                                                            @if($maintenance->cout)
                                                                | <i class="fas fa-euro-sign"></i> {{ number_format($maintenance->cout, 2) }} €
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun historique de maintenance</h5>
                            <p class="text-muted">Ce camion n'a pas encore d'intervention enregistrée.</p>
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Information :</strong> Les maintenances sont programmées et gérées par l'administration.
                                Si vous constatez un problème, utilisez la fonction "Signaler une panne".
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 19px;
    top: 60px;
    height: 80px;
    width: 2px;
    background-color: #e3e6f0;
    z-index: -1;
}

.timeline-item {
    position: relative;
}

.border-left-info {
    border-left: .25rem solid #36b9cc!important;
}
.border-left-warning {
    border-left: .25rem solid #f6c23e!important;
}
.border-left-danger {
    border-left: .25rem solid #e74a3b!important;
}
</style>