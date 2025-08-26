@extends('layouts.app')

@section('title', $evenement->titre)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('client.evenements.index') }}" class="text-decoration-none">Événements</a>
            </li>
            <li class="breadcrumb-item active">{{ $evenement->titre }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Contenu principal -->
        <div class="col-lg-8">
            <!-- En-tête de l'événement -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary fs-6">
                            {{ $evenement->type_evenement_libelle }}
                        </span>
                        @switch($evenement->statut)
                            @case('planifie')
                                <span class="badge bg-info fs-6">Programmé</span>
                                @break
                            @case('en_cours')
                                <span class="badge bg-success fs-6">En cours</span>
                                @break
                            @case('termine')
                                <span class="badge bg-secondary fs-6">Terminé</span>
                                @break
                        @endswitch
                    </div>

                    <h1 class="display-6 text-primary mb-3">{{ $evenement->titre }}</h1>
                    <p class="lead text-muted mb-4">{{ $evenement->description }}</p>

                    <!-- Informations essentielles -->
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-calendar text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Date et heure</h6>
                                    <small class="text-muted">
                                        {{ $evenement->date_debut->format('d/m/Y à H:i') }}
                                        @if($evenement->date_fin)
                                            <br>→ {{ $evenement->date_fin->format('d/m/Y à H:i') }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Lieu</h6>
                                    <small class="text-muted">
                                        @if($evenement->lieu)
                                            {{ $evenement->lieu }}
                                        @elseif($evenement->camion)
                                            {{ $evenement->camion->nom }}
                                        @elseif($evenement->entrepot)
                                            {{ $evenement->entrepot->nom }}
                                        @else
                                            À définir
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>

                        @if($evenement->prix && $evenement->prix > 0)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-euro-sign text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Tarif</h6>
                                        <small class="text-muted">{{ number_format($evenement->prix, 2) }}€ par personne</small>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-gift text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Gratuit</h6>
                                        <small class="text-muted">Participation libre</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($evenement->inscription_requise)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-users text-info"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Places</h6>
                                        <small class="text-muted">
                                            @if($evenement->places_disponibles)
                                                {{ $evenement->places_restantes }} / {{ $evenement->places_disponibles }} disponibles
                                            @else
                                                Illimitées
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Promotions spéciales -->
            @if($evenement->type_evenement === 'achat_avantageux' && ($evenement->reduction_pourcentage || $evenement->reduction_montant))
                <div class="card border-success mb-4">
                    <div class="card-header bg-success bg-opacity-10">
                        <h5 class="text-success mb-0">
                            <i class="fas fa-percent me-2"></i>Offre spéciale
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            @if($evenement->reduction_pourcentage)
                                <h2 class="text-success">-{{ $evenement->reduction_pourcentage }}%</h2>
                                <p>de réduction sur les produits sélectionnés</p>
                            @elseif($evenement->reduction_montant)
                                <h2 class="text-success">-{{ $evenement->reduction_montant }}€</h2>
                                <p>de réduction immédiate</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Adresse complète -->
            @if($evenement->adresse_complete)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>Adresse complète
                        </h5>
                        <p class="card-text">{{ $evenement->adresse_complete }}</p>
                    </div>
                </div>
            @endif

            <!-- Conditions et informations pratiques -->
            @if($evenement->conditions || $evenement->informations_pratiques)
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        @if($evenement->conditions)
                            <div class="mb-4">
                                <h5 class="card-title">
                                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>Conditions particulières
                                </h5>
                                <div class="alert alert-warning">
                                    {{ $evenement->conditions }}
                                </div>
                            </div>
                        @endif

                        @if($evenement->informations_pratiques)
                            <div>
                                <h5 class="card-title">
                                    <i class="fas fa-lightbulb text-info me-2"></i>Informations pratiques
                                </h5>
                                <div class="alert alert-info">
                                    {{ $evenement->informations_pratiques }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar - Inscription -->
        <div class="col-lg-4">
            @if($evenement->inscription_requise)
                <div class="card border-primary sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>Inscription
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($monInscription)
                            <!-- Déjà inscrit -->
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Vous êtes inscrit !</strong>
                                <br><small>{{ $monInscription->nombre_personnes }} personne(s)</small>
                                <br><small>Inscrit le {{ $monInscription->date_inscription->format('d/m/Y') }}</small>
                            </div>

                            @if($monInscription->statut_inscription === 'confirmee' && $evenement->date_debut->diffInHours(now()) > 24)
                                <form method="POST" action="{{ route('client.evenements.annuler', $evenement) }}"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir annuler votre inscription ?')">
                                    @csrf
                                    @method('DELETE')
                                    <div class="mb-3">
                                        <label for="raison_annulation" class="form-label">Raison (optionnel)</label>
                                        <textarea class="form-control" id="raison_annulation" name="raison_annulation" 
                                                  rows="2" placeholder="Pourquoi annulez-vous ?"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="fas fa-times me-2"></i>Annuler mon inscription
                                    </button>
                                </form>
                            @endif
                        @elseif(!$evenement->peut_s_inscrire)
                            <!-- Inscriptions fermées -->
                            <div class="alert alert-warning">
                                <i class="fas fa-lock me-2"></i>
                                Les inscriptions sont fermées.
                            </div>
                            @if($evenement->limite_inscription && $evenement->limite_inscription < now())
                                <small class="text-muted">
                                    Limite dépassée le {{ $evenement->limite_inscription->format('d/m/Y à H:i') }}
                                </small>
                            @endif
                        @elseif($evenement->est_complet)
                            <!-- Événement complet -->
                            <div class="alert alert-danger">
                                <i class="fas fa-users me-2"></i>
                                Événement complet !
                            </div>
                        @else
                            <!-- Formulaire d'inscription -->
                            @guest('client')
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Connectez-vous pour vous inscrire.
                                </div>
                                <a href="{{ route('client.login') }}" class="btn btn-primary w-100 mb-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </a>
                                <a href="{{ route('client.register') }}" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user-plus me-2"></i>Créer un compte
                                </a>
                            @else
                                <form method="POST" action="{{ route('client.evenements.inscrire', $evenement) }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="nombre_personnes" class="form-label">Nombre de personnes *</label>
                                        <select class="form-select @error('nombre_personnes') is-invalid @enderror" 
                                                id="nombre_personnes" name="nombre_personnes" required>
                                            <option value="">Choisir...</option>
                                            @for($i = 1; $i <= min(10, $evenement->places_restantes ?? 10); $i++)
                                                <option value="{{ $i }}" {{ old('nombre_personnes') == $i ? 'selected' : '' }}>
                                                    {{ $i }} personne{{ $i > 1 ? 's' : '' }}
                                                </option>
                                            @endfor
                                        </select>
                                        @error('nombre_personnes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="commentaires" class="form-label">Commentaires</label>
                                        <textarea class="form-control @error('commentaires') is-invalid @enderror" 
                                                  id="commentaires" name="commentaires" rows="2"
                                                  placeholder="Un message pour les organisateurs...">{{ old('commentaires') }}</textarea>
                                        @error('commentaires')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="besoins_particuliers" class="form-label">Besoins particuliers</label>
                                        <textarea class="form-control @error('besoins_particuliers') is-invalid @enderror" 
                                                  id="besoins_particuliers" name="besoins_particuliers" rows="2"
                                                  placeholder="Allergies, régimes spéciaux...">{{ old('besoins_particuliers') }}</textarea>
                                        @error('besoins_particuliers')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-check me-2"></i>Confirmer mon inscription
                                    </button>
                                </form>
                            @endguest
                        @endif

                        @if($evenement->limite_inscription && $evenement->limite_inscription > now())
                            <hr>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Inscriptions ouvertes jusqu'au {{ $evenement->limite_inscription->format('d/m/Y à H:i') }}
                            </small>
                        @endif
                    </div>
                </div>
            @else
                <!-- Pas d'inscription requise -->
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-3x text-success mb-3"></i>
                        <h5 class="text-success">Accès libre</h5>
                        <p class="text-muted">
                            Cet événement ne nécessite pas d'inscription préalable.
                            Venez directement sur place !
                        </p>
                    </div>
                </div>
            @endif

            <!-- Autres événements -->
            <div class="mt-4">
                <h6 class="text-muted">Autres événements</h6>
                <a href="{{ route('client.evenements.index') }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-calendar me-2"></i>Voir tous les événements
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.sticky-top {
    z-index: 1020;
}

.card {
    border-radius: 12px;
}

.bg-opacity-10 {
    opacity: 0.1;
}
</style>
@endsection