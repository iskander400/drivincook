@extends('layouts.app')

@section('title', 'Connexion Client')

@section('styles')
<style>
    .content-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white;
        min-height: 100vh !important;
        padding: 2rem 0 !important;
    }
    .login-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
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
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center" style="padding-top: 120px;">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg" style="border: none; border-radius: 15px;">
                <div class="card-header login-header text-center" style="border-radius: 15px 15px 0 0; padding: 2rem;">
                    <h4 class="mb-0">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion Client
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('client.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope text-primary me-2"></i>Adresse e-mail
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" 
                                   required autocomplete="email" autofocus
                                   placeholder="votre@email.com">
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock text-primary me-2"></i>Mot de passe
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required autocomplete="current-password"
                                       placeholder="Votre mot de passe">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" 
                                       {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    Se souvenir de moi
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-custom btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="text-muted mb-3">Pas encore de compte ?</p>
                        <a href="{{ route('client.register') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-user-plus me-2"></i>Créer un compte
                        </a>
                    </div>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <a href="{{ route('client.home') }}" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-1"></i>Continuer sans compte
                            </a>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Avantages de créer un compte -->
            <div class="card mt-4" style="border: none; border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title text-center mb-3">
                        <i class="fas fa-star text-warning me-2"></i>Pourquoi créer un compte ?
                    </h5>
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="text-primary mb-2">
                                <i class="fas fa-history fa-2x"></i>
                            </div>
                            <h6>Historique</h6>
                            <small class="text-muted">Retrouvez toutes vos commandes</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-success mb-2">
                                <i class="fas fa-gift fa-2x"></i>
                            </div>
                            <h6>Fidélité</h6>
                            <small class="text-muted">Gagnez des points et des récompenses</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-info mb-2">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <h6>Rapidité</h6>
                            <small class="text-muted">Commandez plus vite</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');
        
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