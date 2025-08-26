@extends('layouts.app')

@section('title', 'Mon Panier')

@section('styles')
<style>
    .client-container {
        background: #f8f9fa;
        min-height: 100vh;
        padding-top: 100px;
    }
    
    .welcome-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 3rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    
    .panier-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }
    
    .panier-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .quick-order-btn {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        border: none;
        border-radius: 50px;
        padding: 15px 30px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }
    
    .quick-order-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        color: white;
    }
</style>
@endsection

@section('content')
<div class="client-container">
    <div class="container">
        <!-- Section d'accueil comme dashboard -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="fas fa-shopping-cart me-3"></i>Mon Panier
                    </h1>
                    @if($camion)
                        <p class="lead mb-4 opacity-90">
                            <i class="fas fa-truck me-2"></i>
                            {{ $camion->nom }} - {{ $camion->franchise->nom_entreprise }}
                        </p>
                    @endif
                    <a href="{{ route('client.commande.etape2') }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left me-2"></i>Continuer mes achats
                    </a>
                </div>
                <div class="col-lg-4 text-end d-none d-lg-block">
                    <i class="fas fa-shopping-bag" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Articles du panier -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Articles ({{ isset($panier['items']) ? count($panier['items']) : 0 }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if(isset($panier['items']) && !empty($panier['items']))
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Plat</th>
                                        <th width="100">Prix</th>
                                        <th width="120">Quantité</th>
                                        <th width="100">Total</th>
                                        <th width="50">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($panier['items'] as $index => $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <h6 class="mb-1">{{ $item['nom'] }}</h6>
                                                        @if(!empty($item['notes_speciales']))
                                                            <small class="text-muted">
                                                                <i class="fas fa-sticky-note me-1"></i>
                                                                {{ $item['notes_speciales'] }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ number_format($item['prix'], 2) }}€</span>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('client.panier.update') }}" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="index" value="{{ $index }}">
                                                    <div class="input-group input-group-sm">
                                                        <button type="button" class="btn btn-outline-secondary btn-decrease" data-target="qty-{{ $index }}">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" name="quantite" id="qty-{{ $index }}" 
                                                               class="form-control text-center qty-input" 
                                                               value="{{ $item['quantite'] }}" min="0" max="10">
                                                        <button type="button" class="btn btn-outline-secondary btn-increase" data-target="qty-{{ $index }}">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                            <td>
                                                <span class="fw-bold" style="color: #667eea;">
                                                    {{ number_format($item['prix'] * $item['quantite'], 2) }}€
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('client.panier.remove') }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="index" value="{{ $index }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('Supprimer cet article du panier ?')"
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <h5>Votre panier est vide</h5>
                            <p class="text-muted">Ajoutez des plats pour commencer votre commande</p>
                            <a href="{{ route('client.commande.etape1') }}" class="btn text-white" 
                               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-utensils me-1"></i>
                                Parcourir les plats
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé de commande -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>
                        Résumé
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($panier['items']) && !empty($panier['items']))
                        @php
                            $sousTotal = 0;
                            foreach($panier['items'] as $item) {
                                $sousTotal += $item['prix'] * $item['quantite'];
                            }
                        @endphp
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total:</span>
                            <span>{{ number_format($sousTotal, 2) }}€</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Frais de livraison:</span>
                            <span style="color: #27ae60;">Gratuit</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="fs-5" style="color: #667eea;">{{ number_format($sousTotal, 2) }}€</strong>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('client.commande.etape3') }}" class="btn btn-lg text-white" 
                               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-arrow-right me-1"></i>
                                Continuer la commande
                            </a>
                            
                            <form method="POST" action="{{ route('client.panier.clear') }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100" 
                                        onclick="return confirm('Vider complètement le panier ?')">
                                    <i class="fas fa-trash me-1"></i>
                                    Vider le panier
                                </button>
                            </form>
                        </div>
                    @else
                        <p class="text-muted">Aucun article dans le panier</p>
                    @endif
                </div>
            </div>

            @if($camion)
                <!-- Informations du camion -->
                <div class="card shadow-sm mt-4 border-0">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h6 class="mb-0">
                            <i class="fas fa-truck me-2"></i>
                            Informations du camion
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $camion->nom }}</h6>
                        <p class="text-muted mb-2">{{ $camion->franchise->nom_entreprise }}</p>
                        
                        @if($camion->localisation_actuelle)
                            <p class="small mb-1">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                {{ $camion->localisation_actuelle }}
                            </p>
                        @endif
                        
                        @if($camion->telephone)
                            <p class="small mb-0">
                                <i class="fas fa-phone me-1 text-primary"></i>
                                {{ $camion->telephone }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Gestion des boutons + et -
    $('.btn-increase').click(function() {
        const target = $(this).data('target');
        const input = $('#' + target);
        const currentVal = parseInt(input.val()) || 0;
        if (currentVal < 10) {
            input.val(currentVal + 1);
            input.closest('form').submit();
        }
    });
    
    $('.btn-decrease').click(function() {
        const target = $(this).data('target');
        const input = $('#' + target);
        const currentVal = parseInt(input.val()) || 0;
        if (currentVal > 0) {
            input.val(currentVal - 1);
            input.closest('form').submit();
        }
    });
    
    // Auto-submit quand la quantité change
    $('.qty-input').change(function() {
        $(this).closest('form').submit();
    });
});
</script>
@endsection