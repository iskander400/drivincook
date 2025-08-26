@extends('layouts.franchise')

@section('title', 'Espace Franchisé')

@section('content')
    @if(!$franchise->actif)
        <div class="alert alert-warning mb-4">
            <h5><i class="fas fa-hourglass-half me-2"></i>Demande en cours de traitement</h5>
            <p class="mb-2">
                <strong>Numéro de franchise :</strong> {{ $franchise->numero_franchise }}<br>
                <strong>Entreprise :</strong> {{ $franchise->nom_entreprise }}<br>
                <strong>Entrepôt :</strong> {{ $franchise->entrepot->nom }}
            </p>
            <p class="mb-0">
                Votre demande de franchise est en cours d'examen par nos équipes. 
                Vous recevrez une confirmation par email sous 48h. 
                En attendant, vous pouvez consulter votre profil et préparer votre activité.
            </p>
        </div>
    @endif

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mon espace franchisé</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            @if($franchise->actif)
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-shopping-cart"></i> Nouvelle commande
                </button>
            @endif
        </div>
    </div>

    <!-- Informations de la franchise -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-store me-2"></i>{{ $franchise->nom_entreprise }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Numéro de franchise :</strong> {{ $franchise->numero_franchise }}</p>
                            <p><strong>Responsable :</strong> {{ $franchise->user->name }}</p>
                            <p><strong>Email :</strong> {{ $franchise->user->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Entrepôt :</strong> {{ $franchise->entrepot->nom }}</p>
                            <p><strong>Date d'inscription :</strong> {{ $franchise->date_signature->format('d/m/Y') }}</p>
                            <p><strong>Statut :</strong> 
                                <span class="badge bg-{{ $franchise->actif ? 'success' : 'warning' }}">
                                    {{ $franchise->actif ? 'Actif' : 'En attente' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($franchise->actif)
        <!-- Statistiques (visible seulement si franchise active) -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Camions attribués
                                </div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['camions_attribues'] }}</div>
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
                                    CA Mensuel
                                </div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['ventes_mensuelles'], 2) }}€</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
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
                                    Commandes ce mois
                                </div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['commandes_mensuelles'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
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
                                    Commission due
                                </div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['commission_due'], 2) }}€</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-percentage fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Commission DrivnCook -->
        @if($stats['commission_due'] > 0)
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow border-left-warning">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-percentage me-2"></i>Commission DrivnCook</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="mb-2">Commission due : <strong>{{ number_format($stats['commission_due'], 2) }}€</strong></h6>
                                <p class="mb-2 text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Votre commission mensuelle DrivnCook (4% du chiffre d'affaires) est due.
                                </p>
                                <p class="mb-0 small text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    Échéance : avant le 10 du mois prochain
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <!-- <form action="{{ route('franchise.factures.generer-redevances') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-lg mb-2">
                                        <i class="fas fa-file-invoice me-2"></i>Générer la facture
                                    </button>
                                </form> -->
                                <br>
                                <a href="{{ route('franchise.ventes.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>Voir mes ventes
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="row">
            <!-- Mes camions -->
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Mes camions</h6>
                    </div>
                    <div class="card-body">
                        @if($camions->count() > 0)
                            @foreach($camions as $camion)
                                <div class="d-flex align-items-center mb-3 p-3 border rounded">
                                    <div class="me-3">
                                        <i class="fas fa-truck fa-2x text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $camion->numero_plaque }}</h6>
                                        <p class="mb-1">{{ $camion->marque }} {{ $camion->modele }} ({{ $camion->annee }})</p>
                                        <small class="text-muted">{{ number_format($camion->kilometrage) }} km</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-{{ $camion->statut === 'attribue' ? 'success' : 'warning' }} mb-2">
                                            {{ ucfirst($camion->statut) }}
                                        </span>
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Carnet d'entretien">
                                                <i class="fas fa-wrench"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="Signaler un problème">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun camion attribué</p>
                                <small>Un camion vous sera attribué après validation de votre franchise</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Commandes récentes -->
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Commandes récentes</h6>
                    </div>
                    <div class="card-body">
                        @if($commandes_recentes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Date</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($commandes_recentes as $commande)
                                        <tr>
                                            <td><small>{{ $commande->numero_commande }}</small></td>
                                            <td><small>{{ $commande->date_commande->format('d/m') }}</small></td>
                                            <td><small>{{ number_format($commande->montant_total, 2) }}€</small></td>
                                            <td>
                                                <span class="badge badge-sm bg-{{ $commande->statut === 'livree' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($commande->statut) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune commande</p>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Première commande
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Message pour les franchises en attente -->
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-hourglass-half fa-4x text-warning mb-4"></i>
                        <h4>Demande en cours de traitement</h4>
                        <p class="text-muted mb-4">
                            Merci pour votre intérêt à rejoindre le réseau DrivnCook ! 
                            Nos équipes examinent actuellement votre demande.
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-info-circle text-info me-2"></i>Prochaines étapes</h6>
                                <ul class="list-unstyled text-start">
                                    <li><i class="fas fa-check text-success me-2"></i>Inscription terminée</li>
                                    <li><i class="fas fa-hourglass text-warning me-2"></i>Validation administrative</li>
                                    <li><i class="fas fa-clock text-muted me-2"></i>Attribution d'un camion</li>
                                    <li><i class="fas fa-clock text-muted me-2"></i>Formation initiale</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-phone text-info me-2"></i>Besoin d'aide ?</h6>
                                <p class="small text-muted mb-2">
                                    Notre équipe est à votre disposition pour répondre à vos questions.
                                </p>
                                <p class="small">
                                    <i class="fas fa-envelope me-1"></i> franchise@drivncook.fr<br>
                                    <i class="fas fa-phone me-1"></i> 01 42 00 00 00
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection