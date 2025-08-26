@extends('layouts.franchise')

@section('title', 'Rapports et Analyses')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Rapports et Analyses</h1>
    </div>

    <div class="row">
        <!-- Rapport des commandes -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-shopping-cart me-2"></i>Rapport des commandes
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Générez un rapport détaillé de vos commandes sur une période donnée.</p>
                    
                    <form action="{{ route('franchise.rapports.commandes') }}" method="POST" >
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" 
                                   value="{{ now()->startOfMonth()->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control" 
                                   value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <input type="hidden" name="format" value="pdf">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-download me-2"></i>Générer le rapport
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Rapport des ventes -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-chart-line me-2"></i>Rapport des ventes
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Analysez vos performances de vente et votre chiffre d'affaires.</p>
                    
                    <form action="{{ route('franchise.rapports.ventes') }}" method="POST" >
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" 
                                   value="{{ now()->startOfMonth()->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control" 
                                   value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <input type="hidden" name="format" value="pdf">
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-download me-2"></i>Générer le rapport
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Rapport du ratio 80/20 -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-percentage me-2"></i>Rapport du ratio 80/20
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Vérifiez le respect de la règle des 80% d'achat obligatoire chez DrivnCook.</p>
                    
                    <form action="{{ route('franchise.rapports.ratio') }}" method="POST" >
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" 
                                   value="{{ now()->startOfMonth()->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control" 
                                   value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <input type="hidden" name="format" value="pdf">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-download me-2"></i>Générer le rapport
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau de bord rapide -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aperçu rapide - Ce mois</h6>
                </div>
                <div class="card-body">
                    @php
                        $commandesMois = \App\Models\Commande::where('franchise_id', $franchise->id)
                            ->whereMonth('date_commande', now()->month)
                            ->whereYear('date_commande', now()->year)
                            ->get();
                        
                        $ventesMois = \App\Models\Vente::where('franchise_id', $franchise->id)
                            ->whereMonth('date_vente', now()->month)
                            ->whereYear('date_vente', now()->year)
                            ->get();
                        
                        $totalAchats = $commandesMois->sum('montant_total');
                        $achatsDrivnCook = $commandesMois->sum('montant_drivncook');
                        $ratioMois = $totalAchats > 0 ? ($achatsDrivnCook / $totalAchats) * 100 : 100;
                    @endphp
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">{{ $commandesMois->count() }}</h4>
                                <p class="text-muted mb-0">Commandes</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success">{{ $ventesMois->count() }}</h4>
                                <p class="text-muted mb-0">Ventes</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-info">{{ number_format($ventesMois->sum('montant_total'), 0) }}€</h4>
                                <p class="text-muted mb-0">Chiffre d'affaires</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="{{ $ratioMois >= 80 ? 'text-success' : 'text-danger' }}">{{ number_format($ratioMois, 1) }}%</h4>
                                <p class="text-muted mb-0">Ratio DrivnCook</p>
                                @if($ratioMois < 80)
                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-triangle"></i> Non conforme
                                    </small>
                                @else
                                    <small class="text-success">
                                        <i class="fas fa-check-circle"></i> Conforme
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations sur les rapports -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>À propos des rapports
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6 class="text-primary">Rapport des commandes</h6>
                            <ul class="small text-muted">
                                <li>Liste détaillée de toutes vos commandes</li>
                                <li>Analyse du respect du ratio 80/20</li>
                                <li>Répartition par statut et montants</li>
                                <li>Export CSV pour analyse externe</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-success">Rapport des ventes</h6>
                            <ul class="small text-muted">
                                <li>Historique complet de vos ventes</li>
                                <li>Analyse du chiffre d'affaires</li>
                                <li>Répartition par mode de paiement</li>
                                <li>Calcul du panier moyen</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-warning">Rapport du ratio 80/20</h6>
                            <ul class="small text-muted">
                                <li>Vérification de la conformité contractuelle</li>
                                <li>Analyse mois par mois</li>
                                <li>Identification des écarts</li>
                                <li>Recommandations d'amélioration</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection