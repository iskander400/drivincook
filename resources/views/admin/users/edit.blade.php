@extends('layouts.admin')

@section('title', 'Modifier - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Modifier l'utilisateur</h1>
            <p class="text-muted mb-0">{{ $user->name }} - {{ ucfirst($user->type) }}</p>
        </div>
        <div>
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-info me-2">
                <i class="fas fa-eye"></i> Voir les détails
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>Modifier les informations
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <!-- Nom -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rôle -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle *</label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="">Choisir un rôle...</option>
                                <option value="admin" {{ old('role', $user->type) == 'admin' ? 'selected' : '' }}>
                                    Administrateur (accès complet au système)
                                </option>
                                <option value="franchise" {{ old('role', $user->type) == 'franchise' ? 'selected' : '' }}>
                                    Franchisé (gestion de franchise)
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($user->id === auth()->id())
                                <div class="form-text text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Attention: Modifier votre propre rôle peut vous faire perdre l'accès à cette page.
                                </div>
                            @endif
                        </div>

                        <!-- Séparateur -->
                        <hr class="my-4">
                        <h6 class="text-muted mb-3">Changer le mot de passe (optionnel)</h6>

                        <!-- Nouveau mot de passe -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Laissez vide pour conserver le mot de passe actuel</div>
                        </div>

                        <!-- Confirmation du mot de passe -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                            <input type="password" class="form-control" id="password_confirmation" 
                                   name="password_confirmation">
                        </div>

                        <!-- Informations sur le compte -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Informations:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Compte créé le: <strong>{{ $user->created_at->format('d/m/Y à H:i') }}</strong></li>
                                <li>Dernière modification: <strong>{{ $user->updated_at->format('d/m/Y à H:i') }}</strong></li>
                                @if($user->email_verified_at)
                                    <li>Email vérifié le: <strong>{{ $user->email_verified_at->format('d/m/Y à H:i') }}</strong></li>
                                @else
                                    <li class="text-warning">Email non vérifié</li>
                                @endif
                            </ul>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validation côté client
document.getElementById('password').addEventListener('input', function() {
    const passwordConfirm = document.getElementById('password_confirmation');
    const password = this.value;
    
    if (password.length > 0) {
        passwordConfirm.required = true;
        passwordConfirm.parentElement.querySelector('.form-label').textContent = 'Confirmer le nouveau mot de passe *';
    } else {
        passwordConfirm.required = false;
        passwordConfirm.value = '';
        passwordConfirm.parentElement.querySelector('.form-label').textContent = 'Confirmer le nouveau mot de passe';
    }
});
</script>
@endsection