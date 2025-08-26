@extends('layouts.app')

@section('title', 'Nos événements')

@section('content')
<div class="container py-5">
    <!-- En-tête simple -->
    <div class="text-center mb-4">
        <h1 class="h2 text-primary mb-2">
            <i class="fas fa-calendar-alt me-2"></i>Nos événements
        </h1>
        <p class="text-muted">Découvrez nos prochaines activités</p>
    </div>

    <!-- Filtres simples -->
    @if($evenements->count() > 3)
    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <select class="form-select" name="type" onchange="this.form.submit()">
                    <option value="">Tous les événements</option>
                    <option value="degustation" {{ request('type') == 'degustation' ? 'selected' : '' }}>
                        Dégustations
                    </option>
                    <option value="achat_avantageux" {{ request('type') == 'achat_avantageux' ? 'selected' : '' }}>
                        Promotions
                    </option>
                    <option value="animation" {{ request('type') == 'animation' ? 'selected' : '' }}>
                        Animations
                    </option>
                </select>
            </form>
        </div>
    </div>
    @endif

    <!-- Liste des événements -->
    @if($evenements->count() > 0)
        <div class="row g-4">
            @foreach($evenements as $evenement)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <!-- Type et statut -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-primary">
                                    {{ $evenement->type_evenement_libelle }}
                                </span>
                                @if(in_array($evenement->id, $mesInscriptions))
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Inscrit
                                    </span>
                                @endif
                            </div>

                            <!-- Titre -->
                            <h5 class="card-title text-dark mb-2">{{ $evenement->titre }}</h5>
                            
                            <!-- Description courte -->
                            <p class="card-text text-muted small mb-3">
                                {{ Str::limit($evenement->description, 80) }}
                            </p>

                            <!-- Infos essentielles -->
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-calendar text-primary me-2 small"></i>
                                    <span class="small">{{ $evenement->date_debut->format('d/m à H:i') }}</span>
                                </div>
                                
                                @if($evenement->lieu || $evenement->camion || $evenement->entrepot)
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="fas fa-map-marker-alt text-primary me-2 small"></i>
                                        <span class="small">
                                            @if($evenement->lieu)
                                                {{ Str::limit($evenement->lieu, 30) }}
                                            @elseif($evenement->camion)
                                                {{ $evenement->camion->nom }}
                                            @elseif($evenement->entrepot)
                                                {{ $evenement->entrepot->nom }}
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                <div class="d-flex align-items-center">
                                    @if($evenement->prix && $evenement->prix > 0)
                                        <i class="fas fa-euro-sign text-success me-2 small"></i>
                                        <span class="small fw-bold">{{ number_format($evenement->prix, 2) }}€</span>
                                    @else
                                        <i class="fas fa-gift text-success me-2 small"></i>
                                        <span class="small fw-bold text-success">Gratuit</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Promotion -->
                            @if($evenement->type_evenement === 'achat_avantageux' && ($evenement->reduction_pourcentage || $evenement->reduction_montant))
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded mb-3">
                                    <i class="fas fa-percent me-1"></i>
                                    <small class="fw-bold">
                                        @if($evenement->reduction_pourcentage)
                                            -{{ $evenement->reduction_pourcentage }}%
                                        @elseif($evenement->reduction_montant)
                                            -{{ $evenement->reduction_montant }}€
                                        @endif
                                    </small>
                                </div>
                            @endif
                        </div>

                        <div class="card-footer bg-transparent border-0 pt-0">
                            <a href="{{ route('client.evenements.show', $evenement) }}" 
                               class="btn btn-outline-primary btn-sm w-100">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination simple -->
        @if($evenements->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $evenements->appends(request()->query())->simplePaginate() }}
        </div>
        @endif
    @else
        <!-- Message si aucun événement -->
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <h4 class="h5 text-muted mb-2">Aucun événement programmé</h4>
            <p class="text-muted small">
                Revenez bientôt pour découvrir nos prochaines activités !
            </p>
        </div>
    @endif

    <!-- Invitation à créer un compte (pour les non-connectés) -->
    @guest('client')
        @if($evenements->count() > 0)
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <div class="card bg-light border-0">
                    <div class="card-body text-center py-4">
                        <h6 class="text-primary mb-2">
                            <i class="fas fa-star me-1"></i>Inscrivez-vous aux événements !
                        </h6>
                        <p class="small text-muted mb-3">
                            Créez votre compte pour vous inscrire et recevoir nos offres exclusives.
                        </p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('client.register') }}" class="btn btn-primary btn-sm">
                                S'inscrire
                            </a>
                            <a href="{{ route('client.login') }}" class="btn btn-outline-primary btn-sm">
                                Se connecter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endguest
</div>
@endsection