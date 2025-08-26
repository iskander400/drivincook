@extends('layouts.app')

@section('title', 'Inscription Client')

@section('styles')
<style>
    .content-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white;
        min-height: 100vh !important;
        padding: 2rem 0 !important;
    }
    .register-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .register-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
        padding: 2rem;
    }
    .btn-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
    }
    .btn-custom:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        color: white;
        transform: translateY(-1px);
    }
    .form-label {
        color: #000 !important;
        font-weight: 500;
    }
    h5 {
        color: #667eea !important;
    }
    .form-check-label {
        color: #000 !important;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center" style="padding-top: 120px;">
        <div class="col-lg-8">
            <div class="register-card">
                <div class="register-header">
                    <h4 class="mb-2">
                        <i class="fas fa-user-plus me-2"></i>Créer un compte client
                    </h4>
                    <p class="mb-0 opacity-90">Rejoignez DrivnCook et profitez de tous nos avantages !</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('client.register') }}">
                        @csrf

                        <!-- Informations personnelles -->
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-user me-2"></i>Informations personnelles
                        </h5>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                           id="prenom" name="prenom" value="{{ old('prenom') }}" 
                                           required placeholder="Votre prénom">
                                    @error('prenom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" name="nom" value="{{ old('nom') }}" 
                                           required placeholder="Votre nom">
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" 
                                           required placeholder="votre@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                           id="telephone" name="telephone" value="{{ old('telephone') }}" 
                                           required placeholder="06 12 34 56 78">
                                    @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="date_naissance" class="form-label">Date de naissance <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date_naissance') is-invalid @enderror" 
                                   id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}"
                                   max="{{ date('Y-m-d', strtotime('-13 years')) }}" required>
                            @error('date_naissance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <!-- Adresse -->
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>Adresse (optionnel)
                        </h5>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input type="text" class="form-control @error('adresse') is-invalid @enderror" 
                                   id="adresse" name="adresse" value="{{ old('adresse') }}" 
                                   placeholder="123 rue de la République">
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="ville" class="form-label">Ville</label>
                                    <input type="text" class="form-control @error('ville') is-invalid @enderror" 
                                           id="ville" name="ville" value="{{ old('ville') }}" 
                                           placeholder="Paris">
                                    @error('ville')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="code_postal" class="form-label">Code postal</label>
                                    <input type="text" class="form-control @error('code_postal') is-invalid @enderror" 
                                           id="code_postal" name="code_postal" value="{{ old('code_postal') }}" 
                                           placeholder="75001">
                                    @error('code_postal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Mot de passe -->
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-lock me-2"></i>Sécurité
                        </h5>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" required 
                                               placeholder="Au moins 8 caractères">
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password')">
                                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Au moins 8 caractères</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" required
                                               placeholder="Répétez le mot de passe">
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirmation')">
                                            <i class="fas fa-eye" id="togglePasswordConfirmationIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Préférences -->
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-cog me-2"></i>Préférences
                        </h5>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="langue_preference" class="form-label">Langue <span class="text-danger">*</span></label>
                                    <select class="form-select @error('langue_preference') is-invalid @enderror" 
                                            id="langue_preference" name="langue_preference" required>
                                        <option value="fr" {{ old('langue_preference', 'fr') === 'fr' ? 'selected' : '' }}>🇫🇷 Français</option>
                                        <option value="en" {{ old('langue_preference') === 'en' ? 'selected' : '' }}>🇬🇧 English</option>
                                        <option value="es" {{ old('langue_preference') === 'es' ? 'selected' : '' }}>🇪🇸 Español</option>
                                    </select>
                                    @error('langue_preference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" 
                                           id="newsletter_subscribe" name="newsletter_subscribe" value="1"
                                           {{ old('newsletter_subscribe') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="newsletter_subscribe">
                                        <i class="fas fa-envelope me-1 text-info"></i>
                                        Recevoir la newsletter et les offres spéciales
                                    </label>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-custom btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Créer mon compte
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                En créant un compte, vous acceptez nos 
                                <a href="#" class="text-decoration-none">conditions d'utilisation</a> et notre 
                                <a href="#" class="text-decoration-none">politique de confidentialité</a>.
                            </small>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="text-muted mb-3">Déjà un compte ?</p>
                        <a href="{{ route('client.login') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const iconId = fieldId === 'password' ? 'togglePasswordIcon' : 'togglePasswordConfirmationIcon';
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
@endsection