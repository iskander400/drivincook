@extends('layouts.admin')

@section('title', 'Détails Entrepôt - ' . $entrepot->nom)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">{{ $entrepot->nom }}</h1>
                    <p class="text-muted mb-0">{{ $entrepot->adresse }}, {{ $entrepot->ville }} {{ $entrepot->code_postal }}</p>
                </div>
                <div>
                    <a href="{{ route('admin.entrepots.edit', $entrepot) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('admin.entrepots.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <div class="text-primary">
                                <i class="fas fa-boxes fa-2x"></i>
                            </div>
                            <h3 class="mt-2">{{ $stats['total_produits'] }}</h3>
                            <p class="text-muted mb-0">Produits différents</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-success">
                        <div class="card-body text-center">
                            <div class="text-success">
                                <i class="fas fa-warehouse fa-2x"></i>
                            </div>
                            <h3 class="mt-2">{{ number_format($stats['stock_total']) }}</h3>
                            <p class="text-muted mb-0">Unités en stock</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-warning">
                        <div class="card-body text-center">
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <h3 class="mt-2">{{ $stats['alertes'] }}</h3>
                            <p class="text-muted mb-0">Alertes stock</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-info">
                        <div class="card-body text-center">
                            <div class="text-info">
                                <i class="fas fa-store fa-2x"></i>
                            </div>
                            <h3 class="mt-2">{{ $stats['franchises'] }}</h3>
                            <p class="text-muted mb-0">Franchises liées</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations générales -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Informations générales</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="30%">Nom:</th>
                                            <td>{{ $entrepot->nom }}</td>
                                        </tr>
                                        <tr>
                                            <th>Adresse:</th>
                                            <td>{{ $entrepot->adresse }}</td>
                                        </tr>
                                        <tr>
                                            <th>Ville:</th>
                                            <td>{{ $entrepot->ville }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="30%">Code postal:</th>
                                            <td>{{ $entrepot->code_postal }}</td>
                                        </tr>
                                        <tr>
                                            <th>Téléphone:</th>
                                            <td>{{ $entrepot->telephone }}</td>
                                        </tr>
                                        <tr>
                                            <th>Statut:</th>
                                            <td>
                                                @if($entrepot->actif)
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-danger">Inactif</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Actions rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.entrepots.stocks', $entrepot) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-boxes"></i> Gérer les stocks
                                </a>
                                <a href="{{ route('admin.entrepots.edit', $entrepot) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-edit"></i> Modifier l'entrepôt
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alertes stock -->
            @if($stocksAlertes->count() > 0)
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0 text-dark">
                        <i class="fas fa-exclamation-triangle"></i> Alertes de stock
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Stock actuel</th>
                                    <th>Seuil d'alerte</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stocksAlertes as $stock)
                                <tr>
                                    <td>
                                        <strong>{{ $stock->produit->nom }}</strong><br>
                                        <small class="text-muted">{{ $stock->produit->description ?? 'Aucune description' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">{{ $stock->quantite_disponible }}</span>
                                    </td>
                                    <td>{{ $stock->seuil_alerte }}</td>
                                    <td>
                                        <a href="{{ route('admin.entrepots.stocks', $entrepot) }}#stock-{{ $stock->id }}" class="btn btn-sm btn-primary">
                                            Réapprovisionner
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Franchises liées -->
            @if($entrepot->franchises->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Franchises desservies</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($entrepot->franchises as $franchise)
                        <div class="col-md-6 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $franchise->nom_entreprise }}</h6>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="fas fa-user"></i> {{ $franchise->user->name }}<br>
                                            <i class="fas fa-envelope"></i> {{ $franchise->user->email }}
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection