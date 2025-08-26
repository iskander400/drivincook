@extends('layouts.app')

@section('title', 'Mon profil')

@section('styles')
<style>
    .client-container {
        background: #f8f9fa;
        min-height: 100vh;
        padding-top: 100px;
    }
    
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 2.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    
    .avatar-container {
        position: relative;
        margin-bottom: 1rem;
    }
    
    .avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        border: 3px solid rgba(255,255,255,0.3);
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        border: 2px solid #f1f3f4;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .btn-update {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        color: white;
    }
    
    .btn-danger-custom {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-danger-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        color: white;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f1f3f4;
    }
    
    .info-row {
        padding: 1rem 0;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .preference-item {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }
    
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }
    
    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    
    input:checked + .slider {
        background-color: #667eea;
    }
    
    input:checked + .slider:before {
        transform: translateX(26px);
    }
</style>
@endsection

@section('content')
<div class="client-container">
    <div class="container">
        <!-- En-tête de profil -->
        <div class="profile-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="avatar-container me-4">
                            <div class="avatar">
                                {{ strtoupper(substr($client->prenom, 0, 1)) }}{{ strtoupper(substr($client->nom, 0, 1)) }}
                            </div>
                        </div>
                        <div>
                            <h2 class="mb-1">{{ $client->prenom }} {{ $client->nom }}</h2>
                            <p class="mb-0 opacity-75">{{ $client->email }}</p>
                            <small class="opacity-75">Membre depuis {{ $client->created_at->format('M Y') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button class="btn btn-light btn-sm" onclick="document.getElementById('photoForm').style.display='block'">
                        <i class="fas fa-camera me-1"></i>Changer la photo
                    </button>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Informations personnelles -->
            <div class="col-lg-8 mb-4">
                <div class="form-card">
                    <h5 class="section-title">
                        <i class="fas fa-user me-2"></i>Informations personnelles
                    </h5>
                    
                    <form method="POST" action="{{ route('client.profil.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prénom</label>
                                <input type="text" class="form-control" name="prenom" value="{{ old('prenom', $client->prenom) }}" required>
                                @error('prenom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom</label>
                                <input type="text" class="form-control" name="nom" value="{{ old('nom', $client->nom) }}" required>
                                @error('nom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $client->email) }}" required>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" name="telephone" value="{{ old('telephone', $client->telephone) }}">
                                @error('telephone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date de naissance</label>
                                <input type="date" class="form-control" name="date_naissance" value="{{ old('date_naissance', $client->date_naissance?->format('Y-m-d')) }}">
                                @error('date_naissance')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Genre</label>
                                <select class="form-control" name="genre">
                                    <option value="">Non spécifié</option>
                                    <option value="homme" {{ old('genre', $client->genre) === 'homme' ? 'selected' : '' }}>Homme</option>
                                    <option value="femme" {{ old('genre', $client->genre) === 'femme' ? 'selected' : '' }}>Femme</option>
                                    <option value="autre" {{ old('genre', $client->genre) === 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('genre')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="mb-3">Adresse</h6>
                        <div class="mb-3">
                            <label class="form-label">Adresse complète</label>
                            <input type="text" class="form-control" name="adresse" value="{{ old('adresse', $client->adresse) }}">
                            @error('adresse')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Code postal</label>
                                <input type="text" class="form-control" name="code_postal" value="{{ old('code_postal', $client->code_postal) }}">
                                @error('code_postal')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Ville</label>
                                <input type="text" class="form-control" name="ville" value="{{ old('ville', $client->ville) }}">
                                @error('ville')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pays</label>
                                <input type="text" class="form-control" name="pays" value="{{ old('pays', $client->pays ?? 'France') }}">
                                @error('pays')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn-update">
                                <i class="fas fa-save me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Changer le mot de passe -->
                <div class="form-card">
                    <h5 class="section-title">
                        <i class="fas fa-lock me-2"></i>Modifier le mot de passe
                    </h5>
                    
                    <form method="POST" action="{{ route('client.profil.password') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" class="form-control" name="current_password" required>
                            @error('current_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control" name="password" required>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirmer le mot de passe</label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn-update">
                                <i class="fas fa-key me-2"></i>Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Préférences et statistiques -->
            <div class="col-lg-4">
                <!-- Préférences -->
                <div class="form-card">
                    <h5 class="section-title">
                        <i class="fas fa-cog me-2"></i>Préférences
                    </h5>
                    
                    <form method="POST" action="{{ route('client.profil.preferences') }}">
                        @csrf
                        
                        <div class="preference-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Newsletter</h6>
                                    <small class="text-muted">Recevoir nos offres par email</small>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="newsletter_subscribe" value="1" {{ $client->newsletter_subscribe ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="preference-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Notifications push</h6>
                                    <small class="text-muted">Statut des commandes</small>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="notifications_push" value="1" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Langue préférée</label>
                            <select class="form-control" name="langue_preference">
                                <option value="fr" {{ $client->langue_preference === 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="en" {{ $client->langue_preference === 'en' ? 'selected' : '' }}>English</option>
                                <option value="es" {{ $client->langue_preference === 'es' ? 'selected' : '' }}>Español</option>
                            </select>
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                Sauvegarder
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Statistiques rapides -->
                <div class="form-card">
                    <h5 class="section-title">
                        <i class="fas fa-chart-bar me-2"></i>Mes statistiques
                    </h5>
                    
                    <div class="info-row">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Commandes totales</span>
                            <span class="fw-bold">{{ $stats['total_commandes'] ?? 0 }}</span>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Montant dépensé</span>
                            <span class="fw-bold">{{ number_format($stats['montant_total'] ?? 0, 0) }}€</span>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Points fidélité</span>
                            <span class="fw-bold text-warning">{{ $stats['points_fidelite'] ?? 0 }}</span>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Dernière commande</span>
                            <span class="fw-bold">{{ $stats['derniere_commande'] ?? 'Jamais' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions dangereuses -->
                <div class="form-card">
                    <h5 class="section-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Zone dangereuse
                    </h5>
                    
                    <div class="mb-3">
                        <h6>Supprimer mon compte</h6>
                        <p class="text-muted small">Cette action est irréversible. Toutes vos données seront définitivement supprimées.</p>
                        <button class="btn-danger-custom btn-sm" onclick="confirm('Êtes-vous sûr de vouloir supprimer votre compte ?') && document.getElementById('deleteForm').submit()">
                            <i class="fas fa-trash me-1"></i>Supprimer mon compte
                        </button>
                        
                        <form id="deleteForm" method="POST" action="{{ route('client.profil.delete') }}" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection