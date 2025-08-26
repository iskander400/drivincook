@extends('layouts.admin')

@section('title', 'Détails - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Détails de l'utilisateur</h1>
            <p class="text-muted mb-0">
                {{ $user->name }} - {{ ucfirst($user->type) }}
                @if($user->email === 'admin@drivncook.fr')
                    <span class="badge bg-success ms-2">Admin Principal</span>
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Informations principales -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Informations générales</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nom:</th>
                                    <td><strong>{{ $user->name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Rôle:</th>
                                    <td>
                                        @if($user->type === 'admin')
                                            <span class="badge bg-primary">Administrateur</span>
                                        @elseif($user->type === 'franchise')
                                            <span class="badge bg-info">Franchisé</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Créé le:</th>
                                    <td>{{ $user->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Dernière MAJ:</th>
                                    <td>{{ $user->updated_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Email vérifié:</th>
                                    <td>
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success">Oui</span>
                                            <small class="text-muted">({{ $user->email_verified_at->format('d/m/Y') }})</small>
                                        @else
                                            <span class="badge bg-warning">Non</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations spécifiques selon le rôle -->
            @if($user->type === 'franchise' && $user->franchise)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informations Franchise</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Entreprise:</th>
                                        <td><strong>{{ $user->franchise->nom_entreprise }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>N° Franchise:</th>
                                        <td>{{ $user->franchise->numero_franchise }}</td>
                                    </tr>
                                    <tr>
                                        <th>Ville:</th>
                                        <td>{{ $user->franchise->ville }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Téléphone:</th>
                                        <td>{{ $user->franchise->telephone ?? 'Non renseigné' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Statut:</th>
                                        <td>
                                            @if($user->franchise->statut === 'active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($user->franchise->statut === 'en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Date création:</th>
                                        <td>{{ $user->franchise->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Statistiques -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Statistiques</h5>
                </div>
                <div class="card-body">
                    @if($user->type === 'franchise' && isset($statistics['total_commandes']))
                        <div class="text-center mb-3">
                            <h3 class="text-primary">{{ $statistics['total_commandes'] }}</h3>
                            <p class="text-muted mb-0">Commandes gérées</p>
                        </div>
                        <div class="text-center mb-3">
                            <h3 class="text-success">{{ number_format($statistics['ca_total'], 2) }}€</h3>
                            <p class="text-muted mb-0">Chiffre d'affaires total</p>
                        </div>
                    @else
                        <div class="text-center mb-3">
                            <h3 class="text-info">{{ $statistics['created_at']->diffForHumans() }}</h3>
                            <p class="text-muted mb-0">Compte créé</p>
                        </div>
                        <div class="text-center">
                            <h3 class="text-warning">{{ $statistics['last_login']->diffForHumans() }}</h3>
                            <p class="text-muted mb-0">Dernière activité</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier l'utilisateur
                        </a>
                        @if($user->id !== auth()->id() && auth()->user()->email === 'admin@drivncook.fr')
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Supprimer l'utilisateur
                                </button>
                            </form>
                        @elseif($user->id !== auth()->id())
                            <button class="btn btn-danger" disabled title="Seul l'administrateur principal peut supprimer des utilisateurs">
                                <i class="fas fa-ban"></i> Suppression non autorisée
                            </button>
                        @else
                            <button class="btn btn-danger" disabled title="Vous ne pouvez pas supprimer votre propre compte">
                                <i class="fas fa-ban"></i> Suppression impossible
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection