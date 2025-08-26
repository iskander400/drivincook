@extends('layouts.admin')

@section('title', 'Événement - ' . $evenement->titre)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>
            <!-- <i class="fas fa-calendar-alt text-primary me-2"></i> -->
            {{ $evenement->titre }}</h1>
            <p class="text-muted mb-0">{{ $evenement->type_evenement_libelle }} • Créé le {{ $evenement->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.evenements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
            @if($evenement->peutEtreModifie())
                <a href="{{ route('admin.evenements.edit', $evenement) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Modifier
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <!-- Détails de l'événement -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <!-- <i class="fas fa-info-circle me-2"></i> -->
                        Détails de l'événement</h5>
                        @switch($evenement->statut)
                            @case('planifie')
                                <span class="badge bg-info fs-6">{{ $evenement->statut_libelle }}</span>
                                @break
                            @case('en_cours')
                                <span class="badge bg-success fs-6">{{ $evenement->statut_libelle }}</span>
                                @break
                            @case('termine')
                                <span class="badge bg-secondary fs-6">{{ $evenement->statut_libelle }}</span>
                                @break
                            @case('annule')
                                <span class="badge bg-danger fs-6">{{ $evenement->statut_libelle }}</span>
                                @break
                        @endswitch
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Type d'événement</h6>
                            <p class="mb-0">{{ $evenement->type_evenement_libelle }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Créé par</h6>
                            <p class="mb-0">
                                @if($evenement->createur)
                                    {{ $evenement->createur->name }}
                                @else
                                    <em>Utilisateur supprimé</em>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted">Description</h6>
                        <p class="mb-0">{{ $evenement->description }}</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Date et heure de début</h6>
                            <p class="mb-0">
                                <i class="fas fa-calendar me-2"></i>{{ $evenement->date_debut->format('d/m/Y') }}
                                <br>
                                <i class="fas fa-clock me-2"></i>{{ $evenement->date_debut->format('H:i') }}
                            </p>
                        </div>
                        @if($evenement->date_fin)
                            <div class="col-md-6">
                                <h6 class="text-muted">Date et heure de fin</h6>
                                <p class="mb-0">
                                    <i class="fas fa-calendar me-2"></i>{{ $evenement->date_fin->format('d/m/Y') }}
                                    <br>
                                    <i class="fas fa-clock me-2"></i>{{ $evenement->date_fin->format('H:i') }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Localisation -->
                    <div class="mb-4">
                        <h6 class="text-muted">Localisation</h6>
                        @if($evenement->camion)
                            <p class="mb-0">
                                <i class="fas fa-truck me-2"></i>{{ $evenement->camion->nom }}
                                @if($evenement->camion->plaque)
                                    ({{ $evenement->camion->plaque }})
                                @endif
                            </p>
                        @elseif($evenement->entrepot)
                            <p class="mb-0">
                                <i class="fas fa-warehouse me-2"></i>{{ $evenement->entrepot->nom }}
                                @if($evenement->entrepot->adresse)
                                    <br><small class="text-muted">{{ $evenement->entrepot->adresse }}</small>
                                @endif
                            </p>
                        @elseif($evenement->lieu)
                            <p class="mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $evenement->lieu }}
                            </p>
                        @else
                            <p class="mb-0 text-muted">
                                <i class="fas fa-question-circle me-2"></i>Lieu à définir
                            </p>
                        @endif
                        
                        @if($evenement->adresse_complete)
                            <div class="mt-2">
                                <small class="text-muted">Adresse complète :</small>
                                <br>{{ $evenement->adresse_complete }}
                            </div>
                        @endif
                    </div>

                    @if($evenement->conditions)
                        <div class="mb-4">
                            <h6 class="text-muted">Conditions particulières</h6>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>{{ $evenement->conditions }}
                            </div>
                        </div>
                    @endif

                    @if($evenement->informations_pratiques)
                        <div class="mb-4">
                            <h6 class="text-muted">Informations pratiques</h6>
                            <div class="alert alert-light">
                                <i class="fas fa-lightbulb me-2"></i>{{ $evenement->informations_pratiques }}
                            </div>
                        </div>
                    @endif

                    <!-- Promotions (pour achats avantageux) -->
                    @if($evenement->type_evenement === 'achat_avantageux' && ($evenement->reduction_pourcentage || $evenement->reduction_montant))
                        <div class="mb-4">
                            <h6 class="text-muted">Configuration de la promotion</h6>
                            <div class="alert alert-success">
                                <i class="fas fa-percent me-2"></i>
                                @if($evenement->reduction_pourcentage)
                                    Réduction de {{ $evenement->reduction_pourcentage }}%
                                @elseif($evenement->reduction_montant)
                                    Réduction de {{ $evenement->reduction_montant }}€
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Liste des inscriptions -->
            @if($evenement->inscription_requise && $evenement->inscriptions->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Inscriptions ({{ $evenement->inscriptions->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Email</th>
                                        <th>Date inscription</th>
                                        <th>Nb personnes</th>
                                        <th>Statut</th>
                                        <th>Commentaires</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($evenement->inscriptions->sortByDesc('date_inscription') as $inscription)
                                        <tr>
                                            <td>
                                                @if($inscription->client)
                                                    {{ $inscription->client->prenom }} {{ $inscription->client->nom }}
                                                @else
                                                    <em>Client supprimé</em>
                                                @endif
                                            </td>
                                            <td>
                                                @if($inscription->client)
                                                    {{ $inscription->client->email }}
                                                @endif
                                            </td>
                                            <td>{{ $inscription->date_inscription->format('d/m/Y H:i') }}</td>
                                            <td class="text-center">{{ $inscription->nombre_personnes }}</td>
                                            <td>
                                                @switch($inscription->statut_inscription)
                                                    @case('confirmee')
                                                        <span class="badge bg-success">Confirmée</span>
                                                        @break
                                                    @case('en_attente')
                                                        <span class="badge bg-warning">En attente</span>
                                                        @break
                                                    @case('annulee')
                                                        <span class="badge bg-danger">Annulée</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                @if($inscription->commentaires)
                                                    <small>{{ Str::limit($inscription->commentaires, 50) }}</small>
                                                @else
                                                    <small class="text-muted">Aucun</small>
                                                @endif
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

        <!-- Sidebar avec actions et statistiques -->
        <div class="col-lg-4">
            <!-- Statistiques des inscriptions -->
            @if($evenement->inscription_requise)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques inscriptions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <h4 class="text-success mb-1">{{ $statistiques['inscriptions_confirmees'] }}</h4>
                                <small class="text-muted">Confirmées</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-warning mb-1">{{ $statistiques['inscriptions_en_attente'] }}</h4>
                                <small class="text-muted">En attente</small>
                            </div>
                        </div>
                        
                        @if($evenement->places_disponibles)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small>Places occupées</small>
                                    <small>{{ $evenement->inscriptions_count }} / {{ $evenement->places_disponibles }}</small>
                                </div>
                                <div class="progress">
                                    @php
                                        $pourcentage = $evenement->places_disponibles > 0 ? ($evenement->inscriptions_count / $evenement->places_disponibles) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar {{ $pourcentage >= 100 ? 'bg-danger' : ($pourcentage >= 80 ? 'bg-warning' : 'bg-success') }}" 
                                         style="width: {{ min(100, $pourcentage) }}%"></div>
                                </div>
                                <small class="text-muted">
                                    @if($statistiques['places_restantes'] !== null)
                                        {{ $statistiques['places_restantes'] }} places restantes
                                    @endif
                                </small>
                            </div>
                        @endif

                        @if($statistiques['inscriptions_annulees'] > 0)
                            <div class="text-center mt-2">
                                <small class="text-danger">{{ $statistiques['inscriptions_annulees'] }} annulation(s)</small>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Informations complémentaires -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Configuration</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Inscription requise :</small>
                        <br>
                        @if($evenement->inscription_requise)
                            <span class="badge bg-success">Oui</span>
                            @if(!$evenement->inscription_ouverte)
                                <span class="badge bg-warning ms-1">Fermées</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">Non</span>
                        @endif
                    </div>

                    @if($evenement->limite_inscription)
                        <div class="mb-3">
                            <small class="text-muted">Limite d'inscription :</small>
                            <br>{{ $evenement->limite_inscription->format('d/m/Y à H:i') }}
                        </div>
                    @endif

                    @if($evenement->prix && $evenement->prix > 0)
                        <div class="mb-3">
                            <small class="text-muted">Prix :</small>
                            <br><strong>{{ number_format($evenement->prix, 2) }}€</strong>
                        </div>
                    @else
                        <div class="mb-3">
                            <small class="text-muted">Prix :</small>
                            <br><span class="badge bg-success">Gratuit</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Actions</h5>
                </div>
                <div class="card-body">
                    <!-- Changement de statut -->
                    @if($evenement->peutEtreModifie())
                        <div class="mb-3">
                            <label class="form-label">Changer le statut :</label>
                            <form method="POST" action="{{ route('admin.evenements.changerStatut', $evenement) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <div class="input-group">
                                    <select name="statut" class="form-select">
                                        <option value="planifie" {{ $evenement->statut == 'planifie' ? 'selected' : '' }}>Planifié</option>
                                        <option value="en_cours" {{ $evenement->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                        <option value="termine" {{ $evenement->statut == 'termine' ? 'selected' : '' }}>Terminé</option>
                                        <option value="annule" {{ $evenement->statut == 'annule' ? 'selected' : '' }}>Annulé</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- Notifications -->
                    <div class="d-grid gap-2">
                        @if(!$evenement->notification_envoyee)
                            <form method="POST" action="{{ route('admin.evenements.envoyerNotification', $evenement) }}">
                                @csrf
                                <button type="submit" class="btn btn-info w-100"
                                        onclick="return confirm('Envoyer une notification à tous les clients abonnés ?')">
                                    <i class="fas fa-bell me-2"></i>Envoyer notification
                                </button>
                            </form>
                        @else
                            <button class="btn btn-outline-info w-100" disabled>
                                <i class="fas fa-check me-2"></i>Notification envoyée
                            </button>
                        @endif

                        @if($evenement->inscription_requise && $evenement->inscriptionsConfirmees->count() > 0)
                            @if(!$evenement->rappel_envoye)
                                <form method="POST" action="{{ route('admin.evenements.envoyerRappel', $evenement) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100"
                                            onclick="return confirm('Envoyer un rappel aux {{ $evenement->inscriptionsConfirmees->count() }} participant(s) inscrit(s) ?')">
                                        <i class="fas fa-clock me-2"></i>Rappel participants
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-outline-warning w-100" disabled>
                                    <i class="fas fa-check me-2"></i>Rappel envoyé
                                </button>
                            @endif
                        @endif
                    </div>

                    <!-- Suppression -->
                    @if($evenement->peutEtreModifie())
                        <hr>
                        <form method="POST" action="{{ route('admin.evenements.destroy', $evenement) }}" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ? Cette action est irréversible.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Supprimer l'événement
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection