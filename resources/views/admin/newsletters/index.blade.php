@extends('layouts.admin')

@section('title', 'Gestion des Newsletters')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1> 
                <!-- <i class="fas fa-envelope me-2"></i> -->
                Gestion des Newsletters</h1>
                <a href="{{ route('admin.newsletters.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Créer une newsletter
                </a>
            </div>

            <!-- Statistiques globales -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistiques['total_newsletters'] }}</h4>
                                    <small>Total newsletters</small>
                                </div>
                                <i class="fas fa-envelope fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistiques['newsletters_envoyees'] }}</h4>
                                    <small>Envoyées</small>
                                </div>
                                <i class="fas fa-paper-plane fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $statistiques['newsletters_plannifiees'] }}</h4>
                                    <small>Planifiées</small>
                                </div>
                                <i class="fas fa-clock fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ number_format($statistiques['taux_ouverture_moyen'], 1) }}%</h4>
                                    <small>Taux ouverture moyen</small>
                                </div>
                                <i class="fas fa-eye fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des newsletters -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list me-2"></i>Liste des newsletters</h5>
                </div>
                <div class="card-body">
                    @if($newsletters->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Date envoi</th>
                                        <th>Destinataires</th>
                                        <th>Taux ouverture</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($newsletters as $newsletter)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $newsletter->titre }}</strong><br>
                                                    <small class="text-muted">{{ $newsletter->sujet }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst($newsletter->type_campagne) }}</span>
                                            </td>
                                            <td>
                                                @switch($newsletter->statut)
                                                    @case('brouillon')
                                                        <span class="badge bg-secondary">Brouillon</span>
                                                        @break
                                                    @case('plannifiee')
                                                        <span class="badge bg-warning">Planifiée</span>
                                                        @break
                                                    @case('en_cours')
                                                        <span class="badge bg-info">En cours</span>
                                                        @break
                                                    @case('envoyee')
                                                        <span class="badge bg-success">Envoyée</span>
                                                        @break
                                                    @case('erreur')
                                                        <span class="badge bg-danger">Erreur</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                @if($newsletter->date_envoyee)
                                                    {{ $newsletter->date_envoyee->format('d/m/Y H:i') }}
                                                @elseif($newsletter->date_plannifiee)
                                                    <small class="text-muted">Planifiée pour {{ $newsletter->date_plannifiee->format('d/m/Y H:i') }}</small>
                                                @else
                                                    <small class="text-muted">-</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($newsletter->destinataires_count > 0)
                                                    {{ $newsletter->destinataires_count }}
                                                    @if($newsletter->envoyes_count > 0)
                                                        <br><small class="text-success">{{ $newsletter->envoyes_count }} envoyés</small>
                                                    @endif
                                                    @if($newsletter->erreurs_count > 0)
                                                        <br><small class="text-danger">{{ $newsletter->erreurs_count }} erreurs</small>
                                                    @endif
                                                @else
                                                    <small class="text-muted">-</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($newsletter->taux_ouverture)
                                                    {{ number_format($newsletter->taux_ouverture, 1) }}%
                                                @else
                                                    <small class="text-muted">-</small>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.newsletters.show', $newsletter) }}" 
                                                       class="btn btn-sm btn-outline-primary" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if($newsletter->statut !== 'envoyee')
                                                        <a href="{{ route('admin.newsletters.edit', $newsletter) }}" 
                                                           class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    
                                                    <form method="POST" action="{{ route('admin.newsletters.duplicate', $newsletter) }}" 
                                                          class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-info" title="Dupliquer">
                                                            <i class="fas fa-copy"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    @if($newsletter->statut !== 'envoyee')
                                                        <form method="POST" action="{{ route('admin.newsletters.destroy', $newsletter) }}" 
                                                              class="d-inline" 
                                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette newsletter ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $newsletters->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune newsletter créée.</p>
                            <a href="{{ route('admin.newsletters.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Créer ma première newsletter
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection