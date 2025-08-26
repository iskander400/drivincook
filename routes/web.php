<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Back\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\FranchiseController;
use App\Http\Controllers\Admin\CamionController;
use App\Http\Controllers\Admin\ProduitController;
use App\Http\Controllers\Admin\EntrepotController;
use App\Http\Controllers\Admin\CommandeController as AdminCommandeController;
use App\Http\Controllers\Franchise\FranchiseDashboardController;
use App\Http\Controllers\Franchise\CommandeController as FranchiseCommandeController;
use App\Http\Controllers\Franchise\VenteController;
use App\Http\Controllers\Franchise\FactureController;
use App\Http\Controllers\Franchise\RapportController;
use App\Http\Controllers\Franchise\RatioController;

// Front routes
Route::get('/', [HomeController::class, 'index'])->name('front.home');

// Direct PHP pages routes (for development)
Route::get('/home-php', function () {
    return response()->file(public_path('home.php'));
})->name('home.php');

Route::get('/dashboard-php', function () {
    return response()->file(public_path('dashboard_simple.php'));
})->name('dashboard.php');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('franchises', FranchiseController::class);
    
    // Routes spécifiques pour la validation des franchises
    Route::get('/franchises-pending', [FranchiseController::class, 'pending'])->name('franchises.pending');
    Route::post('/franchises/{franchise}/approve', [FranchiseController::class, 'approve'])->name('franchises.approve');
    Route::post('/franchises/{franchise}/reject', [FranchiseController::class, 'reject'])->name('franchises.reject');
    
    // Gestion du parc de camions
    Route::resource('camions', CamionController::class);
    Route::post('/camions/{camion}/maintenance', [CamionController::class, 'maintenance'])->name('camions.maintenance');
    Route::post('/camions/{camion}/assigner', [CamionController::class, 'assignerFranchise'])->name('camions.assigner');
    
    // Gestion des produits
    Route::resource('produits', ProduitController::class);
    
    // Gestion des entrepôts
    Route::resource('entrepots', EntrepotController::class);
    Route::get('/entrepots/{entrepot}/stocks', [EntrepotController::class, 'stocks'])->name('entrepots.stocks');
    Route::post('/entrepots/{entrepot}/stocks', [EntrepotController::class, 'addStock'])->name('entrepots.stocks.add');
    Route::put('/entrepots/{entrepot}/stocks/{stock}', [EntrepotController::class, 'updateStock'])->name('entrepots.stocks.update');
    
    // Gestion des commandes admin
    Route::get('/commandes', [AdminCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/{commande}', [AdminCommandeController::class, 'show'])->name('commandes.show');
    Route::patch('/commandes/{commande}/statut', [AdminCommandeController::class, 'updateStatut'])->name('commandes.updateStatut');
    
    // Gestion des factures admin
    Route::get('/factures', [\App\Http\Controllers\Admin\FactureController::class, 'index'])->name('factures.index');
    Route::get('/factures/{facture}', [\App\Http\Controllers\Admin\FactureController::class, 'show'])->name('factures.show');
    Route::post('/factures/{facture}/marquer-payee', [\App\Http\Controllers\Admin\FactureController::class, 'marquerPayee'])->name('factures.marquer-payee');
    Route::post('/factures/{facture}/annuler', [\App\Http\Controllers\Admin\FactureController::class, 'annuler'])->name('factures.annuler');
    
    // Gestion des ventes admin
    Route::get('/ventes', [\App\Http\Controllers\Admin\VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/{vente}', [\App\Http\Controllers\Admin\VenteController::class, 'show'])->name('ventes.show');
    Route::get('/rapports', function() { return view('admin.rapports.index'); })->name('rapports.index');
    
    // Gestion des signalements de pannes
    Route::get('/signalements', [\App\Http\Controllers\Admin\SignalementPanneController::class, 'index'])->name('signalements.index');
    Route::get('/signalements/{signalement}', [\App\Http\Controllers\Admin\SignalementPanneController::class, 'show'])->name('signalements.show');
    Route::post('/signalements/{signalement}/statut', [\App\Http\Controllers\Admin\SignalementPanneController::class, 'updateStatut'])->name('signalements.statut');
    
    // Gestion des maintenances
    Route::get('/maintenances', [\App\Http\Controllers\Admin\MaintenanceController::class, 'index'])->name('maintenances.index');
    Route::get('/maintenances/{maintenance}', [\App\Http\Controllers\Admin\MaintenanceController::class, 'show'])->name('maintenances.show');
    Route::post('/maintenances/{maintenance}/statut', [\App\Http\Controllers\Admin\MaintenanceController::class, 'updateStatut'])->name('maintenances.statut');
    Route::delete('/maintenances/{maintenance}', [\App\Http\Controllers\Admin\MaintenanceController::class, 'destroy'])->name('maintenances.destroy');
    Route::get('/camions/{camion}/carnet-entretien', [\App\Http\Controllers\Admin\MaintenanceController::class, 'carnetEntretien'])->name('maintenances.carnet');
    
    // Gestion des newsletters admin
    Route::resource('newsletters', \App\Http\Controllers\Admin\NewsletterController::class);
    Route::post('/newsletters/{newsletter}/envoyer-maintenant', [\App\Http\Controllers\Admin\NewsletterController::class, 'envoyerMaintenant'])->name('newsletters.envoyerMaintenant');
    Route::post('/newsletters/{newsletter}/envoyer-test', [\App\Http\Controllers\Admin\NewsletterController::class, 'envoyerTest'])->name('newsletters.envoyerTest');
    Route::post('/newsletters/{newsletter}/duplicate', [\App\Http\Controllers\Admin\NewsletterController::class, 'duplicate'])->name('newsletters.duplicate');
    Route::get('/newsletters/destinataires/liste', [\App\Http\Controllers\Admin\NewsletterController::class, 'listeDestinataires'])->name('newsletters.destinataires');
    
    // Gestion des événements admin
    Route::resource('evenements', \App\Http\Controllers\Admin\EvenementController::class);
    Route::patch('/evenements/{evenement}/statut', [\App\Http\Controllers\Admin\EvenementController::class, 'changerStatut'])->name('evenements.changerStatut');
    Route::post('/evenements/{evenement}/notification', [\App\Http\Controllers\Admin\EvenementController::class, 'envoyerNotification'])->name('evenements.envoyerNotification');
    Route::post('/evenements/{evenement}/rappel', [\App\Http\Controllers\Admin\EvenementController::class, 'envoyerRappel'])->name('evenements.envoyerRappel');
    
    // Gestion des utilisateurs admin
    Route::resource('users', \App\Http\Controllers\Admin\AdminUserController::class);
});

// Franchise routes
Route::prefix('franchise')->name('franchise.')->middleware(['auth', 'franchise'])->group(function () {
    Route::get('/dashboard', [FranchiseDashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des commandes
    Route::resource('commandes', FranchiseCommandeController::class);
    
    // Gestion des ventes
    Route::resource('ventes', VenteController::class);
    Route::get('/ventes-rapport', [VenteController::class, 'rapport'])->name('ventes.rapport');
    Route::get('/ventes/rapport/mensuel', [VenteController::class, 'genererRapportMensuel'])->name('ventes.rapport.mensuel');
    
    // Gestion des factures
    Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
    Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
    Route::post('/factures/{facture}/payer', [FactureController::class, 'marquerPayee'])->name('factures.payer');
    Route::get('/factures/{facture}/pdf', [FactureController::class, 'downloadPdf'])->name('factures.pdf');
    Route::post('/generer-redevances', [FactureController::class, 'genererRedevancesMensuelles'])->name('factures.generer-redevances');
    
    // Paiement en ligne
    Route::get('/factures/{facture}/paiement', [\App\Http\Controllers\Franchise\PaiementController::class, 'afficherPaiement'])->name('factures.paiement');
    Route::post('/factures/{facture}/paiement/intention', [\App\Http\Controllers\Franchise\PaiementController::class, 'creerIntentionPaiement'])->name('factures.paiement.intention');
    Route::post('/factures/{facture}/paiement/confirmer', [\App\Http\Controllers\Franchise\PaiementController::class, 'confirmerPaiement'])->name('factures.paiement.confirmer');
    
    // Paiement direct de commission
    Route::post('/payer-commission', [\App\Http\Controllers\Franchise\FactureController::class, 'payerCommission'])->name('factures.payer-commission');
    
    // Rapports
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::post('/rapports/commandes', [RapportController::class, 'generateCommandes'])->name('rapports.commandes');
    Route::post('/rapports/ventes', [RapportController::class, 'generateVentes'])->name('rapports.ventes');
    Route::post('/rapports/ratio', [RapportController::class, 'generateRatio'])->name('rapports.ratio');
    
    // Contrôle du ratio 80/20
    Route::get('/ratio', [RatioController::class, 'index'])->name('ratio.index');
    Route::post('/ratio/analyse', [RatioController::class, 'analyse'])->name('ratio.analyse');
    Route::get('/ratio/dashboard', [RatioController::class, 'dashboard'])->name('ratio.dashboard');
    Route::get('/ratio/widget', [RatioController::class, 'widget'])->name('ratio.widget');
    
    // Gestion des camions franchise
    Route::get('/camions', [\App\Http\Controllers\Franchise\CamionController::class, 'index'])->name('camions.index');
    Route::get('/camions/{camion}', [\App\Http\Controllers\Franchise\CamionController::class, 'show'])->name('camions.show');
    Route::get('/camions/{camion}/carnet-entretien', [\App\Http\Controllers\Franchise\CamionController::class, 'carnetEntretien'])->name('camions.carnet');
    Route::post('/camions/{camion}/signaler-panne', [\App\Http\Controllers\Franchise\CamionController::class, 'signalerPanne'])->name('camions.signaler-panne');
    
    // Gestion du stock
    Route::get('/stock', [\App\Http\Controllers\Franchise\StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/{id}', [\App\Http\Controllers\Franchise\StockController::class, 'show'])->name('stock.show');
    Route::get('/stock-rapport', [\App\Http\Controllers\Franchise\StockController::class, 'rapport'])->name('stock.rapport');
    
    // Gestion du profil
    Route::get('/profil', [\App\Http\Controllers\Franchise\ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil/update', [\App\Http\Controllers\Franchise\ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil/password', [\App\Http\Controllers\Franchise\ProfilController::class, 'updatePassword'])->name('profil.password');
    Route::post('/profil/franchise', [\App\Http\Controllers\Franchise\ProfilController::class, 'updateFranchise'])->name('profil.franchise');
    Route::post('/profil/notifications', [\App\Http\Controllers\Franchise\ProfilController::class, 'updateNotifications'])->name('profil.notifications');
    Route::get('/profil/export', [\App\Http\Controllers\Franchise\ProfilController::class, 'export'])->name('profil.export');
    
    // Support
    Route::get('/support', [\App\Http\Controllers\Franchise\SupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [\App\Http\Controllers\Franchise\SupportController::class, 'create'])->name('support.create');
    Route::post('/support', [\App\Http\Controllers\Franchise\SupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [\App\Http\Controllers\Franchise\SupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/response', [\App\Http\Controllers\Franchise\SupportController::class, 'addResponse'])->name('support.response');
    Route::post('/support/{ticket}/close', [\App\Http\Controllers\Franchise\SupportController::class, 'close'])->name('support.close');
    Route::get('/support-faq', [\App\Http\Controllers\Franchise\SupportController::class, 'faq'])->name('support.faq');
    Route::get('/support-contact', [\App\Http\Controllers\Franchise\SupportController::class, 'contact'])->name('support.contact');
    
    // Gestion des menus et plats
    Route::resource('menus', \App\Http\Controllers\Franchise\MenuController::class);
    Route::post('/menus/{menu}/toggle-status', [\App\Http\Controllers\Franchise\MenuController::class, 'toggleStatus'])->name('menus.toggle-status');
    Route::resource('menus.plats', \App\Http\Controllers\Franchise\PlatController::class);
    Route::post('/menus/{menu}/plats/{plat}/toggle-disponibilite', [\App\Http\Controllers\Franchise\PlatController::class, 'toggleDisponibilite'])->name('menus.plats.toggle-disponibilite');
    Route::post('/menus/{menu}/plats/{plat}/toggle-populaire', [\App\Http\Controllers\Franchise\PlatController::class, 'togglePopulaire'])->name('menus.plats.toggle-populaire');
    
    // Gestion des commandes clients
    Route::get('/commandes-clients', [\App\Http\Controllers\Franchise\CommandeClientController::class, 'index'])->name('commandes-clients.index');
    Route::get('/commandes-clients/{commandeClient}', [\App\Http\Controllers\Franchise\CommandeClientController::class, 'show'])->name('commandes-clients.show');
    Route::patch('/commandes-clients/{commandeClient}/statut', [\App\Http\Controllers\Franchise\CommandeClientController::class, 'updateStatus'])->name('commandes-clients.update-status');
    Route::patch('/commandes-clients/{commandeClient}/paiement', [\App\Http\Controllers\Franchise\CommandeClientController::class, 'updatePaymentStatus'])->name('commandes-clients.update-payment');
});

// Routes client
Route::prefix('client')->name('client.')->group(function () {
    // Pages publiques (redirection vers login pour home)
    Route::get('/', function() { return redirect()->route('client.login'); })->name('home');
    Route::get('/camions', [\App\Http\Controllers\Client\ClientHomeController::class, 'camions'])->name('camions');
    Route::get('/search', [\App\Http\Controllers\Client\ClientHomeController::class, 'search'])->name('search');
    
    // Événements publics (accessibles sans connexion)
    Route::get('/evenements', [\App\Http\Controllers\Client\EvenementController::class, 'index'])->name('evenements.public');
    Route::get('/evenements/{evenement}', [\App\Http\Controllers\Client\EvenementController::class, 'show'])->name('evenements.show.public');
    
    // Authentification
    Route::get('/login', [\App\Http\Controllers\Client\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Client\AuthController::class, 'login']);
    Route::get('/register', [\App\Http\Controllers\Client\AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Client\AuthController::class, 'register']);
    Route::post('/logout', [\App\Http\Controllers\Client\AuthController::class, 'logout'])->name('logout');
    
    // Camions
    Route::get('/camions/{camion}', [\App\Http\Controllers\Client\CamionController::class, 'show'])->name('camion.show');
    Route::get('/camions/{camion}/menus/{menu}', [\App\Http\Controllers\Client\CamionController::class, 'menu'])->name('camion.menu');
    Route::get('/camions/{camion}/plats/{plat}', [\App\Http\Controllers\Client\CamionController::class, 'plat'])->name('camion.plat');
    Route::get('/camions/{camion}/horaires', [\App\Http\Controllers\Client\CamionController::class, 'horaires'])->name('camion.horaires');
    
    // Panier (accessible sans authentification pour le catalogue)
    Route::post('/panier/add', [\App\Http\Controllers\Client\PanierController::class, 'add'])->name('panier.add');
    Route::get('/panier/count', [\App\Http\Controllers\Client\PanierController::class, 'count'])->name('panier.count');
    
    // Espace client (protégé)
    Route::middleware('auth:client')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Client\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/commandes', [\App\Http\Controllers\Client\DashboardController::class, 'commandes'])->name('commandes');
        Route::get('/commandes/{commandeClient}', [\App\Http\Controllers\Client\DashboardController::class, 'commandeDetail'])->name('commandes.detail');
        Route::delete('/commandes/{commandeClient}/supprimer', [\App\Http\Controllers\Client\DashboardController::class, 'supprimerCommande'])->name('commandes.supprimer');
        Route::patch('/commandes/{commandeClient}/annuler', [\App\Http\Controllers\Client\DashboardController::class, 'annulerCommande'])->name('commandes.annuler');
        Route::get('/profil', [\App\Http\Controllers\Client\DashboardController::class, 'profil'])->name('profil');
        Route::put('/profil', [\App\Http\Controllers\Client\DashboardController::class, 'updateProfil'])->name('profil.update');
        Route::post('/profil/password', [\App\Http\Controllers\Client\DashboardController::class, 'updatePassword'])->name('profil.password');
        Route::post('/profil/preferences', [\App\Http\Controllers\Client\DashboardController::class, 'updatePreferences'])->name('profil.preferences');
        Route::delete('/profil/delete', [\App\Http\Controllers\Client\DashboardController::class, 'deleteAccount'])->name('profil.delete');
        Route::get('/fidelite', [\App\Http\Controllers\Client\DashboardController::class, 'fidelite'])->name('fidelite');

        // Panier (protégé par authentification)
        Route::get('/panier', [\App\Http\Controllers\Client\PanierController::class, 'show'])->name('panier.show');
        Route::put('/panier/update', [\App\Http\Controllers\Client\PanierController::class, 'update'])->name('panier.update');
        Route::delete('/panier/remove', [\App\Http\Controllers\Client\PanierController::class, 'remove'])->name('panier.remove');
        Route::delete('/panier/clear', [\App\Http\Controllers\Client\PanierController::class, 'clear'])->name('panier.clear');
        
        // Processus de commande en ligne
        Route::prefix('commande')->name('commande.')->group(function () {
            // Étape 1: Choisir un camion
            Route::get('/etape1', [\App\Http\Controllers\Client\CommandeController::class, 'etape1'])->name('etape1');
            Route::post('/choisir-camion', [\App\Http\Controllers\Client\CommandeController::class, 'choisirCamion'])->name('choisir-camion');
            
            // Étape 2: Catalogue des plats
            Route::get('/etape2', [\App\Http\Controllers\Client\CommandeController::class, 'etape2'])->name('etape2');
            
            // Étape 3: Gestion du panier
            Route::get('/etape3', [\App\Http\Controllers\Client\CommandeController::class, 'etape3'])->name('etape3');
            
            // Étape 4: Sélection du créneau
            Route::get('/etape4', [\App\Http\Controllers\Client\CommandeController::class, 'etape4'])->name('etape4');
            Route::post('/selectionner-creneau', [\App\Http\Controllers\Client\CommandeController::class, 'selectionnerCreneau'])->name('selectionner-creneau');
            
            // Étape 5: Paiement et confirmation
            Route::get('/etape5', [\App\Http\Controllers\Client\CommandeController::class, 'etape5'])->name('etape5');
            Route::post('/confirmer', [\App\Http\Controllers\Client\CommandeController::class, 'confirmerCommande'])->name('confirmer');
            
            // Confirmation finale
            Route::get('/confirmation/{commandeClient}', [\App\Http\Controllers\Client\CommandeController::class, 'confirmation'])->name('confirmation');
        });

        // Gestion des événements côté client
        Route::prefix('evenements')->name('evenements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Client\EvenementController::class, 'index'])->name('index');
            Route::get('/{evenement}', [\App\Http\Controllers\Client\EvenementController::class, 'show'])->name('show');
            Route::post('/{evenement}/inscrire', [\App\Http\Controllers\Client\EvenementController::class, 'inscrire'])->name('inscrire');
            Route::delete('/{evenement}/annuler', [\App\Http\Controllers\Client\EvenementController::class, 'annulerInscription'])->name('annuler');
        });

        Route::get('/mes-inscriptions', [\App\Http\Controllers\Client\EvenementController::class, 'mesInscriptions'])->name('mes-inscriptions');
    });
});

// Routes Newsletter
Route::prefix('newsletter')->name('newsletter.')->group(function () {
    Route::get('track/{token}', [App\Http\Controllers\NewsletterController::class, 'trackOuverture'])
         ->name('track');
    
    Route::get('desabonnement/{token}', [App\Http\Controllers\NewsletterController::class, 'showDesabonnement'])
         ->name('desabonnement');
    
    Route::post('desabonnement/{token}', [App\Http\Controllers\NewsletterController::class, 'processDesabonnement'])
         ->name('desabonnement.process');
    
    Route::get('desabonnement-success', [App\Http\Controllers\NewsletterController::class, 'desabonnementSuccess'])
         ->name('desabonnement.success');
    
    Route::get('desabonnement-error', [App\Http\Controllers\NewsletterController::class, 'desabonnementError'])
         ->name('desabonnement.error');
});

// Back-office routes (legacy - à supprimer plus tard)
Route::prefix('admin-legacy')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.legacy');
});
