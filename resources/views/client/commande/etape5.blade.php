@extends('layouts.app')

@section('title', __('commande.step5_title'))

@section('styles')
<style>
    .step-indicator {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 2rem;
    }
    
    .step {
        display: flex;
        align-items: center;
        position: relative;
    }
    
    .step-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin: 0 10px;
        border: 2px solid #e0e0e0;
        background: #f8f9fa;
        color: #6c757d;
    }
    
    .step-circle.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
    }
    
    .step-circle.completed {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .step-line {
        width: 80px;
        height: 2px;
        background: #e0e0e0;
        position: relative;
    }
    
    .step-line.completed {
        background: #28a745;
    }
    
    .step-text {
        position: absolute;
        top: 60px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.8rem;
        white-space: nowrap;
        color: #6c757d;
    }
    
    .step-text.active {
        color: #667eea;
        font-weight: bold;
    }
    
    .step-text.completed {
        color: #28a745;
    }
    
    .main-content {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .content-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 2rem;
        text-align: center;
    }
    
    .recap-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .payment-method {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .payment-method:hover {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.05);
    }
    
    .payment-method.selected {
        border-color: #28a745;
        background: rgba(40, 167, 69, 0.1);
    }
    
    .payment-method input[type="radio"] {
        transform: scale(1.5);
        margin-right: 1rem;
    }
    
    .loyalty-section {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(32, 201, 151, 0.1) 100%);
        border: 1px solid #28a745;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .btn-confirm {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        padding: 15px 30px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-confirm:hover {
        background: linear-gradient(135deg, #218838 0%, #1aa085 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-confirm:disabled {
        background: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .btn-back {
        background: #6c757d;
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-back:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-2px);
    }
    
    .order-item {
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 0;
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .total-amount {
        font-size: 1.5rem;
        font-weight: bold;
        color: #28a745;
    }
    
    .loyalty-input {
        max-width: 120px;
        text-align: center;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <!-- Sélecteur de langue -->
    <div class="d-flex justify-content-end mb-3">
        @include('components.language-selector')
    </div>

    <!-- Indicateur d'étapes -->
    <div class="step-indicator">
        <div class="step">
            <div class="step-circle completed">
                <i class="fas fa-check"></i>
            </div>
            <div class="step-text completed">Camion</div>
        </div>
        <div class="step-line completed"></div>
        
        <div class="step">
            <div class="step-circle completed">
                <i class="fas fa-check"></i>
            </div>
            <div class="step-text completed">Plats</div>
        </div>
        <div class="step-line completed"></div>
        
        <div class="step">
            <div class="step-circle completed">
                <i class="fas fa-check"></i>
            </div>
            <div class="step-text completed">Panier</div>
        </div>
        <div class="step-line completed"></div>
        
        <div class="step">
            <div class="step-circle completed">
                <i class="fas fa-check"></i>
            </div>
            <div class="step-text completed">Créneau</div>
        </div>
        <div class="step-line completed"></div>
        
        <div class="step">
            <div class="step-circle active">5</div>
            <div class="step-text active">Paiement</div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Contenu principal -->
            <div class="main-content">
                <div class="content-header">
                    <h2 class="mb-2">
                        <i class="fas fa-credit-card me-2"></i>
                        Paiement et confirmation
                    </h2>
                    <p class="mb-0 opacity-90">
                        Finalisez votre commande et procédez au paiement
                    </p>
                </div>
                
                <div class="p-4">
                    <!-- Récapitulatif de la commande -->
                    <div class="recap-section">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-list-check me-2"></i>Récapitulatif de votre commande
                        </h5>
                        
                        <!-- Informations du camion -->
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-truck text-primary me-3 fa-lg"></i>
                            <div>
                                <div class="fw-bold">{{ $recapitulatif['camion']->franchise->nom_entreprise }}</div>
                                <small class="text-muted">{{ $recapitulatif['lieu_retrait'] }}</small>
                            </div>
                        </div>
                        
                        <!-- Date et heure de retrait -->
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-calendar-alt text-success me-3 fa-lg"></i>
                            <div>
                                <div class="fw-bold">
                                    {{ \Carbon\Carbon::parse($recapitulatif['date_retrait'])->locale('fr')->translatedFormat('l j F Y') }}
                                </div>
                                <small class="text-muted">{{ $recapitulatif['heure_retrait'] }} - {{ $recapitulatif['type_retrait'] === 'retrait_camion' ? 'Retrait sur place' : 'Livraison' }}</small>
                            </div>
                        </div>

                        @if($recapitulatif['notes_client'])
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-sticky-note text-warning me-3 fa-lg mt-1"></i>
                            <div>
                                <div class="fw-bold">Notes spéciales</div>
                                <small class="text-muted">{{ $recapitulatif['notes_client'] }}</small>
                            </div>
                        </div>
                        @endif

                        <!-- Articles commandés -->
                        <div class="mt-4">
                            <h6 class="fw-bold mb-3">Articles commandés</h6>
                            @foreach($recapitulatif['panier'] as $item)
                                <div class="order-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <div class="fw-bold">{{ $item['nom'] }}</div>
                                            <small class="text-muted">{{ number_format($item['prix'], 2) }}€ × {{ $item['quantite'] }}</small>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <span class="fw-bold text-primary">
                                                {{ number_format($item['prix'] * $item['quantite'], 2) }}€
                                            </span>
                                        </div>
                                    </div>
                                    @if(!empty($item['notes']) || !empty($item['notes_speciales']))
                                        <small class="text-info">
                                            <i class="fas fa-info-circle me-1"></i>{{ $item['notes'] ?? $item['notes_speciales'] ?? '' }}
                                        </small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Points de fidélité -->
                    @if($recapitulatif['points_disponibles'] > 0)
                    <div class="loyalty-section">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-gift text-success me-2"></i>Points de fidélité
                        </h6>
                        <p class="mb-3">
                            Vous avez <strong>{{ $recapitulatif['points_disponibles'] }}</strong> points disponibles.
                            Vous pouvez en utiliser jusqu'à <strong>{{ floor($recapitulatif['reduction_max_possible']) * 10 }}</strong> points pour une réduction maximale de <strong>{{ number_format($recapitulatif['reduction_max_possible'], 2) }}€</strong>.
                        </p>
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <label for="points_utilises" class="form-label">Points à utiliser (10 points = 1€)</label>
                                <input type="number" class="form-control loyalty-input" id="points_utilises" 
                                       min="0" max="{{ min($recapitulatif['points_disponibles'], floor($recapitulatif['reduction_max_possible']) * 10) }}" 
                                       step="10" value="0" onchange="updateLoyaltyReduction()">
                            </div>
                            <div class="col-md-6">
                                <div class="text-success fw-bold">
                                    Réduction: -<span id="loyalty_reduction">0.00</span>€
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Méthodes de paiement -->
                    <form method="POST" action="{{ route('client.commande.confirmer') }}" id="paymentForm">
                        @csrf
                        
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-credit-card me-2"></i>Mode de paiement
                        </h5>
                        
                        <!-- Carte bancaire -->
                        <div class="payment-method" data-method="carte">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="mode_paiement" value="carte" id="carte" required>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-credit-card text-primary me-3 fa-2x"></i>
                                        <div>
                                            <div class="fw-bold">Carte bancaire</div>
                                            <small class="text-muted">Paiement sécurisé par carte</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-shield-alt text-success"></i>
                                </div>
                            </div>
                        </div>

                        <!-- PayPal -->
                        <div class="payment-method" data-method="paypal">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="mode_paiement" value="paypal" id="paypal">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center">
                                        <i class="fab fa-paypal text-primary me-3 fa-2x"></i>
                                        <div>
                                            <div class="fw-bold">PayPal</div>
                                            <small class="text-muted">Payez avec votre compte PayPal</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Espèces -->
                        <div class="payment-method" data-method="especes">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="mode_paiement" value="especes" id="especes">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-money-bills text-success me-3 fa-2x"></i>
                                        <div>
                                            <div class="fw-bold">Espèces</div>
                                            <small class="text-muted">Paiement à la livraison/retrait</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <span class="badge bg-warning">À la réception</span>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="points_utilises" id="hidden_points_utilises" value="0">
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Total et confirmation -->
            <div class="recap-section">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-calculator me-2"></i>Total de la commande
                </h5>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Sous-total:</span>
                    <span>{{ number_format($recapitulatif['total'], 2) }}€</span>
                </div>
                
                <div class="d-flex justify-content-between mb-2" id="loyalty_reduction_line" style="display: none;">
                    <span class="text-success">Réduction fidélité:</span>
                    <span class="text-success">-<span id="final_loyalty_reduction">0.00</span>€</span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Frais de livraison:</span>
                    <span class="text-success">Gratuit</span>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between mb-3">
                    <strong>Total à payer:</strong>
                    <span class="total-amount" id="final_total">{{ number_format($recapitulatif['total'], 2) }}€</span>
                </div>

                @if($recapitulatif['points_disponibles'] > 0)
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-gift me-1"></i>
                        Vous gagnerez {{ floor($recapitulatif['total']) }} nouveaux points avec cette commande !
                    </small>
                </div>
                @endif

                <!-- Conditions -->
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="accept_conditions" required>
                        <label class="form-check-label small" for="accept_conditions">
                            J'accepte les <a href="#" class="text-decoration-none">conditions générales de vente</a>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-grid gap-2">
                    <button type="submit" form="paymentForm" class="btn btn-confirm" id="confirmBtn" disabled>
                        <i class="fas fa-check-circle me-2"></i>Confirmer ma commande
                    </button>
                    <a href="{{ route('client.commande.etape4') }}" class="btn btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const acceptConditions = document.getElementById('accept_conditions');
    const confirmBtn = document.getElementById('confirmBtn');
    const pointsInput = document.getElementById('points_utilises');
    
    // Gestion de la sélection des méthodes de paiement
    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            paymentMethods.forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            updateConfirmButton();
        });
    });
    
    // Activation du bouton de confirmation
    function updateConfirmButton() {
        const paymentSelected = document.querySelector('input[name="mode_paiement"]:checked');
        const conditionsAccepted = acceptConditions.checked;
        confirmBtn.disabled = !(paymentSelected && conditionsAccepted);
    }
    
    acceptConditions.addEventListener('change', updateConfirmButton);
    
    // Gestion des points de fidélité
    if (pointsInput) {
        pointsInput.addEventListener('input', updateLoyaltyReduction);
    }
    
    // Validation du formulaire
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const paymentSelected = document.querySelector('input[name="mode_paiement"]:checked');
        const conditionsAccepted = acceptConditions.checked;
        
        if (!paymentSelected) {
            e.preventDefault();
            alert('Veuillez sélectionner un mode de paiement.');
            return false;
        }
        
        if (!conditionsAccepted) {
            e.preventDefault();
            alert('Veuillez accepter les conditions générales de vente.');
            return false;
        }
        
        // Mettre à jour les points utilisés
        if (pointsInput) {
            document.getElementById('hidden_points_utilises').value = pointsInput.value;
        }
        
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement en cours...';
        confirmBtn.disabled = true;
    });
});

function updateLoyaltyReduction() {
    const pointsInput = document.getElementById('points_utilises');
    const loyaltyReduction = document.getElementById('loyalty_reduction');
    const finalLoyaltyReduction = document.getElementById('final_loyalty_reduction');
    const loyaltyReductionLine = document.getElementById('loyalty_reduction_line');
    const finalTotal = document.getElementById('final_total');
    
    if (!pointsInput) return;
    
    const pointsUsed = parseInt(pointsInput.value) || 0;
    const reduction = pointsUsed / 10; // 10 points = 1€
    const originalTotal = {{ $recapitulatif['total'] }};
    const newTotal = Math.max(0, originalTotal - reduction);
    
    loyaltyReduction.textContent = reduction.toFixed(2);
    finalLoyaltyReduction.textContent = reduction.toFixed(2);
    finalTotal.textContent = newTotal.toFixed(2) + '€';
    
    if (reduction > 0) {
        loyaltyReductionLine.style.display = 'flex';
    } else {
        loyaltyReductionLine.style.display = 'none';
    }
}
</script>
@endsection