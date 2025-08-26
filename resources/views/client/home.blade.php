@extends('layouts.app')

@section('title', 'Trouvez votre camion DrivnCook')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card bg-gradient text-white text-center" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); border: none; border-radius: 15px;">
                <div class="card-body py-5">
                    <h1 class="display-4 fw-bold mb-3">
                        <i class="fas fa-truck me-3"></i>DrivnCook
                    </h1>
                    <p class="lead mb-4">Découvrez les meilleurs food trucks dans votre région !</p>
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <form class="d-inline-block" onsubmit="rechercherCamions(event)">
                            <div class="input-group input-group-lg">
                                <input type="text" class="form-control" id="searchInputHero" placeholder="Rechercher par ville ou adresse..." style="min-width: 350px;">
                                <button type="submit" class="btn btn-outline-light">
                                    <i class="fas fa-search me-1"></i>Rechercher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100" style="border: none; border-radius: 15px;">
                <div class="card-body">
                    <div class="text-primary mb-3">
                        <i class="fas fa-truck fa-3x"></i>
                    </div>
                    <h3 class="fw-bold text-primary">{{ $stats['total_camions'] }}</h3>
                    <p class="text-muted mb-0">Camions actifs</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100" style="border: none; border-radius: 15px;">
                <div class="card-body">
                    <div class="text-success mb-3">
                        <i class="fas fa-store fa-3x"></i>
                    </div>
                    <h3 class="fw-bold text-success">{{ $stats['franchises_actives'] }}</h3>
                    <p class="text-muted mb-0">Franchises partenaires</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100" style="border: none; border-radius: 15px;">
                <div class="card-body">
                    <div class="text-warning mb-3">
                        <i class="fas fa-map-marker-alt fa-3x"></i>
                    </div>
                    <h3 class="fw-bold text-warning">{{ $stats['villes_couvertes'] }}</h3>
                    <p class="text-muted mb-0">Villes couvertes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    @if(request()->has('ville'))
    <div class="row mb-4">
        <div class="col-12">
            <div class="card" style="border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">
                                <i class="fas fa-filter me-2"></i>Recherche active :
                                <span class="badge bg-primary ms-2">{{ request()->ville }}</span>
                            </h6>
                        </div>
                        <a href="{{ route('client.home') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>Voir tous les camions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Liste des camions -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-truck me-2"></i>
                @if(request()->has('ville'))
                    Camions trouvés ({{ $camions->count() }})
                @else
                    Nos camions disponibles ({{ $camions->count() }})
                @endif
            </h2>
        </div>
    </div>

    @if($camions->count() > 0)
        <div class="row" id="camionsContainer">
            @foreach($camions as $camion)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card card-camion h-100" style="border: none; border-radius: 15px; overflow: hidden;">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fw-bold">
                                    {{ $camion->franchise->nom_entreprise ?? 'Food Truck' }}
                                </h5>
                                @if($camion->isOpenNow())
                                    <span class="badge badge-ouvert text-white px-3 py-2">
                                        <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>OUVERT
                                    </span>
                                @else
                                    <span class="badge badge-ferme text-white px-3 py-2">
                                        <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>FERMÉ
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="mb-3">
                                <p class="text-muted mb-1">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    {{ $camion->adresse_actuelle ?: $camion->ville_actuelle }}
                                </p>
                                <p class="text-muted mb-1">
                                    <i class="fas fa-clock me-2"></i>
                                    {{ substr($camion->heure_ouverture, 0, 5) }} - {{ substr($camion->heure_fermeture, 0, 5) }}
                                </p>
                                @if($camion->franchise && $camion->franchise->telephone)
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-phone me-2"></i>
                                        <a href="tel:{{ $camion->franchise->telephone }}" class="text-decoration-none text-muted">
                                            {{ $camion->franchise->telephone }}
                                        </a>
                                    </p>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                @if($camion->isOpenNow())
                                    <a href="{{ route('client.camion.show', $camion) }}" class="btn btn-primary flex-grow-1 me-2">
                                        <i class="fas fa-utensils me-2"></i>Voir le menu
                                    </a>
                                @else
                                    <button class="btn btn-outline-secondary flex-grow-1 me-2" disabled>
                                        <i class="fas fa-clock me-2"></i>Fermé
                                    </button>
                                @endif
                                
                                @if($camion->latitude && $camion->longitude)
                                    <button class="btn btn-outline-primary" onclick="voirSurCarte({{ $camion->latitude }}, {{ $camion->longitude }}, '{{ addslashes($camion->franchise->nom_entreprise ?? 'Food Truck') }}')">
                                        <i class="fas fa-map-marked-alt"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card text-center py-5" style="border: none; border-radius: 15px;">
                    <div class="card-body">
                        <div class="text-muted mb-4">
                            <i class="fas fa-search fa-4x"></i>
                        </div>
                        <h4 class="text-muted mb-3">Aucun camion trouvé</h4>
                        <p class="text-muted mb-4">
                            @if(request()->has('ville'))
                                Aucun camion trouvé pour "{{ request()->ville }}". Essayez une autre recherche.
                            @else
                                Il n'y a actuellement aucun camion en service. Revenez plus tard !
                            @endif
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            @if(request()->has('ville'))
                                <a href="{{ route('client.home') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-list me-2"></i>Voir tous les camions
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function voirSurCarte(lat, lng, nom) {
        // Ouvrir Google Maps avec les coordonnées
        const url = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}&query_place_id=${encodeURIComponent(nom)}`;
        window.open(url, '_blank');
    }

    // Fonction de recherche simplifiée
    function rechercherCamions(event) {
        event.preventDefault();
        const search = document.getElementById('searchInputHero').value;
        
        if (search.trim()) {
            const url = new URL(window.location.origin + '{{ route("client.home") }}');
            url.searchParams.set('ville', search);
            window.location.href = url.toString();
        }
    }

    // Auto-focus sur l'input de recherche si aucun camion trouvé
    @if($camions->count() == 0 && !request()->has('ville'))
        $(document).ready(function() {
            document.getElementById('searchInputHero').focus();
        });
    @endif
</script>
@endsection