@extends('layouts.franchise')

@section('title', 'Détails de la vente')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Vente {{ $vente->numero_vente }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.ventes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux ventes
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informations de la vente -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations générales</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>N° de vente:</strong></td>
                                    <td>{{ $vente->numero_vente }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td>{{ $vente->date_vente->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Mode de paiement:</strong></td>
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
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                @if($vente->client_nom)
                                    <tr>
                                        <td><strong>Client:</strong></td>
                                        <td>{{ $vente->client_nom }}</td>
                                    </tr>
                                @endif
                                @if($vente->client_telephone)
                                    <tr>
                                        <td><strong>Téléphone:</strong></td>
                                        <td>{{ $vente->client_telephone }}</td>
                                    </tr>
                                @endif
                                @if($vente->notes)
                                    <tr>
                                        <td><strong>Notes:</strong></td>
                                        <td>{{ $vente->notes }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détails des produits -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Produits vendus</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vente->details as $detail)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($detail->produit->image)
                                                    <img src="{{ asset('storage/' . $detail->produit->image) }}" 
                                                         alt="{{ $detail->produit->nom }}" 
                                                         class="rounded me-2" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <div class="font-weight-bold">{{ $detail->produit->nom }}</div>
                                                    <small class="text-muted">{{ $detail->produit->categorie }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $detail->quantite }}</td>
                                        <td>{{ number_format($detail->prix_unitaire, 2) }}€</td>
                                        <td class="font-weight-bold">{{ number_format($detail->prix_total, 2) }}€</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <th colspan="3" class="text-right">Total général:</th>
                                    <th>{{ number_format($vente->montant_total, 2) }}€</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Résumé</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="h3 text-success font-weight-bold mb-3">{{ number_format($vente->montant_total, 2) }}€</div>
                        <div class="mb-2">
                            <strong>{{ $vente->details->sum('quantite') }}</strong> articles vendus
                        </div>
                        <div class="mb-2">
                            <strong>{{ $vente->details->count() }}</strong> produits différents
                        </div>
                        <div class="text-muted">
                            Panier moyen: {{ number_format($vente->montant_total / $vente->details->sum('quantite'), 2) }}€
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('franchise.ventes.index') }}" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>Retour aux ventes
                        </a>
                        
                        @if($vente->date_vente->diffInDays(now()) <= 7)
                            <form action="{{ route('franchise.ventes.destroy', $vente) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette vente ?')">
                                    <i class="fas fa-trash me-2"></i>Supprimer cette vente
                                </button>
                            </form>
                        @else
                            <button class="btn btn-outline-secondary w-100" disabled title="Les ventes de plus de 7 jours ne peuvent plus être supprimées">
                                <i class="fas fa-lock me-2"></i>Vente verrouillée
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection