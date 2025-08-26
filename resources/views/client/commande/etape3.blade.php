@extends('layouts.app')

@section('title', __('commande.step3_title'))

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
    
    .step-line.active {
        background: #667eea;
    }
    
    .step-line.completed {
        background: #28a745;
    }
    
    .panier-item {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 2px solid #f1f3f4;
        transition: all 0.3s ease;
    }
    
    .panier-item:hover {
        border-color: #667eea;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
    }
    
    .item-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
    }
    
    .item-placeholder {
        width: 80px;
        height: 80px;
        background: #f8f9fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .quantity-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: 2px solid #667eea;
        background: white;
        color: #667eea;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .quantity-btn:hover {
        background: #667eea;
        color: white;
    }
    
    .quantity-input {
        width: 60px;
        text-align: center;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 8px;
    }
    
    .total-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .btn-continue {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        padding: 15px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-continue:hover {
        background: linear-gradient(135deg, #218838 0%, #1aa085 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-back {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        color: white;
        padding: 15px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-back:hover {
        background: linear-gradient(135deg, #5a6268 0%, #3d4246 100%);
        color: white;
        transform: translateY(-2px);
    }
    
    .notes-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-top: 1rem;
    }
    
    .empty-cart {
        text-align: center;
        padding: 3rem;
        color: #6c757d;
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 120px;">
    <!-- Sélecteur de langue -->
    <div class="d-flex justify-content-end mb-3">
        @include('components.language-selector')
    </div>

    <!-- Indicateur d'étapes -->
    <div class="step-indicator mb-5">
        <div class="step">
            <div class="step-circle completed">
                <i class="fas fa-check"></i>
            </div>
            <span class="ms-2 text-success fw-bold">{{ __('commande.truck_chosen') }}</span>
        </div>
        <div class="step-line completed"></div>
        <div class="step">
            <div class="step-circle completed">
                <i class="fas fa-check"></i>
            </div>
            <span class="ms-2 text-success fw-bold">{{ __('commande.menu_selected') }}</span>
        </div>
        <div class="step-line completed"></div>
        <div class="step">
            <div class="step-circle active">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <span class="ms-2 fw-bold text-primary">{{ __('commande.basket') }}</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-circle">
                <i class="fas fa-clock"></i>
            </div>
            <span class="ms-2 text-muted">{{ __('commande.time_slot') }}</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-circle">
                <i class="fas fa-credit-card"></i>
            </div>
            <span class="ms-2 text-muted">{{ __('commande.payment') }}</span>
        </div>
    </div>

    <!-- En-tête avec informations du camion -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card" style="border: none; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-1">
                                <i class="fas fa-truck me-2 text-primary"></i>
                                {{ $camion->franchise->nom_entreprise ?? 'Food Truck' }}
                            </h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $camion->adresse_actuelle ?: $camion->ville_actuelle }}
                            </p>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-outline-secondary btn-sm" onclick="retourAuMenu()">
                                <i class="fas fa-arrow-left me-1"></i>Modifier ma sélection
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Titre principal -->
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold mb-3">
                <i class="fas fa-shopping-cart me-3 text-primary"></i>Votre panier
            </h1>
            <p class="lead text-muted">Vérifiez et modifiez votre commande avant de continuer</p>
        </div>
    </div>

    @if(!empty($panier) && count($panier) > 0)
        <div class="row">
            <!-- Liste des articles -->
            <div class="col-lg-8">
                <div class="card" style="border: none; border-radius: 15px;">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-list me-2"></i>Articles dans votre panier ({{ count($panier) }})
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($panier as $index => $item)
                            <div class="panier-item" data-index="{{ $index }}">
                                <div class="row align-items-center">
                                    <!-- Image du plat -->
                                    <div class="col-md-2">
                                        @if(isset($item['image_url']) && $item['image_url'])
                                            <img src="{{ $item['image_url'] }}" alt="{{ $item['nom'] }}" class="item-image">
                                        @else
                                            <div class="item-placeholder">
                                                <i class="fas fa-utensils fa-2x"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Informations du plat -->
                                    <div class="col-md-5">
                                        <h6 class="fw-bold mb-1">{{ $item['nom'] }}</h6>
                                        <p class="text-muted mb-1 small">Prix unitaire: {{ number_format($item['prix'], 2) }} €</p>
                                        @if(!empty($item['notes']))
                                            <div class="notes-section">
                                                <small class="text-info">
                                                    <i class="fas fa-sticky-note me-1"></i>{{ $item['notes'] }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Contrôles de quantité -->
                                    <div class="col-md-3">
                                        <div class="quantity-controls">
                                            <button class="quantity-btn" onclick="modifierQuantite({{ $index }}, -1)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="quantity-input" value="{{ $item['quantite'] }}" 
                                                   min="1" max="10" id="qty_{{ $index }}"
                                                   onchange="updateQuantite({{ $index }}, this.value)">
                                            <button class="quantity-btn" onclick="modifierQuantite({{ $index }}, 1)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Prix total et actions -->
                                    <div class="col-md-2 text-end">
                                        <div class="fw-bold text-primary mb-2" id="total_{{ $index }}">
                                            {{ number_format($item['prix'] * $item['quantite'], 2) }} €
                                        </div>
                                        <button class="btn btn-outline-danger btn-sm" onclick="retirerArticle({{ $index }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Bouton pour ajouter plus d'articles -->
                <div class="mt-3 text-center">
                    <button class="btn btn-outline-primary" onclick="retourAuMenu()">
                        <i class="fas fa-plus me-2"></i>Ajouter d'autres plats
                    </button>
                </div>
            </div>
            
            <!-- Récapitulatif et total -->
            <div class="col-lg-4">
                <div class="total-section">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-calculator me-2"></i>Récapitulatif
                    </h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total:</span>
                        <span id="sousTotal">{{ number_format($total, 2) }} €</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de service:</span>
                        <span class="text-success">Gratuit</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary fs-5" id="totalGeneral">{{ number_format($total, 2) }} €</strong>
                    </div>
                    
                    <!-- Points de fidélité -->
                    @auth('client')
                        @if(Auth::guard('client')->user()->carteFidelite)
                            <div class="alert alert-info">
                                <small>
                                    <i class="fas fa-gift me-1"></i>
                                    Vous gagnerez {{ floor($total) }} points avec cette commande !
                                </small>
                            </div>
                        @endif
                    @endauth
                    
                    <!-- Boutons d'action -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.commande.etape4') }}" class="btn btn-continue">
                            <i class="fas fa-arrow-right me-2"></i>Choisir mon créneau
                        </a>
                        <a href="{{ route('client.commande.etape2') }}" class="btn btn-back">
                            <i class="fas fa-arrow-left me-2"></i>Retour au menu
                        </a>
                    </div>
                </div>
                
                <!-- Informations supplémentaires -->
                <div class="card mt-3" style="border: none; border-radius: 15px;">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-2 text-info"></i>Informations
                        </h6>
                        <ul class="list-unstyled mb-0 small text-muted">
                            <li class="mb-2">
                                <i class="fas fa-clock me-2"></i>Temps de préparation estimé: 15-25 min
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-utensils me-2"></i>Tous nos plats sont préparés à la commande
                            </li>
                            <li class="mb-0">
                                <i class="fas fa-shield-alt me-2"></i>Paiement sécurisé
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Panier vide -->
        <div class="row">
            <div class="col-12">
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart fa-4x mb-4"></i>
                    <h4 class="mb-3">Votre panier est vide</h4>
                    <p class="mb-4">Ajoutez des plats délicieux à votre panier pour continuer</p>
                    <a href="{{ route('client.commande.etape2') }}" class="btn btn-primary">
                        <i class="fas fa-utensils me-2"></i>Découvrir le menu
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function retourAuMenu() {
        window.location.href = '{{ route("client.commande.etape2") }}';
    }
    
    function modifierQuantite(index, change) {
        const input = document.getElementById(`qty_${index}`);
        const newValue = parseInt(input.value) + change;
        
        if (newValue >= 1 && newValue <= 10) {
            input.value = newValue;
            updateQuantite(index, newValue);
        }
    }
    
    function updateQuantite(index, quantite) {
        if (quantite < 1 || quantite > 10) return;
        
        fetch('{{ route("client.panier.update") }}', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                index: index,
                quantite: parseInt(quantite)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'affichage
                location.reload();
            } else {
                showAlert('error', data.error);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showAlert('error', 'Une erreur est survenue');
        });
    }
    
    function retirerArticle(index) {
        if (confirm('Êtes-vous sûr de vouloir retirer cet article de votre panier ?')) {
            fetch('{{ route("client.panier.remove") }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    index: index
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    showAlert('error', data.error);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showAlert('error', 'Une erreur est survenue');
            });
        }
    }
    
    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 1060; max-width: 400px;" role="alert">
                <i class="fas fa-${icon} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', alertHtml);
        
        setTimeout(() => {
            const alert = document.querySelector('.alert:last-of-type');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }
</script>
@endsection