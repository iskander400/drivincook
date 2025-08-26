@extends('layouts.admin')

@section('title', 'Gestion des franchises')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestion des franchises</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.franchises.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle franchise
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>N° Franchise</th>
                            <th>Entreprise</th>
                            <th>Responsable</th>
                            <th>Entrepôt</th>
                            <th>Date signature</th>
                            <th>Camions</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($franchises as $franchise)
                        <tr>
                            <td>
                                <strong class="text-primary">{{ $franchise->numero_franchise }}</strong>
                            </td>
                            <td>{{ $franchise->nom_entreprise }}</td>
                            <td>
                                <div>{{ $franchise->user->name }}</div>
                                <small class="text-muted">{{ $franchise->user->email }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $franchise->entrepot->nom }}</span>
                            </td>
                            <td>{{ $franchise->date_signature->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $franchise->camions->count() }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $franchise->actif ? 'success' : 'danger' }}">
                                    {{ $franchise->actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.franchises.show', $franchise) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.franchises.edit', $franchise) }}" 
                                       class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $franchise->id }}" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de suppression -->
                                <div class="modal fade" id="deleteModal{{ $franchise->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Confirmer la suppression</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Êtes-vous sûr de vouloir supprimer la franchise <strong>{{ $franchise->nom_entreprise }}</strong> ?</p>
                                                <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Cette action est irréversible.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <form method="POST" action="{{ route('admin.franchises.destroy', $franchise) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-store fa-2x text-muted mb-3"></i>
                                <p class="text-muted">Aucune franchise enregistrée</p>
                                <a href="{{ route('admin.franchises.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Créer la première franchise
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($franchises->hasPages())
            <div class="d-flex justify-content-center">
                {{ $franchises->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection