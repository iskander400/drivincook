@extends('layouts.franchise')

@section('title', 'Mes Factures')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mes Factures</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <!-- <form action="{{ route('franchise.factures.generer-redevances') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary" onclick="return confirm('Générer la facture de redevance pour le mois dernier ?')">
                    <i class="fas fa-calculator me-2"></i>Générer redevance mensuelle
                </button>
            </form> -->
        </div>
    </div>

    <!-- Statistiques des factures -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total factures
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['total_factures'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En attente
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['factures_en_attente'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                En retard
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['factures_en_retard'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Montant payé
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['montant_paye'], 2) }}€</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Montant dû en alerte -->
    @if($stats['montant_du'] > 0)
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Montant à payer : {{ number_format($stats['montant_du'], 2) }}€</strong>
            <small class="d-block">Vous avez {{ $stats['factures_en_attente'] }} facture(s) en attente de paiement.</small>
        </div>
    @endif

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filtrer les factures</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="">Tous les types</option>
                        <option value="commande" {{ request('type') === 'commande' ? 'selected' : '' }}>Factures de commandes</option>
                        <option value="redevance" {{ request('type') === 'redevance' ? 'selected' : '' }}>Factures de redevances</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="payee" {{ request('statut') === 'payee' ? 'selected' : '' }}>Payée</option>
                        <option value="en_retard" {{ request('statut') === 'en_retard' ? 'selected' : '' }}>En retard</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('franchise.factures.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des factures -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Historique des factures</h6>
        </div>
        <div class="card-body">
            @if($factures->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>N° Facture</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Échéance</th>
                                <th>Montant TTC</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($factures as $facture)
                                <tr class="{{ $facture->isEnRetard() ? 'table-danger' : '' }}">
                                    <td>
                                        <a href="{{ route('franchise.factures.show', $facture) }}" class="text-decoration-none">
                                            {{ $facture->numero_facture }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($facture->type === 'commande')
                                            <span class="badge bg-info">Commande</span>
                                            @if($facture->commande)
                                                <small class="text-muted d-block">{{ $facture->commande->numero_commande }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Redevance {{ $facture->pourcentage_redevance }}%</span>
                                            <small class="text-muted d-block">{{ $facture->mois }}/{{ $facture->annee }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $facture->date_echeance->format('d/m/Y') }}
                                        @if($facture->isEnRetard())
                                            <small class="text-danger d-block">
                                                <i class="fas fa-exclamation-triangle"></i> En retard
                                            </small>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold">{{ number_format($facture->montant_ttc, 2) }}€</td>
                                    <td>
                                        @switch($facture->statut)
                                            @case('en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('payee')
                                                <span class="badge bg-success">Payée</span>
                                                @if($facture->date_paiement)
                                                    <small class="text-muted d-block">{{ $facture->date_paiement->format('d/m/Y') }}</small>
                                                @endif
                                                @break
                                            @case('en_retard')
                                                <span class="badge bg-danger">En retard</span>
                                                @break
                                            @case('annulee')
                                                <span class="badge bg-secondary">Annulée</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('franchise.factures.show', $facture) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($facture->statut === 'en_attente')
                                                <a href="{{ route('franchise.factures.paiement', $facture) }}" class="btn btn-sm btn-success" title="Payer en ligne">
                                                    <i class="fas fa-credit-card"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-success" onclick="marquerPayee({{ $facture->id }})" title="Marquer comme payée">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            @endif
                                            <!-- <a href="{{ route('franchise.factures.pdf', $facture) }}" class="btn btn-sm btn-outline-secondary" title="Télécharger PDF">
                                                <i class="fas fa-download"></i>
                                            </a> -->
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{ $factures->links() }}
            @else
                <div class="text-center py-4">
                    <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucune facture trouvée</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal pour marquer comme payée -->
    <div class="modal fade" id="modalPaiement" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Marquer la facture comme payée</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formPaiement" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Mode de paiement</label>
                            <select name="mode_paiement" class="form-control" required>
                                <option value="">Choisir un mode</option>
                                <option value="virement">Virement bancaire</option>
                                <option value="carte">Carte bancaire</option>
                                <option value="prelevement">Prélèvement automatique</option>
                                <option value="cheque">Chèque</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Référence de paiement (optionnel)</label>
                            <input type="text" name="reference_paiement" class="form-control" placeholder="N° de transaction, référence...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Confirmer le paiement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function marquerPayee(factureId) {
    const modal = new bootstrap.Modal(document.getElementById('modalPaiement'));
    const form = document.getElementById('formPaiement');
    form.action = `/franchise/factures/${factureId}/payer`;
    modal.show();
}
</script>
@endsection