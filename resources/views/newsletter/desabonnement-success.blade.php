@extends('layouts.app')

@section('title', 'Désabonnement Réussi')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="card-header text-center" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 15px 15px 0 0;">
                    <h3><i class="fas fa-check-circle"></i> Désabonnement Réussi</h3>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-envelope-open" style="font-size: 4rem; color: #28a745;"></i>
                    </div>
                    
                    <h4 class="mb-3">Vous êtes maintenant désabonné(e)</h4>
                    
                    <div class="alert alert-success">
                        <i class="fas fa-info-circle me-2"></i>
                        Vous ne recevrez plus notre newsletter mensuelle.
                    </div>

                    <p class="text-muted mb-4">
                        Nous sommes désolés de vous voir partir. Vous pouvez vous réabonner à tout moment depuis votre espace client.
                    </p>

                    <div class="d-grid gap-2">
                        <a href="{{ route('client.dashboard') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Retourner au dashboard
                        </a>
                        <a href="{{ route('front.home') }}" class="btn btn-secondary">
                            <i class="fas fa-home me-2"></i>
                            Accueil
                        </a>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <small class="text-muted">
                            <i class="fas fa-heart me-1"></i>
                            Merci pour votre fidélité à DRIV'N COOK !
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection