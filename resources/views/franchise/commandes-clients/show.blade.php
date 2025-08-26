@extends('layouts.franchise')

@section('title', 'Détails de la commande #' . $commandeClient->numero_commande)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        Commande #{{ $commandeClient->numero_commande }}
                    </h3>
                    <small class="text-muted">
                        Passée le {{ $commandeClient->created_at->locale('fr')->translatedFormat('l j F Y à H:i') }}
                    </small>
                </div>
                <div>
                    @php
                        $statusConfig = [
                            'en_attente' => ['class' => 'badge bg-warning', 'icon' => 'fas fa-clock', 'text' => 'En attente'],
                            'confirmee' => ['class' => 'badge bg-info', 'icon' => 'fas fa-check-circle', 'text' => 'Confirmée'],
                            'en_preparation' => ['class' => 'badge bg-primary', 'icon' => 'fas fa-utensils', 'text' => 'En préparation'],
                            'prete' => ['class' => 'badge bg-success', 'icon' => 'fas fa-bell', 'text' => 'Prête'],
                            'recuperee' => ['class' => 'badge bg-secondary', 'icon' => 'fas fa-check-double', 'text' => 'Récupérée'],
                            'annulee' => ['class' => 'badge bg-danger', 'icon' => 'fas fa-times-circle', 'text' => 'Annulée']
                        ];
                        $status = $statusConfig[$commandeClient->statut] ?? $statusConfig['en_attente'];
                    @endphp
                    <span class="{{ $status['class'] }} fs-6 me-2">
                        <i class="{{ $status['icon'] }} me-1"></i>
                        {{ $status['text'] }}
                    </span>
                    <a href="{{ route('franchise.commandes-clients.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <!-- Informations client -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Informations client
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-box p-3 bg-light rounded">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="fas fa-user-circle me-2"></i>Client
                            </h6>
                            <p class="mb-1 fw-bold">{{ $commandeClient->client->prenom }} {{ $commandeClient->client->nom }}</p>
                            <p class="mb-1 small text-muted">
                                <i class="fas fa-envelope me-1"></i>{{ $commandeClient->client->email }}
                            </p>
                            @if($commandeClient->client->telephone)
                                <p class="mb-0 small text-muted">
                                    <i class="fas fa-phone me-1"></i>{{ $commandeClient->client->telephone }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box p-3 bg-light rounded">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="fas fa-calendar-check me-2"></i>Retrait prévu
                            </h6>
                            <p class="mb-1 fw-bold">
                                {{ \Carbon\Carbon::parse($commandeClient->date_retrait)->locale('fr')->translatedFormat('l j F Y') }}
                            </p>
                            <p class="mb-1 small text-muted">
                                <i class="fas fa-clock me-1"></i>{{ $commandeClient->heure_retrait }}
                            </p>
                            <p class="mb-0 small text-muted">
                                <i class="fas fa-truck me-1"></i>{{ $commandeClient->camion->nom }} - 
                                {{ $commandeClient->type_retrait === 'retrait_camion' ? 'Retrait sur place' : 'Livraison' }}
                            </p>
                        </div>
                    </div>
                </div>

                @if($commandeClient->notes_client)
                <div class="mt-3">
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="fas fa-sticky-note me-2"></i>Notes du client
                        </h6>
                        <p class="mb-0">{{ $commandeClient->notes_client }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Articles commandés -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shopping-bag me-2"></i>
                    Articles commandés ({{ $commandeClient->items->count() }})
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead class="table-light">
                            <tr>
                                <th>Plat</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($commandeClient->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div class="fw-bold">{{ $item->plat->getNom() }}</div>
                                                @if($item->plat->description)
                                                    <small class="text-muted">{{ Str::limit($item->plat->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item->prix_unitaire, 2) }}€</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item->quantite }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($item->prix_total, 2) }}€</strong>
                                    </td>
                                    <td>
                                        @if($item->notes_speciales)
                                            <span class="text-info" title="{{ $item->notes_speciales }}">
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Gestion du statut -->
        @php
            $statutsSuivantsAutorises = $commandeClient->getStatutsSuivantsAutorises();
        @endphp
        
        @if(!empty($statutsSuivantsAutorises))
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tasks me-2"></i>Gestion du statut
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Statut actuel:</strong> {{ $commandeClient->statut }}
                    <br>
                    <strong>Transitions autorisées:</strong> {{ implode(', ', $statutsSuivantsAutorises) }}
                </div>
                
                <form method="POST" action="{{ route('franchise.commandes-clients.update-status', $commandeClient) }}">
                    @csrf
                    @method('PATCH')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <label for="statut" class="form-label">Nouveau statut</label>
                            <select name="statut" id="statut" class="form-select" required>
                                <option value="">-- Choisir une action --</option>
                                @foreach($statutsSuivantsAutorises as $statutSuivant)
                                    @php
                                        $statusLabels = [
                                            'confirmee' => 'Confirmer la commande',
                                            'en_preparation' => 'Mettre en préparation',
                                            'prete' => 'Marquer comme prête',
                                            'recuperee' => 'Marquer comme récupérée',
                                            'annulee' => 'Annuler la commande'
                                        ];
                                        $label = $statusLabels[$statutSuivant] ?? ucfirst(str_replace('_', ' ', $statutSuivant));
                                    @endphp
                                    <option value="{{ $statutSuivant }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-12">
                            <label for="notes_interne" class="form-label">Notes internes (optionnel)</label>
                            <textarea name="notes_interne" id="notes_interne" class="form-control" rows="3" 
                                      placeholder="Ajoutez une note interne pour cette commande...">{{ $commandeClient->notes_interne }}</textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-flag-checkered fa-3x text-muted mb-3"></i>
                <h5>Statut final</h5>
                <p class="text-muted">
                    Cette commande a atteint son statut final: <strong>{{ $commandeClient->statut }}</strong>
                    <br>Aucune modification de statut n'est possible.
                </p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Résumé financier -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calculator me-2"></i>Résumé financier
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Sous-total:</span>
                    <span>{{ number_format($commandeClient->montant_total, 2) }}€</span>
                </div>

                @if($commandeClient->montant_reduction > 0)
                <div class="d-flex justify-content-between mb-2 text-success">
                    <span>Réduction fidélité:</span>
                    <span>-{{ number_format($commandeClient->montant_reduction, 2) }}€</span>
                </div>
                @endif

                <div class="d-flex justify-content-between mb-2">
                    <span>Frais de livraison:</span>
                    <span class="text-success">Gratuit</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <strong>Total:</strong>
                    <strong class="text-success fs-5">{{ number_format($commandeClient->montant_final, 2) }}€</strong>
                </div>

                <div class="small text-muted">
                    Mode de paiement: 
                    @if($commandeClient->mode_paiement === 'carte')
                        <i class="fas fa-credit-card me-1"></i>Carte bancaire
                    @elseif($commandeClient->mode_paiement === 'paypal')
                        <i class="fab fa-paypal me-1"></i>PayPal
                    @else
                        <i class="fas fa-money-bills me-1"></i>Espèces
                    @endif
                </div>

                @if($commandeClient->statut_paiement === 'paye')
                    <div class="mt-2">
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>Paiement confirmé
                        </span>
                    </div>
                @else
                    <div class="mt-2">
                        <span class="badge bg-warning">
                            <i class="fas fa-clock me-1"></i>Paiement en attente
                        </span>
                        @if($commandeClient->peutMarquerPaye())
                            <div class="mt-2">
                                <form method="POST" action="{{ route('franchise.commandes-clients.update-payment', $commandeClient) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut_paiement" value="paye">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirmer que ce paiement en espèces a été reçu ?')">
                                        <i class="fas fa-money-bills me-1"></i>Marquer comme payé
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Chronologie -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Chronologie
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon bg-success">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Commande créée</h6>
                            <small class="text-muted">{{ $commandeClient->created_at->locale('fr')->translatedFormat('j F Y à H:i') }}</small>
                        </div>
                    </div>

                    @if($commandeClient->date_confirmation)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-info">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Commande confirmée</h6>
                            <small class="text-muted">{{ $commandeClient->date_confirmation->locale('fr')->translatedFormat('j F Y à H:i') }}</small>
                        </div>
                    </div>
                    @endif

                    @if($commandeClient->date_preparation)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-primary">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Préparation commencée</h6>
                            <small class="text-muted">{{ $commandeClient->date_preparation->locale('fr')->translatedFormat('j F Y à H:i') }}</small>
                        </div>
                    </div>
                    @endif

                    @if($commandeClient->date_pret)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-success">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Commande prête</h6>
                            <small class="text-muted">{{ $commandeClient->date_pret->locale('fr')->translatedFormat('j F Y à H:i') }}</small>
                        </div>
                    </div>
                    @endif

                    @if($commandeClient->date_recuperation)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-secondary">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Commande récupérée</h6>
                            <small class="text-muted">{{ $commandeClient->date_recuperation->locale('fr')->translatedFormat('j F Y à H:i') }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Notes internes -->
        @if($commandeClient->notes_interne)
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard me-2"></i>Notes internes
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $commandeClient->notes_interne }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
.info-box {
    border-left: 4px solid #007bff;
}

.timeline {
    position: relative;
    padding: 0;
}

.timeline-item {
    position: relative;
    padding: 0 0 20px 50px;
    border-left: 2px solid #e9ecef;
}

.timeline-item:last-child {
    border-left: none;
}

.timeline-icon {
    position: absolute;
    left: -12px;
    top: 0;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: white;
}

.timeline-content h6 {
    margin-bottom: 4px;
    font-size: 14px;
}

.timeline-content small {
    font-size: 12px;
}
</style>
@endsection