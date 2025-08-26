@extends('layouts.admin')

@section('title', 'Commande ' . $commande->numero_commande)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Commande {{ $commande->numero_commande }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.commandes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux commandes
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Détails de la commande -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Détails de la commande</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Numéro:</strong> {{ $commande->numero_commande }}
                        </div>
                        <div class="col-md-6">
                            <strong>Date:</strong> {{ $commande->date_commande->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Franchise:</strong> {{ $commande->franchise->nom_entreprise ?? 'Non définie' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Statut:</strong> 
                            <span class="badge bg-info">{{ ucfirst($commande->statut) }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Montant total:</strong> {{ number_format($commande->montant_total, 2) }}€
                        </div>
                        <div class="col-md-6">
                            <strong>Livraison prévue:</strong> 
                            {{ $commande->date_livraison_prevue ? $commande->date_livraison_prevue->format('d/m/Y') : 'Non définie' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Mode de livraison:</strong>
                            @if($commande->mode_livraison === 'livraison_camion')
                                <span class="badge bg-primary">
                                    <i class="fas fa-truck me-1"></i>Livraison camion
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="fas fa-warehouse me-1"></i>Retrait entrepôt
                                </span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if($commande->mode_livraison === 'livraison_camion' && $commande->adresse_livraison)
                                <strong>Adresse de livraison:</strong>
                                <br><small class="text-muted">{{ $commande->adresse_livraison }}</small>
                            @elseif($commande->mode_livraison === 'retrait_entrepot' && $commande->entrepotRetrait)
                                <strong>Entrepôt de retrait:</strong>
                                <br><strong>{{ $commande->entrepotRetrait->nom }}</strong>
                                <br><small class="text-muted">{{ $commande->entrepotRetrait->ville }}</small>
                                @if($commande->entrepotRetrait->adresse)
                                    <br><small class="text-muted">{{ $commande->entrepotRetrait->adresse }}</small>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produits commandés -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Produits commandés</h6>
                </div>
                <div class="card-body">
                    @if($commande->details && $commande->details->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Prix unitaire</th>
                                        <th>Type</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($commande->details as $detail)
                                        <tr>
                                            <td>{{ $detail->produit->nom ?? 'Produit supprimé' }}</td>
                                            <td>{{ $detail->quantite }}</td>
                                            <td>{{ number_format($detail->prix_unitaire, 2) }}€</td>
                                            <td>
                                                <span class="badge {{ $detail->type_achat === 'drivncook' ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $detail->type_achat === 'drivncook' ? 'DrivnCook' : 'Libre' }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($detail->prix_total, 2) }}€</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Aucun détail de produit disponible.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Résumé financier</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Achats DrivnCook:</span>
                        <span class="text-success">{{ number_format($commande->montant_drivncook, 2) }}€</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Achats libres:</span>
                        <span class="text-warning">{{ number_format($commande->montant_libre, 2) }}€</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong>{{ number_format($commande->montant_total, 2) }}€</strong>
                    </div>
                </div>
            </div>

            <!-- Contrôle ratio 80/20 -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Ratio 80/20</h6>
                </div>
                <div class="card-body">
                    @php
                        $ratio = $commande->montant_total > 0 ? ($commande->montant_drivncook / $commande->montant_total) * 100 : 0;
                    @endphp
                    
                    <div class="text-center mb-3">
                        <h4 class="{{ $ratio >= 80 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($ratio, 1) }}%
                        </h4>
                        <small class="text-muted">DrivnCook</small>
                    </div>
                    
                    <div class="progress mb-3">
                        <div class="progress-bar {{ $ratio >= 80 ? 'bg-success' : 'bg-danger' }}" 
                             style="width: {{ $ratio }}%"></div>
                    </div>
                    
                    @if($ratio >= 80)
                        <div class="alert alert-success">
                            <small><i class="fas fa-check-circle"></i> Conforme à la règle des 80%</small>
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <small><i class="fas fa-exclamation-triangle"></i> Non conforme ({{ number_format(80 - $ratio, 1) }}% manquant)</small>
                        </div>
                    @endif
                </div>
            </div>

            @if($commande->notes)
                <!-- Notes -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">Notes</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $commande->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection