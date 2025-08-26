@extends('layouts.admin')

@section('title', 'Détail du signalement')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Signalement #{{ $signalement->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.signalements.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Détails du signalement</h6>
                    @switch($signalement->urgence)
                        @case('critique')
                            <span class="badge" style="background-color: #dc3545 !important; color: white !important; font-weight: bold; padding: 8px 16px; font-size: 1rem;">
                                🔴 CRITIQUE
                            </span>
                            @break
                        @case('haute')
                            <span class="badge" style="background-color: #fd7e14 !important; color: white !important; font-weight: bold; padding: 8px 16px; font-size: 1rem;">
                                🟠 HAUTE
                            </span>
                            @break
                        @case('moyenne')
                            <span class="badge" style="background-color: #ffc107 !important; color: #000000 !important; font-weight: bold; padding: 8px 16px; font-size: 1rem;">
                                🟡 MOYENNE
                            </span>
                            @break
                        @case('faible')
                            <span class="badge" style="background-color: #28a745 !important; color: white !important; font-weight: bold; padding: 8px 16px; font-size: 1rem;">
                                🟢 FAIBLE
                            </span>
                            @break
                    @endswitch
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations du camion</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Nom:</th>
                                    <td><strong>{{ $signalement->camion->nom ?? 'Camion #' . $signalement->camion->id }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Immatriculation:</th>
                                    <td>
                                        <span class="badge" style="background-color: #343a40 !important; color: white !important; font-weight: bold; padding: 6px 12px;">
                                            {{ $signalement->camion->numero_immatriculation }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Marque/Modèle:</th>
                                    <td>{{ $signalement->camion->marque }} {{ $signalement->camion->modele }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Informations de la franchise</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Entreprise:</th>
                                    <td><strong>{{ $signalement->franchise->nom_entreprise }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Contact:</th>
                                    <td>{{ $signalement->franchise->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $signalement->franchise->user->email }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-warning">Détails de la panne</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Type de panne:</th>
                                    <td><strong>{{ $signalement->type_panne }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Date signalement:</th>
                                    <td>{{ $signalement->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @if($signalement->date_resolution)
                                <tr>
                                    <th>Date résolution:</th>
                                    <td>{{ $signalement->date_resolution->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-info">Statut actuel</h6>
                            @switch($signalement->statut)
                                @case('en_attente')
                                    <span class="badge" style="background-color: #6c757d !important; color: white !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                        <i class="fas fa-clock"></i> EN ATTENTE
                                    </span>
                                    <p class="small text-muted mt-2">Le signalement n'a pas encore été traité</p>
                                    @break
                                @case('en_cours')
                                    <span class="badge" style="background-color: #17a2b8 !important; color: white !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                        <i class="fas fa-tools"></i> EN COURS
                                    </span>
                                    <p class="small text-muted mt-2">La panne est en cours de traitement</p>
                                    @break
                                @case('resolu')
                                    <span class="badge" style="background-color: #28a745 !important; color: white !important; font-weight: bold; padding: 12px 20px; font-size: 1.1rem;">
                                        <i class="fas fa-check"></i> RÉSOLU
                                    </span>
                                    <p class="small text-muted mt-2">La panne a été résolue</p>
                                    @break
                            @endswitch
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-danger">Description du problème</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $signalement->description }}
                        </div>
                    </div>

                    @if($signalement->commentaire_admin)
                    <div class="mb-4">
                        <h6 class="text-success">Commentaire administrateur</h6>
                        <div class="bg-success bg-opacity-10 p-3 rounded border border-success">
                            {{ $signalement->commentaire_admin }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions et informations -->
        <div class="col-md-4">
            <!-- Gestion du statut -->
            @if($signalement->statut !== 'resolu')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Gestion du statut</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.signalements.statut', $signalement) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="statut" class="form-label">Nouveau statut</label>
                            <select class="form-control" id="statut" name="statut" required>
                                <option value="en_attente" {{ $signalement->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="en_cours" {{ $signalement->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="resolu" {{ $signalement->statut == 'resolu' ? 'selected' : '' }}>Résolu</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="commentaire_admin" class="form-label">Commentaire (optionnel)</label>
                            <textarea class="form-control" id="commentaire_admin" name="commentaire_admin" rows="3" 
                                      placeholder="Ajoutez un commentaire sur les actions entreprises...">{{ $signalement->commentaire_admin }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Mettre à jour
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Actions rapides -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Actions rapides</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.camions.show', $signalement->camion) }}" class="btn btn-outline-primary">
                            <i class="fas fa-truck me-2"></i>Voir le camion
                        </a>
                        <a href="{{ route('admin.franchises.show', $signalement->franchise) }}" class="btn btn-outline-info">
                            <i class="fas fa-building me-2"></i>Voir la franchise
                        </a>
                        <a href="mailto:{{ $signalement->franchise->user->email }}" class="btn btn-outline-warning">
                            <i class="fas fa-envelope me-2"></i>Contacter
                        </a>
                    </div>
                </div>
            </div>

            <!-- Informations temps -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">Informations temporelles</h6>
                </div>
                <div class="card-body">
                    <p><strong>Signalé le :</strong><br>{{ $signalement->created_at->format('d/m/Y à H:i') }}</p>
                    <p><strong>Temps écoulé :</strong><br>
                        @if($signalement->statut === 'resolu')
                            {{ $signalement->created_at->diffForHumans($signalement->date_resolution) }}
                        @else
                            {{ $signalement->created_at->diffForHumans() }}
                        @endif
                    </p>
                    @if($signalement->date_resolution)
                    <p><strong>Résolu le :</strong><br>{{ $signalement->date_resolution->format('d/m/Y à H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection