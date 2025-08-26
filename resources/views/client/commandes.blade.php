@extends('layouts.app')

@section('title', 'Mes commandes')

@section('styles')
<style>
    .client-container {
        background: #f8f9fa;
        min-height: 100vh;
        padding-top: 100px;
    }
    
    .page-header {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .commande-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
    }
    
    .commande-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .commande-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 1.5rem;
    }
    
    .item-row {
        padding: 1rem 0;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .item-row:last-child {
        border-bottom: none;
    }
    
    .btn-reorder {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        border-radius: 20px;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .btn-reorder:hover {
        transform: translateY(-1px);
        color: white;
        box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('content')
<div class="client-container">
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-2">Mes commandes</h1>
                    <p class="text-muted mb-0">Retrouvez l'historique de toutes vos commandes</p>
                </div>
                <div>
                    <a href="{{ route('client.commande.etape1') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Nouvelle commande
                    </a>
                </div>
            </div>
        </div>

        @if($commandes->count() > 0)
            @foreach($commandes as $commande)
                <div class="commande-card">
                    <!-- En-tête de commande -->
                    <div class="commande-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-1">Commande {{ $commande->numero_commande }}</h5>
                                <p class="mb-0 opacity-90">{{ $commande->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div class="col-md-3 text-md-center mt-2 mt-md-0">
                                <span class="status-badge 
                                    @if($commande->statut === 'livree') bg-success
                                    @elseif($commande->statut === 'en_cours') bg-warning text-dark
                                    @elseif($commande->statut === 'confirmee') bg-info
                                    @elseif($commande->statut === 'annulee') bg-danger
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                </span>
                            </div>
                            <div class="col-md-3 text-md-end mt-2 mt-md-0">
                                <h4 class="mb-0 fw-bold">{{ number_format($commande->montant_final, 2) }}€</h4>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Informations du camion -->
                        <div class="row align-items-center mb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2">
                                            <i class="fas fa-truck"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $commande->camion->franchise->nom_entreprise ?? 'Food Truck' }}</h6>
                                        <small class="text-muted">{{ $commande->lieu_retrait }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    Retrait: {{ \Carbon\Carbon::parse($commande->date_retrait)->format('d/m/Y') }} à {{ substr($commande->heure_retrait, 0, 5) }}
                                </small>
                            </div>
                        </div>

                        <!-- Articles commandés -->
                        @if($commande->items->count() > 0)
                            <div class="mb-3">
                                <h6 class="mb-3">Articles commandés:</h6>
                                @foreach($commande->items as $item)
                                    <div class="item-row">
                                        <div class="row align-items-center">
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <span class="badge bg-primary">{{ $item->quantite }}x</span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1">{{ $item->plat->getNom() }}</h6>
                                                        @if($item->notes_speciales)
                                                            <small class="text-muted">{{ $item->notes_speciales }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-md-center mt-1 mt-md-0">
                                                <span class="text-muted">{{ number_format($item->prix_unitaire, 2) }}€ / unité</span>
                                            </div>
                                            <div class="col-md-3 text-md-end mt-1 mt-md-0">
                                                <span class="fw-bold">{{ number_format($item->prix_total, 2) }}€</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Récapitulatif -->
                        <div class="row justify-content-end">
                            <div class="col-md-6">
                                <div class="bg-light rounded p-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sous-total:</span>
                                        <span>{{ number_format($commande->montant_total, 2) }}€</span>
                                    </div>
                                    @if($commande->montant_reduction > 0)
                                        <div class="d-flex justify-content-between mb-2 text-success">
                                            <span>Réduction fidélité:</span>
                                            <span>-{{ number_format($commande->montant_reduction, 2) }}€</span>
                                        </div>
                                    @endif
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total payé:</span>
                                        <span>{{ number_format($commande->montant_final, 2) }}€</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="row mt-3">
                            <div class="col-12 text-end">
                                @if($commande->statut === 'livree')
                                    <button class="btn-reorder me-2" onclick="reorderCommande({{ $commande->id }})">
                                        <i class="fas fa-redo me-1"></i>Recommander
                                    </button>
                                @endif
                                <button class="btn btn-outline-primary btn-sm" onclick="voirDetails({{ $commande->id }})">
                                    <i class="fas fa-eye me-1"></i>Détails
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            @if($commandes->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $commandes->links() }}
                </div>
            @endif
        @else
            <!-- État vide -->
            <div class="empty-state">
                <i class="fas fa-shopping-bag fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">Aucune commande pour le moment</h4>
                <p class="text-muted mb-4">Découvrez nos délicieux food trucks et passez votre première commande !</p>
                <a href="{{ route('client.commande.etape1') }}" class="btn btn-primary">
                    <i class="fas fa-truck me-2"></i>Commander maintenant
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function reorderCommande(commandeId) {
        if (confirm('Voulez-vous vraiment recommander les mêmes articles ?')) {
            // Logique pour recommander
            window.location.href = `{{ route('client.commande.etape1') }}?reorder=${commandeId}`;
        }
    }
    
    function voirDetails(commandeId) {
        // Logique pour voir les détails
        window.location.href = `{{ route('client.commandes') }}/${commandeId}`;
    }
</script>
@endsection