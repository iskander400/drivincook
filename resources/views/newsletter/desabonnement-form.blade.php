@extends('layouts.app')

@section('title', 'Désabonnement Newsletter')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="card-header text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0;">
                    <h3><i class="fas fa-envelope"></i> Newsletter DRIV'N COOK</h3>
                </div>
                <div class="card-body p-4">
                    <h4 class="mb-4">Se désabonner de la newsletter</h4>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Bonjour <strong>{{ $client->prenom }}</strong>, vous êtes sur le point de vous désabonner de notre newsletter mensuelle.
                    </div>

                    <p>Vous ne recevrez plus :</p>
                    <ul>
                        <li>Les informations sur vos avantages fidélité</li>
                        <li>Les rappels de vos points disponibles</li>
                        <li>Les offres spéciales réservées aux clients fidèles</li>
                        <li>Les actualités DRIV'N COOK</li>
                    </ul>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Note :</strong> Vous continuerez à recevoir les emails importants concernant vos commandes et votre compte.
                    </div>

                    <form method="POST" action="{{ route('newsletter.desabonnement.process', $token) }}">
                        @csrf
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="fas fa-unsubscribe me-2"></i>
                                Confirmer le désabonnement
                            </button>
                            <a href="{{ route('client.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Annuler et retourner au dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection