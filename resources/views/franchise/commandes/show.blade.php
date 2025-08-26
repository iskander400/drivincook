@extends('layouts.franchise')

@section('title', 'Commande ' . $commande->numero_commande)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Commande {{ $commande->numero_commande }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.commandes.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour aux commandes
            </a>
            @if($commande->statut === 'en_attente')
                <form action="{{ route('franchise.commandes.destroy', $commande) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" 
                            onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                        <i class="fas fa-times me-2"></i>Annuler la commande
                    </button>
                </form>
            @endif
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
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Type d'achat</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commande->details as $detail)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($detail->produit->image)
                                                    <img src="{{ asset('storage/' . $detail->produit->image) }}" 
                                                         alt="{{ $detail->produit->nom }}" 
                                                         class="rounded me-2" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <div class="font-weight-bold">{{ $detail->produit->nom }}</div>
                                                    <small class="text-muted">{{ $detail->produit->categorie }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($detail->type_achat === 'drivncook')
                                                <span class="badge bg-success">DrivnCook</span>
                                            @else
                                                <span class="badge bg-warning">Libre</span>
                                            @endif
                                        </td>
                                        <td>{{ $detail->quantite }} {{ $detail->produit->unite }}</td>
                                        <td>{{ number_format($detail->prix_unitaire, 2) }}€</td>
                                        <td class="font-weight-bold">{{ number_format($detail->prix_total, 2) }}€</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td colspan="4" class="text-right font-weight-bold">Achats DrivnCook:</td>
                                    <td class="font-weight-bold text-success">{{ number_format($commande->montant_drivncook, 2) }}€</td>
                                </tr>
                                <tr class="table-light">
                                    <td colspan="4" class="text-right font-weight-bold">Achats libres:</td>
                                    <td class="font-weight-bold text-warning">{{ number_format($commande->montant_libre, 2) }}€</td>
                                </tr>
                                <tr class="table-dark">
                                    <td colspan="4" class="text-right font-weight-bold">Total général:</td>
                                    <td class="font-weight-bold">{{ number_format($commande->montant_total, 2) }}€</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($commande->notes)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Notes</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $commande->notes }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Informations générales -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations générales</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <strong>Numéro:</strong>
                        </div>
                        <div class="col-sm-6">
                            {{ $commande->numero_commande }}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <strong>Statut:</strong>
                        </div>
                        <div class="col-sm-6">
                            @switch($commande->statut)
                                @case('en_attente')
                                    <span class="badge bg-warning">En attente</span>
                                    @break
                                @case('validee')
                                    <span class="badge bg-info">Validée</span>
                                    @break
                                @case('preparee')
                                    <span class="badge bg-primary">Préparée</span>
                                    @break
                                @case('en_preparation')
                                    <span class="badge bg-info">En préparation</span>
                                    @break
                                @case('prete')
                                    <span class="badge bg-primary">Prête</span>
                                    @break
                                @case('livree')
                                    <span class="badge bg-success">Livrée</span>
                                    @break
                                @case('annulee')
                                    <span class="badge bg-danger">Annulée</span>
                                    @break
                            @endswitch
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <strong>Date commande:</strong>
                        </div>
                        <div class="col-sm-6">
                            {{ $commande->date_commande->format('d/m/Y') }}
                        </div>
                    </div>
                    
                    @if($commande->date_livraison_prevue)
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <strong>Livraison prévue:</strong>
                            </div>
                            <div class="col-sm-6">
                                {{ $commande->date_livraison_prevue->format('d/m/Y') }}
                            </div>
                        </div>
                    @endif
                    
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <strong>Entrepôt:</strong>
                        </div>
                        <div class="col-sm-6">
                            {{ $commande->entrepot->nom ?? 'Non défini' }}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <strong>Mode livraison:</strong>
                        </div>
                        <div class="col-sm-6">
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
                    </div>
                    
                    @if($commande->mode_livraison === 'livraison_camion' && $commande->adresse_livraison)
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <strong>Adresse livraison:</strong>
                            </div>
                            <div class="col-sm-6">
                                <small>{{ $commande->adresse_livraison }}</small>
                            </div>
                        </div>
                    @endif
                    
                    @if($commande->mode_livraison === 'retrait_entrepot' && $commande->entrepotRetrait)
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <strong>Entrepôt de retrait:</strong>
                            </div>
                            <div class="col-sm-6">
                                <strong>{{ $commande->entrepotRetrait->nom }}</strong><br>
                                <small class="text-muted">{{ $commande->entrepotRetrait->ville }}</small>
                                @if($commande->entrepotRetrait->adresse)
                                    <br><small class="text-muted">{{ $commande->entrepotRetrait->adresse }}</small>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Analyse du ratio -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Analyse du ratio d'achat</h6>
                </div>
                <div class="card-body">
                    @php
                        $ratio = $commande->montant_total > 0 ? ($commande->montant_drivncook / $commande->montant_total) * 100 : 0;
                    @endphp
                    
                    <div class="text-center mb-3">
                        <h4 class="mb-0 {{ $ratio >= 80 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($ratio, 1) }}%
                        </h4>
                        <small class="text-muted">Ratio DrivnCook</small>
                    </div>
                    
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar {{ $ratio >= 80 ? 'bg-success' : 'bg-danger' }}" 
                             role="progressbar" 
                             style="width: {{ $ratio }}%">
                        </div>
                    </div>
                    
                    @if($ratio >= 80)
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Conforme !</strong><br>
                            Votre commande respecte la règle des 80% d'achat obligatoire chez DrivnCook.
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Non conforme !</strong><br>
                            Votre commande ne respecte pas la règle des 80% d'achat obligatoire chez DrivnCook.
                            <br><small>Il vous manque {{ number_format(80 - $ratio, 1) }} points de pourcentage.</small>
                        </div>
                    @endif

                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Achats DrivnCook:</span>
                            <span class="text-success font-weight-bold">{{ number_format($commande->montant_drivncook, 2) }}€</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Achats libres:</span>
                            <span class="text-warning font-weight-bold">{{ number_format($commande->montant_libre, 2) }}€</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong>{{ number_format($commande->montant_total, 2) }}€</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historique des statuts -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Suivi de la commande</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $commande->statut === 'en_attente' ? 'active' : 'completed' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Commande créée</h6>
                                <p class="timeline-text">{{ $commande->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        </div>
                        
                        @if(in_array($commande->statut, ['en_preparation', 'prete', 'livree']))
                            <div class="timeline-item {{ $commande->statut === 'en_preparation' ? 'active' : 'completed' }}">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">En préparation</h6>
                                    <p class="timeline-text">Commande prise en charge</p>
                                </div>
                            </div>
                        @endif
                        
                        @if(in_array($commande->statut, ['prete', 'livree']))
                            <div class="timeline-item {{ $commande->statut === 'prete' ? 'active' : 'completed' }}">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Prête</h6>
                                    <p class="timeline-text">Commande prête pour livraison</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($commande->statut === 'livree')
                            <div class="timeline-item completed">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Livrée</h6>
                                    <p class="timeline-text">Commande livrée avec succès</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($commande->statut === 'annulee')
                            <div class="timeline-item cancelled">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Annulée</h6>
                                    <p class="timeline-text">Commande annulée</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background-color: #e9ecef;
    border: 2px solid #fff;
}

.timeline-item.completed .timeline-marker {
    background-color: #28a745;
}

.timeline-item.active .timeline-marker {
    background-color: #007bff;
}

.timeline-item.cancelled .timeline-marker {
    background-color: #dc3545;
}

.timeline-title {
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 600;
}

.timeline-text {
    margin-bottom: 0;
    font-size: 12px;
    color: #6c757d;
}
</style>
@endsection