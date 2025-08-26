@extends('layouts.admin')

@section('title', 'Détails Franchise')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Détails de la Franchise</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.franchises.index') }}" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
            <a href="{{ route('admin.franchises.edit', $franchise) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Modifier
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations Générales</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nom de l'entreprise:</strong> {{ $franchise->nom_entreprise }}</p>
                            <p><strong>Numéro franchise:</strong> 
                                <span class="badge bg-primary">{{ $franchise->numero_franchise }}</span>
                            </p>
                            <p><strong>Statut:</strong> 
                                @if($franchise->isApproved())
                                    <span class="badge bg-success">Approuvée</span>
                                @elseif($franchise->isPending())
                                    <span class="badge bg-warning">En attente</span>
                                @else
                                    <span class="badge bg-danger">Rejetée</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date signature:</strong> {{ $franchise->date_signature?->format('d/m/Y') ?? 'Non définie' }}</p>
                            <p><strong>Droit d'entrée:</strong> {{ number_format($franchise->droit_entree, 2) }}€</p>
                            <p><strong>Pourcentage CA:</strong> {{ $franchise->pourcentage_ca }}%</p>
                        </div>
                    </div>
                    
                    @if($franchise->notes)
                    <hr>
                    <p><strong>Notes:</strong></p>
                    <p class="text-muted">{{ $franchise->notes }}</p>
                    @endif
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contact</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nom du contact:</strong> {{ $franchise->nom_contact ?? 'Non défini' }}</p>
                            <p><strong>Prénom du contact:</strong> {{ $franchise->prenom_contact ?? 'Non défini' }}</p>
                            <p><strong>Email:</strong> {{ $franchise->email ?? 'Non défini' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Téléphone:</strong> {{ $franchise->telephone ?? 'Non défini' }}</p>
                            <p><strong>Adresse:</strong> {{ $franchise->adresse ?? 'Non définie' }}</p>
                            <p><strong>Ville:</strong> {{ $franchise->code_postal }} {{ $franchise->ville }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($franchise->camions->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Camions ({{ $franchise->camions->count() }})</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Immatriculation</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($franchise->camions as $camion)
                                <tr>
                                    <td>{{ $camion->immatriculation }}</td>
                                    <td>{{ $camion->marque }}</td>
                                    <td>{{ $camion->modele }}</td>
                                    <td>
                                        <span class="badge bg-{{ $camion->statut === 'actif' ? 'success' : 'warning' }}">
                                            {{ ucfirst($camion->statut) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-6 border-end">
                                <div class="h4 text-primary">{{ $franchise->ventes->count() }}</div>
                                <small class="text-muted">Ventes</small>
                            </div>
                            <div class="col-6">
                                <div class="h4 text-success">{{ number_format($franchise->ventes->sum('montant_total'), 0) }}€</div>
                                <small class="text-muted">CA Total</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Utilisateur</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            @if($franchise->user->avatar)
                                <img src="{{ asset('storage/' . $franchise->user->avatar) }}" class="rounded-circle" width="50" height="50">
                            @else
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $franchise->user->name }}</h6>
                            <small class="text-muted">{{ $franchise->user->email }}</small>
                        </div>
                    </div>
                </div>
            </div>

            @if($franchise->entrepot)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Entrepôt Assigné</h6>
                </div>
                <div class="card-body">
                    <p><strong>{{ $franchise->entrepot->nom }}</strong></p>
                    <p class="text-muted mb-0">{{ $franchise->entrepot->adresse }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection