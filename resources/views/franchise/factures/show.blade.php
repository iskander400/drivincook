@extends('layouts.franchise')

@section('title', 'Facture ' . $facture->numero_facture)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Facture {{ $facture->numero_facture }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.factures.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour aux factures
            </a>
            <!-- <a href="{{ route('franchise.factures.pdf', $facture) }}" class="btn btn-outline-primary">
                <i class="fas fa-download me-2"></i>Télécharger PDF
            </a> -->
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- En-tête de la facture -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de facturation</h6>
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
                            <h6 class="text-primary">Driv'n Cook</h6>
                            <p class="mb-0">123 Avenue de la Franchise</p>
                            <p class="mb-0">75001 Paris, France</p>
                            <p class="mb-0">SIRET: 12345678901234</p>
                            <p class="mb-0">TVA: FR12345678901</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Facturé à :</h6>
                            <p class="mb-0"><strong>{{ $franchise->nom_entreprise }}</strong></p>
                            <p class="mb-0">{{ $franchise->adresse }}</p>
                            <p class="mb-0">{{ $franchise->code_postal }} {{ $franchise->ville }}</p>
                            @if($franchise->siret)
                                <p class="mb-0">SIRET: {{ $franchise->siret }}</p>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td><strong>N° Facture:</strong></td>
                                    <td>{{ $facture->numero_facture }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        @if($facture->type === 'commande')
                                            Facture de commande
                                        @else
                                            Facture de redevance ({{ $facture->pourcentage_redevance }}%)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td><strong>Date d'échéance:</strong></td>
                                    <td>{{ $facture->date_echeance->format('d/m/Y') }}</td>
                                </tr>
                                @if($facture->date_paiement)
                                    <tr>
                                        <td><strong>Date de paiement:</strong></td>
                                        <td>{{ $facture->date_paiement->format('d/m/Y') }}</td>
                                    </tr>
                                @endif
                                @if($facture->mode_paiement)
                                    <tr>
                                        <td><strong>Mode de paiement:</strong></td>
                                        <td>{{ ucfirst($facture->mode_paiement) }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détails de la facture -->
            @if($facture->type === 'commande' && $facture->commande)
                <!-- Facture de commande -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Détails de la commande {{ $facture->commande->numero_commande }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Prix unitaire</th>
                                        <th>Type d'achat</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($facture->commande->details as $detail)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($detail->produit->image)
                                                        <img src="{{ asset('storage/' . $detail->produit->image) }}" 
                                                             alt="{{ $detail->produit->nom }}" 
                                                             class="rounded me-2" 
                                                             style="width: 30px; height: 30px; object-fit: cover;">
                                                    @endif
                                                    {{ $detail->produit->nom }}
                                                </div>
                                            </td>
                                            <td>{{ $detail->quantite }}</td>
                                            <td>{{ number_format($detail->prix_unitaire, 2) }}€</td>
                                            <td>
                                                @if($detail->type_achat === 'drivncook')
                                                    <span class="badge bg-success">DrivnCook</span>
                                                @else
                                                    <span class="badge bg-warning">Libre</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($detail->prix_total, 2) }}€</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Informations de livraison -->
                        <div class="mt-3">
                            <h6 class="text-primary">Informations de livraison</h6>
                            <p class="mb-1">
                                <strong>Mode:</strong> 
                                @if($facture->mode_livraison === 'livraison_camion')
                                    Livraison au camion
                                @else
                                    Retrait à l'entrepôt
                                @endif
                            </p>
                            @if($facture->adresse_livraison)
                                <p class="mb-1"><strong>Adresse:</strong> {{ $facture->adresse_livraison }}</p>
                            @endif
                            @if($facture->commande->date_livraison_prevue)
                                <p class="mb-1"><strong>Date prévue:</strong> {{ $facture->commande->date_livraison_prevue->format('d/m/Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <!-- Facture de redevance -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Détails de la redevance</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Période:</strong></td>
                                        <td>
                                            @if($facture->mois && $facture->annee)
                                                {{ DateTime::createFromFormat('!m', $facture->mois)->format('F') }} {{ $facture->annee }}
                                            @else
                                                Non définie
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Chiffre d'affaires de base:</strong></td>
                                        <td>{{ number_format($facture->ca_base, 2) }}€</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Pourcentage de redevance:</strong></td>
                                        <td>{{ $facture->pourcentage_redevance }}%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Calcul:</strong></td>
                                        <td>{{ number_format($facture->ca_base, 2) }}€ × {{ $facture->pourcentage_redevance }}% = {{ number_format($facture->montant_ht, 2) }}€</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">À propos de la redevance</h6>
                                    <p class="mb-0">Cette redevance correspond au pourcentage de votre chiffre d'affaires mensuel dû à Driv'n Cook selon les termes de votre contrat de franchise.</p>
                                </div>
                            </div>
                        </div>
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
                    <table class="table table-borderless">
                        <tr>
                            <td>Montant HT:</td>
                            <td class="text-right">{{ number_format($facture->montant_ht, 2) }}€</td>
                        </tr>
                        <tr>
                            @if($facture->type === 'redevance')
                                <td>TVA (exonéré):</td>
                                <td class="text-right">0,00€</td>
                            @else
                                <td>TVA (20%):</td>
                                <td class="text-right">{{ number_format($facture->montant_tva, 2) }}€</td>
                            @endif
                        </tr>
                        <tr class="table-success">
                            <td><strong>Total TTC:</strong></td>
                            <td class="text-right"><strong>{{ number_format($facture->montant_ttc, 2) }}€</strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    @if($facture->statut === 'en_attente')
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Paiement en attente</strong>
                            <p class="mb-2">Cette facture doit être payée avant le {{ $facture->date_echeance->format('d/m/Y') }}.</p>
                            @if($facture->isEnRetard())
                                <p class="mb-0 text-danger"><small><i class="fas fa-clock"></i> Cette facture est en retard !</small></p>
                            @endif
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('franchise.factures.paiement', $facture) }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Payer maintenant ({{ number_format($facture->montant_ttc, 2) }}€)
                            </a>
                            <button class="btn btn-success" onclick="marquerPayee({{ $facture->id }})">
                                <i class="fas fa-check me-2"></i>Marquer comme payée
                            </button>
                            <!-- <a href="{{ route('franchise.factures.pdf', $facture) }}" class="btn btn-outline-primary">
                                <i class="fas fa-download me-2"></i>Télécharger PDF
                            </a> -->
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Facture payée</strong>
                            @if($facture->date_paiement)
                                <p class="mb-0">Payée le {{ $facture->date_paiement->format('d/m/Y') }}</p>
                            @endif
                            @if($facture->reference_paiement)
                                <p class="mb-0"><small>Référence: {{ $facture->reference_paiement }}</small></p>
                            @endif
                        </div>
                        
                        <div class="d-grid">
                            <!-- <a href="{{ route('franchise.factures.pdf', $facture) }}" class="btn btn-outline-primary">
                                <i class="fas fa-download me-2"></i>Télécharger PDF
                            </a> -->
                        </div>
                    @endif
                </div>
            </div>

            @if($facture->notes)
                <!-- Notes -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Notes</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $facture->notes }}</p>
                    </div>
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
                <form id="formPaiement" method="POST" action="{{ route('franchise.factures.payer', $facture) }}">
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
    modal.show();
}

function payerFacture(factureId) {
    // Simulation d'un processus de paiement en ligne
    if (confirm('Procéder au paiement en ligne ?\n\nMontant: {{ number_format($facture->montant_ttc, 2) }}€\n\nNote: Ceci est une simulation, le paiement sera marqué comme "virement bancaire".')) {
        // Simuler un délai de traitement
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
        
        setTimeout(() => {
            // Marquer comme payé avec mode virement
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/franchise/factures/' + factureId + '/payer';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            const modePaiement = document.createElement('input');
            modePaiement.type = 'hidden';
            modePaiement.name = 'mode_paiement';
            modePaiement.value = 'virement';
            form.appendChild(modePaiement);
            
            const reference = document.createElement('input');
            reference.type = 'hidden';
            reference.name = 'reference_paiement';
            reference.value = 'PAY-' + Date.now();
            form.appendChild(reference);
            
            document.body.appendChild(form);
            form.submit();
        }, 2000);
    }
}
</script>
@endsection