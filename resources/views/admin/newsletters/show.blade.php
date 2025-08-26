@extends('layouts.admin')

@section('title', 'Newsletter - ' . $newsletter->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1>
                    <!-- <i class="fas fa-envelope me-2"></i> -->
                    {{ $newsletter->titre }}</h1>
                    <p class="text-muted mb-0">{{ $newsletter->sujet }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.newsletters.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                    </a>
                    
                    @if($newsletter->statut !== 'envoyee')
                        <a href="{{ route('admin.newsletters.edit', $newsletter) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Modifier
                        </a>
                    @endif
                    
                    <form method="POST" action="{{ route('admin.newsletters.duplicate', $newsletter) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-copy me-2"></i>Dupliquer
                        </button>
                    </form>
                </div>
            </div>

            <div class="row">
                <!-- Informations générales -->
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-info-circle me-2"></i>Informations</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Type :</strong></td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($newsletter->type_campagne) }}</span></td>
                                </tr>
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
                                @if($newsletter->date_plannifiee)
                                    <tr>
                                        <td><strong>Planifiée pour :</strong></td>
                                        <td>{{ $newsletter->date_plannifiee->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endif
                                @if($newsletter->date_envoyee)
                                    <tr>
                                        <td><strong>Envoyée le :</strong></td>
                                        <td>{{ $newsletter->date_envoyee->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    @if($newsletter->statut === 'envoyee')
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-bar me-2"></i>Statistiques</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <h4 class="text-primary">{{ $statistiques['total_envoyes'] }}</h4>
                                        <small>Envoyés</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success">{{ $statistiques['total_ouverts'] }}</h4>
                                        <small>Ouverts</small>
                                    </div>
                                </div>
                                <hr>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <h5 class="text-info">{{ number_format($statistiques['taux_ouverture'], 1) }}%</h5>
                                        <small>Taux ouverture</small>
                                    </div>
                                    <div class="col-6">
                                        <h5 class="text-warning">{{ number_format($statistiques['taux_clic'], 1) }}%</h5>
                                        <small>Taux clic</small>
                                    </div>
                                </div>
                                @if($statistiques['total_desabonnes'] > 0)
                                    <hr>
                                    <div class="text-center">
                                        <h6 class="text-danger">{{ $statistiques['total_desabonnes'] }}</h6>
                                        <small>Désabonnements</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-cogs me-2"></i>Actions</h5>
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

                            @if($newsletter->statut !== 'envoyee')
                                <!-- Affichage du nombre de destinataires -->
                                @php
                                    $clientsAbonnes = \App\Models\Client::where('newsletter_subscribe', true)->where('compte_actif', true)->count();
                                @endphp
                                <div class="alert alert-info mb-3">
                                    <i class="fas fa-users me-2"></i>
                                    <strong>{{ $clientsAbonnes }} client(s) abonné(s)</strong> recevront cette newsletter
                                    <br>
                                    <small>
                                        <a href="#" onclick="voirDestinataires()" class="text-decoration-none">
                                            <i class="fas fa-eye me-1"></i>Voir la liste des destinataires
                                        </a>
                                    </small>
                                </div>

                                <!-- Envoi immédiat à tous les clients -->
                                <form method="POST" action="{{ route('admin.newsletters.envoyerMaintenant', $newsletter) }}" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir envoyer cette newsletter à {{ $clientsAbonnes }} client(s) abonné(s) ?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 mb-2">
                                        <i class="fas fa-paper-plane me-2"></i>Envoyer à tous les clients ({{ $clientsAbonnes }})
                                    </button>
                                </form>

                                <!-- Suppression -->
                                <form method="POST" action="{{ route('admin.newsletters.destroy', $newsletter) }}" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette newsletter ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="fas fa-trash me-2"></i>Supprimer
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Prévisualisation du contenu -->
                <!-- <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-eye me-2"></i>Prévisualisation</h5>
                            <div class="btn-group btn-group-sm" role="group">
                                <input type="radio" class="btn-check" name="preview" id="html-view" checked>
                                <label class="btn btn-outline-primary" for="html-view">HTML</label>
                                
                                <input type="radio" class="btn-check" name="preview" id="text-view">
                                <label class="btn btn-outline-primary" for="text-view">Texte</label>
                            </div>
                        </div>
                        <div class="card-body"> -->
                            <!-- Vue HTML -->
                            <!-- <div id="html-content" class="preview-content">
                                <div style="max-height: 600px; overflow-y: auto; border: 1px solid #dee2e6; padding: 20px; background: #f8f9fa;">
                                    {!! $newsletter->contenu_html !!}
                                </div>
                            </div> -->
                            
                            <!-- Vue texte -->
                            <!-- <div id="text-content" class="preview-content" style="display: none;">
                                <pre style="white-space: pre-wrap; max-height: 600px; overflow-y: auto;">{{ $newsletter->contenu_text }}</pre>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- Liste des envois (si newsletter envoyée) -->
            @if($newsletter->statut === 'envoyee' && $newsletter->envois->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-list me-2"></i>Détail des envois ({{ $newsletter->envois->count() }})</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Client</th>
                                                <th>Email</th>
                                                <th>Envoyé</th>
                                                <th>Ouvert</th>
                                                <th>Cliqué</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($newsletter->envois->take(50) as $envoi)
                                                <tr>
                                                    <td>
                                                        @if($envoi->client)
                                                            {{ $envoi->client->prenom }} {{ $envoi->client->nom }}
                                                        @else
                                                            <em>Client supprimé</em>
                                                        @endif
                                                    </td>
                                                    <td>{{ $envoi->email_destinataire }}</td>
                                                    <td>
                                                        @if($envoi->date_envoi)
                                                            <small>{{ $envoi->date_envoi->format('d/m H:i') }}</small>
                                                        @else
                                                            <span class="badge bg-secondary">Non envoyé</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($envoi->date_ouverture)
                                                            <i class="fas fa-eye text-success" title="{{ $envoi->date_ouverture->format('d/m/Y H:i') }}"></i>
                                                        @else
                                                            <i class="fas fa-eye-slash text-muted"></i>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($envoi->date_clic)
                                                            <i class="fas fa-mouse-pointer text-info" title="{{ $envoi->date_clic->format('d/m/Y H:i') }}"></i>
                                                        @else
                                                            <i class="fas fa-mouse-pointer text-muted"></i>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @switch($envoi->statut_envoi)
                                                            @case('envoye')
                                                                <span class="badge bg-success">Envoyé</span>
                                                                @break
                                                            @case('erreur')
                                                                <span class="badge bg-danger" title="{{ $envoi->message_erreur }}">Erreur</span>
                                                                @break
                                                            @case('en_attente')
                                                                <span class="badge bg-warning">En attente</span>
                                                                @break
                                                        @endswitch
                                                        
                                                        @if($envoi->date_desabonnement)
                                                            <br><small class="text-danger">Désabonné</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                @if($newsletter->envois->count() > 50)
                                    <div class="text-center mt-3">
                                        <small class="text-muted">Seuls les 50 premiers envois sont affichés ({{ $newsletter->envois->count() }} au total)</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal pour voir les destinataires -->
<div class="modal fade" id="destinatairesModal" tabindex="-1" aria-labelledby="destinatairesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="destinatairesModalLabel">
                    <i class="fas fa-users me-2"></i>Liste des destinataires de la newsletter
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="destinataires-loading" class="text-center">
                    <i class="fas fa-spinner fa-spin"></i> Chargement...
                </div>
                <div id="destinataires-content" style="display: none;">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Email</th>
                                    <th>Points</th>
                                    <th>Inscrit le</th>
                                </tr>
                            </thead>
                            <tbody id="destinataires-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const htmlView = document.getElementById('html-view');
    const textView = document.getElementById('text-view');
    const htmlContent = document.getElementById('html-content');
    const textContent = document.getElementById('text-content');

    htmlView.addEventListener('change', function() {
        if (this.checked) {
            htmlContent.style.display = 'block';
            textContent.style.display = 'none';
        }
    });

    textView.addEventListener('change', function() {
        if (this.checked) {
            htmlContent.style.display = 'none';
            textContent.style.display = 'block';
        }
    });
});

function voirDestinataires() {
    const modal = new bootstrap.Modal(document.getElementById('destinatairesModal'));
    const loading = document.getElementById('destinataires-loading');
    const content = document.getElementById('destinataires-content');
    const list = document.getElementById('destinataires-list');
    
    // Afficher le modal et le loading
    modal.show();
    loading.style.display = 'block';
    content.style.display = 'none';
    
    // Charger la liste des destinataires
    fetch('{{ route("admin.newsletters.destinataires") }}')
        .then(response => response.json())
        .then(data => {
            loading.style.display = 'none';
            content.style.display = 'block';
            
            // Vider la liste
            list.innerHTML = '';
            
            // Ajouter les clients
            data.clients.forEach(client => {
                const row = document.createElement('tr');
                const dateInscription = new Date(client.created_at).toLocaleDateString('fr-FR');
                
                row.innerHTML = `
                    <td>${client.prenom} ${client.nom}</td>
                    <td>${client.email}</td>
                    <td><span class="badge bg-primary">${client.points_fidelite} pts</span></td>
                    <td><small>${dateInscription}</small></td>
                `;
                list.appendChild(row);
            });
            
            // Mettre à jour le titre avec le total
            document.getElementById('destinatairesModalLabel').innerHTML = 
                `<i class="fas fa-users me-2"></i>Liste des destinataires (${data.total})`;
        })
        .catch(error => {
            console.error('Erreur:', error);
            loading.innerHTML = '<div class="alert alert-danger">Erreur lors du chargement des destinataires</div>';
        });
}
</script>
@endsection