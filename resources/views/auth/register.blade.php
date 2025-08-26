<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Franchisé - DrivnCook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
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
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            background: #e9ecef;
            color: #6c757d;
            font-weight: bold;
        }
        .step.active {
            background: #667eea;
            color: white;
        }
        .step.completed {
            background: #28a745;
            color: white;
        }
        .form-floating label {
            color: #6c757d;
        }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="register-card">
                    <div class="register-header">
                        <h2><i class="fas fa-utensils me-2"></i>DrivnCook</h2>
                        <p class="mb-0">Inscription Franchisé</p>
                        <small>Rejoignez notre réseau de franchises</small>
                    </div>
                    
                    <div class="p-4">
                        <!-- Indicateur d'étapes -->
                        <div class="step-indicator">
                            <div class="step active">1</div>
                            <div class="step">2</div>
                            <div class="step">3</div>
                        </div>

                        <div class="text-center mb-4">
                            <h5>Étape 1 : Informations personnelles</h5>
                            <p class="text-muted">Créez votre compte franchisé</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" id="registerForm">
                            @csrf
                            
                            <!-- Informations personnelles -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" 
                                               class="form-control @error('prenom') is-invalid @enderror" 
                                               id="prenom" 
                                               name="prenom" 
                                               value="{{ old('prenom') }}" 
                                               placeholder="Prénom"
                                               required>
                                        <label for="prenom"><i class="fas fa-user me-2"></i>Prénom</label>
                                        @error('prenom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" 
                                               class="form-control @error('nom') is-invalid @enderror" 
                                               id="nom" 
                                               name="nom" 
                                               value="{{ old('nom') }}" 
                                               placeholder="Nom"
                                               required>
                                        <label for="nom"><i class="fas fa-user me-2"></i>Nom</label>
                                        @error('nom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="Email"
                                       required>
                                <label for="email"><i class="fas fa-envelope me-2"></i>Adresse email</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="tel" 
                                       class="form-control @error('telephone') is-invalid @enderror" 
                                       id="telephone" 
                                       name="telephone" 
                                       value="{{ old('telephone') }}" 
                                       placeholder="Téléphone"
                                       required>
                                <label for="telephone"><i class="fas fa-phone me-2"></i>Téléphone</label>
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="date" 
                                       class="form-control @error('date_naissance') is-invalid @enderror" 
                                       id="date_naissance" 
                                       name="date_naissance" 
                                       value="{{ old('date_naissance') }}" 
                                       placeholder="Date de naissance"
                                       required>
                                <label for="date_naissance"><i class="fas fa-calendar me-2"></i>Date de naissance</label>
                                @error('date_naissance')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text" id="age-info"></div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               id="password" 
                                               name="password" 
                                               placeholder="Mot de passe"
                                               required>
                                        <label for="password"><i class="fas fa-lock me-2"></i>Mot de passe</label>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Minimum 8 caractères</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" 
                                               class="form-control" 
                                               id="password_confirmation" 
                                               name="password_confirmation" 
                                               placeholder="Confirmer mot de passe"
                                               required>
                                        <label for="password_confirmation"><i class="fas fa-lock me-2"></i>Confirmer</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations entreprise -->
                            <hr class="my-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-building me-2"></i>Informations entreprise
                            </h6>

                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control @error('nom_entreprise') is-invalid @enderror" 
                                       id="nom_entreprise" 
                                       name="nom_entreprise" 
                                       value="{{ old('nom_entreprise') }}" 
                                       placeholder="Nom de l'entreprise"
                                       required>
                                <label for="nom_entreprise"><i class="fas fa-store me-2"></i>Nom de l'entreprise</label>
                                @error('nom_entreprise')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select @error('entrepot_id') is-invalid @enderror" 
                                        id="entrepot_id" 
                                        name="entrepot_id" 
                                        required>
                                    <option value="">Choisir un entrepôt...</option>
                                    @foreach($entrepots as $entrepot)
                                        <option value="{{ $entrepot->id }}" {{ old('entrepot_id') == $entrepot->id ? 'selected' : '' }}>
                                            {{ $entrepot->nom }} - {{ $entrepot->ville }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="entrepot_id"><i class="fas fa-warehouse me-2"></i>Entrepôt de rattachement</label>
                                @error('entrepot_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" 
                                          id="motivation" 
                                          name="motivation" 
                                          placeholder="Motivation" 
                                          style="height: 100px">{{ old('motivation') }}</textarea>
                                <label for="motivation"><i class="fas fa-comment me-2"></i>Pourquoi rejoindre DrivnCook ? (optionnel)</label>
                            </div>

                            <!-- Conditions -->
                            <div class="mb-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="text-primary"><i class="fas fa-info-circle me-2"></i>Conditions de franchise</h6>
                                        <ul class="small mb-3">
                                            <li>Droit d'entrée : <strong>50 000,00 €</strong></li>
                                            <li>Commission sur CA : <strong>4%</strong></li>
                                            <li>Obligation d'achat : <strong>80% auprès de DrivnCook</strong></li>
                                            <li>Formation obligatoire incluse</li>
                                        </ul>
                                        
                                        <div class="form-check">
                                            <input class="form-check-input @error('accept_conditions') is-invalid @enderror" 
                                                   type="checkbox" 
                                                   id="accept_conditions" 
                                                   name="accept_conditions" 
                                                   required>
                                            <label class="form-check-label" for="accept_conditions">
                                                J'accepte les conditions de franchise et les 
                                                <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#termsModal">
                                                    termes et conditions générales
                                                </a>
                                            </label>
                                            @error('accept_conditions')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-custom btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Créer mon compte franchisé
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="text-muted">Déjà inscrit ?</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('front.home') }}" class="text-muted text-decoration-none">
                                <i class="fas fa-home me-2"></i>Retour au site
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Termes et Conditions -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-file-contract me-2"></i>Termes et Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Conditions de franchise DrivnCook</h6>
                    <p>En devenant franchisé DrivnCook, vous vous engagez à :</p>
                    <ul>
                        <li>Verser un droit d'entrée de 50 000,00 € TTC</li>
                        <li>Reverser 4% de votre chiffre d'affaires mensuel à DrivnCook</li>
                        <li>Acheter au minimum 80% de vos stocks auprès de nos entrepôts</li>
                        <li>Respecter la charte qualité et l'image de marque DrivnCook</li>
                        <li>Suivre la formation initiale obligatoire</li>
                        <li>Maintenir les standards d'hygiène et de service</li>
                    </ul>
                    
                    <h6>Avantages</h6>
                    <ul>
                        <li>Attribution d'un camion équipé</li>
                        <li>Formation complète incluse</li>
                        <li>Support marketing et commercial</li>
                        <li>Accès aux entrepôts et produits DrivnCook</li>
                        <li>Assistance technique continue</li>
                    </ul>

                    <p><small class="text-muted">
                        Votre demande sera étudiée par nos équipes. Un retour vous sera donné sous 48h.
                    </small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validation de l'âge
        document.getElementById('date_naissance').addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            const age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            // Ajuster l'âge si l'anniversaire n'est pas encore passé cette année
            const actualAge = monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate()) ? age - 1 : age;
            
            const ageInfo = document.getElementById('age-info');
            const submitBtn = document.querySelector('button[type="submit"]');
            
            if (actualAge < 18) {
                ageInfo.className = 'form-text text-danger';
                ageInfo.textContent = `Âge: ${actualAge} ans - Vous devez être majeur (18 ans minimum) pour devenir franchisé`;
                this.classList.add('is-invalid');
                submitBtn.disabled = true;
            } else if (actualAge > 65) {
                ageInfo.className = 'form-text text-warning';
                ageInfo.textContent = `Âge: ${actualAge} ans - Candidature soumise à étude particulière (plus de 65 ans)`;
                this.classList.remove('is-invalid');
                submitBtn.disabled = false;
            } else {
                ageInfo.className = 'form-text text-success';
                ageInfo.textContent = `Âge: ${actualAge} ans - Âge valide pour devenir franchisé ✓`;
                this.classList.remove('is-invalid');
                submitBtn.disabled = false;
            }
        });

        // Validation en temps réel du mot de passe
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirm = this.value;
            
            if (confirm && password !== confirm) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        // Validation de la force du mot de passe
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const feedback = this.nextElementSibling.nextElementSibling;
            
            if (password.length < 8) {
                feedback.className = 'form-text text-danger';
                feedback.textContent = 'Mot de passe trop court (minimum 8 caractères)';
            } else if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(password)) {
                feedback.className = 'form-text text-warning';
                feedback.textContent = 'Pour plus de sécurité, utilisez majuscules, minuscules et chiffres';
            } else {
                feedback.className = 'form-text text-success';
                feedback.textContent = 'Mot de passe fort ✓';
            }
        });
    </script>
</body>
</html>