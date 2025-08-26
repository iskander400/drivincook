@extends('layouts.app')

@section('title', 'Panier Vide')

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
                    <p class="lead mb-4 opacity-90">Votre panier est actuellement vide</p>
                    <a href="{{ route('client.commande.etape1') }}" class="btn btn-outline-light">
                        <i class="fas fa-utensils me-2"></i>Découvrir nos plats
                    </a>
                </div>
                <div class="col-lg-4 text-end d-none d-lg-block">
                    <i class="fas fa-shopping-bag" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card shadow-sm border-0">
                    <div class="card-body py-5">
                        <div class="mb-4">
                            <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); opacity: 0.1;">
                                <i class="fas fa-shopping-cart fa-4x" style="color: #667eea;"></i>
                            </div>
                        </div>
                        
                        <h3 class="mb-3" style="color: #667eea;">Votre panier est vide</h3>
                        
                        <p class="text-muted mb-4">
                            Vous n'avez encore ajouté aucun plat à votre panier. 
                            Découvrez nos délicieux plats et commencez votre commande !
                        </p>
                        
                        <div class="d-grid gap-2 d-md-block">
                            <a href="{{ route('client.commande.etape1') }}" class="btn btn-lg text-white me-2" 
                               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-utensils me-2"></i>
                                Découvrir nos plats
                            </a>
                            
                            <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-home me-2"></i>
                                Retour à l'accueil
                            </a>
                        </div>
                    </div>
                </div>
            
                <!-- Suggestions -->
                <div class="card shadow-sm mt-4 border-0">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h5 class="mb-0">
                            <i class="fas fa-lightbulb me-2"></i>
                            Comment commencer ?
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <span class="fw-bold">1</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Choisissez un camion</h6>
                                        <small class="text-muted">
                                            Trouvez un camion près de vous ou sélectionnez votre préféré
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <span class="fw-bold">2</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Parcourez le menu</h6>
                                        <small class="text-muted">
                                            Découvrez les plats disponibles et ajoutez vos favoris
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <span class="fw-bold">3</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Validez votre panier</h6>
                                        <small class="text-muted">
                                            Vérifiez votre commande et choisissez vos options
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <span class="fw-bold">4</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Finalisez votre commande</h6>
                                        <small class="text-muted">
                                            Choisissez votre créneau et procédez au paiement
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection