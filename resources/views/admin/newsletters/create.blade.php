@extends('layouts.admin')

@section('title', 'Créer une Newsletter')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-plus me-2"></i>Créer une Newsletter</h1>
                <a href="{{ route('admin.newsletters.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-edit me-2"></i>Informations de la newsletter</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.newsletters.store') }}">
                                @csrf
                                
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label for="titre" class="form-label">Titre de la newsletter *</label>
                                        <input type="text" 
                                               class="form-control @error('titre') is-invalid @enderror" 
                                               id="titre" 
                                               name="titre" 
                                               value="{{ old('titre') }}" 
                                               required>
                                        @error('titre')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="type_campagne" class="form-label">Type de campagne *</label>
                                        <select class="form-select @error('type_campagne') is-invalid @enderror" 
                                                id="type_campagne" 
                                                name="type_campagne" 
                                                required>
                                            <option value="">Choisir...</option>
                                            <option value="newsletter_mensuelle" {{ old('type_campagne') === 'newsletter_mensuelle' ? 'selected' : '' }}>Newsletter Mensuelle</option>
                                            <option value="promotion" {{ old('type_campagne') === 'promotion' ? 'selected' : '' }}>Promotion</option>
                                            <option value="annonce" {{ old('type_campagne') === 'annonce' ? 'selected' : '' }}>Annonce</option>
                                            <option value="fidelite" {{ old('type_campagne') === 'fidelite' ? 'selected' : '' }}>Fidélité</option>
                                        </select>
                                        @error('type_campagne')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="sujet" class="form-label">Sujet de l'email *</label>
                                    <input type="text" 
                                           class="form-control @error('sujet') is-invalid @enderror" 
                                           id="sujet" 
                                           name="sujet" 
                                           value="{{ old('sujet') }}" 
                                           placeholder="Le sujet qui apparaîtra dans la boîte mail"
                                           required>
                                    @error('sujet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="date_planifiee" class="form-label">Date d'envoi planifiée (optionnel)</label>
                                    <input type="datetime-local" 
                                           class="form-control @error('date_planifiee') is-invalid @enderror" 
                                           id="date_planifiee" 
                                           name="date_planifiee" 
                                           value="{{ old('date_planifiee') }}">
                                    <div class="form-text">Laissez vide pour créer un brouillon</div>
                                    @error('date_planifiee')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="contenu_html" class="form-label">Contenu HTML *</label>
                                    <textarea class="form-control @error('contenu_html') is-invalid @enderror" 
                                              id="contenu_html" 
                                              name="contenu_html" 
                                              rows="15" 
                                              required>{{ old('contenu_html') }}</textarea>
                                    @error('contenu_html')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Variables disponibles : @{{ '{{NOM_CLIENT}}' }}, @{{ '{{PRENOM_CLIENT}}' }}, @{{ '{{POINTS_DISPONIBLES}}' }}, @{{ '{{TOKEN_DESABO}}' }}
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="contenu_text" class="form-label">Contenu texte (optionnel)</label>
                                    <textarea class="form-control @error('contenu_text') is-invalid @enderror" 
                                              id="contenu_text" 
                                              name="contenu_text" 
                                              rows="10">{{ old('contenu_text') }}</textarea>
                                    @error('contenu_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Version texte pour les clients qui n'acceptent pas le HTML</div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Créer la newsletter
                                    </button>
                                    <a href="{{ route('admin.newsletters.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Annuler
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Modèles prédéfinis -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-templates me-2"></i>Modèles prédéfinis</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-primary" onclick="chargerModele('newsletter_mensuelle')">
                                    <i class="fas fa-calendar me-2"></i>Newsletter mensuelle
                                </button>
                                <button type="button" class="btn btn-outline-success" onclick="chargerModele('promotion')">
                                    <i class="fas fa-percent me-2"></i>Campagne promotionnelle
                                </button>
                                <button type="button" class="btn btn-outline-info" onclick="chargerModele('annonce')">
                                    <i class="fas fa-info-circle me-2"></i>Annonce informative
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Aide -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-question-circle me-2"></i>Aide</h5>
                        </div>
                        <div class="card-body">
                            <h6>Variables de personnalisation :</h6>
                            <ul class="list-unstyled">
                                <li><code>@{{ '{{NOM_CLIENT}}' }}</code> - Nom du client</li>
                                <li><code>@{{ '{{PRENOM_CLIENT}}' }}</code> - Prénom du client</li>
                                <li><code>@{{ '{{POINTS_DISPONIBLES}}' }}</code> - Points fidélité</li>
                                <li><code>@{{ '{{TOKEN_DESABO}}' }}</code> - Lien de désabonnement</li>
                            </ul>
                            
                            <h6 class="mt-3">Conseils :</h6>
                            <ul class="small">
                                <li>Utilisez un sujet accrocheur</li>
                                <li>Personnalisez avec le prénom du client</li>
                                <li>Incluez toujours le lien de désabonnement</li>
                                <li>Testez avant l'envoi massif</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function chargerModele(type) {
    const templates = {
        'newsletter_mensuelle': {
            titre: 'Newsletter Fidélité - ' + new Date().toLocaleDateString('fr-FR', {month: 'long', year: 'numeric'}),
            sujet: 'Vos avantages fidélité DRIV\'N COOK - ' + new Date().toLocaleDateString('fr-FR', {month: 'long'}),
            contenu_html: `<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Newsletter</title></head>
<body style="font-family: Arial; padding: 20px; color: #333;">
    <h1>DRIV'N COOK</h1>
    <h2>Newsletter fidélité mensuelle</h2>
    
    <p>Bonjour \{\{PRENOM_CLIENT\}\},</p>
    
    <p>Voici votre récapitulatif mensuel du programme de fidélité.</p>
    
    <h3>Vos Points Fidélité</h3>
    <p><strong>\{\{POINTS_DISPONIBLES\}\} points disponibles</strong></p>
    <p>Niveau : \{\{NIVEAU_FIDELITE\}\}</p>
    <p>Utilisez vos points : 10 points = 1€ de réduction</p>
    
    <h3>Ce mois-ci chez DRIV'N COOK</h3>
    <p>- Nouveaux plats du chef disponibles</p>
    <p>- Programme fidélité enrichi</p>
    <p>- Livraisons optimisées</p>
    <p>- Offres spéciales pour nos clients fidèles</p>
    
    <h3>Liens utiles</h3>
    <p>Commander : http://127.0.0.1:8000/client/commande/etape1</p>
    <p>Mes points : http://127.0.0.1:8000/client/dashboard</p>
    
    <hr>
    <p style="font-size: 12px; color: #666;">
        DRIV'N COOK - Merci pour votre fidélité !<br>
        <a href="\{\{TOKEN_DESABO\}\}">Se désabonner</a>
    </p>
</body>
</html>`,
            contenu_text: `Bonjour \{\{PRENOM_CLIENT\}\} !

Voici votre newsletter fidélité mensuelle DRIV'N COOK.

VOS POINTS FIDÉLITÉ : \{\{POINTS_DISPONIBLES\}\} points
Utilisez vos points pour des réductions sur vos commandes !

CE MOIS-CI :
- Nouveaux plats du chef
- Programme fidélité enrichi
- Livraisons plus rapides
- Offres spéciales fidélité

Merci de votre confiance !

DRIV'N COOK
Se désabonner : \{\{TOKEN_DESABO\}\}`
        },
        'promotion': {
            titre: 'Promotion Spéciale DRIV\'N COOK',
            sujet: 'Offre spéciale - DRIV\'N COOK',
            contenu_html: `<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Promotion</title></head>
<body style="font-family: Arial; padding: 20px; color: #333;">
    <h1>PROMOTION SPÉCIALE</h1>
    <h2>DRIV'N COOK</h2>
    
    <p>Bonjour \{\{PRENOM_CLIENT\}\},</p>
    
    <h3>Offre spéciale pour vous !</h3>
    <p><strong>-20% sur votre prochaine commande</strong></p>
    <p>Offre valable jusqu'au [DATE]</p>
    <p>Commander maintenant : http://127.0.0.1:8000/client/commande/etape1</p>
    
    <p>En tant que client fidèle avec <strong>\{\{POINTS_DISPONIBLES\}\} points</strong>, vous bénéficiez de nos meilleures offres.</p>
    
    <p>Cette promotion est cumulable avec vos points fidélité pour des économies supplémentaires.</p>
    
    <p>N'hésitez pas à profiter de cette offre exceptionnelle !</p>
    
    <hr>
    <p style="font-size: 12px; color: #666;">
        DRIV'N COOK - Votre food truck de confiance<br>
        <a href="\{\{TOKEN_DESABO\}\}">Se désabonner</a>
    </p>
</body>
</html>`
        },
        'annonce': {
            titre: 'Actualités DRIV\'N COOK',
            sujet: 'Nouveautés et actualités - DRIV\'N COOK',
            contenu_html: `<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Actualités</title></head>
<body style="font-family: Arial; padding: 20px; color: #333;">
    <h1>ACTUALITÉS</h1>
    <h2>DRIV'N COOK</h2>
    
    <p>Bonjour \{\{PRENOM_CLIENT\}\},</p>
    
    <p>Voici les dernières actualités de DRIV'N COOK :</p>
    
    <h3>Nouveau menu disponible</h3>
    <p>Découvrez nos dernières créations culinaires avec des plats savoureux préparés par nos chefs.</p>
    
    <h3>Nouveaux emplacements</h3>
    <p>Retrouvez-nous dans de nouveaux quartiers pour vous servir encore mieux.</p>
    
    <h3>Programme fidélité</h3>
    <p>Vous avez actuellement <strong>\{\{POINTS_DISPONIBLES\}\} points fidélité</strong> à utiliser sur vos commandes !</p>
    
    <p>N'hésitez pas à passer commande : http://127.0.0.1:8000/client/commande/etape1</p>
    
    <hr>
    <p style="font-size: 12px; color: #666;">
        DRIV'N COOK - Votre food truck de confiance<br>
        <a href="\{\{TOKEN_DESABO\}\}">Se désabonner</a>
    </p>
</body>
</html>`
        }
    };
    
    const template = templates[type];
    if (template) {
        document.getElementById('titre').value = template.titre;
        document.getElementById('sujet').value = template.sujet;
        document.getElementById('contenu_html').value = template.contenu_html;
        if (template.contenu_text) {
            document.getElementById('contenu_text').value = template.contenu_text;
        }
        document.getElementById('type_campagne').value = type;
    }
}
</script>
@endsection