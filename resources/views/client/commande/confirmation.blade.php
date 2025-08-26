@extends('layouts.app')

@section('title', __('commande.order_confirmed_title'))

@section('styles')
<style>
    .success-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 3rem 2rem;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .success-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 3s infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .success-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }
    
    .order-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .order-header {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(32, 201, 151, 0.1) 100%);
        border-bottom: 1px solid #e9ecef;
        padding: 1.5rem;
    }
    
    .order-number {
        font-size: 1.5rem;
        font-weight: bold;
        color: #28a745;
        display: flex;
        align-items: center;
        gap: 0.5rem;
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
    
    .status-confirmed {
        background: #d4edda;
        color: #155724;
    }
    
    .status-pending-payment {
        background: #fff3cd;
        color: #856404;
    }
    
    .order-timeline {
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
    }
    
    .timeline-icon.active {
        background: #28a745;
    }
    
    .order-details {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin: 1rem 0;
    }
    
    .item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .item-row:last-child {
        border-bottom: none;
    }
    
    .btn-action {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-success-custom {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    
    .btn-success-custom:hover {
        background: linear-gradient(135deg, #218838 0%, #1aa085 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .info-card {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border: 1px solid #667eea;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .contact-info {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        border-left: 4px solid #28a745;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <!-- Sélecteur de langue -->
    <div class="d-flex justify-content-end mb-3">
        @include('components.language-selector')
    </div>

    <!-- En-tête de succès -->
    <div class="success-header">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="display-4 fw-bold mb-2">Commande confirmée !</h1>
        <p class="lead mb-0">
            Votre commande #{{ $commandeClient->numero_commande }} a été enregistrée avec succès
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Détails de la commande -->
            <div class="order-card">
                <div class="order-header">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div class="mb-2">
                            <div class="order-number">
                                <i class="fas fa-receipt me-2"></i>
                                Commande #{{ $commandeClient->numero_commande }}
                            </div>
                            <small class="text-muted">
                                Passée le {{ $commandeClient->created_at->locale('fr')->translatedFormat('l j F Y à H:i') }}
                            </small>
                        </div>
                        <div>
                            @if($commandeClient->statut_paiement === 'paye')
                                <span class="status-badge status-confirmed">
                                    <i class="fas fa-check-circle"></i>
                                    Confirmée
                                </span>
                            @else
                                <span class="status-badge status-pending-payment">
                                    <i class="fas fa-clock"></i>
                                    En attente de paiement
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-4">
                    <!-- Informations de retrait -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="fas fa-truck me-2"></i>Informations du camion
                            </h6>
                            <div class="contact-info">
                                <div class="fw-bold">{{ $commandeClient->camion->franchise->nom_entreprise }}</div>
                                <small class="text-muted">{{ $commandeClient->lieu_retrait }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-success mb-3">
                                <i class="fas fa-calendar-check me-2"></i>Retrait prévu
                            </h6>
                            <div class="contact-info">
                                <div class="fw-bold">
                                    {{ \Carbon\Carbon::parse($commandeClient->date_retrait)->locale('fr')->translatedFormat('l j F Y') }}
                                </div>
                                <small class="text-muted">{{ $commandeClient->heure_retrait }} - {{ $commandeClient->type_retrait === 'retrait_camion' ? 'Retrait sur place' : 'Livraison' }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Articles commandés -->
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-shopping-bag me-2"></i>Vos articles
                    </h6>
                    <div class="order-details">
                        @foreach($commandeClient->items as $item)
                            <div class="item-row">
                                <div>
                                    <div class="fw-bold">{{ $item->plat->getNom() }}</div>
                                    <small class="text-muted">{{ number_format($item->prix_unitaire, 2) }}€ × {{ $item->quantite }}</small>
                                    @if($item->notes_speciales)
                                        <div class="small text-info mt-1">
                                            <i class="fas fa-sticky-note me-1"></i>{{ $item->notes_speciales }}
                                        </div>
                                    @endif
                                </div>
                                <div class="fw-bold text-primary">
                                    {{ number_format($item->prix_total, 2) }}€
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($commandeClient->notes_client)
                    <div class="mt-3">
                        <h6 class="fw-bold mb-2">
                            <i class="fas fa-comment me-2"></i>Notes spéciales
                        </h6>
                        <div class="alert alert-info">
                            {{ $commandeClient->notes_client }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Suivi de commande -->
            <div class="order-card">
                <div class="order-header">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-route me-2"></i>Suivi de votre commande
                    </h5>
                </div>
                <div class="p-4">
                    <div class="order-timeline">
                        <div class="timeline-item active">
                            <div class="timeline-icon active">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Commande confirmée</div>
                                <small class="text-muted">{{ $commandeClient->created_at->locale('fr')->translatedFormat('j F Y à H:i') }}</small>
                            </div>
                        </div>
                        
                        @if($commandeClient->statut_paiement === 'paye')
                        <div class="timeline-item active">
                            <div class="timeline-icon active">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Paiement confirmé</div>
                                <small class="text-muted">{{ $commandeClient->mode_paiement === 'carte' ? 'Carte bancaire' : ($commandeClient->mode_paiement === 'paypal' ? 'PayPal' : 'Espèces') }}</small>
                            </div>
                        </div>
                        @endif

                        <div class="timeline-item {{ $commandeClient->statut === 'en_preparation' ? 'active' : '' }}">
                            <div class="timeline-icon {{ $commandeClient->statut === 'en_preparation' ? 'active' : '' }}">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Préparation en cours</div>
                                <small class="text-muted">Votre commande est en cours de préparation</small>
                            </div>
                        </div>

                        <div class="timeline-item {{ $commandeClient->statut === 'prete' ? 'active' : '' }}">
                            <div class="timeline-icon {{ $commandeClient->statut === 'prete' ? 'active' : '' }}">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Prête pour le retrait</div>
                                <small class="text-muted">Vous serez notifié quand votre commande sera prête</small>
                            </div>
                        </div>

                        <div class="timeline-item {{ $commandeClient->statut === 'livree' ? 'active' : '' }}">
                            <div class="timeline-icon {{ $commandeClient->statut === 'livree' ? 'active' : '' }}">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Commande {{ $commandeClient->type_retrait === 'retrait_camion' ? 'récupérée' : 'livrée' }}</div>
                                <small class="text-muted">Merci pour votre confiance !</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="order-card">
                <div class="order-header">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-calculator me-2"></i>Résumé financier
                    </h5>
                </div>
                <div class="p-4">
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

                    <!-- Points de fidélité -->
                    @if($commandeClient->points_fidelite_gagnes > 0 || $commandeClient->points_fidelite_utilises > 0)
                    <div class="alert alert-success">
                        @if($commandeClient->points_fidelite_utilises > 0)
                        <div class="small mb-1">
                            <i class="fas fa-minus-circle me-1"></i>
                            {{ $commandeClient->points_fidelite_utilises }} points utilisés
                        </div>
                        @endif
                        @if($commandeClient->points_fidelite_gagnes > 0)
                        <div class="small">
                            <i class="fas fa-plus-circle me-1"></i>
                            {{ $commandeClient->points_fidelite_gagnes }} points gagnés
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="small text-muted mb-3">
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

            <!-- Actions -->
            <div class="order-card">
                <div class="p-4">
                    <h6 class="fw-bold mb-3">Actions</h6>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.dashboard') }}" class="btn btn-action btn-primary-custom">
                            <i class="fas fa-tachometer-alt me-2"></i>Mon espace client
                        </a>
                        
                        <a href="{{ route('client.commandes') }}" class="btn btn-action btn-success-custom">
                            <i class="fas fa-list me-2"></i>Mes commandes
                        </a>
                        
                        <a href="{{ route('client.home') }}" class="btn btn-action" style="background: #6c757d; color: white;">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>

            <!-- Informations importantes -->
            <div class="info-card">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-info-circle text-primary me-2"></i>Informations importantes
                </h6>
                
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2">
                        <i class="fas fa-clock text-warning me-2"></i>
                        Temps de préparation estimé: 15-25 minutes
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-mobile-alt text-info me-2"></i>
                        Vous recevrez un SMS quand votre commande sera prête
                    </li>
                    @if($commandeClient->statut_paiement === 'en_attente')
                    <li class="mb-2">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        Paiement en espèces à régler lors du retrait
                    </li>
                    @endif
                    <li class="mb-0">
                        <i class="fas fa-phone text-success me-2"></i>
                        Besoin d'aide ? Contactez-nous au 01 23 45 67 89
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation d'entrée
    const cards = document.querySelectorAll('.order-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });
});
</script>
@endsection