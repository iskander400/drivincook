@extends('layouts.app')

@section('title', 'Mon espace')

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
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .action-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        text-decoration: none;
        transition: all 0.3s ease;
        display: block;
        height: 100%;
    }
    
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        text-decoration: none;
    }
    
    .quick-order-btn {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        border: none;
        border-radius: 50px;
        padding: 15px 30px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }
    
    .quick-order-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        color: white;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
    }
    
    .minimal-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('content')
<div class="client-container">
    <div class="container">
        <!-- Section d'accueil 👋-->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">Bonjour {{ $client->prenom }} ! </h1>
                    <p class="lead mb-4 opacity-90">Prêt pour votre prochaine commande gourmande ?</p>
                    <button class="quick-order-btn" onclick="window.location.href='{{ route('client.commande.etape1') }}'">
                        <i class="fas fa-truck me-2"></i>Commander maintenant
                    </button>
                </div>
                <div class="col-lg-4 text-end d-none d-lg-block">
                    <i class="fas fa-utensils" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>

        <!-- Statistiques rapides -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-1">{{ $stats['total_commandes'] }}</h3>
                    <p class="text-muted mb-0">Commandes total</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-1">{{ $stats['commandes_mois'] }}</h3>
                    <p class="text-muted mb-0">Ce mois-ci</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-1">{{ $stats['points_fidelite'] }}</h3>
                    <p class="text-muted mb-0">Points fidélité</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-1">{{ number_format($stats['montant_total'], 0) }}€</h3>
                    <p class="text-muted mb-0">Total dépensé</p>
                </div>
            </div>
        </div>

        <!-- Actions principales -->
        <h2 class="section-title">Que souhaitez-vous faire ?</h2>
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="{{ route('client.commande.etape1') }}" class="action-card text-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Nouvelle commande</h5>
                    <p class="text-muted mb-0">Découvrez nos food trucks</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="{{ route('client.commandes') }}" class="action-card text-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto">
                        <i class="fas fa-history"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Mes commandes</h5>
                    <p class="text-muted mb-0">Historique et suivi</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="{{ route('client.fidelite') }}" class="action-card text-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Ma fidélité</h5>
                    <p class="text-muted mb-0">Points et avantages</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="{{ route('client.profil') }}" class="action-card text-center">
                    <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Mon profil</h5>
                    <p class="text-muted mb-0">Informations personnelles</p>
                </a>
            </div>
        </div>

        <!-- Dernières commandes -->
        @if($dernieresCommandes->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="minimal-card">
                    <div class="card-header bg-transparent border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="section-title mb-0">
                                <i class="fas fa-clock me-2"></i>Dernières commandes
                            </h5>
                            <a href="{{ route('client.commandes') }}" class="btn btn-outline-primary btn-sm">
                                Voir tout
                            </a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        @foreach($dernieresCommandes->take(3) as $commande)
                            <div class="d-flex justify-content-between align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <div class="stat-icon bg-primary bg-opacity-10 text-primary" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                            <i class="fas fa-truck"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $commande->numero_commande }}</h6>
                                        <p class="text-muted mb-0 small">{{ $commande->camion->franchise->nom_entreprise ?? 'Food Truck' }}</p>
                                        <small class="text-muted">{{ $commande->created_at->format('d/m/Y à H:i') }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-1 fw-bold">{{ number_format($commande->montant_final, 2) }}€</h6>
                                    <span class="badge 
                                        @if($commande->statut === 'livree') bg-success
                                        @elseif($commande->statut === 'en_cours') bg-warning text-dark
                                        @elseif($commande->statut === 'confirmee') bg-info
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection