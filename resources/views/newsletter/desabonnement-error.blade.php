@extends('layouts.app')

@section('title', 'Erreur de Désabonnement')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="card-header text-center" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; border-radius: 15px 15px 0 0;">
                    <h3><i class="fas fa-exclamation-triangle"></i> Erreur</h3>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-times-circle" style="font-size: 4rem; color: #dc3545;"></i>
                    </div>
                    
                    <h4 class="mb-3">Lien de désabonnement invalide</h4>
                    
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Ce lien de désabonnement n'est pas valide ou a expiré.
                    </div>

                    <p class="text-muted mb-4">
                        Si vous souhaitez vous désabonner de notre newsletter, vous pouvez le faire directement depuis votre espace client.
                    </p>

                    <div class="d-grid gap-2">
                        <a href="{{ route('client.dashboard') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Aller au dashboard
                        </a>
                        <a href="{{ route('front.home') }}" class="btn btn-secondary">
                            <i class="fas fa-home me-2"></i>
                            Accueil
                        </a>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <small class="text-muted">
                            Besoin d'aide ? Contactez notre support client.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection