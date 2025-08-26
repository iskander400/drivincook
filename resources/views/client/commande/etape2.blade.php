@extends('layouts.app')

@section('title', __('commande.step2_title'))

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
    
    .plat-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .plat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .btn-add-cart {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-add-cart:hover {
        background: linear-gradient(135deg, #ff5252 0%, #e55100 100%);
        color: white;
        transform: translateY(-1px);
    }
    
    .menu-section {
        margin-bottom: 3rem;
    }
    
    .menu-header {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .price-tag {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 5px 15px;
        font-weight: bold;
    }
    
    .populaire-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: linear-gradient(135deg, #ffd700 0%, #ffb300 100%);
        color: #333;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 0.8rem;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .filter-tabs {
        margin-bottom: 2rem;
    }
    
    .panier-sidebar {
        position: sticky;
        top: 120px;
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        border: 2px solid #e9ecef;
    }
    
    .panier-item {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 0.5rem;
        border-left: 4px solid #667eea;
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
            <div class="step-circle active">
                <i class="fas fa-utensils"></i>
            </div>
            <span class="ms-2 fw-bold text-primary">{{ __('commande.menu') }}</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-circle">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <span class="ms-2 text-muted">{{ __('commande.basket') }}</span>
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

    <div class="row">
        <!-- Contenu principal -->
        <div class="col-lg-8">
            <!-- En-tête camion sélectionné -->
            <div class="card mb-4" style="border: none; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-1">{{ $camion->franchise->nom_entreprise ?? 'Food Truck' }}</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $camion->adresse_actuelle ?: $camion->ville_actuelle }}
                                <span class="ms-3">
                                    <i class="fas fa-clock me-2"></i>{{ substr($camion->heure_ouverture, 0, 5) }} - {{ substr($camion->heure_fermeture, 0, 5) }}
                                </span>
                            </p>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm" onclick="changerCamion()">
                            <i class="fas fa-exchange-alt me-1"></i>{{ __('commande.change_truck') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filtres par type de plat -->
            <div class="filter-tabs">
                <ul class="nav nav-pills justify-content-center" id="platTypeFilter">
                    <li class="nav-item">
                        <button class="nav-link active" data-filter="all">
                            <i class="fas fa-utensils me-1"></i>{{ __('commande.all_dishes') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-filter="entree">
                            <i class="fas fa-seedling me-1"></i>{{ __('commande.starters') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-filter="plat">
                            <i class="fas fa-hamburger me-1"></i>{{ __('commande.main_dishes') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-filter="dessert">
                            <i class="fas fa-ice-cream me-1"></i>{{ __('commande.desserts') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-filter="boisson">
                            <i class="fas fa-glass-cheers me-1"></i>{{ __('commande.drinks') }}
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Plats populaires -->
            @if($platsPopulaires->count() > 0)
            <div class="menu-section">
                <div class="menu-header">
                    <h3 class="fw-bold mb-2">
                        <i class="fas fa-star text-warning me-2"></i>{{ __('commande.our_specialties') }}
                    </h3>
                    <p class="text-muted mb-0">{{ __('commande.most_appreciated_dishes') }}</p>
                </div>

                <div class="row">
                    @foreach($platsPopulaires as $plat)
                        <div class="col-md-6 col-xl-4 mb-4 plat-item" data-type="{{ $plat->type_plat }}">
                            <div class="card plat-card h-100 position-relative">
                                <div class="populaire-badge">
                                    <i class="fas fa-star me-1"></i>{{ __('commande.popular') }}
                                </div>
                                
                                @if($plat->image_url)
                                    <img src="{{ $plat->image_url }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $plat->getNom() }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                        <i class="fas fa-utensils fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title fw-bold">{{ $plat->getNom() }}</h6>
                                    <p class="card-text text-muted small mb-3">{{ Str::limit($plat->getDescription(), 80) }}</p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="price-tag">{{ $plat->prix_format }}</span>
                                            @if($plat->temps_preparation)
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>{{ $plat->temps_preparation_format }}
                                                </small>
                                            @endif
                                        </div>
                                        
                                        <div class="row g-2 mb-2">
                                            <div class="col-4">
                                                <select class="form-select form-select-sm" id="quantite_{{ $plat->id }}">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-8">
                                                <button class="btn btn-add-cart btn-sm w-100" onclick="ajouterAuPanier({{ $plat->id }}, {{ $camion->id }})">
                                                    <i class="fas fa-cart-plus me-1"></i>{{ __('commande.add') }}
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <input type="text" class="form-control form-control-sm" id="notes_{{ $plat->id }}" placeholder="{{ __('commande.special_notes_placeholder') }}" maxlength="255">
                                        
                                        <div class="d-flex flex-wrap gap-1 mt-2">
                                            @if($plat->vegetarien)
                                                <span class="badge bg-success">{{ __('commande.vegetarian') }}</span>
                                            @endif
                                            @if($plat->vegan)
                                                <span class="badge bg-success">{{ __('commande.vegan') }}</span>
                                            @endif
                                            @if($plat->sans_gluten)
                                                <span class="badge bg-info">{{ __('commande.gluten_free') }}</span>
                                            @endif
                                            @if($plat->calories)
                                                <span class="badge bg-secondary">{{ $plat->calories }} cal</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Menus complets -->
            @if($menus->count() > 0)
                @foreach($menus as $menu)
                    <div class="menu-section">
                        <div class="menu-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-2">{{ $menu->getNom() }}</h3>
                                    @if($menu->getDescription())
                                        <p class="text-muted mb-0">{{ $menu->getDescription() }}</p>
                                    @endif
                                </div>
                                @if($menu->image_url)
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->getNom() }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px;">
                                @endif
                            </div>
                        </div>

                        @if($menu->plats->count() > 0)
                            <div class="row">
                                @foreach($menu->plats as $plat)
                                    <div class="col-md-6 col-xl-4 mb-4 plat-item" data-type="{{ $plat->type_plat }}">
                                        <div class="card plat-card h-100">
                                            @if($plat->image_url)
                                                <img src="{{ $plat->image_url }}" class="card-img-top" style="height: 160px; object-fit: cover;" alt="{{ $plat->getNom() }}">
                                            @else
                                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                                                    <i class="fas fa-utensils fa-2x text-muted"></i>
                                                </div>
                                            @endif
                                            
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title fw-bold">{{ $plat->getNom() }}</h6>
                                                <p class="card-text text-muted small mb-3">{{ Str::limit($plat->getDescription(), 60) }}</p>
                                                
                                                <div class="mt-auto">
                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        <span class="price-tag">{{ $plat->prix_format }}</span>
                                                        @if($plat->temps_preparation)
                                                            <small class="text-muted">
                                                                <i class="fas fa-clock me-1"></i>{{ $plat->temps_preparation_format }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-4">
                                                            <select class="form-select form-select-sm" id="quantite_{{ $plat->id }}">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="col-8">
                                                            <button class="btn btn-add-cart btn-sm w-100" onclick="ajouterAuPanier({{ $plat->id }}, {{ $camion->id }})">
                                                                <i class="fas fa-cart-plus me-1"></i>{{ __('commande.add') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="text" class="form-control form-control-sm" id="notes_{{ $plat->id }}" placeholder="{{ __('commande.special_notes_placeholder') }}" maxlength="255">
                                                    
                                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                                        @if($plat->vegetarien)
                                                            <span class="badge bg-success">{{ __('commande.vegetarian') }}</span>
                                                        @endif
                                                        @if($plat->vegan)
                                                            <span class="badge bg-success">{{ __('commande.vegan') }}</span>
                                                        @endif
                                                        @if($plat->sans_gluten)
                                                            <span class="badge bg-info">{{ __('commande.gluten_free') }}</span>
                                                        @endif
                                                        @if($plat->calories)
                                                            <span class="badge bg-secondary">{{ $plat->calories }} cal</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-utensils fa-2x mb-3"></i>
                                <p>Aucun plat disponible dans ce menu pour le moment.</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-utensils fa-4x mb-4"></i>
                    <h4>Menu en cours de préparation</h4>
                    <p>Ce food truck met à jour sa carte. Revenez bientôt !</p>
                    <button class="btn btn-outline-secondary" onclick="changerCamion()">
                        <i class="fas fa-exchange-alt me-2"></i>Choisir un autre camion
                    </button>
                </div>
            @endif
        </div>

        <!-- Sidebar panier -->
        <div class="col-lg-4">
            <div class="panier-sidebar">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-shopping-cart me-2 text-primary"></i>Mon panier
                </h5>
                
                <div id="panierItems">
                    <p class="text-muted text-center py-3">
                        <i class="fas fa-cart-plus fa-2x mb-2 d-block"></i>
                        Ajoutez des plats à votre panier
                    </p>
                </div>
                
                <div id="panierResume" style="display: none;">
                    <hr>
                    <div class="d-flex justify-content-between fw-bold mb-3">
                        <span>Total:</span>
                        <span id="panierTotal">0,00 €</span>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.commande.etape3') }}" class="btn btn-primary" id="btnContinuer">
                            <i class="fas fa-arrow-right me-2"></i>Continuer vers le panier
                        </a>
                        <button class="btn btn-outline-danger btn-sm" onclick="viderPanier()">
                            <i class="fas fa-trash me-1"></i>Vider le panier
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Charger le panier existant
        chargerPanier();
        
        // Gestion des filtres
        $('#platTypeFilter .nav-link').click(function() {
            $('#platTypeFilter .nav-link').removeClass('active');
            $(this).addClass('active');
            
            const filter = $(this).data('filter');
            
            if (filter === 'all') {
                $('.plat-item').show();
            } else {
                $('.plat-item').hide();
                $(`.plat-item[data-type="${filter}"]`).show();
            }
        });
    });

    function changerCamion() {
        if (confirm('Êtes-vous sûr de vouloir changer de camion ? Cela videra votre panier actuel.')) {
            viderPanier().then(() => {
                window.location.href = '{{ route("client.commande.etape1") }}';
            });
        }
    }

    function chargerPanier() {
        fetch('{{ route("client.panier.count") }}')
            .then(response => response.json())
            .then(data => {
                if (data.count > 0) {
                    afficherPanierPlein(data);
                }
            })
            .catch(error => console.error('Erreur chargement panier:', error));
    }

    function afficherPanierPlein(data) {
        document.getElementById('panierItems').innerHTML = data.items.map(item => `
            <div class="panier-item">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${item.nom}</h6>
                        <small class="text-muted">Quantité: ${item.quantite}</small>
                        ${item.notes ? `<br><small class="text-info">${item.notes}</small>` : ''}
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">${(item.prix * item.quantite).toFixed(2)} €</div>
                        <button class="btn btn-sm btn-outline-danger" onclick="retirerDuPanier('${item.plat_id}')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
        
        document.getElementById('panierTotal').textContent = `${data.total.toFixed(2)} €`;
        document.getElementById('panierResume').style.display = 'block';
    }

    function retirerDuPanier(platId) {
        fetch('{{ route("client.panier.remove") }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ plat_id: platId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                chargerPanier();
                showAlert('info', 'Plat retiré du panier');
            }
        });
    }

    function viderPanier() {
        return fetch('{{ route("client.panier.clear") }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('panierItems').innerHTML = `
                <p class="text-muted text-center py-3">
                    <i class="fas fa-cart-plus fa-2x mb-2 d-block"></i>
                    Ajoutez des plats à votre panier
                </p>
            `;
            document.getElementById('panierResume').style.display = 'none';
            return data;
        });
    }

    // La fonction ajouterAuPanier est déjà définie dans layouts/app.blade.php
</script>
@endsection