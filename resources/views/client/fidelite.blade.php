@extends('layouts.app')

@section('title', 'Ma carte fidélité')

@section('styles')
<style>
    .client-container {
        background: #f8f9fa;
        min-height: 100vh;
        padding-top: 100px;
    }
    
    .fidelite-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 2.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .fidelite-card::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    
    .fidelite-card::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    
    .points-circle {
        width: 120px;
        height: 120px;
        border: 3px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        margin: 0 auto 1.5rem;
        position: relative;
        z-index: 1;
    }
    
    .points-number {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }
    
    .points-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }
    
    .niveau-progress {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }
    
    .niveau-progress-bar {
        background: white;
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }
    
    .info-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .benefit-item {
        padding: 1rem;
        border-radius: 10px;
        background: #f8f9fa;
        margin-bottom: 1rem;
        border-left: 4px solid #667eea;
    }
    
    .benefit-item:last-child {
        margin-bottom: 0;
    }
    
    .transaction-item {
        padding: 1rem 0;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .transaction-item:last-child {
        border-bottom: none;
    }
    
    .level-badge {
        background: rgba(255,255,255,0.2);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        position: relative;
        z-index: 1;
    }
</style>
@endsection

@section('content')
<div class="client-container">
    <div class="container">
        @if($carteFidelite)
            <!-- Carte fidélité principale -->
            <div class="fidelite-card">
                <div class="row align-items-center">
                    <div class="col-lg-4 text-center">
                        <div class="points-circle">
                            <div class="points-number">{{ $carteFidelite->points_disponibles }}</div>
                            <div class="points-label">points</div>
                        </div>
                        <span class="level-badge">{{ ucfirst($carteFidelite->niveau_fidelite) }}</span>
                    </div>
                    <div class="col-lg-8 mt-4 mt-lg-0">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="opacity-75 mb-1">Numéro de carte</h6>
                                <h5 class="mb-0 fw-bold">{{ $carteFidelite->numero_carte }}</h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="opacity-75 mb-1">Membre depuis</h6>
                                <h5 class="mb-0 fw-bold">{{ $carteFidelite->created_at->format('m/Y') }}</h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="opacity-75 mb-1">Points cumulés</h6>
                                <h5 class="mb-0 fw-bold">{{ $carteFidelite->points_cumules }}</h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="opacity-75 mb-1">Points utilisés</h6>
                                <h5 class="mb-0 fw-bold">{{ $carteFidelite->points_utilises }}</h5>
                            </div>
                        </div>
                        
                        <!-- Progression vers le niveau suivant -->
                        @php
                            $niveauActuel = $carteFidelite->niveau_fidelite;
                            $pointsPourProchainNiveau = match($niveauActuel) {
                                'bronze' => 500,
                                'argent' => 1000,
                                'or' => 2000,
                                default => 0
                            };
                            $progressPourcent = $pointsPourProchainNiveau > 0 ? min(100, ($carteFidelite->points_cumules / $pointsPourProchainNiveau) * 100) : 100;
                        @endphp
                        
                        @if($pointsPourProchainNiveau > 0)
                            <div class="mt-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="opacity-75">Progression vers {{ $niveauActuel === 'bronze' ? 'Argent' : ($niveauActuel === 'argent' ? 'Or' : 'Platinum') }}</small>
                                    <small class="opacity-75">{{ $carteFidelite->points_cumules }}/{{ $pointsPourProchainNiveau }}</small>
                                </div>
                                <div class="niveau-progress">
                                    <div class="niveau-progress-bar" style="width: {{ $progressPourcent }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Comment utiliser mes points -->
                <div class="col-lg-6 mb-4">
                    <div class="info-card">
                        <h5 class="mb-3">
                            <i class="fas fa-lightbulb me-2 text-warning"></i>Comment utiliser mes points ?
                        </h5>
                        <div class="benefit-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Réduction immédiate</h6>
                                    <small class="text-muted">10 points = 1€ de réduction</small>
                                </div>
                                <i class="fas fa-euro-sign text-success"></i>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Réduction maximale</h6>
                                    <small class="text-muted">20% du montant total</small>
                                </div>
                                <i class="fas fa-percentage text-info"></i>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Utilisation automatique</h6>
                                    <small class="text-muted">Lors du paiement</small>
                                </div>
                                <i class="fas fa-magic text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Avantages par niveau -->
                <div class="col-lg-6 mb-4">
                    <div class="info-card">
                        <h5 class="mb-3">
                            <i class="fas fa-crown me-2 text-warning"></i>Avantages par niveau
                        </h5>
                        <div class="benefit-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 text-warning">🥉 Bronze</h6>
                                    <small class="text-muted">1 point par € dépensé</small>
                                </div>
                                <small class="text-muted">0-499 pts</small>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 text-secondary">🥈 Argent</h6>
                                    <small class="text-muted">1.5 points par € dépensé</small>
                                </div>
                                <small class="text-muted">500-999 pts</small>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 text-warning">🥇 Or</h6>
                                    <small class="text-muted">2 points par € dépensé</small>
                                </div>
                                <small class="text-muted">1000+ pts</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historique des transactions -->
            @if($historiqueTransactions && $historiqueTransactions->count() > 0)
                <div class="info-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Historique des points
                        </h5>
                        <small class="text-muted">{{ $historiqueTransactions->count() }} transactions</small>
                    </div>
                    
                    @foreach($historiqueTransactions->take(10) as $transaction)
                        <div class="transaction-item">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h6 class="mb-1">Commande {{ $transaction->numero_commande ?? '#' . $transaction->id }}</h6>
                                    <small class="text-muted">{{ $transaction->created_at->format('d/m/Y à H:i') }}</small>
                                </div>
                                <div class="col-md-3 text-md-center mt-1 mt-md-0">
                                    <span class="badge bg-light text-dark">{{ number_format($transaction->montant_final, 2) }}€</span>
                                </div>
                                <div class="col-md-3 text-md-end mt-1 mt-md-0">
                                    <span class="fw-bold text-success">
                                        +{{ $transaction->points_fidelite_gagnes }} points
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        @else
            <!-- Pas encore de carte fidélité -->
            <div class="info-card text-center py-5">
                <i class="fas fa-gift fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">Votre carte fidélité est en préparation</h4>
                <p class="text-muted mb-4">
                    Votre carte de fidélité sera automatiquement créée lors de votre première commande.
                    <br>Commencez dès maintenant à cumuler des points !
                </p>
                <a href="{{ route('client.commande.etape1') }}" class="btn btn-primary">
                    <i class="fas fa-truck me-2"></i>Passer ma première commande
                </a>
            </div>
        @endif
    </div>
</div>
@endsection