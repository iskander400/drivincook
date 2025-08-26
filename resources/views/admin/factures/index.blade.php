@extends('layouts.admin')

@section('title', 'Gestion des Factures')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des Factures</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Imprimer
            </button>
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
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Factures payées
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['factures_payees'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Montant payé
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['montant_total_paye'], 2) }}€</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filtrer les factures</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="">Tous les types</option>
                        <option value="commande" {{ request('type') === 'commande' ? 'selected' : '' }}>Commandes</option>
                        <option value="redevance" {{ request('type') === 'redevance' ? 'selected' : '' }}>Redevances</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="payee" {{ request('statut') === 'payee' ? 'selected' : '' }}>Payée</option>
                        <option value="en_retard" {{ request('statut') === 'en_retard' ? 'selected' : '' }}>En retard</option>
                        <option value="annulee" {{ request('statut') === 'annulee' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Franchise</label>
                    <select name="franchise" class="form-control">
                        <option value="">Toutes les franchises</option>
                        @foreach($franchises as $franchise)
                            <option value="{{ $franchise->id }}" {{ request('franchise') == $franchise->id ? 'selected' : '' }}>
                                {{ $franchise->nom_entreprise }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.factures.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des factures -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des factures</h6>
        </div>
        <div class="card-body">
            @if($factures->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>N° Facture</th>
                                <th>Franchise</th>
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
                                        <a href="{{ route('admin.factures.show', $facture) }}" class="text-decoration-none">
                                            {{ $facture->numero_facture }}
                                        </a>
                                    </td>
                                    <td>
                                        <strong>{{ $facture->franchise->nom_entreprise }}</strong>
                                        <small class="text-muted d-block">{{ $facture->franchise->ville }}</small>
                                    </td>
                                    <td>
                                        @if($facture->type === 'commande')
                                            <span class="badge bg-info">Commande</span>
                                            @if($facture->commande)
                                                <small class="text-muted d-block">{{ $facture->commande->numero_commande }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Commission {{ $facture->pourcentage_redevance }}%</span>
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
                                            <a href="{{ route('admin.factures.show', $facture) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($facture->statut === 'en_attente')
                                                <button class="btn btn-sm btn-outline-success" onclick="marquerPayee({{ $facture->id }})" title="Marquer comme payée">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="annulerFacture({{ $facture->id }})" title="Annuler">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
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
                            <label class="form-label">Référence de paiement</label>
                            <input type="text" name="reference_paiement" class="form-control" placeholder="N° de transaction, référence...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes supplémentaires..."></textarea>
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

    <!-- Modal pour annuler -->
    <div class="modal fade" id="modalAnnulation" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Annuler la facture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formAnnulation" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Cette action est irréversible. Veuillez indiquer le motif de l'annulation.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Motif de l'annulation *</label>
                            <textarea name="motif" class="form-control" rows="3" required placeholder="Expliquez pourquoi cette facture est annulée..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Confirmer l'annulation</button>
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
    form.action = `/admin/factures/${factureId}/marquer-payee`;
    modal.show();
}

function annulerFacture(factureId) {
    const modal = new bootstrap.Modal(document.getElementById('modalAnnulation'));
    const form = document.getElementById('formAnnulation');
    form.action = `/admin/factures/${factureId}/annuler`;
    modal.show();
}
</script>
@endsection