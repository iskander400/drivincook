@extends('layouts.admin')

@section('title', 'Modifier la Newsletter')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1><i class="fas fa-edit me-2"></i>Modifier la Newsletter</h1>
                    <p class="text-muted mb-0">{{ $newsletter->titre }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.newsletters.show', $newsletter) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                    <a href="{{ route('admin.newsletters.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i>Liste
                    </a>
                </div>
            </div>

            @if($newsletter->statut === 'envoyee')
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Cette newsletter a déjà été envoyée et ne peut plus être modifiée.
                </div>
            @else
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-edit me-2"></i>Modifier les informations</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.newsletters.update', $newsletter) }}">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-8">
                                            <label for="titre" class="form-label">Titre de la newsletter *</label>
                                            <input type="text" 
                                                   class="form-control @error('titre') is-invalid @enderror" 
                                                   id="titre" 
                                                   name="titre" 
                                                   value="{{ old('titre', $newsletter->titre) }}" 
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
                                                <option value="newsletter_mensuelle" {{ old('type_campagne', $newsletter->type_campagne) === 'newsletter_mensuelle' ? 'selected' : '' }}>Newsletter Mensuelle</option>
                                                <option value="promotion" {{ old('type_campagne', $newsletter->type_campagne) === 'promotion' ? 'selected' : '' }}>Promotion</option>
                                                <option value="annonce" {{ old('type_campagne', $newsletter->type_campagne) === 'annonce' ? 'selected' : '' }}>Annonce</option>
                                                <option value="fidelite" {{ old('type_campagne', $newsletter->type_campagne) === 'fidelite' ? 'selected' : '' }}>Fidélité</option>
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
                                               value="{{ old('sujet', $newsletter->sujet) }}" 
                                               placeholder="Le sujet qui apparaîtra dans la boîte mail"
                                               required>
                                        @error('sujet')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="date_plannifiee" class="form-label">Date d'envoi planifiée (optionnel)</label>
                                        <input type="datetime-local" 
                                               class="form-control @error('date_plannifiee') is-invalid @enderror" 
                                               id="date_plannifiee" 
                                               name="date_plannifiee" 
                                               value="{{ old('date_plannifiee', $newsletter->date_plannifiee ? $newsletter->date_plannifiee->format('Y-m-d\TH:i') : '') }}">
                                        <div class="form-text">Laissez vide pour créer un brouillon</div>
                                        @error('date_plannifiee')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="contenu_html" class="form-label">Contenu HTML *</label>
                                        <textarea class="form-control @error('contenu_html') is-invalid @enderror" 
                                                  id="contenu_html" 
                                                  name="contenu_html" 
                                                  rows="15" 
                                                  required>{{ old('contenu_html', $newsletter->contenu_html) }}</textarea>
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
                                                  rows="10">{{ old('contenu_text', $newsletter->contenu_text) }}</textarea>
                                        @error('contenu_text')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Version texte pour les clients qui n'acceptent pas le HTML</div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Sauvegarder les modifications
                                        </button>
                                        <a href="{{ route('admin.newsletters.show', $newsletter) }}" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Annuler
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Informations sur la newsletter -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-info-circle me-2"></i>Informations</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Statut :</strong></td>
                                        <td>
                                            @switch($newsletter->statut)
                                                @case('brouillon')
                                                    <span class="badge bg-secondary">Brouillon</span>
                                                    @break
                                                @case('plannifiee')
                                                    <span class="badge bg-warning">Planifiée</span>
                                                    @break
                                                @case('en_cours')
                                                    <span class="badge bg-info">En cours</span>
                                                    @break
                                                @case('envoyee')
                                                    <span class="badge bg-success">Envoyée</span>
                                                    @break
                                                @case('erreur')
                                                    <span class="badge bg-danger">Erreur</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Créée le :</strong></td>
                                        <td>{{ $newsletter->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Modifiée le :</strong></td>
                                        <td>{{ $newsletter->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    @if($newsletter->date_plannifiee)
                                        <tr>
                                            <td><strong>Planifiée pour :</strong></td>
                                            <td>{{ $newsletter->date_plannifiee->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        <!-- Actions rapides -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-bolt me-2"></i>Actions rapides</h5>
                            </div>
                            <div class="card-body">
                                <!-- Test de la newsletter -->
                                <form method="POST" action="{{ route('admin.newsletters.envoyerTest', $newsletter) }}" class="mb-3">
                                    @csrf
                                    <div class="input-group">
                                        <input type="email" name="email_test" class="form-control" placeholder="Email de test" required>
                                        <button type="submit" class="btn btn-outline-primary">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Envoyer un email de test</small>
                                </form>

                                <!-- Aperçu -->
                                <button type="button" class="btn btn-outline-info w-100 mb-2" onclick="previewNewsletter()">
                                    <i class="fas fa-eye me-2"></i>Aperçu
                                </button>

                                <!-- Dupliquer -->
                                <form method="POST" action="{{ route('admin.newsletters.duplicate', $newsletter) }}" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-copy me-2"></i>Dupliquer
                                    </button>
                                </form>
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
                                    <li>Testez toujours avant l'envoi final</li>
                                    <li>Vérifiez l'affichage sur mobile</li>
                                    <li>Personnalisez avec le prénom</li>
                                    <li>Incluez un appel à l'action clair</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aperçu de la newsletter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <iframe id="previewFrame" style="width: 100%; height: 500px; border: none;"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
function previewNewsletter() {
    const contenuHtml = document.getElementById('contenu_html').value;
    const titre = document.getElementById('titre').value;
    const sujet = document.getElementById('sujet').value;
    
    // Remplacer les variables par des valeurs d'exemple
    let contenuApercu = contenuHtml
        .replace(/{{NOM_CLIENT}}/g, 'DUPONT')
        .replace(/{{PRENOM_CLIENT}}/g, 'Jean')
        .replace(/{{POINTS_DISPONIBLES}}/g, '150')
        .replace(/{{TOKEN_DESABO}}/g, '#desabonnement-exemple');
    
    const iframe = document.getElementById('previewFrame');
    const doc = iframe.contentDocument || iframe.contentWindow.document;
    doc.open();
    doc.write(contenuApercu);
    doc.close();
    
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    modal.show();
}
</script>
@endsection