@extends('layouts.franchise')

@section('title', 'Mes Ventes')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mes Ventes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('franchise.ventes.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Nouvelle vente
                </a>
                <!-- <a href="{{ route('franchise.ventes.rapport') }}" class="btn btn-outline-primary">
                    <i class="fas fa-chart-bar me-2"></i>Rapport
                </a> -->
                <div class="dropdown">
                    <!-- <button class="btn btn-outline-danger dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-file-pdf me-2"></i>Générer PDF
                    </button> -->
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('franchise.ventes.rapport.mensuel') }}">
                            <i class="fas fa-calendar me-2"></i>Rapport du mois actuel
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('franchise.ventes.rapport.mensuel', ['mois' => now()->subMonth()->month, 'annee' => now()->subMonth()->year]) }}">
                            <i class="fas fa-calendar me-2"></i>Rapport du mois dernier
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="genererRapportPersonnalise()">
                            <i class="fas fa-cog me-2"></i>Période personnalisée
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour période personnalisée -->
    <div class="modal fade" id="modalPeriodePersonnalisee" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Générer un rapport pour une période personnalisée</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="GET" action="{{ route('franchise.ventes.rapport.mensuel') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Mois</label>
                                <select name="mois" class="form-control" required>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $i == now()->month ? 'selected' : '' }}>
                                            {{ Carbon\Carbon::create(null, $i, 1)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Année</label>
                                <select name="annee" class="form-control" required>
                                    @for($i = now()->year; $i >= now()->year - 5; $i--)
                                        <option value="{{ $i }}" {{ $i == now()->year ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-file-pdf me-2"></i>Générer le rapport PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistiques des ventes -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Ventes du jour
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['ventes_jour'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cash-register fa-2x text-gray-300"></i>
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
                                CA du jour
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['ca_jour'], 2) }}€</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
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
                                Ventes du mois
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $stats['ventes_mois'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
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
                                CA du mois
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['ca_mois'], 2) }}€</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filtrer les ventes</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Produit</label>
                    <select name="produit_id" class="form-control">
                        <option value="">Tous les produits</option>
                        @foreach($produits as $produit)
                            <option value="{{ $produit->id }}" {{ request('produit_id') == $produit->id ? 'selected' : '' }}>
                                {{ $produit->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('franchise.ventes.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des ventes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Historique des ventes</h6>
        </div>
        <div class="card-body">
            @if($ventes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>N° Vente</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Articles</th>
                                <th>Montant</th>
                                <th>Paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventes as $vente)
                                <tr>
                                    <td>
                                        <a href="{{ route('franchise.ventes.show', $vente) }}" class="text-decoration-none">
                                            {{ $vente->numero_vente }}
                                        </a>
                                    </td>
                                    <td>{{ $vente->date_vente->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($vente->client_nom)
                                            <div class="font-weight-bold">{{ $vente->client_nom }}</div>
                                            @if($vente->client_telephone)
                                                <small class="text-muted">{{ $vente->client_telephone }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">Client anonyme</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $quantiteTotale = $vente->details->sum('quantite');
                                            $nombreProduits = $vente->details->count();
                                        @endphp
                                        <span class="badge bg-info">{{ $quantiteTotale }} articles</span>
                                        <small class="text-muted d-block">{{ $nombreProduits }} produits</small>
                                    </td>
                                    <td class="font-weight-bold text-success">{{ number_format($vente->montant_total, 2) }}€</td>
                                    <td>
                                        @switch($vente->mode_paiement)
                                            @case('especes')
                                                <span class="badge bg-success">Espèces</span>
                                                @break
                                            @case('carte')
                                                <span class="badge bg-primary">Carte</span>
                                                @break
                                            @case('cheque')
                                                <span class="badge bg-warning">Chèque</span>
                                                @break
                                            @case('virement')
                                                <span class="badge bg-info">Virement</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('franchise.ventes.show', $vente) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($vente->date_vente->diffInDays(now()) <= 7)
                                                @php
                                                    $venteCommissionPayee = \App\Models\Facture::where('franchise_id', auth()->user()->franchise->id)
                                                        ->where('type', 'redevance')
                                                        ->where('mois', $vente->date_vente->month)
                                                        ->where('annee', $vente->date_vente->year)
                                                        ->where('statut', 'payee')
                                                        ->exists();
                                                @endphp
                                                
                                                @if(!$venteCommissionPayee)
                                                    <a href="{{ route('franchise.ventes.edit', $vente) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @else
                                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Commission du mois payée - modification impossible">
                                                        <i class="fas fa-lock"></i>
                                                    </button>
                                                @endif
                                                
                                                @if(!$venteCommissionPayee)
                                                    <form action="{{ route('franchise.ventes.destroy', $vente) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette vente ?')"
                                                                title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{ $ventes->links() }}
            @else
                <div class="text-center py-4">
                    <i class="fas fa-cash-register fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucune vente trouvée</p>
                    <a href="{{ route('franchise.ventes.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Enregistrer ma première vente
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Informations complémentaires -->
    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Panier moyen</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="h4 text-success font-weight-bold">{{ number_format($stats['panier_moyen'], 2) }}€</div>
                        <p class="text-muted">Montant moyen par vente sur la période</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4 border-left-danger">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Commission due (4%)</h6>
                </div>
                <div class="card-body">
                    @php
                        // Vérifier s'il y a une facture pour le mois actuel
                        $commissionFacture = \App\Models\Facture::where('franchise_id', auth()->user()->franchise->id)
                            ->where('type', 'redevance')
                            ->where('mois', now()->month)
                            ->where('annee', now()->year)
                            ->first();
                        
                        // Si la commission du mois actuel est payée, afficher 0
                        if ($commissionFacture && $commissionFacture->statut === 'payee') {
                            $commissionActuelle = 0;
                            $redevancesImpayees = 0;
                            $totalCommissionDue = 0;
                        } else {
                            // Calculer les redevances impayées des mois précédents
                            $redevancesImpayees = \App\Models\Facture::where('franchise_id', auth()->user()->franchise->id)
                                ->where('type', 'redevance')
                                ->where('statut', 'en_attente')
                                ->where('date_echeance', '<=', now())
                                ->sum('montant_ttc');
                            
                            $commissionActuelle = $stats['ca_mois'] * 0.04;
                            $totalCommissionDue = $commissionActuelle + $redevancesImpayees;
                        }
                    @endphp
                    
                    <div class="text-center">
                        <div class="h4 text-danger font-weight-bold">{{ number_format($totalCommissionDue, 2) }}€</div>
                        <p class="text-muted">Commission totale due<br>
                        <small>Mois actuel: {{ number_format($commissionActuelle, 2) }}€ (4% sur {{ number_format($stats['ca_mois'], 2) }}€)</small>
                        @if($redevancesImpayees > 0)
                            <br><small class="text-warning">+ Arriérés: {{ number_format($redevancesImpayees, 2) }}€</small>
                        @endif
                        </p>
                        @if($totalCommissionDue > 0)
                            
                            @if($commissionFacture && $commissionFacture->statut === 'payee')
                                <div class="text-center">
                                    <span class="badge bg-success fs-6 mb-2">Commission payée</span>
                                    <p class="text-muted small">Payée le {{ $commissionFacture->date_paiement->format('d/m/Y') }}</p>
                                    <a href="{{ route('franchise.factures.show', $commissionFacture) }}" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-file-invoice me-1"></i>Voir facture
                                    </a>
                                </div>
                            @else
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-danger btn-sm w-100 mb-2" onclick="payerCommission()">
                                        <i class="fas fa-credit-card me-1"></i>Payer Commission
                                    </button>
                                    @if($commissionFacture)
                                        <a href="{{ route('franchise.factures.show', $commissionFacture) }}" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-file-invoice me-1"></i>Voir facture
                                        </a>
                                    @else
                                        <a href="{{ route('franchise.factures.index') }}" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-file-invoice me-1"></i>Voir factures
                                        </a>
                                    @endif
                                </div>
                            @endif
                        @else
                            <small class="text-muted">Aucune commission due</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('franchise.ventes.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Nouvelle vente
                        </a>
                        <!-- <a href="{{ route('franchise.ventes.rapport') }}" class="btn btn-outline-primary">
                            <i class="fas fa-chart-bar me-2"></i>Générer un rapport
                        </a> -->
                        <a href="{{ route('franchise.ventes.rapport.mensuel') }}" class="btn btn-outline-danger">
                            <i class="fas fa-file-pdf me-2"></i>Rapport PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function genererRapportPersonnalise() {
    const modal = new bootstrap.Modal(document.getElementById('modalPeriodePersonnalisee'));
    modal.show();
}

function payerCommission() {
    // Créer un formulaire temporaire pour faire la requête POST
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('franchise.factures.payer-commission') }}';
    
    // Ajouter le token CSRF
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    form.appendChild(csrfInput);
    
    // Ajouter le formulaire au body et le soumettre
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection