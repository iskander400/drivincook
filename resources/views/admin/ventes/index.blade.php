@extends('layouts.admin')

@section('title', 'Gestion des Ventes')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Suivi des Ventes - Driv'n Cook</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <!-- <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportData('csv')">
                    <i class="fas fa-download"></i> Export CSV
                </button> -->
                <!-- <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportData('pdf')">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button> -->
            </div>
        </div>
    </div>

    <!-- Alertes automatiques -->
    @if($franchisesNonConformes->count() > 0 || $franchisesSansVentes->count() > 0)
    <div class="row mb-4">
        @if($franchisesNonConformes->count() > 0)
        <div class="col-lg-6">
            <div class="alert alert-warning">
                <h5><i class="fas fa-exclamation-triangle"></i> Franchisés non conformes (< 80%)</h5>
                @foreach($franchisesNonConformes as $franchise)
                <div class="mb-2">
                    <strong>{{ $franchise->nom_entreprise }}</strong> 
                    <span class="badge bg-warning">{{ number_format($franchise->ratio_drivncook, 1) }}%</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($franchisesSansVentes->count() > 0)
        <div class="col-lg-6">
            <div class="alert alert-danger">
                <h5><i class="fas fa-exclamation-circle"></i> Franchisés sans ventes</h5>
                @foreach($franchisesSansVentes as $franchise)
                <div>{{ $franchise->nom_entreprise }}</div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Statistiques principales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                CA Total du Mois</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['ca_total'], 2) }}€
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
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
                                Commission Totale (4%)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['commission_totale'], 2) }}€
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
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
                                Nombre de Ventes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['nombre_ventes']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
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
                                Panier Moyen</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['panier_moyen'], 2) }}€
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top produits vendus -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 5 des produits vendus</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($topProduits as $index => $produit)
                        <div class="col-md-2 text-center mb-2">
                            <span class="badge badge-{{ $index == 0 ? 'success' : ($index == 1 ? 'primary' : 'secondary') }} badge-pill mb-1">
                                #{{ $index + 1 }}
                            </span>
                            <div class="small font-weight-bold">{{ $produit->nom }}</div>
                            <div class="text-muted small">{{ $produit->total_vendu }} unités</div>
                        </div>
                        @empty
                        <div class="col-12 text-center text-muted py-4">
                            <i class="fas fa-box-open fa-3x mb-3"></i>
                            <p>Aucune vente pour cette période.<br>Les statistiques des produits apparaîtront ici dès qu'il y aura des ventes.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres de recherche</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.ventes.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label for="mois" class="form-label">Mois / Année</label>
                        <input type="month" name="mois" id="mois" class="form-control" 
                               value="{{ request('mois', $moisActuel->format('Y-m')) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="franchise_id" class="form-label">Franchisé</label>
                        <select name="franchise_id" id="franchise_id" class="form-control">
                            <option value="">Tous les franchisés</option>
                            @foreach($franchises as $franchise)
                            <option value="{{ $franchise->id }}" 
                                {{ request('franchise_id') == $franchise->id ? 'selected' : '' }}>
                                {{ $franchise->nom_entreprise }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="ca_min" class="form-label">CA Min (€)</label>
                        <input type="number" name="ca_min" id="ca_min" class="form-control" 
                               value="{{ request('ca_min') }}" step="0.01">
                    </div>
                    <div class="col-md-2">
                        <label for="ca_max" class="form-label">CA Max (€)</label>
                        <input type="number" name="ca_max" id="ca_max" class="form-control" 
                               value="{{ request('ca_max') }}" step="0.01">
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau principal -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tableau des ventes</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>N° Vente</th>
                            <th>Date</th>
                            <th>Franchisé</th>
                            <th>Articles</th>
                            <th>Montant</th>
                            <th>Paiement</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventes as $vente)
                        <tr>
                            <td>
                                <span class="badge" style="color: #17a2b8 !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">{{ $vente->numero_vente }}</span>
                            </td>
                            <td>{{ $vente->date_vente->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="font-weight-bold">{{ $vente->franchise->nom_entreprise }}</div>
                                <small class="text-muted">{{ $vente->franchise->user->name }}</small>
                            </td>
                            <td class="text-center">
                                @if($vente->details->count() > 0)
                                    <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">
                                        {{ $vente->details->count() }} article{{ $vente->details->count() > 1 ? 's' : '' }}
                                    </span>
                                    <br><small class="badge mt-1" style="background-color: #6c757d !important; color: white !important; font-size: 0.8rem; padding: 6px 10px; font-weight: bold;">
                                        {{ $vente->details->sum('quantite') }} unité{{ $vente->details->sum('quantite') > 1 ? 's' : '' }}
                                    </small>
                                @else
                                    <span class="badge" style="background-color: #f8f9fa !important; color: #6c757d !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">Aucun article</span>
                                @endif
                            </td>
                            <td class="text-right font-weight-bold">
                                {{ number_format($vente->montant_total, 2) }}€
                                @if($vente->montant_total > 0)
                                <br><small class="text-success">Commission: {{ number_format($vente->montant_total * 0.04, 2) }}€</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @switch($vente->mode_paiement)
                                    @case('carte')
                                        <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">Carte</span>
                                        @break
                                    @case('especes')
                                        <span class="badge" style="background-color: #28a745 !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">Espèces</span>
                                        @break
                                    @case('cheque')
                                        <span class="badge" style="background-color: #ffc107 !important; color: #212529 !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">Chèque</span>
                                        @break
                                    @default
                                        <span class="badge" style="background-color: #6c757d !important; color: white !important; font-size: 0.9rem; padding: 8px 12px; font-weight: bold;">{{ ucfirst($vente->mode_paiement) }}</span>
                                @endswitch
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.ventes.show', $vente->id) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <!-- <button class="btn btn-sm btn-outline-success" title="Télécharger facture" onclick="downloadInvoice({{ $vente->id }})">
                                        <i class="fas fa-download"></i>
                                    </button> -->
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-chart-line fa-3x mb-3"></i>
                                <h5 class="mb-3">Aucune vente pour cette période</h5>
                                <p class="mb-0">Les ventes des franchisés apparaîtront ici automatiquement.</p>
                                <small class="text-muted">
                                    Vous pouvez également modifier les filtres ci-dessus pour changer la période de recherche.
                                </small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($ventes->hasPages())
            <div class="d-flex justify-content-center">
                {{ $ventes->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Résumé -->
    @if($ventes->count() > 0)
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Résumé de la période</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="text-primary">{{ $ventes->total() }}</h4>
                        <p class="text-muted mb-0">Ventes totales</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="text-success">{{ number_format($stats['ca_total'], 2) }}€</h4>
                        <p class="text-muted mb-0">Chiffre d'affaires</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="text-info">{{ number_format($stats['commission_totale'], 2) }}€</h4>
                        <p class="text-muted mb-0">Commission à prélever</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="text-warning">{{ number_format($stats['panier_moyen'], 2) }}€</h4>
                        <p class="text-muted mb-0">Panier moyen</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

@push('scripts')
<script>
function exportData(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    window.location.href = '{{ route("admin.ventes.index") }}?' + params.toString();
}

function downloadInvoice(venteId) {
    // Ici vous pouvez implémenter la logique de téléchargement de facture
    // Pour l'instant, on redirige vers la page détail
    window.open('{{ route("admin.ventes.index") }}/' + venteId, '_blank');
}
</script>
@endpush