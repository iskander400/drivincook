@extends('layouts.admin')

@section('title', 'Gestion des Administrateurs')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Gestion des Administrateurs</h1>
            <p class="text-muted mb-0">Gérez les comptes administrateurs du système</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Ajouter un administrateur
        </a>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['total_admins'] }}</h4>
                            <p class="mb-0">Administrateurs</p>
                        </div>
                        <i class="fas fa-user-shield fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['total_franchisés'] }}</h4>
                            <p class="mb-0">Franchisés (référence)</p>
                        </div>
                        <i class="fas fa-store fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Liste des administrateurs -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Liste des administrateurs ({{ $users->total() }})
            </h5>
        </div>
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Date de création</th>
                                <th>Dernière connexion</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initial bg-{{ $user->type === 'admin' ? 'primary' : 'info' }} rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-{{ $user->type === 'admin' ? 'user-shield' : 'store' }} text-white"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $user->name }}</strong>
                                                @if($user->id === auth()->id())
                                                    <span class="badge bg-warning text-dark ms-1">Vous</span>
                                                @endif
                                                @if($user->email === 'admin@drivncook.fr')
                                                    <span class="badge bg-success ms-1">Admin Principal</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->type === 'admin')
                                            <span class="badge bg-primary">Administrateur</span>
                                        @elseif($user->type === 'franchise')
                                            <span class="badge bg-info">Franchisé</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $user->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $user->updated_at->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $user->updated_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.show', $user) }}" 
                                               class="btn btn-outline-info" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user) }}" 
                                               class="btn btn-outline-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($user->id !== auth()->id() && auth()->user()->email === 'admin@drivncook.fr')
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @elseif($user->id !== auth()->id())
                                                <button class="btn btn-outline-secondary" disabled title="Seul l'admin principal peut supprimer">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun administrateur trouvé</h5>
                    <p class="text-muted">Commencez par créer votre premier utilisateur administrateur !</p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Ajouter un administrateur
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection