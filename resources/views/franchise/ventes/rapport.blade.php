@extends('layouts.franchise')

@section('title', 'Rapport des ventes')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Rapport des ventes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.ventes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux ventes
            </a>
        </div>
    </div>

    <!-- Filtres de période -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Période du rapport</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ $dateDebut }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ $dateFin }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-chart-bar me-1"></i>Générer le rapport
                    </button>
                    <button type="button" class="btn btn-outline-success" onclick="window.print()">
                        <i class="fas fa-print me-1"></i>Imprimer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques générales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total ventes
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total_ventes'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cash-register fa-2x text-gray-300"></i>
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
                                Chiffre d'affaires
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['chiffre_affaires'], 2) }}€</div>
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
                                Panier moyen
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['panier_moyen'], 2) }}€</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-basket fa-2x text-gray-300"></i>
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
                                CA moyen/jour
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                @php
                                    $jours = \Carbon\Carbon::parse($dateDebut)->diffInDays(\Carbon\Carbon::parse($dateFin)) + 1;
                                    $caMoyenJour = $jours > 0 ? $stats['chiffre_affaires'] / $jours : 0;
                                @endphp
                                {{ number_format($caMoyenJour, 2) }}€
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Top produits -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 10 des produits</h6>
                </div>
                <div class="card-body">
                    @if($stats['top_produits']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>CA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['top_produits'] as $index => $produit)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary me-1">{{ $index + 1 }}</span>
                                                {{ $produit->nom }}
                                            </td>
                                            <td>{{ $produit->total_quantite }}</td>
                                            <td class="text-success font-weight-bold">{{ number_format($produit->total_ca, 2) }}€</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Aucune donnée pour cette période</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Répartition des paiements -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des paiements</h6>
                </div>
                <div class="card-body">
                    @if($stats['repartition_paiements']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Mode</th>
                                        <th>Nombre</th>
                                        <th>Montant</th>
                                        <th>%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['repartition_paiements'] as $paiement)
                                        @php
                                            $pourcentage = $stats['chiffre_affaires'] > 0 ? ($paiement->montant / $stats['chiffre_affaires']) * 100 : 0;
                                        @endphp
                                        <tr>
                                            <td>
                                                @switch($paiement->mode_paiement)
                                                    @case('especes')
                                                        <span class="badge bg-success">Espèces</span>
                                                        @break
                                                    @case('carte')
                                                        <span class="badge bg-primary">Carte</span>
                                                        @break
                                                    @case('cheque')
                                                        <span class="badge bg-warning">Chèque</span>
                                                        @break
                                                    @case('virement')
                                                        <span class="badge bg-info">Virement</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>{{ $paiement->nombre }}</td>
                                            <td class="text-success font-weight-bold">{{ number_format($paiement->montant, 2) }}€</td>
                                            <td>{{ number_format($pourcentage, 1) }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Aucune donnée pour cette période</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Ventes par jour -->
    @if($stats['ventes_par_jour']->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Évolution des ventes par jour</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Nombre de ventes</th>
                                <th>Chiffre d'affaires</th>
                                <th>Panier moyen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats['ventes_par_jour'] as $jour)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($jour->date)->format('d/m/Y') }}</td>
                                    <td>{{ $jour->nombre_ventes }}</td>
                                    <td class="text-success font-weight-bold">{{ number_format($jour->chiffre_affaires, 2) }}€</td>
                                    <td>{{ number_format($jour->nombre_ventes > 0 ? $jour->chiffre_affaires / $jour->nombre_ventes : 0, 2) }}€</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <th>Total</th>
                                <th>{{ $stats['ventes_par_jour']->sum('nombre_ventes') }}</th>
                                <th>{{ number_format($stats['ventes_par_jour']->sum('chiffre_affaires'), 2) }}€</th>
                                <th>{{ number_format($stats['panier_moyen'], 2) }}€</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Période et notes -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="font-weight-bold">Période analysée:</h6>
                    <p>Du {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}</p>
                    <p class="text-muted">
                        @php
                            $jours = \Carbon\Carbon::parse($dateDebut)->diffInDays(\Carbon\Carbon::parse($dateFin)) + 1;
                        @endphp
                        Soit {{ $jours }} jour{{ $jours > 1 ? 's' : '' }} d'activité
                    </p>
                </div>
                <div class="col-md-6">
                    <h6 class="font-weight-bold">Franchise:</h6>
                    <p>{{ $franchise->nom_entreprise }}</p>
                    <p class="text-muted">Rapport généré le {{ now()->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
@media print {
    .btn, .card-header, .border-bottom {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection