@extends('layouts.franchise')

@section('title', 'Commandes Clients')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Commandes Clients - {{ $franchise->nom_entreprise }}
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-outline-secondary btn-sm me-2" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-1"></i> Actualiser
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                        <i class="fas fa-filter me-1"></i> Filtres
                    </button>
                </div>
            </div>
            
            <!-- Filtres -->
            <div class="collapse mb-3" id="filterCollapse">
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('franchise.commandes-clients.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select name="statut" id="statut" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                                <option value="en_preparation" {{ request('statut') == 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                                <option value="prete" {{ request('statut') == 'prete' ? 'selected' : '' }}>Prête</option>
                                <option value="recuperee" {{ request('statut') == 'recuperee' ? 'selected' : '' }}>Récupérée</option>
                                <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="camion_id" class="form-label">Camion</label>
                            <select name="camion_id" id="camion_id" class="form-select">
                                <option value="">Tous les camions</option>
                                @foreach($camions as $camion)
                                    <option value="{{ $camion->id }}" {{ request('camion_id') == $camion->id ? 'selected' : '' }}>
                                        {{ $camion->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_debut" class="form-label">Du</label>
                            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ request('date_debut') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_fin" class="form-label">Au</label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ request('date_fin') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                            <a href="{{ route('franchise.commandes-clients.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card-body border-bottom">
                <div class="row text-center">
                    <div class="col-md-2">
                        <div class="info-box bg-info">
                            <div class="info-box-content">
                                <span class="info-box-text">Total</span>
                                <span class="info-box-number">{{ $stats['total'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-box bg-warning">
                            <div class="info-box-content">
                                <span class="info-box-text">En attente</span>
                                <span class="info-box-number">{{ $stats['en_attente'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-box bg-primary">
                            <div class="info-box-content">
                                <span class="info-box-text">En préparation</span>
                                <span class="info-box-number">{{ $stats['en_preparation'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-box bg-success">
                            <div class="info-box-content">
                                <span class="info-box-text">Prêtes</span>
                                <span class="info-box-number">{{ $stats['prete'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-box bg-secondary">
                            <div class="info-box-content">
                                <span class="info-box-text">Aujourd'hui</span>
                                <span class="info-box-number">{{ $stats['aujourd_hui'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des commandes -->
            <div class="card-body">
                @if($commandes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>N° Commande</th>
                                    <th>Client</th>
                                    <th>Camion</th>
                                    <th>Date retrait</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commandes as $commande)
                                    <tr>
                                        <td>
                                            <strong>#{{ $commande->numero_commande }}</strong><br>
                                            <small class="text-muted">{{ $commande->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $commande->client->prenom }} {{ $commande->client->nom }}</strong><br>
                                            <small class="text-muted">{{ $commande->client->email }}</small>
                                        </td>
                                        <td>
                                            <i class="fas fa-truck text-primary me-1"></i>
                                            {{ $commande->camion->nom }}
                                        </td>
                                        <td>
                                            @if($commande->date_retrait && $commande->heure_retrait)
                                                <strong>{{ \Carbon\Carbon::parse($commande->date_retrait)->format('d/m/Y') }}</strong><br>
                                                <small>{{ $commande->heure_retrait }}</small>
                                            @else
                                                <span class="text-muted">Non définie</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ number_format($commande->montant_final, 2) }}€</strong><br>
                                            <small class="text-muted">{{ $commande->items->count() }} article(s)</small>
                                        </td>
                                        <td>
                                            @php
                                                $statusConfig = [
                                                    'en_attente' => ['class' => 'badge bg-warning', 'text' => 'En attente'],
                                                    'confirmee' => ['class' => 'badge bg-info', 'text' => 'Confirmée'],
                                                    'en_preparation' => ['class' => 'badge bg-primary', 'text' => 'En préparation'],
                                                    'prete' => ['class' => 'badge bg-success', 'text' => 'Prête'],
                                                    'recuperee' => ['class' => 'badge bg-secondary', 'text' => 'Récupérée'],
                                                    'annulee' => ['class' => 'badge bg-danger', 'text' => 'Annulée']
                                                ];
                                                $status = $statusConfig[$commande->statut] ?? $statusConfig['en_attente'];
                                            @endphp
                                            <span class="{{ $status['class'] }}">{{ $status['text'] }}</span>
                                            <br>
                                            @if($commande->statut_paiement === 'paye')
                                                <small class="text-success"><i class="fas fa-check me-1"></i>Payé</small>
                                            @else
                                                <small class="text-warning"><i class="fas fa-clock me-1"></i>En attente</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <!-- Bouton détails toujours visible -->
                                                <a href="{{ route('franchise.commandes-clients.show', $commande) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Voir détails">
                                                    <i class="fas fa-eye me-1"></i>Détails
                                                </a>
                                                
                                                <!-- Debug: Afficher le statut et les conditions -->
                                                <small class="text-muted">Statut: {{ $commande->statut }}</small>
                                                
                                                @php
                                                    $statutsSuivants = $commande->getStatutsSuivantsAutorises();
                                                @endphp
                                                
                                                @if(!empty($statutsSuivants))
                                                    <div class="mt-1">
                                                        <small class="text-success">✅ Actions autorisées:</small>
                                                        
                                                        @foreach($statutsSuivants as $statutSuivant)
                                                            @php
                                                                $boutonConfig = [
                                                                    'confirmee' => ['class' => 'btn-success', 'icon' => 'fas fa-check', 'text' => 'Confirmer'],
                                                                    'en_preparation' => ['class' => 'btn-primary', 'icon' => 'fas fa-utensils', 'text' => 'Préparer'],
                                                                    'prete' => ['class' => 'btn-warning', 'icon' => 'fas fa-bell', 'text' => 'Prête'],
                                                                    'recuperee' => ['class' => 'btn-secondary', 'icon' => 'fas fa-check-double', 'text' => 'Récupérée'],
                                                                    'annulee' => ['class' => 'btn-danger', 'icon' => 'fas fa-times', 'text' => 'Annuler']
                                                                ];
                                                                $config = $boutonConfig[$statutSuivant] ?? ['class' => 'btn-outline-secondary', 'icon' => 'fas fa-question', 'text' => $statutSuivant];
                                                            @endphp
                                                            
                                                            <form method="POST" action="{{ route('franchise.commandes-clients.update-status', $commande) }}" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="statut" value="{{ $statutSuivant }}">
                                                                <button type="submit" class="btn btn-sm {{ $config['class'] }} w-100 mb-1" title="{{ $config['text'] }}">
                                                                    <i class="{{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                                                </button>
                                                            </form>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <small class="text-muted">🏁 Statut final "{{ $commande->statut }}"</small>
                                                @endif
                                                
                                                <!-- Bouton pour marquer comme payé (espèces seulement) -->
                                                @if($commande->peutMarquerPaye())
                                                    <div class="mt-1">
                                                        <small class="text-info">💰 Paiement espèces:</small>
                                                        <form method="POST" action="{{ route('franchise.commandes-clients.update-payment', $commande) }}" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="statut_paiement" value="paye">
                                                            <button type="submit" class="btn btn-sm btn-outline-success w-100 mb-1" 
                                                                    onclick="return confirm('Confirmer que ce paiement en espèces a été reçu ?')"
                                                                    title="Marquer comme payé">
                                                                <i class="fas fa-money-bills me-1"></i>Payé
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $commandes->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5>Aucune commande trouvée</h5>
                        <p class="text-muted">
                            @if(request()->hasAny(['statut', 'camion_id', 'date_debut', 'date_fin']))
                                Aucune commande ne correspond aux filtres appliqués.
                            @else
                                Vous n'avez encore reçu aucune commande client.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Auto-refresh toutes les 30 secondes pour les nouvelles commandes
setInterval(function() {
    if (document.querySelector('.badge.bg-warning')) {
        location.reload();
    }
}, 30000);

// Confirmation avant changement de statut
document.addEventListener('DOMContentLoaded', function() {
    const statusForms = document.querySelectorAll('form[action*="update-status"]');
    
    statusForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const statutInput = form.querySelector('input[name="statut"]');
            const statut = statutInput.value;
            
            const statusTexts = {
                'confirmee': 'confirmer cette commande',
                'en_preparation': 'mettre cette commande en préparation',
                'prete': 'marquer cette commande comme prête',
                'recuperee': 'marquer cette commande comme récupérée',
                'annulee': 'annuler cette commande'
            };
            
            const message = statusTexts[statut] || 'modifier le statut de cette commande';
            
            if (!confirm(`Êtes-vous sûr de vouloir ${message} ?`)) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection