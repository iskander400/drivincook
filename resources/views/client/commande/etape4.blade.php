@extends('layouts.app')

@section('title', __('commande.step4_title'))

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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        text-align: center;
    }
    
    .form-control-lg {
        padding: 12px 16px;
        font-size: 1.1rem;
        border-radius: 10px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .form-control-lg:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .form-check-card {
        margin-bottom: 1rem;
    }
    
    .form-check-card .card {
        transition: all 0.3s ease;
        cursor: pointer;
        border-color: #e9ecef;
    }
    
    .form-check-card .card:hover {
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
    }
    
    .form-check-card input[type="radio"] {
        position: absolute;
        opacity: 0;
    }
    
    .form-check-card input[type="radio"]:checked + label .card {
        border-color: #28a745;
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(32, 201, 151, 0.1) 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .form-check-card input[type="radio"]:checked + label .card::after {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        top: 10px;
        right: 15px;
        color: #28a745;
        font-size: 1.2rem;
    }
    
    #reservation_preview {
        border-left: 4px solid #28a745;
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.05) 0%, rgba(32, 201, 151, 0.05) 100%);
        animation: slideIn 0.5s ease;
    }
    
    @keyframes slideIn {
        from { 
            opacity: 0; 
            transform: translateY(-10px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }
    
    .form-text {
        color: #6c757d;
        font-size: 0.85rem;
    }
    
    .form-text i {
        color: #667eea;
    }
    
    .navigation-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2rem;
    }
    
    .btn-nav {
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn-previous {
        background: #6c757d;
        color: white;
    }
    
    .btn-previous:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-next {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-next:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        color: white;
    }
    
    .btn-next:disabled {
        background: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .order-summary {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .camion-info {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .alert-info-custom {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border: 1px solid #667eea;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1.5rem;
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
            <div class="step-circle active">4</div>
            <div class="step-text active">Créneau</div>
        </div>
        <div class="step-line"></div>
        
        <div class="step">
            <div class="step-circle">5</div>
            <div class="step-text">Paiement</div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Contenu principal -->
            <div class="main-content">
                <div class="content-header">
                    <h2 class="mb-2">
                        <i class="fas fa-clock me-2"></i>
                        Choisissez votre créneau de retrait
                    </h2>
                    <p class="mb-0 opacity-90">
                        Sélectionnez le moment où vous souhaitez récupérer votre commande
                    </p>
                </div>
                
                <div class="p-4">
                    <!-- Information sur le camion -->
                    <div class="camion-info">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-1">
                                    <i class="fas fa-truck text-primary me-2"></i>
                                    {{ $camion->franchise->nom_entreprise }}
                                </h5>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $camion->localisation_actuelle }}
                                </p>
                                <p class="small text-muted mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Horaires: {{ $camion->heure_ouverture }} - {{ $camion->heure_fermeture }}
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Disponible
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Information importante -->
                    <div class="alert-info-custom">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle text-primary me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">Information importante</h6>
                                <p class="mb-0 small">
                                    Veuillez arriver à l'heure prévue pour récupérer votre commande. 
                                    En cas de retard de plus de 15 minutes, votre commande pourra être annulée.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Sélection de la date et de l'heure -->
                    <form method="POST" action="{{ route('client.commande.selectionner-creneau') }}" id="creneauForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Sélection de la date -->
                            <div class="col-md-6 mb-4">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                    Date de retrait
                                </h6>
                                <div class="form-group">
                                    <label for="date_retrait" class="form-label">Choisissez votre date :</label>
                                    <input type="date" 
                                           class="form-control form-control-lg" 
                                           id="date_retrait" 
                                           name="date_retrait" 
                                           min="{{ date('Y-m-d') }}" 
                                           max="{{ date('Y-m-d', strtotime('+7 days')) }}" 
                                           required>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Réservation possible jusqu'à 7 jours à l'avance
                                    </div>
                                </div>
                            </div>

                            <!-- Sélection de l'heure -->
                            <div class="col-md-6 mb-4">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-clock me-2 text-success"></i>
                                    Heure de retrait
                                </h6>
                                <div class="form-group">
                                    <label for="heure_retrait" class="form-label">Choisissez votre heure :</label>
                                    <input type="time" 
                                           class="form-control form-control-lg" 
                                           id="heure_retrait" 
                                           name="heure_retrait" 
                                           min="{{ substr($camion->heure_ouverture, 0, 5) }}" 
                                           max="{{ substr($camion->heure_fermeture, 0, 5) }}" 
                                           required>
                                    <div class="form-text">
                                        <i class="fas fa-clock me-1"></i>
                                        Horaires du camion: {{ $camion->heure_ouverture }} - {{ $camion->heure_fermeture }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Type de retrait -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-shipping-fast me-2 text-warning"></i>
                                Type de service
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-check-card">
                                        <input class="form-check-input" type="radio" name="type_retrait" id="retrait_camion" value="retrait_camion" checked>
                                        <label class="form-check-label w-100" for="retrait_camion">
                                            <div class="card h-100 border-2">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                                                    <h6 class="card-title">Retrait sur place</h6>
                                                    <p class="card-text small text-muted">
                                                        Récupérez votre commande directement au camion
                                                    </p>
                                                    <span class="badge bg-success">Recommandé</span>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-check-card">
                                        <input class="form-check-input" type="radio" name="type_retrait" id="livraison" value="livraison">
                                        <label class="form-check-label w-100" for="livraison">
                                            <div class="card h-100 border-2">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-home fa-2x text-warning mb-2"></i>
                                                    <h6 class="card-title">Livraison</h6>
                                                    <p class="card-text small text-muted">
                                                        Livraison à votre domicile
                                                    </p>
                                                    <span class="badge bg-info">+2€</span>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes spéciales -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-sticky-note me-2 text-info"></i>
                                Notes spéciales (optionnel)
                            </h6>
                            <div class="form-group">
                                <textarea class="form-control" 
                                          id="notes_client" 
                                          name="notes_client" 
                                          rows="3" 
                                          maxlength="500" 
                                          placeholder="Ajoutez des instructions spéciales pour votre commande (allergies, préférences de cuisson, etc.)"></textarea>
                                <div class="form-text">
                                    <span id="notes_count">0</span>/500 caractères
                                </div>
                            </div>
                        </div>

                        <!-- Aperçu de la réservation -->
                        <div class="mt-4 p-3 bg-light rounded" id="reservation_preview" style="display: none;">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-eye me-2 text-primary"></i>
                                Aperçu de votre réservation
                            </h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Date :</small>
                                    <span id="preview_date" class="fw-bold"></span>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Heure :</small>
                                    <span id="preview_time" class="fw-bold"></span>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Service :</small>
                                    <span id="preview_service" class="fw-bold"></span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé de la commande -->
            <div class="order-summary">
                <h5 class="mb-3">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Résumé de votre commande
                </h5>
                
                @if(isset($panier) && count($panier) > 0)
                    @foreach($panier as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <div class="fw-bold">{{ $item['nom'] }}</div>
                                <small class="text-muted">Quantité: {{ $item['quantite'] }}</small>
                            </div>
                            <div class="fw-bold text-primary">
                                {{ number_format($item['prix'] * $item['quantite'], 2, ',', ' ') }}€
                            </div>
                        </div>
                    @endforeach
                    
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total</strong>
                        <strong class="text-success fs-5">{{ number_format($total, 2, ',', ' ') }}€</strong>
                    </div>
                @else
                    <p class="text-muted">Votre panier est vide</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="navigation-buttons">
        <a href="{{ route('client.commande.etape3') }}" class="btn btn-nav btn-previous">
            <i class="fas fa-arrow-left me-2"></i>
            Retour au panier
        </a>
        
        <button type="submit" form="creneauForm" class="btn btn-nav btn-next" id="nextBtn" disabled>
            Continuer vers le paiement
            <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('date_retrait');
    const timeInput = document.getElementById('heure_retrait');
    const notesInput = document.getElementById('notes_client');
    const notesCount = document.getElementById('notes_count');
    const nextBtn = document.getElementById('nextBtn');
    const reservationPreview = document.getElementById('reservation_preview');
    const previewDate = document.getElementById('preview_date');
    const previewTime = document.getElementById('preview_time');
    const previewService = document.getElementById('preview_service');

    // Définir la date minimale (aujourd'hui + 1 heure)
    const now = new Date();
    const currentHour = now.getHours();
    const today = new Date().toISOString().split('T')[0];
    
    // Si il est trop tard dans la journée, commencer demain
    if (currentHour >= 20) { // Après 20h, commander pour demain minimum
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        dateInput.min = tomorrow.toISOString().split('T')[0];
    } else {
        dateInput.min = today;
    }

    // Validation et mise à jour de l'aperçu
    function updatePreview() {
        const date = dateInput.value;
        const time = timeInput.value;
        const serviceType = document.querySelector('input[name="type_retrait"]:checked')?.value;
        
        if (date && time && serviceType) {
            // Formater la date
            const dateObj = new Date(date + 'T00:00:00');
            const dateFormatted = dateObj.toLocaleDateString('fr-FR', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            // Formater l'heure
            const timeFormatted = time;
            
            // Formater le service
            const serviceFormatted = serviceType === 'retrait_camion' ? 'Retrait sur place' : 'Livraison à domicile';
            
            // Mettre à jour l'aperçu
            previewDate.textContent = dateFormatted;
            previewTime.textContent = timeFormatted;
            previewService.textContent = serviceFormatted;
            
            // Afficher l'aperçu
            reservationPreview.style.display = 'block';
            
            // Valider l'heure
            validateTime(date, time);
            
            // Activer le bouton
            nextBtn.disabled = false;
        } else {
            reservationPreview.style.display = 'none';
            nextBtn.disabled = true;
        }
    }

    // Validation de l'heure
    function validateTime(selectedDate, selectedTime) {
        const now = new Date();
        const selectedDateTime = new Date(selectedDate + 'T' + selectedTime + ':00');
        const today = new Date().toISOString().split('T')[0];
        
        // Si c'est pour aujourd'hui, vérifier que c'est au moins 1h à l'avance
        if (selectedDate === today) {
            const minTime = new Date(now.getTime() + 60 * 60 * 1000); // +1 heure
            
            if (selectedDateTime < minTime) {
                timeInput.setCustomValidity('Veuillez sélectionner un horaire au moins 1 heure à l\'avance');
                nextBtn.disabled = true;
                return false;
            }
        }
        
        timeInput.setCustomValidity('');
        return true;
    }

    // Compteur de caractères pour les notes
    notesInput.addEventListener('input', function() {
        const count = this.value.length;
        notesCount.textContent = count;
        
        if (count > 450) {
            notesCount.style.color = '#dc3545';
        } else if (count > 400) {
            notesCount.style.color = '#fd7e14';
        } else {
            notesCount.style.color = '#6c757d';
        }
    });

    // Écouteurs d'événements
    dateInput.addEventListener('change', updatePreview);
    timeInput.addEventListener('change', updatePreview);
    
    // Écouteurs pour les boutons radio du type de service
    document.querySelectorAll('input[name="type_retrait"]').forEach(radio => {
        radio.addEventListener('change', updatePreview);
    });

    // Validation du formulaire
    document.getElementById('creneauForm').addEventListener('submit', function(e) {
        const date = dateInput.value;
        const time = timeInput.value;
        const serviceType = document.querySelector('input[name="type_retrait"]:checked')?.value;
        
        if (!date || !time || !serviceType) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires (date, heure et type de service).');
            return false;
        }
        
        // Validation supplémentaire de l'heure
        if (!validateTime(date, time)) {
            e.preventDefault();
            return false;
        }
        
        // Désactiver le bouton pour éviter les doubles soumissions
        nextBtn.disabled = true;
        nextBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement en cours...';
    });

    // Initialiser l'état du bouton
    updatePreview();
});
</script>
@endsection