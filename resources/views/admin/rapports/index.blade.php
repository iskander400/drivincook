@extends('layouts.admin')

@section('title', 'Rapports et Analyses')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Rapports et Analyses</h1>
    </div>

    <!-- Sélecteur de période -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Sélection de la période</h6>
        </div>
        <div class="card-body">
            <form id="reportForm" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date début</label>
                    <input type="date" id="date_debut" name="date_debut" class="form-control" value="{{ date('Y-m-01') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date fin</label>
                    <input type="date" id="date_fin" name="date_fin" class="form-control" value="{{ date('Y-m-t') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Franchise</label>
                    <select id="franchise_id" name="franchise_id" class="form-control">
                        <option value="">Toutes les franchises</option>
                        <!-- Sera peuplé dynamiquement -->
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Types de rapports -->
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary me-3">
                            <i class="fas fa-chart-bar text-white"></i>
                        </div>
                        <h5 class="mb-0">Rapport des Ventes</h5>
                    </div>
                    <p class="text-muted">Analyse détaillée des ventes par franchise, période et produit.</p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success me-2"></i>Chiffre d'affaires global</li>
                        <li><i class="fas fa-check text-success me-2"></i>Nombre de transactions</li>
                        <li><i class="fas fa-check text-success me-2"></i>Panier moyen</li>
                        <li><i class="fas fa-check text-success me-2"></i>Top des produits</li>
                    </ul>
                    <button class="btn btn-primary btn-block" onclick="generateReport('ventes')">
                        <i class="fas fa-file-pdf me-2"></i>Générer le PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-success me-3">
                            <i class="fas fa-truck text-white"></i>
                        </div>
                        <h5 class="mb-0">Rapport des Commandes</h5>
                    </div>
                    <p class="text-muted">Suivi des commandes et des livraisons par franchise.</p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success me-2"></i>Commandes par statut</li>
                        <li><i class="fas fa-check text-success me-2"></i>Délais de livraison</li>
                        <li><i class="fas fa-check text-success me-2"></i>Produits commandés</li>
                        <li><i class="fas fa-check text-success me-2"></i>Montants des commandes</li>
                    </ul>
                    <button class="btn btn-success btn-block" onclick="generateReport('commandes')">
                        <i class="fas fa-file-pdf me-2"></i>Générer le PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-info me-3">
                            <i class="fas fa-percentage text-white"></i>
                        </div>
                        <h5 class="mb-0">Rapport des Commissions</h5>
                    </div>
                    <p class="text-muted">Calcul et suivi des commissions dues par les franchises.</p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success me-2"></i>Commissions par franchise</li>
                        <li><i class="fas fa-check text-success me-2"></i>Commissions payées/dues</li>
                        <li><i class="fas fa-check text-success me-2"></i>Évolution mensuelle</li>
                        <li><i class="fas fa-check text-success me-2"></i>Récapitulatif annuel</li>
                    </ul>
                    <button class="btn btn-info btn-block" onclick="generateReport('commissions')">
                        <i class="fas fa-file-pdf me-2"></i>Générer le PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-warning me-3">
                            <i class="fas fa-boxes text-white"></i>
                        </div>
                        <h5 class="mb-0">Rapport des Stocks</h5>
                    </div>
                    <p class="text-muted">État des stocks par franchise et par produit.</p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success me-2"></i>Niveaux de stock actuels</li>
                        <li><i class="fas fa-check text-success me-2"></i>Alertes de rupture</li>
                        <li><i class="fas fa-check text-success me-2"></i>Mouvements de stock</li>
                        <li><i class="fas fa-check text-success me-2"></i>Valorisation des stocks</li>
                    </ul>
                    <button class="btn btn-warning btn-block" onclick="generateReport('stocks')">
                        <i class="fas fa-file-pdf me-2"></i>Générer le PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-danger me-3">
                            <i class="fas fa-store text-white"></i>
                        </div>
                        <h5 class="mb-0">Rapport des Franchises</h5>
                    </div>
                    <p class="text-muted">Performance et activité par franchise.</p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success me-2"></i>Performances par franchise</li>
                        <li><i class="fas fa-check text-success me-2"></i>Comparatif des résultats</li>
                        <li><i class="fas fa-check text-success me-2"></i>Classements</li>
                        <li><i class="fas fa-check text-success me-2"></i>Indicateurs clés</li>
                    </ul>
                    <button class="btn btn-danger btn-block" onclick="generateReport('franchises')">
                        <i class="fas fa-file-pdf me-2"></i>Générer le PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-secondary me-3">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <h5 class="mb-0">Rapport Financier</h5>
                    </div>
                    <p class="text-muted">Vue d'ensemble de la situation financière.</p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success me-2"></i>Chiffre d'affaires global</li>
                        <li><i class="fas fa-check text-success me-2"></i>Marges et profits</li>
                        <li><i class="fas fa-check text-success me-2"></i>Évolution temporelle</li>
                        <li><i class="fas fa-check text-success me-2"></i>Prévisions</li>
                    </ul>
                    <button class="btn btn-secondary btn-block" onclick="generateReport('financier')">
                        <i class="fas fa-file-pdf me-2"></i>Générer le PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Zone de téléchargement -->
    <div class="card shadow" id="downloadSection" style="display: none;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Génération en cours...</h6>
        </div>
        <div class="card-body text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Génération...</span>
            </div>
            <p class="mt-3">Génération du rapport PDF en cours, veuillez patienter...</p>
        </div>
    </div>
@endsection

@section('styles')
<style>
.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-block {
    width: 100%;
}
</style>
@endsection

@section('scripts')
<script>
function generateReport(type) {
    const dateDebut = document.getElementById('date_debut').value;
    const dateFin = document.getElementById('date_fin').value;
    const franchiseId = document.getElementById('franchise_id').value;
    
    if (!dateDebut || !dateFin) {
        alert('Veuillez sélectionner une période');
        return;
    }
    
    // Afficher la section de téléchargement
    document.getElementById('downloadSection').style.display = 'block';
    document.getElementById('downloadSection').scrollIntoView({ behavior: 'smooth' });
    
    // Construction de l'URL selon le type de rapport
    let url = '';
    const params = new URLSearchParams({
        date_debut: dateDebut,
        date_fin: dateFin,
        format: 'pdf'
    });
    
    if (franchiseId) {
        params.append('franchise_id', franchiseId);
    }
    
    switch(type) {
        case 'ventes':
            url = `/admin/rapports/ventes?${params}`;
            break;
        case 'commandes':
            url = `/admin/rapports/commandes?${params}`;
            break;
        case 'commissions':
            url = `/admin/rapports/commissions?${params}`;
            break;
        case 'stocks':
            url = `/admin/rapports/stocks?${params}`;
            break;
        case 'franchises':
            url = `/admin/rapports/franchises?${params}`;
            break;
        case 'financier':
            url = `/admin/rapports/financier?${params}`;
            break;
    }
    
    // Simulation du téléchargement (remplacer par vraie requête)
    setTimeout(() => {
        // Créer et déclencher le téléchargement
        const link = document.createElement('a');
        link.href = url;
        link.download = `rapport-${type}-${dateDebut}-${dateFin}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Masquer la section de téléchargement
        document.getElementById('downloadSection').style.display = 'none';
    }, 2000);
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Charger la liste des franchises
    // Cette fonction serait appelée via AJAX pour récupérer les franchises
    console.log('Page rapports admin chargée');
});
</script>
@endsection