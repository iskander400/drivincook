@extends('layouts.admin')

@section('title', 'Détail de la Vente #' . $vente->numero_vente)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"> Détail de la Vente #{{ $vente->numero_vente }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.ventes.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <!-- <button type="button" class="btn btn-sm btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer
                </button> -->
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations générales -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"> Informations de la vente</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Numéro de vente:</th>
                                    <td><span class="badge" style="color: black !important; font-size: 0.9rem;">{{ $vente->numero_vente }}</span></td>
                                </tr>
                                <tr>
                                    <th>Date de vente:</th>
                                    <td>{{ $vente->date_vente->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Franchise:</th>
                                    <td>
                                        <strong>{{ $vente->franchise->nom_entreprise }}</strong><br>
                                        <small class="text-muted">{{ $vente->franchise->user->name }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Mode de paiement:</th>
                                    <td>
                                        @switch($vente->mode_paiement)
                                            @case('carte')
                                                <span class="badge" style="color: #17a2b8 !important; font-size: 0.9rem;">Carte bancaire</span>
                                                @break
                                            @case('especes')
                                                <span class="badge" style="color: black !important; font-size: 0.9rem;">Espèces</span>
                                                @break
                                            @case('cheque')
                                                <span class="badge" style="color: black !important; font-size: 0.9rem;">Chèque</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ ucfirst($vente->mode_paiement) }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Client:</th>
                                    <td>{{ $vente->client_nom ?: 'Client anonyme' }}</td>
                                </tr>
                                @if($vente->client_telephone)
                                <tr>
                                    <th>Téléphone:</th>
                                    <td>{{ $vente->client_telephone }}</td>
                                </tr>
                                @endif
                                @if($vente->client_email)
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $vente->client_email }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Statut:</th>
                                    <td>
                                        @switch($vente->statut)
                                            @case('payee')
                                                <span class="badge" style="color: green !important; font-size: 0.9rem;"> Payée</span>
                                                @break
                                            @case('en_attente')
                                                <span class="badge" style="color: #ffc107 !important; font-size: 0.9rem;"> En attente</span>
                                                @break
                                            @case('annulee')
                                                <span class="badge" style="color: #6c757d !important; font-size: 0.9rem;"> Annulée</span>
                                                @break
                                            @default
                                                <span class="badge" style="color: black !important; font-size: 0.9rem;">{{ ucfirst($vente->statut) }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détail des produits -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"> Produits vendus</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-right">Prix unitaire</th>
                                    <th class="text-right">Sous-total</th>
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
                                                 class="rounded me-3" width="40" height="40">
                                            @else
                                            <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-image text-white"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <div class="font-weight-bold">{{ $detail->produit->nom }}</div>
                                                @if($detail->produit->description)
                                                <small class="text-muted">{{ Str::limit($detail->produit->description, 60) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge" style="color: black !important;">{{ $detail->quantite }}</span>
                                    </td>
                                    <td class="text-right">{{ number_format($detail->prix_unitaire, 2) }}€</td>
                                    <td class="text-right font-weight-bold">{{ number_format($detail->sous_total, 2) }}€</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-active">
                                    <th colspan="3">Total HT</th>
                                    <th class="text-right">{{ number_format($vente->montant_ht, 2) }}€</th>
                                </tr>
                                <tr class="table-active">
                                    <th colspan="3">TVA ({{ $vente->taux_tva }}%)</th>
                                    <th class="text-right">{{ number_format($vente->montant_tva, 2) }}€</th>
                                </tr>
                                <tr class="table-success">
                                    <th colspan="3">Total TTC</th>
                                    <th class="text-right h5">{{ number_format($vente->montant_total, 2) }}€</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar avec statistiques -->
        <div class="col-md-4">
            <!-- Résumé financier -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success"> Résumé financier</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 p-3 bg-light rounded">
                        <div class="d-flex justify-content-between">
                            <span>Montant total:</span>
                            <strong class="text-success">{{ number_format($vente->montant_total, 2) }}€</strong>
                        </div>
                    </div>
                    <div class="mb-3 p-3 bg-primary text-white rounded">
                        <div class="d-flex justify-content-between">
                            <span>Commission Driv'n Cook (4%):</span>
                            <strong>{{ number_format($vente->montant_total * 0.04, 2) }}€</strong>
                        </div>
                    </div>
                    <div class="p-3 bg-warning rounded">
                        <div class="d-flex justify-content-between">
                            <span>Reste pour le franchisé:</span>
                            <strong>{{ number_format($vente->montant_total * 0.96, 2) }}€</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations franchise -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info"> Informations franchise</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($vente->franchise->logo)
                        <img src="{{ asset('storage/' . $vente->franchise->logo) }}" 
                             alt="Logo {{ $vente->franchise->nom_entreprise }}" 
                             class="rounded-circle" width="80" height="80">
                        @else
                        <div class="bg-secondary rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-store text-white fa-2x"></i>
                        </div>
                        @endif
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th>Entreprise:</th>
                            <td>{{ $vente->franchise->nom_entreprise }}</td>
                        </tr>
                        <tr>
                            <th>Numéro:</th>
                            <td>{{ $vente->franchise->numero_franchise }}</td>
                        </tr>
                        <tr>
                            <th>Contact:</th>
                            <td>{{ $vente->franchise->user->name }}</td>
                        </tr>
                        @if($vente->franchise->telephone)
                        <tr>
                            <th>Téléphone:</th>
                            <td>{{ $vente->franchise->telephone }}</td>
                        </tr>
                        @endif
                        @if($vente->franchise->email)
                        <tr>
                            <th>Email:</th>
                            <td>{{ $vente->franchise->email }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            @php
                $commandes = $vente->franchise->commandes()
                    ->whereMonth('date_commande', $vente->date_vente->month)
                    ->whereYear('date_commande', $vente->date_vente->year)
                    ->get();
                $totalAchats = $commandes->sum('montant_total');
                $achatsDrivnCook = $commandes->sum('montant_drivncook');
                $ratio = $totalAchats > 0 ? ($achatsDrivnCook / $totalAchats) * 100 : 100;
            @endphp

            <!-- Conformité ratio -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold {{ $ratio >= 80 ? 'text-success' : 'text-danger' }}">
                         Ratio DrivnCook du mois
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="h2 {{ $ratio >= 80 ? 'text-success' : 'text-danger' }} mb-1">
                            {{ number_format($ratio, 1) }}%
                        </div>
                        @if($ratio >= 80)
                            <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-size: 0.9rem; padding: 8px 10px; font-weight: bold;"> Conforme</span>
                        @else
                            <span class="badge" style="background-color: #ffc107 !important; color: #212529 !important; font-size: 0.9rem; padding: 8px 10px; font-weight: bold;"> Non conforme</span>
                        @endif
                        <br>
                        <div class="progress" style="height: 10px; margin: 8px;">
                            <div class="progress-bar {{ $ratio >= 80 ? 'bg-success' : 'bg-danger' }}" 
                                 role="progressbar" style="width: {{ min($ratio, 100) }}%" 
                                 aria-valuenow="{{ $ratio }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            Objectif minimum: 80% d'achats DrivnCook
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection