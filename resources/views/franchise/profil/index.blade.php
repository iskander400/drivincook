@extends('layouts.franchise')

@section('title', 'Mon Profil')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mon Profil</h1>
        <!-- <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.profil.export') }}" class="btn btn-outline-primary">
                <i class="fas fa-download me-2"></i>Exporter mes données
            </a>
        </div> -->
    </div>

    <div class="row">
        <!-- Informations personnelles -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations personnelles</h6>
                </div>
                <div class="card-body text-center">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle mb-3" width="120" height="120">
                    @else
                        <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                            <i class="fas fa-user fa-3x text-white"></i>
                        </div>
                    @endif
                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    @if($user->telephone)
                        <p class="text-muted">
                            <i class="fas fa-phone me-1"></i>{{ $user->telephone }}
                        </p>
                    @endif
                    <small class="text-muted">
                        Membre depuis le {{ $user->created_at->format('d/m/Y') }}
                    </small>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                </div>
                <div class="card-body">
                    @php
                        $ventes = \App\Models\Vente::where('franchise_id', $franchise->id);
                        $totalVentes = $ventes->count();
                        $caTotal = $ventes->sum('montant_total');
                        $tickets = \App\Models\Ticket::where('franchise_id', $franchise->id);
                    @endphp
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h4 text-primary">{{ $totalVentes }}</div>
                            <small class="text-muted">Ventes totales</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 text-success">{{ number_format($caTotal, 0) }}€</div>
                            <small class="text-muted">CA total</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h4 text-warning">{{ $tickets->count() }}</div>
                            <small class="text-muted">Tickets support</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 text-info">{{ $franchise->camions->count() }}</div>
                            <small class="text-muted">Camions</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaires de modification -->
        <div class="col-lg-8">
            <!-- Modifier profil utilisateur -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Modifier mon profil</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('franchise.profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom complet *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" name="telephone" class="form-control" value="{{ old('telephone', $user->telephone) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Photo de profil</label>
                                    <input type="file" name="avatar" class="form-control" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Enregistrer les modifications
                        </button>
                    </form>
                </div>
            </div>

            <!-- Modifier mot de passe -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Changer mon mot de passe</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('franchise.profil.password') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Mot de passe actuel *</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nouveau mot de passe *</label>
                                    <input type="password" name="password" class="form-control" required minlength="8">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirmer le nouveau mot de passe *</label>
                                    <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-2"></i>Changer le mot de passe
                        </button>
                    </form>
                </div>
            </div>

            <!-- Informations franchise -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de ma franchise</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('franchise.profil.franchise') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom de l'entreprise *</label>
                                    <input type="text" name="nom_entreprise" class="form-control" value="{{ old('nom_entreprise', $franchise->nom_entreprise) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">SIRET</label>
                                    <input type="text" name="siret" class="form-control" value="{{ old('siret', $franchise->siret) }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom du contact *</label>
                                    <input type="text" name="nom_contact" class="form-control" value="{{ old('nom_contact', $franchise->nom_contact) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Prénom du contact *</label>
                                    <input type="text" name="prenom_contact" class="form-control" value="{{ old('prenom_contact', $franchise->prenom_contact) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email de la franchise *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $franchise->email) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Téléphone *</label>
                                    <input type="tel" name="telephone" class="form-control" value="{{ old('telephone', $franchise->telephone) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Adresse *</label>
                            <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $franchise->adresse) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Code postal *</label>
                                    <input type="text" name="code_postal" class="form-control" value="{{ old('code_postal', $franchise->code_postal) }}" required>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Ville *</label>
                                    <input type="text" name="ville" class="form-control" value="{{ old('ville', $franchise->ville) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $franchise->description) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Site web</label>
                                    <input type="url" name="site_web" class="form-control" value="{{ old('site_web', $franchise->site_web) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Logo</label>
                                    <input type="file" name="logo" class="form-control" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Mettre à jour la franchise
                        </button>
                    </form>
                </div>
            </div>

            <!-- Préférences de notifications -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Préférences de notifications</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('franchise.profil.notifications') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Types de notifications</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notifications_email" {{ $user->notifications_email ? 'checked' : '' }}>
                                    <label class="form-check-label">Notifications par email</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notifications_sms" {{ $user->notifications_sms ? 'checked' : '' }}>
                                    <label class="form-check-label">Notifications par SMS</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6>Catégories</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notifications_commandes" {{ $user->notifications_commandes ? 'checked' : '' }}>
                                    <label class="form-check-label">Nouvelles commandes</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notifications_factures" {{ $user->notifications_factures ? 'checked' : '' }}>
                                    <label class="form-check-label">Factures et paiements</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notifications_stock" {{ $user->notifications_stock ? 'checked' : '' }}>
                                    <label class="form-check-label">Alertes de stock</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notifications_maintenance" {{ $user->notifications_maintenance ? 'checked' : '' }}>
                                    <label class="form-check-label">Maintenance des camions</label>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-bell me-2"></i>Sauvegarder les préférences
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection