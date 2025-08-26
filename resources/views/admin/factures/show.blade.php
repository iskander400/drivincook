@extends('layouts.admin')

@section('title', 'Facture ' . $facture->numero_facture)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Facture {{ $facture->numero_facture }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.factures.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour aux factures
            </a>
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Imprimer
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Détails de la facture -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Détails de la facture</h6>
                    @switch($facture->statut)
                        @case('en_attente')
                            <span class="badge bg-warning fs-6">En attente</span>
                            @break
                        @case('payee')
                            <span class="badge bg-success fs-6">Payée</span>
                            @break
                        @case('en_retard')
                            <span class="badge bg-danger fs-6">En retard</span>
                            @break
                        @case('annulee')
                            <span class="badge bg-secondary fs-6">Annulée</span>
                            @break
                    @endswitch
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations générales</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>N° Facture:</strong></td>
                                    <td>{{ $facture->numero_facture }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        @if($facture->type === 'commande')
                                            <span class="badge bg-info">Facture de commande</span>
                                            @if($facture->commande)
                                                <br><small class="text-muted">Commande #{{ $facture->commande->numero_commande }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Commission ({{ $facture->pourcentage_redevance }}%)</span>
                                            <br><small class="text-muted">Période: {{ $facture->mois }}/{{ $facture->annee }}</small>
                                            @if($facture->ca_base)
                                                <br><small class="text-muted">CA de base: {{ number_format($facture->ca_base, 2) }}€</small>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Date facture:</strong></td>
                                    <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date échéance:</strong></td>
                                    <td>
                                        {{ $facture->date_echeance->format('d/m/Y') }}
                                        @if($facture->isEnRetard())
                                            <span class="badge bg-danger ms-2">En retard</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($facture->date_paiement)
                                    <tr>
                                        <td><strong>Date paiement:</strong></td>
                                        <td>{{ $facture->date_paiement->format('d/m/Y à H:i') }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations franchise</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Entreprise:</strong></td>
                                    <td>{{ $facture->franchise->nom_entreprise }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Contact:</strong></td>
                                    <td>
                                        {{ $facture->franchise->nom_contact }} {{ $facture->franchise->prenom_contact }}
                                        <br><small class="text-muted">{{ $facture->franchise->email }}</small>
                                        <br><small class="text-muted">{{ $facture->franchise->telephone }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Adresse:</strong></td>
                                    <td>
                                        {{ $facture->franchise->adresse }}<br>
                                        {{ $facture->franchise->code_postal }} {{ $facture->franchise->ville }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($facture->mode_paiement)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary">Informations de paiement</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Mode de paiement:</strong></td>
                                        <td>
                                            @switch($facture->mode_paiement)
                                                @case('virement')
                                                    <i class="fas fa-university"></i> Virement bancaire
                                                    @break
                                                @case('carte')
                                                    <i class="fas fa-credit-card"></i> Carte bancaire
                                                    @break
                                                @case('prelevement')
                                                    <i class="fas fa-exchange-alt"></i> Prélèvement automatique
                                                    @break
                                                @case('cheque')
                                                    <i class="fas fa-money-check"></i> Chèque
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                    @if($facture->reference_paiement)
                                        <tr>
                                            <td><strong>Référence:</strong></td>
                                            <td><code>{{ $facture->reference_paiement }}</code></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    @endif

                    @if($facture->notes)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary">Notes</h6>
                                <div class="alert alert-light">
                                    {!! nl2br(e($facture->notes)) !!}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if($facture->type === 'commande' && $facture->commande && $facture->commande->details->count() > 0)
                <!-- Détails de la commande -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Détails de la commande</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Prix unitaire</th>
                                        <th>Total HT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($facture->commande->details as $detail)
                                        <tr>
                                            <td>
                                                <strong>{{ $detail->produit->nom }}</strong>
                                                @if($detail->produit->description)
                                                    <br><small class="text-muted">{{ $detail->produit->description }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $detail->quantite }}</td>
                                            <td>{{ number_format($detail->prix_unitaire, 2) }}€</td>
                                            <td>{{ number_format($detail->prix_unitaire * $detail->quantite, 2) }}€</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($facture->commande->entrepot || $facture->commande->entrepotRetrait)
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary">Informations livraison</h6>
                                    <p><strong>Mode:</strong> 
                                        @if($facture->mode_livraison === 'livraison_camion')
                                            <span class="badge bg-info">Livraison camion</span>
                                        @else
                                            <span class="badge bg-secondary">Retrait entrepôt</span>
                                        @endif
                                    </p>
                                    
                                    @if($facture->mode_livraison === 'livraison_camion' && $facture->commande->entrepot)
                                        <p><strong>Entrepôt de départ:</strong><br>
                                        {{ $facture->commande->entrepot->nom }}<br>
                                        <small class="text-muted">{{ $facture->commande->entrepot->adresse }}</small></p>
                                        
                                        @if($facture->adresse_livraison)
                                            <p><strong>Adresse de livraison:</strong><br>
                                            {{ $facture->adresse_livraison }}</p>
                                        @endif
                                    @endif
                                    
                                    @if($facture->mode_livraison === 'retrait_entrepot' && $facture->commande->entrepotRetrait)
                                        <p><strong>Entrepôt de retrait:</strong><br>
                                        {{ $facture->commande->entrepotRetrait->nom }}<br>
                                        <small class="text-muted">{{ $facture->commande->entrepotRetrait->adresse }}</small></p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Résumé financier</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Montant HT:</span>
                        <span>{{ number_format($facture->montant_ht, 2) }}€</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        @if($facture->type === 'redevance')
                            <span>TVA (exonéré):</span>
                            <span>0,00€</span>
                        @else
                            <span>TVA (20%):</span>
                            <span>{{ number_format($facture->montant_tva, 2) }}€</span>
                        @endif
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total TTC:</strong>
                        <strong class="text-primary fs-5">{{ number_format($facture->montant_ttc, 2) }}€</strong>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($facture->statut === 'en_attente')
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-success w-100 mb-2" onclick="marquerPayee({{ $facture->id }})">
                            <i class="fas fa-check me-2"></i>Marquer comme payée
                        </button>
                        <button class="btn btn-outline-danger w-100" onclick="annulerFacture({{ $facture->id }})">
                            <i class="fas fa-times me-2"></i>Annuler la facture
                        </button>
                    </div>
                </div>
            @endif

            <!-- Historique -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Historique</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Facture créée</h6>
                                <p class="timeline-text">{{ $facture->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        </div>
                        
                        @if($facture->date_paiement)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Facture payée</h6>
                                    <p class="timeline-text">{{ $facture->date_paiement->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($facture->statut === 'annulee')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Facture annulée</h6>
                                    <p class="timeline-text">{{ $facture->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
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

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -37px;
    top: 3px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-marker::before {
    content: '';
    position: absolute;
    left: 5px;
    top: 12px;
    height: 30px;
    width: 2px;
    background-color: #e3e6f0;
}

.timeline-item:last-child .timeline-marker::before {
    display: none;
}

.timeline-title {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.timeline-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin: 0;
}
</style>
@endsection