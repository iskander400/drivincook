@extends('layouts.franchise')

@section('title', 'Support & Aide')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Support & Aide</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('franchise.support.faq') }}" class="btn btn-primary">
                    <i class="fas fa-question-circle me-2"></i>FAQ
                </a>
                <a href="{{ route('franchise.support.contact') }}" class="btn btn-outline-info">
                    <i class="fas fa-phone me-2"></i>Contact
                </a>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Comment pouvons-nous vous aider ?</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 text-center mb-3">
                            <a href="{{ route('franchise.support.faq') }}" class="text-decoration-none">
                                <div class="p-3 border rounded hover-shadow">
                                    <i class="fas fa-question-circle fa-3x text-info mb-2"></i>
                                    <h6>Consulter la FAQ</h6>
                                    <small class="text-muted">Trouvez rapidement des réponses aux questions les plus courantes</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 text-center mb-3">
                            <a href="{{ route('franchise.support.contact') }}" class="text-decoration-none">
                                <div class="p-3 border rounded hover-shadow">
                                    <i class="fas fa-phone fa-3x text-warning mb-2"></i>
                                    <h6>Contact direct</h6>
                                    <small class="text-muted">Contactez notre équipe support par téléphone ou email</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Heures d'ouverture</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <i class="fas fa-clock fa-2x text-primary mb-3"></i>
                        <h6>Support téléphonique</h6>
                        <p class="mb-2"><strong>Lundi - Vendredi :</strong><br>9h00 - 18h00</p>
                        <p class="mb-2"><strong>Samedi :</strong><br>9h00 - 12h00</p>
                        <p class="text-muted mb-3"><strong>Dimanche :</strong> Fermé</p>
                        <hr>
                        <small class="text-info"><i class="fas fa-envelope me-1"></i>Support par email 24h/24</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations utiles -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-phone me-2"></i>Contacts d'urgence
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold">Support Technique</h6>
                        <p class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i>support@drivncook.fr</p>
                        <p class="mb-0"><i class="fas fa-phone me-2 text-success"></i>01 23 45 67 89</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold">Service Commercial</h6>
                        <p class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i>commercial@drivncook.fr</p>
                        <p class="mb-0"><i class="fas fa-phone me-2 text-success"></i>01 23 45 67 90</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-danger">Urgence (24h/24)</h6>
                        <p class="mb-0"><i class="fas fa-phone me-2 text-danger"></i>06 12 34 56 78</p>
                        <small class="text-muted">Pour les problèmes critiques affectant vos ventes</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-book me-2"></i>Ressources utiles
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-play-circle me-2 text-info"></i>
                                <strong>Guide de première connexion</strong>
                            </div>
                            <span class="badge bg-info rounded-pill">Nouveau</span>
                        </div>
                        <div class="list-group-item">
                            <i class="fas fa-utensils me-2 text-success"></i>
                            <strong>Gestion des menus et plats</strong>
                        </div>
                        <div class="list-group-item">
                            <i class="fas fa-shopping-cart me-2 text-warning"></i>
                            <strong>Traitement des commandes</strong>
                        </div>
                        <div class="list-group-item">
                            <i class="fas fa-chart-line me-2 text-primary"></i>
                            <strong>Analyse de vos performances</strong>
                        </div>
                        <div class="list-group-item">
                            <i class="fas fa-file-invoice me-2 text-danger"></i>
                            <strong>Facturation et paiements</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Section FAQ récente -->
    <!-- <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Questions fréquemment posées</h6>
            <a href="{{ route('franchise.support.faq') }}" class="btn btn-sm btn-outline-primary">
                Voir toutes les FAQ
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="border-left-info p-3">
                        <h6 class="font-weight-bold">Comment traiter une nouvelle commande ?</h6>
                        <p class="text-muted mb-0">Accédez à "Commandes clients", cliquez sur la commande et changez le statut de "En attente" à "Confirmée"...</p>
                        <a href="{{ route('franchise.support.faq') }}" class="text-info small">Lire la suite</a>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border-left-warning p-3">
                        <h6 class="font-weight-bold">Comment gérer mon stock ?</h6>
                        <p class="text-muted mb-0">Rendez-vous dans la section "Stock" pour voir l'état de vos produits en temps réel...</p>
                        <a href="{{ route('franchise.support.faq') }}" class="text-warning small">Lire la suite</a>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border-left-success p-3">
                        <h6 class="font-weight-bold">Comment sont calculées mes redevances ?</h6>
                        <p class="text-muted mb-0">Les redevances sont calculées automatiquement chaque mois en fonction de votre chiffre d'affaires...</p>
                        <a href="{{ route('franchise.support.faq') }}" class="text-success small">Lire la suite</a>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border-left-danger p-3">
                        <h6 class="font-weight-bold">Comment signaler un problème technique ?</h6>
                        <p class="text-muted mb-0">Contactez directement notre support technique par téléphone ou email pour un traitement rapide...</p>
                        <a href="{{ route('franchise.support.contact') }}" class="text-danger small">Voir les contacts</a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
@endsection

@section('styles')
<style>
.hover-shadow:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.border-left-info {
    border-left: 4px solid #36b9cc;
}

.border-left-warning {
    border-left: 4px solid #f6c23e;
}

.border-left-success {
    border-left: 4px solid #1cc88a;
}

.border-left-danger {
    border-left: 4px solid #e74a3b;
}
</style>
@endsection