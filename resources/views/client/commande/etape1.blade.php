@extends('layouts.app')

@section('title', __('commande.step1_title'))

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
    
    .camion-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent;
    }
    
    .camion-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        border-color: #667eea;
    }
    
    .camion-card.selected {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    }
    
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 10;
    }
    
    .btn-choisir {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-choisir:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        color: white;
        transform: translateY(-1px);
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
            <div class="step-circle active">
                <i class="fas fa-truck"></i>
            </div>
            <span class="ms-2 fw-bold text-primary">{{ __('commande.choose_truck') }}</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-circle">
                <i class="fas fa-utensils"></i>
            </div>
            <span class="ms-2 text-muted">{{ __('commande.menu') }}</span>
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

    <!-- Titre et description -->
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold mb-3">
                <i class="fas fa-truck me-3 text-primary"></i>{{ __('commande.choose_your_truck') }}
            </h1>
            <p class="lead text-muted">{{ __('commande.choose_truck_description') }}</p>
        </div>
    </div>

    @if($camions->count() > 0)
        <!-- Liste des camions -->
        <div class="row">
            @foreach($camions as $camion)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card camion-card h-100" style="border-radius: 15px; overflow: hidden;" 
                         onclick="selectionnerCamion({{ $camion->id }})">
                        
                        <!-- Badge de statut -->
                        <div class="status-badge">
                            @if($camion->isOpenNow())
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>{{ __('commande.open') }}
                                </span>
                            @else
                                <span class="badge bg-danger fs-6 px-3 py-2">
                                    <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>{{ __('commande.closed') }}
                                </span>
                            @endif
                        </div>
                        
                        <div class="card-body p-4">
                            <!-- En-tête -->
                            <div class="mb-3">
                                <h5 class="card-title fw-bold mb-2">
                                    {{ $camion->franchise->nom_entreprise ?? 'Food Truck' }}
                                </h5>
                                
                                <!-- Informations pratiques -->
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        {{ $camion->adresse_actuelle ?: $camion->ville_actuelle }}
                                    </small>
                                </div>
                                
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-2"></i>
                                        {{ substr($camion->heure_ouverture, 0, 5) }} - {{ substr($camion->heure_fermeture, 0, 5) }}
                                    </small>
                                </div>
                                
                                @if($camion->franchise && $camion->franchise->telephone)
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-2"></i>
                                            <a href="tel:{{ $camion->franchise->telephone }}" class="text-decoration-none text-muted">
                                                {{ $camion->franchise->telephone }}
                                            </a>
                                        </small>
                                    </div>
                                @endif
                            </div>

                            <!-- Type de cuisine (si disponible) -->
                            @if($camion->franchise && $camion->franchise->type_cuisine)
                                <div class="mb-3">
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-utensils me-1"></i>{{ $camion->franchise->type_cuisine }}
                                    </span>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="mt-auto d-flex gap-2">
                                @if($camion->isOpenNow())
                                    <button type="button" class="btn btn-choisir flex-grow-1" 
                                            onclick="choisirCamion({{ $camion->id }})">
                                        <i class="fas fa-check me-2"></i>{{ __('commande.choose_this_truck') }}
                                    </button>
                                @else
                                    <button type="button" class="btn btn-outline-secondary flex-grow-1" disabled>
                                        <i class="fas fa-clock me-2"></i>{{ __('commande.currently_closed') }}
                                    </button>
                                @endif
                                
                                @if($camion->latitude && $camion->longitude)
                                    <button type="button" class="btn btn-outline-primary" 
                                            onclick="voirSurCarte({{ $camion->latitude }}, {{ $camion->longitude }}, '{{ addslashes($camion->franchise->nom_entreprise ?? 'Food Truck') }}')">
                                        <i class="fas fa-map-marked-alt"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Information sur les créneaux -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>{{ __('commande.good_to_know') }}:</strong> {{ __('commande.timeslot_info') }} 
                    {{ __('commande.pickup_info') }}
                </div>
            </div>
        </div>
        
    @else
        <!-- Aucun camion disponible -->
        <div class="row">
            <div class="col-12">
                <div class="card text-center py-5" style="border: none; border-radius: 15px;">
                    <div class="card-body">
                        <div class="text-muted mb-4">
                            <i class="fas fa-truck fa-4x"></i>
                        </div>
                        <h4 class="text-muted mb-3">{{ __('commande.no_trucks_available') }}</h4>
                        <p class="text-muted mb-4">
                            {{ __('commande.no_trucks_message') }}
                            <br>{{ __('commande.check_back_later') }}
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('client.home') }}" class="btn btn-outline-primary">
                                <i class="fas fa-search me-2"></i>{{ __('commande.see_all_trucks') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="confirmationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-truck me-2"></i>{{ __('commande.confirm_choice') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="camionDetails"></div>
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ __('commande.menu_access_info') }}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('commande.cancel') }}</button>
                <form id="choisirCamionForm" method="POST" action="{{ route('client.commande.choisir-camion') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="camion_id" id="camionIdInput">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-arrow-right me-2"></i>{{ __('commande.continue_to_menu') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let camionSelectionne = null;
    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));

    function selectionnerCamion(camionId) {
        // Retirer la sélection précédente
        document.querySelectorAll('.camion-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Sélectionner le nouveau camion
        event.currentTarget.classList.add('selected');
        camionSelectionne = camionId;
    }

    function choisirCamion(camionId) {
        event.stopPropagation();
        
        // Trouver les détails du camion
        const camionCard = event.target.closest('.camion-card');
        const nomCamion = camionCard.querySelector('.card-title').textContent;
        const adresse = camionCard.querySelector('.fa-map-marker-alt').parentNode.textContent.trim();
        const horaires = camionCard.querySelector('.fa-clock').parentNode.textContent.trim();
        
        // Remplir la modal
        document.getElementById('camionDetails').innerHTML = `
            <div class="text-center">
                <h5 class="text-primary">${nomCamion}</h5>
                <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>${adresse}</p>
                <p class="mb-0"><i class="fas fa-clock me-2"></i>${horaires}</p>
            </div>
        `;
        
        document.getElementById('camionIdInput').value = camionId;
        
        confirmationModal.show();
    }

    function voirSurCarte(lat, lng, nom) {
        event.stopPropagation();
        const url = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}&query_place_id=${encodeURIComponent(nom)}`;
        window.open(url, '_blank');
    }
</script>
@endsection