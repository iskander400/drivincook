@extends('layouts.franchise')

@section('title', 'FAQ - Questions Fréquentes')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Questions Fréquemment Posées (FAQ)</h1>
            <p class="text-muted mb-0">Trouvez rapidement des réponses à vos questions les plus courantes</p>
        </div>
        <div>
            <a href="{{ route('franchise.support.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour au support
            </a>
            <a href="{{ route('franchise.support.contact') }}" class="btn btn-primary">
                <i class="fas fa-phone me-2"></i>Nous contacter
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="accordion" id="faqAccordion">
                <!-- Gestion des commandes -->
                <div class="card mb-3">
                    <div class="card-header" id="headingOrders">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseOrders" aria-expanded="true" aria-controls="collapseOrders">
                                <i class="fas fa-shopping-cart me-2"></i>Gestion des Commandes
                            </button>
                        </h2>
                    </div>
                    <div id="collapseOrders" class="collapse show" aria-labelledby="headingOrders" data-bs-parent="#faqAccordion">
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment traiter une nouvelle commande ?</h6>
                                <p>1. Accédez à la section "Commandes clients"<br>
                                2. Cliquez sur la commande pour voir les détails<br>
                                3. Changez le statut de "En attente" à "Confirmée"<br>
                                4. Préparez la commande et passez au statut "En préparation"<br>
                                5. Une fois prête, marquez comme "Prête" ou "Livrée"</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold">Que faire si un client annule sa commande ?</h6>
                                <p>Vous pouvez annuler une commande depuis la page de détail en changeant le statut à "Annulée". 
                                Les points de fidélité seront automatiquement supprimés si ils avaient été attribués.</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment gérer les paiements ?</h6>
                                <p>Les paiements sont traités automatiquement via Stripe. Vous pouvez voir le statut de paiement 
                                dans les détails de chaque commande. En cas de problème, contactez le support technique.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gestion du stock -->
                <div class="card mb-3">
                    <div class="card-header" id="headingStock">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseStock" aria-expanded="false" aria-controls="collapseStock">
                                <i class="fas fa-boxes me-2"></i>Gestion du Stock
                            </button>
                        </h2>
                    </div>
                    <div id="collapseStock" class="collapse" aria-labelledby="headingStock" data-bs-parent="#faqAccordion">
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment suivre mon stock ?</h6>
                                <p>Rendez-vous dans la section "Stock" pour voir l'état de vos produits en temps réel. 
                                Vous pouvez voir les quantités disponibles et recevoir des alertes pour les produits en rupture.</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment commander du stock ?</h6>
                                <p>Utilisez la section "Commandes" pour passer des commandes auprès des entrepôts. 
                                Vous pouvez voir l'historique de vos commandes et leur statut de livraison.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Facturation -->
                <div class="card mb-3">
                    <div class="card-header" id="headingBilling">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseBilling" aria-expanded="false" aria-controls="collapseBilling">
                                <i class="fas fa-file-invoice me-2"></i>Facturation et Redevances
                            </button>
                        </h2>
                    </div>
                    <div id="collapseBilling" class="collapse" aria-labelledby="headingBilling" data-bs-parent="#faqAccordion">
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment sont calculées mes redevances ?</h6>
                                <p>Les redevances sont calculées automatiquement chaque mois en fonction de votre chiffre d'affaires. 
                                Vous recevrez une facture détaillée avec le calcul complet.</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment payer mes factures ?</h6>
                                <p>Vous pouvez payer vos factures directement en ligne via la section "Factures" 
                                en utilisant votre carte bancaire de manière sécurisée.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Support technique -->
                <div class="card mb-3">
                    <div class="card-header" id="headingTech">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseTech" aria-expanded="false" aria-controls="collapseTech">
                                <i class="fas fa-cogs me-2"></i>Support Technique
                            </button>
                        </h2>
                    </div>
                    <div id="collapseTech" class="collapse" aria-labelledby="headingTech" data-bs-parent="#faqAccordion">
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="fw-bold">Comment signaler un problème technique ?</h6>
                                <p>Contactez directement notre support technique par téléphone au 01 23 45 67 89 ou 
                                par email à support@drivncook.fr. Décrivez le problème en détail et joignez des captures d'écran si possible.</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold">Délai de réponse du support ?</h6>
                                <p>Notre équipe s'engage à répondre dans les 24h pour les demandes par email 
                                et immédiatement par téléphone pendant nos heures d'ouverture (9h-18h en semaine).</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Contacts utiles -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-phone me-2"></i>Contacts Utiles
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold">Support Technique</h6>
                        <p class="mb-1"><i class="fas fa-envelope me-2"></i>support@drivncook.fr</p>
                        <p class="mb-0"><i class="fas fa-phone me-2"></i>01 23 45 67 89</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold">Service Commercial</h6>
                        <p class="mb-1"><i class="fas fa-envelope me-2"></i>commercial@drivncook.fr</p>
                        <p class="mb-0"><i class="fas fa-phone me-2"></i>01 23 45 67 90</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold">Urgence (24h/24)</h6>
                        <p class="mb-0"><i class="fas fa-phone me-2"></i>06 12 34 56 78</p>
                    </div>
                </div>
            </div>

            <!-- Guides rapides -->
            <!-- <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-book me-2"></i>Guides Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Première connexion
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Gérer vos menus
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Traiter les commandes
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Analyser vos ventes
                        </a>
                    </div>
                </div>
            </div> -->
        </div>
    </div>

    <!-- Section recherche -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-4">
                    <h5>Vous ne trouvez pas la réponse à votre question ?</h5>
                    <p class="text-muted">Notre équipe de support est là pour vous aider</p>
                    <a href="{{ route('franchise.support.contact') }}" class="btn btn-primary me-2">
                        <i class="fas fa-phone me-2"></i>Nous contacter
                    </a>
                    <a href="mailto:support@drivncook.fr" class="btn btn-outline-secondary">
                        <i class="fas fa-envelope me-2"></i>Envoyer un email
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection