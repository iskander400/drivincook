@extends('layouts.app')

@section('title', 'Détails de la commande #' . $commandeClient->numero_commande)

@section('styles')
<style>
    .commande-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .status-en_attente {
        background: #fff3cd;
        color: #856404;
    }
    
    .status-confirmee {
        background: #cce7ff;
        color: #0c5460;
    }
    
    .status-en_preparation {
        background: #d4edda;
        color: #155724;
    }
    
    .status-prete {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .status-recuperee {
        background: #d4edda;
        color: #155724;
    }
    
    .status-annulee {
        background: #f8d7da;
        color: #721c24;
    }
    
    .info-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    
    .info-header {
        background: #f8f9fa;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .timeline-item {
        position: relative;
        padding: 1rem 0;
        border-left: 3px solid #e9ecef;
        padding-left: 2rem;
    }
    
    .timeline-item.active {
        border-left-color: #28a745;
    }
    
    .timeline-item.completed {
        border-left-color: #28a745;
    }
    
    .timeline-icon {
        position: absolute;
        left: -1rem;
        top: 1rem;
        width: 2rem;
        height: 2rem;
        background: #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }
    
    .timeline-icon.active {
        background: #28a745;
    }
    
    .timeline-icon.completed {
        background: #28a745;
    }
    
    .item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .item-row:last-child {
        border-bottom: none;
    }
    
    .contact-info {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border: 1px solid #667eea;
        border-radius: 10px;
        padding: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <!-- En-tête de commande -->
    <div class="commande-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-2">
                    <i class="fas fa-receipt me-2"></i>
                    Commande #{{ $commandeClient->numero_commande }}
                </h2>
                <p class="mb-0 opacity-90">
                    Passée le {{ $commandeClient->created_at->locale('fr')->translatedFormat('l j F Y à H:i') }}
                </p>
            </div>
            <div class="col-md-4 text-end">
                @php
                    $statusConfig = [
                        'en_attente' => ['class' => 'status-en_attente', 'icon' => 'fas fa-clock', 'text' => 'En attente'],
                        'confirmee' => ['class' => 'status-confirmee', 'icon' => 'fas fa-check-circle', 'text' => 'Confirmée'],
                        'en_preparation' => ['class' => 'status-en_preparation', 'icon' => 'fas fa-utensils', 'text' => 'En préparation'],
                        'prete' => ['class' => 'status-prete', 'icon' => 'fas fa-bell', 'text' => 'Prête'],
                        'recuperee' => ['class' => 'status-recuperee', 'icon' => 'fas fa-check-double', 'text' => 'Récupérée'],
                        'annulee' => ['class' => 'status-annulee', 'icon' => 'fas fa-times-circle', 'text' => 'Annulée']
                    ];
                    $status = $statusConfig[$commandeClient->statut] ?? $statusConfig['en_attente'];
                @endphp
                <span class="status-badge {{ $status['class'] }}">
                    <i class="{{ $status['icon'] }}"></i>
                    {{ $status['text'] }}
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informations générales -->
            <div class="info-card">
                <div class="info-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informations générales
                    </h5>
                </div>
                <div class="p-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="contact-info mb-3">
                                <h6 class="fw-bold text-primary mb-2">
                                    <i class="fas fa-truck me-2"></i>Food Truck
                                </h6>
                                <p class="mb-1 fw-bold">{{ $commandeClient->camion->franchise->nom_entreprise }}</p>
                                <p class="mb-0 small text-muted">{{ $commandeClient->lieu_retrait }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="contact-info mb-3">
                                <h6 class="fw-bold text-success mb-2">
                                    <i class="fas fa-calendar-check me-2"></i>Retrait prévu
                                </h6>
                                <p class="mb-1 fw-bold">
                                    {{ \Carbon\Carbon::parse($commandeClient->date_retrait)->locale('fr')->translatedFormat('l j F Y') }}
                                </p>
                                <p class="mb-0 small text-muted">
                                    {{ $commandeClient->heure_retrait }} - 
                                    {{ $commandeClient->type_retrait === 'retrait_camion' ? 'Retrait sur place' : 'Livraison' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($commandeClient->notes_client)
                    <div class="contact-info">
                        <h6 class="fw-bold text-warning mb-2">
                            <i class="fas fa-sticky-note me-2"></i>Notes spéciales
                        </h6>
                        <p class="mb-0">{{ $commandeClient->notes_client }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Articles commandés -->
            <div class="info-card">
                <div class="info-header">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Articles commandés ({{ $commandeClient->items->count() }})
                    </h5>
                </div>
                <div class="p-3">
                    @foreach($commandeClient->items as $item)
                        <div class="item-row">
                            <div>
                                <div class="fw-bold">{{ $item->plat->getNom() }}</div>
                                <small class="text-muted">
                                    {{ number_format($item->prix_unitaire, 2) }}€ × {{ $item->quantite }}
                                </small>
                                @if($item->notes_speciales)
                                    <div class="small text-info mt-1">
                                        <i class="fas fa-info-circle me-1"></i>{{ $item->notes_speciales }}
                                    </div>
                                @endif
                            </div>
                            <div class="fw-bold text-primary">
                                {{ number_format($item->prix_total, 2) }}€
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Suivi de commande -->
            <div class="info-card">
                <div class="info-header">
                    <h5 class="mb-0">
                        <i class="fas fa-route me-2"></i>
                        Suivi de votre commande
                    </h5>
                </div>
                <div class="p-3">
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-icon completed">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Commande confirmée</div>
                                <small class="text-muted">
                                    {{ $commandeClient->created_at->locale('fr')->translatedFormat('j F Y à H:i') }}
                                </small>
                            </div>
                        </div>

                        @if($commandeClient->statut_paiement === 'paye')
                        <div class="timeline-item completed">
                            <div class="timeline-icon completed">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Paiement confirmé</div>
                                <small class="text-muted">
                                    {{ $commandeClient->mode_paiement === 'carte' ? 'Carte bancaire' : 
                                       ($commandeClient->mode_paiement === 'paypal' ? 'PayPal' : 'Espèces') }}
                                </small>
                            </div>
                        </div>
                        @endif

                        <div class="timeline-item {{ in_array($commandeClient->statut, ['en_preparation', 'prete', 'recuperee']) ? 'completed' : '' }}">
                            <div class="timeline-icon {{ in_array($commandeClient->statut, ['en_preparation', 'prete', 'recuperee']) ? 'completed' : '' }}">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Préparation en cours</div>
                                <small class="text-muted">
                                    @if($commandeClient->date_preparation)
                                        {{ $commandeClient->date_preparation->locale('fr')->translatedFormat('j F Y à H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </small>
                            </div>
                        </div>

                        <div class="timeline-item {{ in_array($commandeClient->statut, ['prete', 'recuperee']) ? 'completed' : '' }}">
                            <div class="timeline-icon {{ in_array($commandeClient->statut, ['prete', 'recuperee']) ? 'completed' : '' }}">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Prête pour le retrait</div>
                                <small class="text-muted">
                                    @if($commandeClient->date_pret)
                                        {{ $commandeClient->date_pret->locale('fr')->translatedFormat('j F Y à H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </small>
                            </div>
                        </div>

                        <div class="timeline-item {{ $commandeClient->statut === 'recuperee' ? 'completed' : '' }}">
                            <div class="timeline-icon {{ $commandeClient->statut === 'recuperee' ? 'completed' : '' }}">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <div>
                                <div class="fw-bold">
                                    Commande {{ $commandeClient->type_retrait === 'retrait_camion' ? 'récupérée' : 'livrée' }}
                                </div>
                                <small class="text-muted">
                                    @if($commandeClient->date_recuperation)
                                        {{ $commandeClient->date_recuperation->locale('fr')->translatedFormat('j F Y à H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="info-card">
                <div class="info-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>
                        Résumé financier
                    </h5>
                </div>
                <div class="p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total:</span>
                        <span>{{ number_format($commandeClient->montant_total, 2) }}€</span>
                    </div>

                    @if($commandeClient->montant_reduction > 0)
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Réduction fidélité:</span>
                        <span>-{{ number_format($commandeClient->montant_reduction, 2) }}€</span>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de livraison:</span>
                        <span class="text-success">Gratuit</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total payé:</strong>
                        <strong class="text-success fs-5">{{ number_format($commandeClient->montant_final, 2) }}€</strong>
                    </div>

                    <div class="small text-muted">
                        Mode de paiement: 
                        @if($commandeClient->mode_paiement === 'carte')
                            <i class="fas fa-credit-card me-1"></i>Carte bancaire
                        @elseif($commandeClient->mode_paiement === 'paypal')
                            <i class="fab fa-paypal me-1"></i>PayPal
                        @else
                            <i class="fas fa-money-bills me-1"></i>Espèces
                        @endif
                    </div>
                </div>
            </div>

            <!-- Points de fidélité -->
            @if($commandeClient->points_fidelite_gagnes > 0 || $commandeClient->points_fidelite_utilises > 0)
            <div class="info-card">
                <div class="info-header">
                    <h5 class="mb-0">
                        <i class="fas fa-gift me-2"></i>
                        Points de fidélité
                    </h5>
                </div>
                <div class="p-3">
                    @if($commandeClient->points_fidelite_utilises > 0)
                    <div class="d-flex justify-content-between mb-2 text-warning">
                        <span><i class="fas fa-minus-circle me-1"></i>Points utilisés:</span>
                        <span>{{ $commandeClient->points_fidelite_utilises }}</span>
                    </div>
                    @endif
                    @if($commandeClient->points_fidelite_gagnes > 0)
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span><i class="fas fa-plus-circle me-1"></i>Points gagnés:</span>
                        <span>{{ $commandeClient->points_fidelite_gagnes }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="info-card">
                <div class="p-3">
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.commandes') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Retour aux commandes
                        </a>
                        
                        @if($commandeClient->peutEtreSupprimee())
                        <form method="POST" action="{{ route('client.commandes.supprimer', $commandeClient) }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette commande ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Supprimer la commande
                            </button>
                        </form>
                        @elseif($commandeClient->peutEtreAnnulee())
                        <form method="POST" action="{{ route('client.commandes.annuler', $commandeClient) }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-times me-2"></i>Annuler la commande
                            </button>
                        </form>
                        @endif
                        
                        <a href="{{ route('client.home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Accueil
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="info-card">
                <div class="info-header">
                    <h6 class="mb-0">
                        <i class="fas fa-phone me-2"></i>
                        Besoin d'aide ?
                    </h6>
                </div>
                <div class="p-3">
                    <p class="small mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        support@drivncook.com
                    </p>
                    <p class="small mb-0">
                        <i class="fas fa-phone me-2"></i>
                        01 23 45 67 89
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

