@extends('layouts.franchise')

@section('title', 'Contact Support')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Contact Support</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.support.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Retour au support
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de contact</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary me-3">
                                    <i class="fas fa-phone text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Support Téléphonique</h6>
                                    <p class="text-muted mb-0">+33 1 23 45 67 89</p>
                                    <small class="text-muted">Lun-Ven: 9h-18h</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-success me-3">
                                    <i class="fas fa-envelope text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Email Support</h6>
                                    <p class="text-muted mb-0">support@drivincook.com</p>
                                    <small class="text-muted">Réponse sous 24h</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-warning me-3">
                                    <i class="fas fa-comments text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Chat en ligne</h6>
                                    <p class="text-muted mb-0">Disponible sur le site</p>
                                    <small class="text-muted">Lun-Ven: 9h-18h</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-info me-3">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Siège Social</h6>
                                    <p class="text-muted mb-0">123 Rue de la République</p>
                                    <small class="text-muted">75001 Paris, France</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Horaires d'ouverture</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Support Technique</h6>
                            <ul class="list-unstyled">
                                <li><strong>Lundi - Vendredi:</strong> 9h00 - 18h00</li>
                                <li><strong>Samedi:</strong> 9h00 - 12h00</li>
                                <li><strong>Dimanche:</strong> Fermé</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Support Commercial</h6>
                            <ul class="list-unstyled">
                                <li><strong>Lundi - Vendredi:</strong> 8h00 - 19h00</li>
                                <li><strong>Samedi:</strong> 9h00 - 17h00</li>
                                <li><strong>Dimanche:</strong> Fermé</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contact Rapide</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                        <h5>Besoin d'aide ?</h5>
                        <p class="text-muted">Notre équipe est là pour vous accompagner</p>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <!-- <a href="{{ route('franchise.support.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Créer un ticket
                        </a> -->
                        <a href="tel:+33123456789" class="btn btn-outline-success">
                            <i class="fas fa-phone me-2"></i>Appeler maintenant
                        </a>
                        <a href="mailto:support@drivincook.com" class="btn btn-outline-info">
                            <i class="fas fa-envelope me-2"></i>Envoyer un email
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Urgences</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Numéro d'urgence:</strong><br>
                        +33 1 23 45 67 80<br>
                        <small>Disponible 24h/24 pour les urgences critiques</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection