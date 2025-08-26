@extends('layouts.admin')

@section('title', 'Demandes en attente')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Demandes de franchise en attente</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <span class="badge bg-warning fs-6">{{ $franchises->count() }} demande(s) en attente</span>
        </div>
    </div>

    @if($franchises->count() > 0)
        <div class="row">
            @foreach($franchises as $franchise)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">
                                <i class="fas fa-clock me-2"></i>{{ $franchise->numero_franchise }}
                                <span class="badge bg-dark ms-2">{{ $franchise->created_at->diffForHumans() }}</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $franchise->nom_entreprise }}</h5>
                            <p class="card-text">
                                <strong>Responsable :</strong> {{ $franchise->user->name }}<br>
                                <strong>Email :</strong> {{ $franchise->user->email }}<br>
                                <strong>Entrepôt souhaité :</strong> {{ $franchise->entrepot->nom }}
                            </p>
                            
                            @if($franchise->notes && str_contains($franchise->notes, 'Inscription automatique'))
                                <div class="alert alert-info py-2">
                                    <small>
                                        <strong>Motivation :</strong><br>
                                        {{ str_replace('Inscription automatique - ', '', $franchise->notes) }}
                                    </small>
                                </div>
                            @endif

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#approveModal{{ $franchise->id }}">
                                    <i class="fas fa-check"></i> Approuver la demande
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#rejectModal{{ $franchise->id }}">
                                    <i class="fas fa-times"></i> Rejeter la demande
                                </button>
                                <a href="{{ route('admin.franchises.show', $franchise) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Voir détails
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Modal d'approbation -->
                    <div class="modal fade" id="approveModal{{ $franchise->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-check me-2"></i>Approuver la franchise
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('admin.franchises.approve', $franchise) }}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="alert alert-success">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>Approbation de la franchise {{ $franchise->numero_franchise }}</strong>
                                        </div>
                                        
                                        <p>En approuvant cette demande, la franchise sera :</p>
                                        <ul>
                                            <li>✅ Activée dans le système</li>
                                            <li>✅ Habilitée à passer des commandes</li>
                                            <li>✅ Prête pour l'attribution d'un camion</li>
                                        </ul>

                                        <div class="form-group">
                                            <label for="notes_approbation">Message d'approbation (optionnel)</label>
                                            <textarea name="notes_approbation" id="notes_approbation" 
                                                    class="form-control" rows="3"
                                                    placeholder="Message de bienvenue pour le nouveau franchisé..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check me-2"></i>Confirmer l'approbation
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal de rejet -->
                    <div class="modal fade" id="rejectModal{{ $franchise->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-times me-2"></i>Rejeter la demande
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('admin.franchises.reject', $franchise) }}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="alert alert-danger">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Attention :</strong> Cette action supprimera définitivement la demande.
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="raison_rejet">Raison du rejet <span class="text-danger">*</span></label>
                                            <select name="raison_rejet" id="raison_rejet" class="form-control mb-3" required>
                                                <option value="">Choisir une raison...</option>
                                                <option value="Dossier incomplet">Dossier incomplet</option>
                                                <option value="Zone géographique saturée">Zone géographique saturée</option>
                                                <option value="Critères non remplis">Critères non remplis</option>
                                                <option value="Informations non vérifiables">Informations non vérifiables</option>
                                                <option value="Autre">Autre raison</option>
                                            </select>
                                            
                                            <label for="commentaire_rejet">Commentaire détaillé</label>
                                            <textarea name="commentaire_rejet" id="commentaire_rejet" 
                                                    class="form-control" rows="3"
                                                    placeholder="Expliquez les raisons du rejet pour informer le candidat..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-times me-2"></i>Confirmer le rejet
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-check-circle fa-4x text-success mb-4"></i>
            <h4>Aucune demande en attente</h4>
            <p class="text-muted">Toutes les demandes de franchise ont été traitées.</p>
            <a href="{{ route('admin.franchises.index') }}" class="btn btn-primary">
                <i class="fas fa-store me-2"></i>Voir toutes les franchises
            </a>
        </div>
    @endif
@endsection